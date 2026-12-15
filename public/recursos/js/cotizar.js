/**
 * cotizar.js — Pagina "Solicita tu cotizacion"
 * ------------------------------------------------------------------
 * Cada RENGLON es: un servicio + un material (si el servicio tiene) + las medidas que se quieren.
 *   - El servicio se cobra por metro cuadrado (m²).
 *   - El material se cobra por m² o por metro lineal (ml), segun la unidad que le puso el administrador:
 *       material por m²  -> usa los mismos m² del servicio
 *       material por ml  -> el cliente escribe cuantos ml necesita (campo extra)
 *   subtotal = m² x valor del servicio + cantidad de material x valor del material
 * El material se elige con un BUSCADOR: se escribe parte del nombre y la lista se filtra
 * (sin importar mayusculas ni tildes).
 * El boton "Agregar otro servicio" suma mas renglones a la misma cotizacion.
 *
 * IMPORTANTE: el calculo de aqui es solo una ayuda visual. Al enviar, el servidor vuelve a
 * leer los precios de la base de datos y calcula el total real.
 */
(() => {
  'use strict';
  const nodo = document.getElementById('datos-cotizacion');
  if (!nodo) return;

  const { servicios, preseleccion, previas, maxMetros } = JSON.parse(nodo.textContent);
  const MAX = Number(maxMetros) || 1000000; // limite de m² (o ml) por renglon; lo manda el servidor
  const MIN = 0.1;
  const UNIDAD = { m2: 'm²', ml: 'ml' };
  const pesos = new Intl.NumberFormat('es-CO', { style: 'currency', currency: 'COP', maximumFractionDigits: 0 });
  const porId = new Map(servicios.map((s) => [Number(s.id_servicio), s]));

  const contenedor = document.getElementById('cot-lineas');
  const botonAgregar = document.getElementById('cot-agregar');
  const totalEl = document.getElementById('cot-total');
  const cuentaEl = document.getElementById('cot-cuenta');
  const boton = document.getElementById('cot-enviar');
  const formulario = document.getElementById('form-cotizacion');
  const MAX_LINEAS = 20;
  let contador = 0; // indice unico para name="lineas[N][...]"

  /** Crea un elemento con clases y texto (textContent: seguro contra inyeccion de HTML). */
  function el(etiqueta, clases = '', texto = '') {
    const elemento = document.createElement(etiqueta);
    if (clases) elemento.className = clases;
    if (texto) elemento.textContent = texto;
    return elemento;
  }

  /** Envuelve un control con su etiqueta. */
  function campo(texto, control, clases = '') {
    const caja = el('div', ('campo ' + clases).trim());
    const etiqueta = el('label', '', texto);
    etiqueta.htmlFor = control.id;
    caja.append(etiqueta, control);
    return caja;
  }

  /** Texto en minusculas y sin tildes, para buscar "ceramica" y encontrar "Cerámica". */
  const normalizar = (texto) => String(texto).normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();

  const lineas = () => [...contenedor.children];

  /**
   * Buscador de material (combobox): un campo de texto + una lista filtrable.
   * El texto NO se envia; lo que viaja al servidor es el <input type="hidden"> con el id del material.
   * `alCambiar` se llama cada vez que cambia el material elegido.
   */
  function crearBuscador(n, alCambiar) {
    const entrada = el('input');
    entrada.id = `lin-mat-${n}`;
    entrada.type = 'text';
    entrada.autocomplete = 'off';
    entrada.placeholder = 'Busca o elige un material';
    entrada.setAttribute('role', 'combobox');
    entrada.setAttribute('aria-autocomplete', 'list');
    entrada.setAttribute('aria-expanded', 'false');
    entrada.setAttribute('aria-controls', `lin-mat-lista-${n}`);

    const lista = el('ul', 'buscador-lista');
    lista.id = `lin-mat-lista-${n}`;
    lista.setAttribute('role', 'listbox');
    lista.hidden = true;

    const oculto = el('input');
    oculto.type = 'hidden';
    oculto.name = `lineas[${n}][id_material]`;

    // Estructura: campo > [etiqueta, caja > (texto, lista, id oculto)]
    const etiqueta = el('label', '', 'Material');
    etiqueta.htmlFor = entrada.id;
    const caja = el('div', 'buscador');
    caja.append(entrada, lista, oculto);
    const contenedorCampo = el('div', 'campo campo-material');
    contenedorCampo.append(etiqueta, caja);

    let materiales = [];     // materiales del servicio elegido
    let elegido = null;      // material seleccionado (o null)
    let consulta = '';       // texto con el que se filtra la lista
    let visibles = [];       // materiales que se ven en la lista
    let resaltado = -1;      // posicion resaltada con el teclado
    let abierta = false;

    const validar = () => {
      // Un campo de texto "required" no sabe que falta elegir de la lista: se lo decimos.
      entrada.setCustomValidity(materiales.length && !elegido ? 'Elige un material de la lista.' : '');
    };

    function cerrar() {
      abierta = false;
      lista.hidden = true;
      entrada.setAttribute('aria-expanded', 'false');
      entrada.removeAttribute('aria-activedescendant');
    }

    function pintar() {
      const q = normalizar(consulta);
      visibles = q ? materiales.filter((m) => normalizar(m.nombre).includes(q)) : materiales.slice();
      if (resaltado >= visibles.length) resaltado = visibles.length - 1;
      lista.replaceChildren();

      if (!visibles.length) {
        const vacio = el('li', 'buscador-vacio', `No hay materiales que coincidan con "${consulta.trim()}".`);
        vacio.setAttribute('role', 'presentation');
        lista.append(vacio);
        return;
      }

      visibles.forEach((m, i) => {
        const opcion = el('li', 'buscador-op');
        opcion.id = `lin-mat-${n}-op-${i}`;
        opcion.setAttribute('role', 'option');
        const esElegido = Boolean(elegido) && Number(elegido.id_servicio_material) === Number(m.id_servicio_material);
        opcion.setAttribute('aria-selected', esElegido ? 'true' : 'false');
        opcion.classList.toggle('resaltada', i === resaltado);
        opcion.append(
          el('span', 'buscador-nombre', m.nombre),
          el('span', 'buscador-precio', `${pesos.format(m.precio)} por ${UNIDAD[m.unidad] || 'm²'}`),
        );
        // mousedown (y no click) para que el campo no pierda el foco antes de elegir
        opcion.addEventListener('mousedown', (e) => { e.preventDefault(); elegir(m); });
        lista.append(opcion);
      });

      if (resaltado >= 0) {
        const activa = lista.children[resaltado];
        entrada.setAttribute('aria-activedescendant', activa.id);
        activa.scrollIntoView({ block: 'nearest' });
      } else {
        entrada.removeAttribute('aria-activedescendant');
      }
    }

    function abrir() {
      if (!materiales.length) return;
      abierta = true;
      lista.hidden = false;
      entrada.setAttribute('aria-expanded', 'true');
      pintar();
    }

    function elegir(material) {
      elegido = material;
      oculto.value = material ? String(material.id_servicio_material) : '';
      entrada.value = material ? material.nombre : '';
      consulta = '';
      resaltado = -1;
      validar();
      cerrar();
      alCambiar();
    }

    entrada.addEventListener('focus', () => {
      consulta = '';                              // al entrar se ve toda la lista
      resaltado = elegido ? materiales.indexOf(elegido) : -1;
      entrada.select();
      abrir();
    });
    entrada.addEventListener('click', () => { if (!abierta) abrir(); });

    entrada.addEventListener('input', () => {
      consulta = entrada.value;
      if (elegido) {                              // si escribe de nuevo, ya no hay material elegido
        elegido = null;
        oculto.value = '';
        validar();
        alCambiar();
      }
      resaltado = 0;                              // el primer resultado queda listo para Enter
      abrir();
    });

    entrada.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
        e.preventDefault();
        if (!abierta) { abrir(); return; }
        const paso = e.key === 'ArrowDown' ? 1 : -1;
        if (!visibles.length) return;
        // desde "nada resaltado": flecha abajo va al primero, flecha arriba al ultimo
        resaltado = resaltado < 0 ? (paso === 1 ? 0 : visibles.length - 1) : (resaltado + paso + visibles.length) % visibles.length;
        pintar();
      } else if (e.key === 'Enter') {
        if (abierta) {
          e.preventDefault();                     // Enter dentro de la lista no debe enviar el formulario
          if (visibles[resaltado]) elegir(visibles[resaltado]);
        }
      } else if (e.key === 'Escape') {
        if (abierta) { e.preventDefault(); entrada.value = elegido ? elegido.nombre : ''; cerrar(); }
      }
    });

    entrada.addEventListener('blur', () => {
      // Si escribio el nombre exacto sin elegirlo de la lista, se acepta igual
      if (!elegido) {
        const exacto = materiales.find((m) => normalizar(m.nombre) === normalizar(entrada.value));
        if (exacto) { elegir(exacto); return; }
      }
      entrada.value = elegido ? elegido.nombre : '';
      consulta = '';
      cerrar();
    });

    return {
      campo: contenedorCampo,
      entrada,
      /** Carga los materiales del servicio (o oculta el campo si no tiene) y deja elegido `idPrevio`. */
      cargar(listaMateriales, idPrevio) {
        materiales = listaMateriales || [];
        elegido = materiales.find((m) => Number(m.id_servicio_material) === Number(idPrevio)) || null;
        oculto.value = elegido ? String(elegido.id_servicio_material) : '';
        entrada.value = elegido ? elegido.nombre : '';
        consulta = '';
        const hay = materiales.length > 0;
        contenedorCampo.style.display = hay ? '' : 'none';
        entrada.disabled = !hay;                  // un campo deshabilitado no se valida ni se envia
        oculto.disabled = !hay;
        entrada.required = hay;
        cerrar();
        validar();
      },
      elegido: () => elegido,
    };
  }

  /** Crea un renglon nuevo. `valores` permite precargar servicio, material y medidas. */
  function crearLinea(valores = {}) {
    const n = contador++;
    const linea = el('div', 'linea');
    linea.style.setProperty('--n', String(lineas().length % 6));

    // --- Cabecera: titulo + quitar ---
    const titulo = el('span', 'linea-num');
    const quitar = el('button', 'linea-quitar', 'Quitar');
    quitar.type = 'button';
    const cabecera = el('div', 'linea-cab');
    cabecera.append(titulo, quitar);

    // --- Controles ---
    const selServicio = el('select');
    selServicio.id = `lin-serv-${n}`;
    selServicio.name = `lineas[${n}][id_servicio]`;
    selServicio.required = true;
    servicios.forEach((s) => {
      const opcion = el('option', '', s.precio_m2 > 0 ? `${s.nombre} — ${pesos.format(s.precio_m2)} por m²` : s.nombre);
      opcion.value = String(s.id_servicio);
      selServicio.append(opcion);
    });

    const buscador = crearBuscador(n, () => { actualizarCampoMl(); recalcular(); });

    const metros = el('input');
    metros.id = `lin-m2-${n}`;
    metros.name = `lineas[${n}][metros]`;
    metros.type = 'number';
    metros.min = String(MIN);
    metros.max = String(MAX);
    metros.step = '0.01';
    metros.required = true;
    metros.placeholder = 'Ej. 45';
    metros.inputMode = 'decimal';

    // Solo aparece cuando el material elegido se cobra por metro lineal
    const metrosLineales = el('input');
    metrosLineales.id = `lin-ml-${n}`;
    metrosLineales.name = `lineas[${n}][metros_lineales]`;
    metrosLineales.type = 'number';
    metrosLineales.min = String(MIN);
    metrosLineales.max = String(MAX);
    metrosLineales.step = '0.01';
    metrosLineales.placeholder = 'Ej. 20';
    metrosLineales.inputMode = 'decimal';
    const campoMl = campo('Metros lineales (ml) de material', metrosLineales, 'campo-ml');

    const campos = el('div', 'linea-campos');
    campos.append(campo('Servicio', selServicio), buscador.campo, campo('Metros cuadrados (m²)', metros), campoMl);

    // --- Pie: desglose + subtotal ---
    const desglose = el('span', 'linea-desglose');
    const subtotal = el('strong', 'linea-subtotal');
    const pie = el('div', 'linea-pie');
    pie.append(desglose, subtotal);

    linea.append(cabecera, campos, pie);

    /** Muestra el campo de metros lineales solo si el material elegido va por ml. */
    function actualizarCampoMl() {
      const material = buscador.elegido();
      const usaMl = Boolean(material) && material.unidad === 'ml';
      campoMl.style.display = usaMl ? '' : 'none';
      metrosLineales.disabled = !usaMl;           // deshabilitado: no se envia ni se valida
      metrosLineales.required = usaMl;
      if (!usaMl) metrosLineales.value = '';
    }

    /** Calcula el renglon: devuelve si esta completo y cuanto vale. */
    linea.calcular = () => {
      const servicio = porId.get(Number(selServicio.value));
      const tieneMateriales = (servicio?.materiales || []).length > 0;
      const material = buscador.elegido();
      const precioServicio = Number(servicio?.precio_m2 || 0);
      const precioMaterial = Number(material?.precio || 0);
      const m2 = parseFloat(metros.value) || 0;
      const ml = parseFloat(metrosLineales.value) || 0;
      const enRango = (x) => x >= MIN && x <= MAX;

      // m² del servicio + material: por m² usa los mismos m²; por ml usa los ml escritos
      const cantidadMaterial = !material ? 0 : (material.unidad === 'ml' ? ml : m2);
      const valor = m2 * precioServicio + cantidadMaterial * precioMaterial;
      const completo = enRango(m2)
        && (!tieneMateriales || Boolean(material))
        && (!material || material.unidad !== 'ml' || enRango(ml));

      desglose.textContent = material
        ? `Servicio ${pesos.format(precioServicio)} por m² + material ${pesos.format(precioMaterial)} por ${UNIDAD[material.unidad] || 'm²'}`
        : `${pesos.format(precioServicio)} por m²`;
      subtotal.textContent = completo ? pesos.format(valor) : '—';
      linea.classList.toggle('activo', completo);
      return { completo, valor };
    };

    selServicio.addEventListener('change', () => {
      buscador.cargar(porId.get(Number(selServicio.value))?.materiales, null);
      actualizarCampoMl();
      recalcular();
    });
    metros.addEventListener('input', recalcular);
    metrosLineales.addEventListener('input', recalcular);
    quitar.addEventListener('click', () => { linea.remove(); renumerar(); recalcular(); });

    // Valores iniciales
    if (valores.id_servicio && porId.has(Number(valores.id_servicio))) selServicio.value = String(valores.id_servicio);
    buscador.cargar(porId.get(Number(selServicio.value))?.materiales, valores.id_material);
    actualizarCampoMl();
    if (valores.metros) metros.value = valores.metros;
    if (valores.metros_lineales && !metrosLineales.disabled) metrosLineales.value = valores.metros_lineales;

    contenedor.append(linea);
    renumerar();
    return linea;
  }

  /** Numera los renglones y oculta "Quitar" cuando solo queda uno. */
  function renumerar() {
    const todas = lineas();
    todas.forEach((linea, i) => {
      linea.querySelector('.linea-num').textContent = `Servicio ${i + 1}`;
      linea.querySelector('.linea-quitar').style.visibility = todas.length > 1 ? 'visible' : 'hidden';
    });
  }

  /** Suma los renglones completos y actualiza el resumen. */
  function recalcular() {
    let total = 0;
    let completos = 0;
    lineas().forEach((linea) => {
      const r = linea.calcular();
      if (r.completo) { total += r.valor; completos += 1; }
    });
    totalEl.textContent = pesos.format(total);
    cuentaEl.textContent = completos === 1 ? '1 servicio listo' : `${completos} servicios listos`;
    boton.disabled = completos === 0;
    botonAgregar.disabled = lineas().length >= MAX_LINEAS;
    totalEl.classList.remove('pop');
    void totalEl.offsetWidth; // reinicia la animacion
    totalEl.classList.add('pop');
  }

  botonAgregar.addEventListener('click', () => {
    const nueva = crearLinea();
    recalcular();
    nueva.querySelector('select').focus();
  });

  // Evita enviar dos veces si se hace doble clic
  formulario.addEventListener('submit', () => { boton.disabled = true; boton.textContent = 'Enviando…'; });
  window.addEventListener('pageshow', () => { boton.textContent = 'Solicitar cotización'; recalcular(); });

  // Renglones iniciales: los que se habian escrito (si hubo errores) o uno con el servicio elegido en el carrusel
  const anteriores = Object.values(previas || {});
  if (anteriores.length) {
    anteriores.forEach((v) => crearLinea({
      id_servicio: v.id_servicio, id_material: v.id_material, metros: v.metros, metros_lineales: v.metros_lineales,
    }));
  } else {
    crearLinea({ id_servicio: preseleccion || servicios[0]?.id_servicio });
  }
  recalcular();
})();
