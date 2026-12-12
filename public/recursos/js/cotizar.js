/**
 * cotizar.js — Pagina "Solicita tu cotizacion" (valor por metro cuadrado)
 * ------------------------------------------------------------------
 * Cada RENGLON es: un servicio + un material (si el servicio tiene) + los m² que se quieren.
 *   valor por m²  = valor del servicio por m² + valor del material por m²
 *   subtotal      = m² x valor por m²
 * El boton "Agregar otro servicio" suma mas renglones a la misma cotizacion.
 *
 * IMPORTANTE: el calculo de aqui es solo una ayuda visual. Al enviar, el servidor vuelve a
 * leer los precios de la base de datos y calcula el total real.
 */
(() => {
  'use strict';
  const nodo = document.getElementById('datos-cotizacion');
  if (!nodo) return;

  const { servicios, preseleccion, previas } = JSON.parse(nodo.textContent);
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
  function campo(texto, control) {
    const caja = el('div', 'campo');
    const etiqueta = el('label', '', texto);
    etiqueta.htmlFor = control.id;
    caja.append(etiqueta, control);
    return caja;
  }

  const lineas = () => [...contenedor.children];

  /** Crea un renglon nuevo. `valores` permite precargar servicio, material y metros. */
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

    const selMaterial = el('select');
    selMaterial.id = `lin-mat-${n}`;
    selMaterial.name = `lineas[${n}][id_material]`;

    const metros = el('input');
    metros.id = `lin-m2-${n}`;
    metros.name = `lineas[${n}][metros]`;
    metros.type = 'number';
    metros.min = '0.1';
    metros.max = '10000';
    metros.step = '0.01';
    metros.required = true;
    metros.placeholder = 'Ej. 45';
    metros.inputMode = 'decimal';

    const campoMaterial = campo('Material', selMaterial);
    const campos = el('div', 'linea-campos');
    campos.append(campo('Servicio', selServicio), campoMaterial, campo('Metros cuadrados (m²)', metros));

    // --- Pie: desglose + subtotal ---
    const desglose = el('span', 'linea-desglose');
    const subtotal = el('strong', 'linea-subtotal');
    const pie = el('div', 'linea-pie');
    pie.append(desglose, subtotal);

    linea.append(cabecera, campos, pie);

    /** Llena la lista de materiales del servicio elegido (o la oculta si no tiene). */
    function llenarMateriales(idMaterial) {
      const materiales = porId.get(Number(selServicio.value))?.materiales || [];
      selMaterial.replaceChildren();
      if (!materiales.length) {
        selMaterial.disabled = true;      // un campo deshabilitado no se envia
        selMaterial.required = false;
        campoMaterial.style.display = 'none';
        return;
      }
      const vacio = el('option', '', 'Elige un material');
      vacio.value = '';
      selMaterial.append(vacio);
      materiales.forEach((m) => {
        const opcion = el('option', '', `${m.nombre} — ${pesos.format(m.precio_m2)} por m²`);
        opcion.value = String(m.id_servicio_material);
        selMaterial.append(opcion);
      });
      selMaterial.disabled = false;
      selMaterial.required = true;
      campoMaterial.style.display = '';
      if (idMaterial) selMaterial.value = String(idMaterial);
    }

    /** Calcula el renglon: devuelve si esta completo y cuanto vale. */
    linea.calcular = () => {
      const servicio = porId.get(Number(selServicio.value));
      const materiales = servicio?.materiales || [];
      const material = materiales.find((m) => Number(m.id_servicio_material) === Number(selMaterial.value));
      const precioServicio = Number(servicio?.precio_m2 || 0);
      const precioMaterial = Number(material?.precio_m2 || 0);
      const porM2 = precioServicio + precioMaterial;
      const m2 = parseFloat(metros.value) || 0;
      const valor = m2 * porM2;
      const completo = m2 >= 0.1 && (!materiales.length || Boolean(material));

      desglose.textContent = material
        ? `${pesos.format(precioServicio)} servicio + ${pesos.format(precioMaterial)} material = ${pesos.format(porM2)} por m²`
        : `${pesos.format(precioServicio)} por m²`;
      subtotal.textContent = completo ? pesos.format(valor) : '—';
      linea.classList.toggle('activo', completo);
      return { completo, valor };
    };

    selServicio.addEventListener('change', () => { llenarMateriales(); recalcular(); });
    selMaterial.addEventListener('change', recalcular);
    metros.addEventListener('input', recalcular);
    quitar.addEventListener('click', () => { linea.remove(); renumerar(); recalcular(); });

    // Valores iniciales
    if (valores.id_servicio && porId.has(Number(valores.id_servicio))) selServicio.value = String(valores.id_servicio);
    llenarMateriales(valores.id_material);
    if (valores.metros) metros.value = valores.metros;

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
    anteriores.forEach((v) => crearLinea({ id_servicio: v.id_servicio, id_material: v.id_material, metros: v.metros }));
  } else {
    crearLinea({ id_servicio: preseleccion || servicios[0]?.id_servicio });
  }
  recalcular();
})();
