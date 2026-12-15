<?php

use App\Models\Cotizacion;
use App\Models\Rol;
use App\Models\Servicio;
use App\Models\Usuario;
use Database\Seeders\RolSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(RolSeeder::class);
});

/* ---------- Ayudas para armar los datos de prueba ---------- */

function crearUsuario(string $rol = 'cliente', string $nombre = 'Cliente Prueba'): Usuario
{
    $usuario = Usuario::create([
        'nombre' => $nombre,
        'correo' => strtolower(str_replace(' ', '.', $nombre)) . '@correo.test',
        'password' => 'Clave12345!',
        'estado' => true,
    ]);
    $usuario->roles()->attach(Rol::where('tipo_de_rol', $rol)->firstOrFail()->id_rol, ['Descripcion' => $rol]);

    return $usuario;
}

/** Foto PNG mínima (1x1 px) para subir en las pruebas; así no hace falta la extensión GD de PHP. */
function fotoDePrueba(): UploadedFile
{
    $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==');

    return UploadedFile::fake()->createWithContent('pisos.png', $png);
}

/** Servicio activo; cada material: ['nombre' =>, 'unidad' => 'm2'|'ml', 'precio' =>]. */
function crearServicio(string $nombre, float $precioM2, array $materiales = []): Servicio
{
    $servicio = Servicio::create(['nombre' => $nombre, 'descripcion' => 'Descripción', 'precio_m2' => $precioM2, 'estado' => 'activo']);
    foreach ($materiales as $material) {
        $servicio->materiales()->create($material);
    }

    return $servicio->load('materiales');
}

/* ---------- 1. Límite de 1.000.000 de m² ---------- */

it('acepta hasta 1.000.000 de m² por renglón', function () {
    $servicio = crearServicio('Pintura', 15000);

    $this->actingAs(crearUsuario())
        ->post(route('cotizacion.guardar'), ['lineas' => [['id_servicio' => $servicio->id_servicio, 'metros' => '1000000']]])
        ->assertSessionHasNoErrors();

    $cotizacion = Cotizacion::firstOrFail();
    expect((float) $cotizacion->total_estimado)->toBe(15000000000.0);
});

it('rechaza más de 1.000.000 de m² y no guarda nada', function () {
    $servicio = crearServicio('Pintura', 15000);

    $this->actingAs(crearUsuario())
        ->post(route('cotizacion.guardar'), ['lineas' => [['id_servicio' => $servicio->id_servicio, 'metros' => '1000000.01']]])
        ->assertSessionHasErrors('lineas.0.metros');

    expect(Cotizacion::count())->toBe(0);
});

it('rechaza un total que no cabe en la base de datos', function () {
    $servicio = crearServicio('Obra de lujo', 99999999999);

    $this->actingAs(crearUsuario())
        ->post(route('cotizacion.guardar'), ['lineas' => [['id_servicio' => $servicio->id_servicio, 'metros' => '1000000']]])
        ->assertSessionHasErrors('lineas');

    expect(Cotizacion::count())->toBe(0);
});

it('entrega el límite a la página de cotizar', function () {
    crearServicio('Pintura', 15000);

    $this->actingAs(crearUsuario())
        ->get(route('cotizacion.crear'))
        ->assertOk()
        ->assertSee('"maxMetros":1000000', false);
});

/* ---------- 2. Unidad de medida del material (m² / ml) ---------- */

it('cobra un material por m² con los mismos m² del servicio', function () {
    $servicio = crearServicio('Pisos', 60000, [['nombre' => 'Cerámica', 'unidad' => 'm2', 'precio' => 35000]]);
    $material = $servicio->materiales->first();

    $this->actingAs(crearUsuario())
        ->post(route('cotizacion.guardar'), ['lineas' => [[
            'id_servicio' => $servicio->id_servicio, 'id_material' => $material->id_servicio_material, 'metros' => '50',
        ]]])
        ->assertSessionHasNoErrors();

    $detalle = Cotizacion::firstOrFail()->detalles->first();
    expect((float) Cotizacion::first()->total_estimado)->toBe(4750000.0)   // 50 x (60.000 + 35.000)
        ->and($detalle->unidad_material)->toBe('m2')
        ->and((float) $detalle->cantidad_material)->toBe(50.0)
        ->and($detalle->medidas)->toBe('50 m²');
});

