@php
    $editando = $servicio->exists;
    // Unidades en que se puede cobrar un material
    $unidades = ['m2' => 'Metro cuadrado (m²)', 'ml' => 'Metro lineal (ml)'];
    // Filas de materiales: lo que se escribio (si hubo errores) o lo guardado en la base de datos
    $filasMateriales = old('materiales', $editando
        ? $servicio->materiales->sortBy('nombre')->map(fn ($m) => [
            'id' => $m->id_servicio_material,
            'nombre' => $m->nombre,
            'unidad' => $m->unidad,
            'precio' => (float) $m->precio,
        ])->values()->all()
        : []);
@endphp

<form class="formulario" method="POST"
      action="{{ $editando ? route('admin.servicios.update', $servicio) : route('admin.servicios.store') }}"
      enctype="multipart/form-data">
  @csrf
  @if ($editando)
    @method('PUT')
  @endif

  <div class="campo">
    <label for="nombre">Nombre del servicio</label>
    <input id="nombre" name="nombre" type="text" maxlength="100" value="{{ old('nombre', $servicio->nombre) }}" required>
    @error('nombre')<small class="error-campo">{{ $message }}</small>@enderror
  </div>

  <div class="campo">
    <label for="descripcion">Descripción</label>
    <textarea id="descripcion" name="descripcion" rows="5" maxlength="2000">{{ old('descripcion', $servicio->descripcion) }}</textarea>
    @error('descripcion')<small class="error-campo">{{ $message }}</small>@enderror
  </div>

  <div class="campo">
    <label for="imagen">Foto del servicio</label>
    @if ($editando && $servicio->imagen_url)
      <img class="foto-actual" src="{{ $servicio->imagen_url }}" alt="Foto actual del servicio">
    @endif
    <img id="vista-previa" class="foto-actual" alt="Vista previa de la foto nueva" hidden>
    <input id="imagen" name="imagen" type="file" accept="image/jpeg,image/png,image/webp" @unless ($editando) required @endunless>
    <small class="ayuda">JPG, PNG o WebP, máximo 2 MB.@if ($editando) Déjalo vacío para conservar la foto actual.@endif</small>
    @error('imagen')<small class="error-campo">{{ $message }}</small>@enderror
  </div>

  <div class="dos-col">
    <div class="campo">
      <label for="precio_m2">Valor del servicio por m² (COP)</label>
      <input id="precio_m2" name="precio_m2" type="number" min="0" step="any" value="{{ old('precio_m2', $servicio->precio_m2) }}" required>
      @error('precio_m2')<small class="error-campo">{{ $message }}</small>@enderror
    </div>

    <div class="campo">
      <label for="estado">Estado</label>
      <select id="estado" name="estado" required>
        @foreach (['activo', 'inactivo'] as $opcion)
          <option value="{{ $opcion }}" @selected(old('estado', $servicio->estado) === $opcion)>{{ ucfirst($opcion) }}</option>
        @endforeach
      </select>
      @error('estado')<small class="error-campo">{{ $message }}</small>@enderror
    </div>
  </div>

  <fieldset class="materiales">
    <legend>Materiales de este servicio</legend>
    <p class="ayuda">Agrega los materiales que se pueden usar con este servicio. Para cada uno elige la <strong>unidad de medida</strong> (metro cuadrado o metro lineal) y el valor <strong>por esa unidad</strong>. El cliente elegirá uno al cotizar: si va por m² usa los mismos m² del servicio; si va por ml, escribirá cuántos metros lineales necesita. Si no agregas ninguno, el servicio se cotiza solo con su valor por m².</p>

    <div class="fila-material fila-material-cab" aria-hidden="true">
      <span>Material</span><span>Unidad de medida</span><span>Valor por unidad (COP)</span><span></span>
    </div>

    <div id="filas-materiales">
      @foreach ($filasMateriales as $i => $fila)
        <div class="fila-material">
          <input type="hidden" name="materiales[{{ $i }}][id]" value="{{ $fila['id'] ?? '' }}">
          <input type="text" name="materiales[{{ $i }}][nombre]" maxlength="100" value="{{ $fila['nombre'] ?? '' }}" placeholder="Material (ej. Cerámica)" aria-label="Nombre del material" required>
          <select name="materiales[{{ $i }}][unidad]" aria-label="Unidad de medida del material">
            @foreach ($unidades as $clave => $texto)
              <option value="{{ $clave }}" @selected(($fila['unidad'] ?? 'm2') === $clave)>{{ $texto }}</option>
            @endforeach
          </select>
          <input type="number" name="materiales[{{ $i }}][precio]" min="0" step="any" value="{{ $fila['precio'] ?? '' }}" placeholder="Valor por unidad" aria-label="Valor del material por unidad" required>
          <button type="button" class="btn btn-peligro quitar-material">Quitar</button>
        </div>
        @error('materiales.' . $i . '.nombre')<small class="error-campo">{{ $message }}</small>@enderror
        @error('materiales.' . $i . '.unidad')<small class="error-campo">{{ $message }}</small>@enderror
        @error('materiales.' . $i . '.precio')<small class="error-campo">{{ $message }}</small>@enderror
      @endforeach
    </div>
    @error('materiales')<small class="error-campo">{{ $message }}</small>@enderror

    <button type="button" id="agregar-material" class="btn btn-contorno-azul">+ Agregar material</button>
  </fieldset>

  <template id="plantilla-material">
    <div class="fila-material">
      <input type="hidden" name="materiales[__I__][id]" value="">
      <input type="text" name="materiales[__I__][nombre]" maxlength="100" placeholder="Material (ej. Cerámica)" aria-label="Nombre del material" required>
      <select name="materiales[__I__][unidad]" aria-label="Unidad de medida del material">
        @foreach ($unidades as $clave => $texto)
          <option value="{{ $clave }}">{{ $texto }}</option>
        @endforeach
      </select>
      <input type="number" name="materiales[__I__][precio]" min="0" step="any" placeholder="Valor por unidad" aria-label="Valor del material por unidad" required>
      <button type="button" class="btn btn-peligro quitar-material">Quitar</button>
    </div>
  </template>

  <div class="acciones-form">
    <button class="btn btn-primario" type="submit">{{ $editando ? 'Guardar cambios' : 'Crear servicio' }}</button>
    <a class="btn btn-contorno-azul" href="{{ route('admin.servicios.index') }}">Cancelar</a>
  </div>
</form>

<script>
  // Vista previa de la foto elegida antes de guardar
  document.getElementById('imagen').addEventListener('change', (e) => {
    const archivo = e.target.files[0];
    const vista = document.getElementById('vista-previa');
    if (!archivo) { vista.hidden = true; return; }
    vista.src = URL.createObjectURL(archivo);
    vista.hidden = false;
  });

  // Materiales: agregar y quitar filas
  const filas = document.getElementById('filas-materiales');
  const plantilla = document.getElementById('plantilla-material');
  let siguiente = 0; // indice unico para name="materiales[N][...]"
  filas.querySelectorAll('input[type=text]').forEach((campo) => {
    const m = campo.name.match(/materiales\[(\d+)\]/);
    if (m) siguiente = Math.max(siguiente, Number(m[1]) + 1);
  });
  document.getElementById('agregar-material').addEventListener('click', () => {
    filas.insertAdjacentHTML('beforeend', plantilla.innerHTML.replaceAll('__I__', String(siguiente++)));
    filas.lastElementChild.querySelector('input[type=text]').focus();
  });
  filas.addEventListener('click', (e) => {
    const boton = e.target.closest('.quitar-material');
    if (boton) boton.closest('.fila-material').remove();
  });
</script>
