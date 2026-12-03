/**
 * carrusel.js — Carrusel 3D reutilizable (servicios y proyectos)
 * ------------------------------------------------------------------
 * Construye TODO el carrusel con JavaScript a partir de una lista de
 * elementos: fichas, flechas y el cuadro ampliado que aparece al hacer
 * clic en la ficha central. Se usa así:
 *
 *   crearCarrusel(seccion, elementos, enlaceWhatsapp);
 *
 * Cómo se ve cada ficha (posición, giro y tamaño) lo decide el CSS según
 * el atributo data-posicion (0 = centro, ±1, ±2 = laterales) y la clase
 * "flujo" (coverflow) o "anillo" (cilindro) de la sección.
 */

/** Iconos SVG (constantes propias: no contienen datos de usuarios). */
const ICONOS = {
  anterior: '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg>',
  siguiente: '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>',
  cerrar: '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>',
};

/** Crea un elemento con clases y texto. Usa textContent: seguro contra inyección de HTML. */
function crear(etiqueta, clases = '', texto = '') {
  const elemento = document.createElement(etiqueta);
  if (clases) elemento.className = clases;
  if (texto) elemento.textContent = texto;
  return elemento;
}

/** Crea un botón redondo con icono y texto accesible. */
function crearBoton(clases, etiquetaAria, icono) {
  const boton = crear('button', clases);
  boton.type = 'button';
  boton.setAttribute('aria-label', etiquetaAria);
  boton.insertAdjacentHTML('beforeend', icono);
  return boton;
}

/** Posición de la ficha `i` respecto a la central: ..., -2, -1, 0, 1, 2, ... (circular). */
function posicionRelativa(i, actual, total) {
  const p = (((i - actual) % total) + total) % total;
  return p > total / 2 ? p - total : p;
}

/**
 * @param {HTMLElement} seccion   Sección con una zona ".zona" donde se dibuja el carrusel.
 * @param {Array<{titulo:string, subtitulo:string, descripcion:string, etiquetas:string[]}>} elementos
 * @param {string} whatsapp       Link del botón "Cotizar" del cuadro ampliado.
 */
function crearCarrusel(seccion, elementos, whatsapp) {
  const zona = seccion.querySelector('.zona');
  const total = elementos.length;
  let actual = Math.floor(total / 2); // ficha central
  let abierta = false;                // ¿está el cuadro ampliado a la vista?

  // ---------- 1. Fichas ----------
  const fichas = elementos.map((elemento) => {
    const ficha = crear('button', 'ficha');
    ficha.type = 'button';
    const leyenda = crear('span', 'leyenda');
    leyenda.append(crear('span', 'titulo-ficha', elemento.titulo), crear('small', '', elemento.subtitulo));
    ficha.append(crear('span', 'marcador', '[FOTO]'), leyenda);
    return ficha;
  });
  const contenedorFichas = crear('div', 'fichas');
  contenedorFichas.append(...fichas);
  const vitrina = crear('div', 'vitrina');
  vitrina.append(contenedorFichas);

  // ---------- 2. Flechas (quedan al margen, también con el cuadro ampliado) ----------
  const anterior = crearBoton('flecha anterior', 'Anterior', ICONOS.anterior);
  const siguiente = crearBoton('flecha siguiente', 'Siguiente', ICONOS.siguiente);

  // ---------- 3. Cuadro ampliado ----------
  const contador = crear('p', 'contador');
  const titulo = crear('h3', 'titulo-detalle');
  const etiquetas = crear('div', 'etiquetas');
  const descripcion = crear('p', 'descripcion-detalle');
  const cotizar = crear('a', 'boton', 'Cotizar');
  cotizar.href = whatsapp;
  cotizar.target = '_blank';
  cotizar.rel = 'noopener';
  const informacion = crear('div', 'informacion');
  informacion.append(crear('div', 'franja'), contador, titulo, etiquetas, descripcion, cotizar);
  const cerrar = crearBoton('cerrar', 'Volver al carrusel', ICONOS.cerrar);
  const ampliada = crear('div', 'ampliada');
  ampliada.hidden = true;
  ampliada.append(crear('span', 'marcador', '[FOTO]'), informacion, cerrar);

  zona.replaceChildren(anterior, siguiente, vitrina, ampliada);

  // ---------- Comportamiento ----------

  /** Coloca cada ficha según su distancia a la central (el CSS hace el resto). */
  function pintar() {
    fichas.forEach((ficha, i) => {
      const posicion = posicionRelativa(i, actual, total);
      ficha.dataset.posicion = posicion;
      ficha.style.setProperty('--posicion', posicion);
      ficha.style.setProperty('--distancia', Math.abs(posicion));
      ficha.classList.toggle('oculta', Math.abs(posicion) > 2);
    });
  }

  /** Rellena el cuadro ampliado con los datos de la ficha central. */
  function llenarAmpliada() {
    const elemento = elementos[actual];
    contador.textContent = `${String(actual + 1).padStart(2, '0')} / ${String(total).padStart(2, '0')}`;
    titulo.textContent = elemento.titulo;
    descripcion.textContent = elemento.descripcion;
    etiquetas.replaceChildren(...elemento.etiquetas.map((texto) => crear('span', '', texto)));
  }

  /** Mueve el carrusel `paso` fichas (-1 = anterior, 1 = siguiente). */
  function ir(paso) {
    actual = (actual + paso + total) % total;
    pintar();
    if (abierta) llenarAmpliada();
  }

  /** Abre o cierra el cuadro ampliado; al cerrar vuelve a la misma ficha. */
  function abrir(estado) {
    abierta = estado;
    seccion.classList.toggle('abierta', estado);
    ampliada.hidden = !estado;
    if (estado) { llenarAmpliada(); cerrar.focus(); } else { fichas[actual].focus(); }
  }

  fichas.forEach((ficha, i) => ficha.addEventListener('click', () => {
    if (i === actual) abrir(true);          // clic en la central: ampliar
    else { actual = i; pintar(); }          // clic en una lateral: centrarla
  }));
  anterior.addEventListener('click', () => ir(-1));
  siguiente.addEventListener('click', () => ir(1));
  cerrar.addEventListener('click', () => abrir(false));
  seccion.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowLeft') ir(-1);
    else if (e.key === 'ArrowRight') ir(1);
    else if (e.key === 'Escape' && abierta) abrir(false);
  });

  pintar();
}