it('cobra un material por ml aparte, con los ml que escribe el cliente', function () {
    $servicio = crearServicio('Pisos', 60000, [['nombre' => 'Zócalo de madera', 'unidad' => 'ml', 'precio' => 12000]]);
    $material = $servicio->materiales->first();

    $this->actingAs(crearUsuario())
        ->post(route('cotizacion.guardar'), ['lineas' => [[
            'id_servicio' => $servicio->id_servicio, 'id_material' => $material->id_servicio_material,
            'metros' => '50', 'metros_lineales' => '20',
        ]]])
        ->assertSessionHasNoErrors();

    $detalle = Cotizacion::firstOrFail()->detalles->first();
    expect((float) Cotizacion::first()->total_estimado)->toBe(3240000.0)   // 50 x 60.000 + 20 x 12.000
        ->and($detalle->unidad_material)->toBe('ml')
        ->and((float) $detalle->cantidad_material)->toBe(20.0)
        ->and($detalle->medidas)->toBe('50 m² · 20 ml')
        ->and($detalle->lineasValor())->toBe(['Servicio $60.000 por m²', 'Material $12.000 por ml']);
});

it('exige los metros lineales cuando el material va por ml', function () {
    $servicio = crearServicio('Pisos', 60000, [['nombre' => 'Zócalo de madera', 'unidad' => 'ml', 'precio' => 12000]]);

    $this->actingAs(crearUsuario())
        ->post(route('cotizacion.guardar'), ['lineas' => [[
            'id_servicio' => $servicio->id_servicio, 'id_material' => $servicio->materiales->first()->id_servicio_material, 'metros' => '50',
        ]]])
        ->assertSessionHasErrors('lineas.0.metros_lineales');

    expect(Cotizacion::count())->toBe(0);
});

it('no acepta más de 1.000.000 de ml', function () {
    $servicio = crearServicio('Pisos', 60000, [['nombre' => 'Zócalo de madera', 'unidad' => 'ml', 'precio' => 12]]);

    $this->actingAs(crearUsuario())
        ->post(route('cotizacion.guardar'), ['lineas' => [[
            'id_servicio' => $servicio->id_servicio, 'id_material' => $servicio->materiales->first()->id_servicio_material,
            'metros' => '10', 'metros_lineales' => '1000001',
        ]]])
        ->assertSessionHasErrors('lineas.0.metros_lineales');
});

it('no acepta el material de otro servicio', function () {
    $pisos = crearServicio('Pisos', 60000, [['nombre' => 'Cerámica', 'unidad' => 'm2', 'precio' => 35000]]);
    $muros = crearServicio('Muros', 40000, [['nombre' => 'Ladrillo', 'unidad' => 'm2', 'precio' => 20000]]);

    $this->actingAs(crearUsuario())
        ->post(route('cotizacion.guardar'), ['lineas' => [[
            'id_servicio' => $pisos->id_servicio, 'id_material' => $muros->materiales->first()->id_servicio_material, 'metros' => '10',
        ]]])
        ->assertSessionHasErrors('lineas.0.id_material');
});

it('muestra las medidas y los valores unitarios al cliente, al admin y en el correo', function () {
    $servicio = crearServicio('Pisos', 60000, [['nombre' => 'Zócalo de madera', 'unidad' => 'ml', 'precio' => 12000]]);
    $cliente = crearUsuario();

    $this->actingAs($cliente)->post(route('cotizacion.guardar'), ['lineas' => [[
        'id_servicio' => $servicio->id_servicio, 'id_material' => $servicio->materiales->first()->id_servicio_material,
        'metros' => '50', 'metros_lineales' => '20',
    ]]]);
    $cotizacion = Cotizacion::firstOrFail();

    $this->actingAs($cliente)->get(route('cotizacion.mostrar', $cotizacion))
        ->assertOk()->assertSee('50 m² · 20 ml')->assertSee('Material $12.000 por ml');

    $this->actingAs(crearUsuario('administrador', 'Admin Prueba'))->get(route('admin.cotizaciones.show', $cotizacion))
        ->assertOk()->assertSee('50 m² · 20 ml')->assertSee('Servicio $60.000 por m²');

    // El correo de confirmación se renderiza con las nuevas columnas
    $html = (new App\Mail\CotizacionRecibida($cotizacion->load('detalles.servicio', 'usuario')))->render();
    expect($html)->toContain('50 m² · 20 ml')->toContain('Material $12.000 por ml');
});

