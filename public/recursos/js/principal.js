/**
 * principal.js — Arranque de la página principal (inicio.blade.php)
 * ------------------------------------------------------------------
 * Une las piezas: toma el contenido de datos.js (proyectos, contacto) y los
 * SERVICIOS que llegan desde la base de datos, y los dibuja usando escena.js,
 * carrusel.js y animaciones.js (se cargan antes, en ese orden).
 */
(() => {
  'use strict';
  const { empresa, proyectos, contacto } = DATOS;

  /**
   * Los servicios los crea el administrador. Laravel los deja en la página dentro de
   * <script id="datos-servicios" type="application/json"> y aquí se leen.
   * Si no hay ninguno (o el JSON falla), la lista queda vacía y no se dibuja ninguna tarjeta.
   */
  function leerServicios() {
    const nodo = document.getElementById('datos-servicios');
    if (!nodo) return [];
    try {
      const lista = JSON.parse(nodo.textContent);
      return Array.isArray(lista) ? lista : [];
    } catch (error) {
      return [];
    }
  }

  const formatoPesos = new Intl.NumberFormat('es-CO', { style: 'currency', currency: 'COP', maximumFractionDigits: 0 });
  const servicios = leerServicios();
  // Página de cotizar (Laravel deja la URL en la sección de servicios)
  const urlCotizar = document.querySelector('[data-carrusel=servicios]')?.dataset.urlCotizar || '';

  // 1) Nombre de la empresa en el título, la barra y el pie
  document.title = `${empresa.nombre} | Construimos con solidez`;
  document.querySelectorAll('[data-empresa]').forEach((el) => { el.textContent = empresa.nombre; });

  // 2) Obra animada de la portada
  dibujarEscena(document.getElementById('escena'));

  // 3) Cinta amarilla: los servicios, repetidos para que el bucle no tenga saltos.
  //    Sin servicios, la cinta no se muestra.
  const cinta = document.querySelector('.cinta');
  if (servicios.length) {
    document.getElementById('pista').append(...[...servicios, ...servicios].map((s) => crear('span', '', s.nombre)));
  } else if (cinta) {
    cinta.style.display = 'none';
  }

  // 4) Carruseles: se adaptan los datos al formato que espera crearCarrusel()
  const elementosPorCarrusel = {
    servicios: servicios.map((s) => {
      // En la tarjeta solo se muestra el valor del servicio por metro cuadrado
      const porM2 = s.precio_m2 > 0 ? `${formatoPesos.format(s.precio_m2)} por m²` : '';
      return {
        id: s.id_servicio,
        titulo: s.nombre,
        subtitulo: porM2 || 'Clic para ver más',
        descripcion: s.descripcion || '',
        etiquetas: porM2 ? [porM2] : [],
        imagen: s.imagen,
        inicial: s.nombre.charAt(0).toUpperCase(),
        enlace: urlCotizar ? `${urlCotizar}?servicio=${s.id_servicio}` : '',
        textoBoton: 'Cotizar este servicio',
      };
    }),
    proyectos: proyectos.map((p) => ({ titulo: p.titulo, subtitulo: `${p.ciudad} · ${p.anio}`, descripcion: p.descripcion, etiquetas: [p.ciudad, p.anio, p.tipo], enlace: urlCotizar, textoBoton: 'Cotizar un proyecto así' })),
  };
  const textoVacio = {
    servicios: 'Pronto publicaremos nuestros servicios.',
    proyectos: 'Pronto compartiremos nuestros proyectos.',
  };
  document.querySelectorAll('[data-carrusel]').forEach((seccion) => {
    const tipo = seccion.dataset.carrusel;
    const elementos = elementosPorCarrusel[tipo] || [];
    if (!elementos.length) {
      // Carrusel vacío: ninguna tarjeta ni flechas, solo un aviso discreto
      seccion.querySelector('.zona').replaceChildren(crear('p', 'sin-elementos', textoVacio[tipo] || ''));
      return;
    }
    crearCarrusel(seccion, elementos);
  });

  // 5) Datos de contacto del pie (una línea por elemento)
  document.querySelectorAll('[data-contacto]').forEach((parrafo) => {
    contacto[parrafo.dataset.contacto].forEach((linea, i) => {
      if (i) parrafo.append(document.createElement('br'));
      parrafo.append(linea);
    });
  });

  // 6) Animaciones
  iniciarAnimaciones();
})();