it('el admin crea un servicio con materiales en m² y en ml', function () {
    Storage::fake('public');

    $this->actingAs(crearUsuario('administrador', 'Admin Prueba'))
        ->post(route('admin.servicios.store'), [
            'nombre' => 'Pisos', 'descripcion' => 'Instalación', 'precio_m2' => 60000, 'estado' => 'activo',
            'imagen' => fotoDePrueba(),
            'materiales' => [
                ['id' => '', 'nombre' => 'Cerámica', 'unidad' => 'm2', 'precio' => 35000],
                ['id' => '', 'nombre' => 'Zócalo', 'unidad' => 'ml', 'precio' => 12000],
            ],
        ])
        ->assertSessionHasNoErrors();

    $servicio = Servicio::with('materiales')->firstOrFail();
    expect($servicio->materiales->pluck('unidad', 'nombre')->all())->toBe(['Cerámica' => 'm2', 'Zócalo' => 'ml'])
        ->and((float) $servicio->materiales->firstWhere('nombre', 'Zócalo')->precio)->toBe(12000.0);
});

it('el admin no puede guardar una unidad que no sea m² o ml', function () {
    Storage::fake('public');

    $this->actingAs(crearUsuario('administrador', 'Admin Prueba'))
        ->post(route('admin.servicios.store'), [
            'nombre' => 'Pisos', 'precio_m2' => 60000, 'estado' => 'activo',
            'imagen' => fotoDePrueba(),
            'materiales' => [['nombre' => 'Cerámica', 'unidad' => 'cm', 'precio' => 35000]],
        ])
        ->assertSessionHasErrors('materiales.0.unidad');

    expect(Servicio::count())->toBe(0);
});

it('la edición del servicio muestra la unidad guardada de cada material', function () {
    $servicio = crearServicio('Pisos', 60000, [['nombre' => 'Zócalo', 'unidad' => 'ml', 'precio' => 12000]]);

    $this->actingAs(crearUsuario('administrador', 'Admin Prueba'))
        ->get(route('admin.servicios.edit', $servicio))
        ->assertOk()
        ->assertSee('Metro lineal (ml)')
        ->assertSee('<option value="ml" selected>', false);
});

it('la API guarda materiales con unidad y usa m² si no se indica', function () {
    Sanctum::actingAs(crearUsuario('administrador', 'Admin Prueba'), ['*']);

    $this->postJson('/api/servicios', [
        'nombre' => 'Cielo raso', 'precio_m2' => 40000, 'estado' => 'activo',
        'materiales' => [
            ['nombre' => 'Drywall', 'precio' => 20000],
            ['nombre' => 'Moldura', 'unidad' => 'ml', 'precio' => 5000],
        ],
    ])->assertCreated();

    expect(Servicio::firstOrFail()->materiales->pluck('unidad', 'nombre')->all())->toBe(['Drywall' => 'm2', 'Moldura' => 'ml']);
});

/* ---------- 3. Historial del admin: búsqueda por servicio y por cotizante ---------- */

/** Crea una cotización de un cliente con un renglón del servicio dado. */
function cotizacionDe(Usuario $cliente, Servicio $servicio, float $metros = 10): Cotizacion
{
    $cotizacion = Cotizacion::create(['total_estimado' => $metros * $servicio->precio_m2, 'estado' => 'pendiente', 'correo_enviado' => false, 'id_u' => $cliente->id_u]);
    $cotizacion->detalles()->create([
        'id_servicio' => $servicio->id_servicio, 'metros' => $metros,
        'precio_servicio_m2' => $servicio->precio_m2, 'precio_material' => 0, 'subtotal' => $metros * $servicio->precio_m2,
    ]);

    return $cotizacion;
}

function prepararHistorial(): void
{
    $ana = crearUsuario('cliente', 'Ana Torres');
    $luis = crearUsuario('cliente', 'Luis Pérez');
    $pintura = crearServicio('Pintura', 15000);
    $pisos = crearServicio('Pisos', 60000);
    cotizacionDe($ana, $pintura);
    cotizacionDe($luis, $pisos);
    cotizacionDe($luis, $pintura);
}

it('el historial del admin muestra todas las cotizaciones sin filtros', function () {
    prepararHistorial();

    $this->actingAs(crearUsuario('administrador', 'Admin Prueba'))
        ->get(route('admin.cotizaciones.index'))
        ->assertOk()->assertSee('Ana Torres')->assertSee('Luis Pérez')
        // una sola caja de búsqueda y el filtro de estado, con su etiqueta visible
        ->assertSee('<span>Buscar</span>', false)->assertSee('<span>Estado</span>', false);
});

it('una sola caja busca por nombre del cotizante', function () {
    prepararHistorial();

    $this->actingAs(crearUsuario('administrador', 'Admin Prueba'))
        ->get(route('admin.cotizaciones.index', ['q' => 'ana']))
        ->assertOk()->assertSee('Ana Torres')->assertDontSee('Luis Pérez');
});

it('una sola caja busca por el nombre de un servicio cotizado', function () {
    prepararHistorial();

    // Solo Luis cotizó Pisos
    $this->actingAs(crearUsuario('administrador', 'Admin Prueba'))
        ->get(route('admin.cotizaciones.index', ['q' => 'pis']))
        ->assertOk()->assertSee('Luis Pérez')->assertDontSee('Ana Torres');
});

it('escribir parte del nombre de un servicio muestra todas las cotizaciones que lo tienen', function () {
    $ana = crearUsuario('cliente', 'Ana Torres');
    $luis = crearUsuario('cliente', 'Luis Pérez');
    $marta = crearUsuario('cliente', 'Marta Gómez');
    $guarda = crearServicio('Guarda barros', 99);
    $pisos = crearServicio('Pisos', 60000);
    cotizacionDe($ana, $guarda);
    cotizacionDe($luis, $guarda);
    cotizacionDe($marta, $pisos);

    $this->actingAs(crearUsuario('administrador', 'Admin Prueba'))
        ->get(route('admin.cotizaciones.index', ['q' => 'guarda']))
        ->assertOk()->assertSee('Ana Torres')->assertSee('Luis Pérez')->assertDontSee('Marta Gómez');
});

it('la caja también busca por material y por número de cotización', function () {
    $ana = crearUsuario('cliente', 'Ana Torres');
    $luis = crearUsuario('cliente', 'Luis Pérez');
    $servicio = crearServicio('Pisos', 60000, [['nombre' => 'Cerámica', 'unidad' => 'm2', 'precio' => 35000]]);
    $conMaterial = cotizacionDe($ana, $servicio);
    $conMaterial->detalles()->update(['material' => 'Cerámica']);
    $otra = cotizacionDe($luis, $servicio);
    $admin = crearUsuario('administrador', 'Admin Prueba');

    // Material: solo la cotización de Ana tiene "Cerámica"
    $this->actingAs($admin)->get(route('admin.cotizaciones.index', ['q' => 'Cerámica']))
        ->assertOk()->assertSee('Ana Torres')->assertDontSee('Luis Pérez');

    // Número: "#N" y "N" encuentran esa cotización
    $this->actingAs($admin)->get(route('admin.cotizaciones.index', ['q' => '#' . $otra->id_cotizacion]))
        ->assertOk()->assertSee('Luis Pérez')->assertDontSee('Ana Torres');
});

it('si nada coincide avisa que no hay cotizaciones', function () {
    prepararHistorial();

    $this->actingAs(crearUsuario('administrador', 'Admin Prueba'))
        ->get(route('admin.cotizaciones.index', ['q' => 'zzzz']))
        ->assertOk()->assertSee('No hay cotizaciones que coincidan.');
});

it('la búsqueda se puede combinar con el estado', function () {
    prepararHistorial();
    Cotizacion::where('id_u', Usuario::where('nombre', 'Luis Pérez')->value('id_u'))->first()->update(['estado' => 'aprobada']);
    $admin = crearUsuario('administrador', 'Admin Prueba');

    // Pintura la cotizaron Ana (pendiente) y Luis; Luis tiene una aprobada de Pisos
    $this->actingAs($admin)->get(route('admin.cotizaciones.index', ['q' => 'pintura', 'estado' => 'pendiente']))
        ->assertOk()->assertSee('Ana Torres');
    $this->actingAs($admin)->get(route('admin.cotizaciones.index', ['q' => 'pintura', 'estado' => 'aprobada']))
        ->assertOk()->assertSee('No hay cotizaciones que coincidan.');
});

it('la búsqueda trata % y _ como texto normal', function () {
    prepararHistorial();

    $this->actingAs(crearUsuario('administrador', 'Admin Prueba'))
        ->get(route('admin.cotizaciones.index', ['q' => '%']))
        ->assertOk()->assertSee('No hay cotizaciones que coincidan.');
});

it('el listado del admin muestra los servicios de cada cotización', function () {
    prepararHistorial();

    $this->actingAs(crearUsuario('administrador', 'Admin Prueba'))
        ->get(route('admin.cotizaciones.index'))
        ->assertOk()->assertSee('Pintura')->assertSee('Pisos');
});

it('al filtrar dice cuántas cotizaciones y cuántos cotizantes distintos hay', function () {
    prepararHistorial();                                   // Pintura: Ana y Luis · Pisos: Luis
    $luis = Usuario::where('nombre', 'Luis Pérez')->firstOrFail();
    cotizacionDe($luis, Servicio::where('nombre', 'Pisos')->firstOrFail());   // Luis cotiza Pisos otra vez
    $admin = crearUsuario('administrador', 'Admin Prueba');

    // Pisos: 2 cotizaciones, las dos de Luis -> 1 cotizante
    $this->actingAs($admin)->get(route('admin.cotizaciones.index', ['q' => 'Pisos']))
        ->assertOk()->assertSeeInOrder(['<strong>2</strong> cotizaciones', '<strong>1</strong> cotizante distinto'], false);

    // Pintura: 2 cotizaciones de 2 personas
    $this->actingAs($admin)->get(route('admin.cotizaciones.index', ['q' => 'Pintura']))
        ->assertOk()->assertSeeInOrder(['<strong>2</strong> cotizaciones', '<strong>2</strong> cotizantes distintos'], false);

    // Sin filtros no se muestra el resumen
    $this->actingAs($admin)->get(route('admin.cotizaciones.index'))->assertOk()->assertDontSee('cotizantes distintos');
});

it('sugiere los nombres de los servicios en el buscador', function () {
    prepararHistorial();

    $this->actingAs(crearUsuario('administrador', 'Admin Prueba'))
        ->get(route('admin.cotizaciones.index'))
        ->assertOk()->assertSee('<datalist id="lista-servicios">', false)->assertSee('<option value="Pisos">', false);
});

/* ---------- 4. PDF de una cotización (cliente y admin) ---------- */

/** Cotización del cliente con un renglón de material por ml, lista para descargar. */
function cotizacionConMaterial(Usuario $cliente): Cotizacion
{
    $servicio = crearServicio('Pisos', 60000, [['nombre' => 'Zócalo de madera', 'unidad' => 'ml', 'precio' => 12000]]);
    test()->actingAs($cliente)->post(route('cotizacion.guardar'), ['lineas' => [[
        'id_servicio' => $servicio->id_servicio, 'id_material' => $servicio->materiales->first()->id_servicio_material,
        'metros' => '50', 'metros_lineales' => '20',
    ]]]);

    return Cotizacion::latest('id_cotizacion')->firstOrFail();
}

it('el cliente descarga el PDF de su cotización', function () {
    $cliente = crearUsuario();
    $cotizacion = cotizacionConMaterial($cliente);

    $respuesta = $this->actingAs($cliente)->get(route('cotizacion.pdf', $cotizacion));

    $respuesta->assertOk()->assertHeader('Content-Type', 'application/pdf');
    expect($respuesta->headers->get('Content-Disposition'))->toContain('cotizacion-' . $cotizacion->id_cotizacion . '.pdf')
        ->and(substr($respuesta->getContent(), 0, 5))->toBe('%PDF-');
});

it('el cliente no puede bajar el PDF de la cotización de otra persona', function () {
    $cotizacion = cotizacionConMaterial(crearUsuario('cliente', 'Ana Torres'));

    $this->actingAs(crearUsuario('cliente', 'Luis Pérez'))
        ->get(route('cotizacion.pdf', $cotizacion))
        ->assertNotFound();
});

it('un visitante sin sesión no puede bajar PDF', function () {
    $cotizacion = cotizacionConMaterial(crearUsuario());
    auth()->logout();

    $this->get(route('cotizacion.pdf', $cotizacion))->assertRedirect(route('acceso'));
});

it('el admin descarga el PDF de cualquier cotización', function () {
    $cotizacion = cotizacionConMaterial(crearUsuario());

    $respuesta = $this->actingAs(crearUsuario('administrador', 'Admin Prueba'))->get(route('admin.cotizaciones.pdf', $cotizacion));

    $respuesta->assertOk()->assertHeader('Content-Type', 'application/pdf');
    expect(substr($respuesta->getContent(), 0, 5))->toBe('%PDF-');
});

it('un cliente no puede usar el PDF del admin', function () {
    $cliente = crearUsuario();
    $cotizacion = cotizacionConMaterial($cliente);

    $this->actingAs($cliente)->get(route('admin.cotizaciones.pdf', $cotizacion))->assertForbidden();
});

it('el PDF de la cotización lleva los datos, las medidas y el total', function () {
    $cliente = crearUsuario('cliente', 'Ana Torres');
    $cotizacion = cotizacionConMaterial($cliente)->load('usuario', 'detalles.servicio');

    $html = view('pdf.cotizacion', ['cotizacion' => $cotizacion])->render();

    expect($html)->toContain('Cotización N.º ' . $cotizacion->id_cotizacion)
        ->toContain('Ana Torres')
        ->toContain('Pisos')
        ->toContain('Zócalo de madera')
        ->toContain('50 m² · 20 ml')
        ->toContain('Material $12.000 por ml')
        ->toContain('$3.240.000');
});

it('el PDF escapa el texto para que nadie meta HTML en el documento', function () {
    $cliente = crearUsuario('cliente', '<b>Hacker</b>');
    $cotizacion = cotizacionConMaterial($cliente)->load('usuario', 'detalles.servicio');

    $html = view('pdf.cotizacion', ['cotizacion' => $cotizacion])->render();

    expect($html)->not->toContain('<b>Hacker</b>')->toContain('&lt;b&gt;Hacker&lt;/b&gt;');
});

it('los botones de PDF aparecen en Mis cotizaciones, en el detalle y en el detalle del admin', function () {
    $cliente = crearUsuario();
    $cotizacion = cotizacionConMaterial($cliente);
    $ruta = route('cotizacion.pdf', $cotizacion);

    $this->actingAs($cliente)->get(route('cotizacion.index'))->assertOk()->assertSee($ruta, false);
    $this->actingAs($cliente)->get(route('cotizacion.mostrar', $cotizacion))->assertOk()->assertSee($ruta, false)->assertSee('Descargar PDF');
    $this->actingAs(crearUsuario('administrador', 'Admin Prueba'))->get(route('admin.cotizaciones.show', $cotizacion))
        ->assertOk()->assertSee(route('admin.cotizaciones.pdf', $cotizacion), false);
});

/* ---------- 5. Reporte de cotizaciones (pantalla y PDF) ---------- */

/** Tres cotizaciones con fechas y estados distintos. Total: 10x15.000 + 10x60.000 + 20x15.000 = 1.050.000 */
function prepararReporte(): void
{
    $ana = crearUsuario('cliente', 'Ana Torres');
    $luis = crearUsuario('cliente', 'Luis Pérez');
    $pintura = crearServicio('Pintura', 15000);
    $pisos = crearServicio('Pisos', 60000);

    cotizacionDe($ana, $pintura)->update(['fecha' => '2026-01-10', 'estado' => 'aprobada']);                 // 150.000
    cotizacionDe($luis, $pisos)->update(['fecha' => '2026-03-05', 'estado' => 'pendiente']);                 // 600.000
    cotizacionDe($luis, $pintura, 20)->update(['fecha' => '2026-03-20', 'estado' => 'rechazada']);           // 300.000
}

it('solo el admin entra a los reportes', function () {
    $cliente = crearUsuario();

    $this->actingAs($cliente)->get(route('admin.reportes.index'))->assertForbidden();
    $this->actingAs($cliente)->get(route('admin.reportes.pdf'))->assertForbidden();
});

it('el reporte muestra los totales de todo sin filtros', function () {
    prepararReporte();

    $this->actingAs(crearUsuario('administrador', 'Admin Prueba'))
        ->get(route('admin.reportes.index'))
        ->assertOk()
        ->assertSee('<strong>3</strong>', false)            // cotizaciones
        ->assertSee('<strong>2</strong>', false)            // cotizantes distintos
        ->assertSee('$1.050.000')                           // total estimado
        ->assertSee('Ana Torres')->assertSee('Luis Pérez')
        ->assertSee('Descargar PDF');
});

it('el reporte filtra por estado', function () {
    prepararReporte();

    $this->actingAs(crearUsuario('administrador', 'Admin Prueba'))
        ->get(route('admin.reportes.index', ['estado' => 'aprobada']))
        ->assertOk()->assertSee('$150.000')->assertSee('Ana Torres')->assertDontSee('Luis Pérez');
});

it('el reporte filtra por rango de fechas (inclusivo)', function () {
    prepararReporte();
    $admin = crearUsuario('administrador', 'Admin Prueba');

    // Marzo completo: las dos de Luis
    $this->actingAs($admin)->get(route('admin.reportes.index', ['desde' => '2026-03-01', 'hasta' => '2026-03-31']))
        ->assertOk()->assertSee('$900.000')->assertSee('Luis Pérez')->assertDontSee('Ana Torres');

    // El último día cuenta: hasta el 5 de marzo
    $this->actingAs($admin)->get(route('admin.reportes.index', ['desde' => '2026-03-05', 'hasta' => '2026-03-05']))
        ->assertOk()->assertSee('$600.000');
});

it('el reporte combina búsqueda, estado y fechas', function () {
    prepararReporte();

    $this->actingAs(crearUsuario('administrador', 'Admin Prueba'))
        ->get(route('admin.reportes.index', ['q' => 'pintura', 'estado' => 'rechazada', 'desde' => '2026-03-01']))
        ->assertOk()->assertSee('$300.000')->assertSee('Luis Pérez')->assertDontSee('Ana Torres');
});

it('el reporte valida las fechas y el estado', function () {
    $admin = crearUsuario('administrador', 'Admin Prueba');

    $this->actingAs($admin)->get(route('admin.reportes.index', ['desde' => '2026-05-10', 'hasta' => '2026-05-01']))
        ->assertSessionHasErrors('hasta');
    $this->actingAs($admin)->get(route('admin.reportes.index', ['desde' => 'no-es-fecha']))
        ->assertSessionHasErrors('desde');
    $this->actingAs($admin)->get(route('admin.reportes.pdf', ['estado' => 'inventado']))
        ->assertSessionHasErrors('estado');
});

it('el reporte vacío avisa que no hay cotizaciones', function () {
    $this->actingAs(crearUsuario('administrador', 'Admin Prueba'))
        ->get(route('admin.reportes.index', ['q' => 'zzzz']))
        ->assertOk()->assertSee('No hay cotizaciones que coincidan.');
});

it('el reporte se descarga en PDF con los mismos filtros', function () {
    prepararReporte();

    $respuesta = $this->actingAs(crearUsuario('administrador', 'Admin Prueba'))
        ->get(route('admin.reportes.pdf', ['estado' => 'pendiente', 'desde' => '2026-01-01']));

    $respuesta->assertOk()->assertHeader('Content-Type', 'application/pdf');
    expect($respuesta->headers->get('Content-Disposition'))->toContain('reporte-cotizaciones-')
        ->and(substr($respuesta->getContent(), 0, 5))->toBe('%PDF-');
});

it('el reporte en PDF también sale cuando no hay resultados', function () {
    $respuesta = $this->actingAs(crearUsuario('administrador', 'Admin Prueba'))
        ->get(route('admin.reportes.pdf', ['q' => 'zzzz']));

    $respuesta->assertOk();
    expect(substr($respuesta->getContent(), 0, 5))->toBe('%PDF-');
});

it('el menú del admin tiene la opción Reportes', function () {
    $this->actingAs(crearUsuario('administrador', 'Admin Prueba'))
        ->get(route('admin.cotizaciones.index'))
        ->assertOk()->assertSee(route('admin.reportes.index'), false);
});
