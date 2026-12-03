/**
 * principal.js — Arranque de la página principal (index.html)
 * ------------------------------------------------------------------
 * Une las piezas: toma el contenido de datos.js y lo dibuja usando
 * escena.js, carrusel.js y animaciones.js (se cargan antes, en ese orden).
 */
(() => {
  'use strict';
  const { empresa, servicios, proyectos, contacto } = DATOS;

  // 1) Nombre de la empresa en el título, la barra y el pie
  document.title = `${empresa.nombre} | Construimos con solidez`;
  document.querySelectorAll('[data-empresa]').forEach((el) => { el.textContent = empresa.nombre; });

  // 2) Todos los botones "cotizar" apuntan al mismo link de WhatsApp
  document.querySelectorAll('[data-whatsapp]').forEach((a) => { a.href = empresa.whatsapp; });

  // 3) Obra animada de la portada
  dibujarEscena(document.getElementById('escena'));

  // 4) Cinta amarilla: los servicios, repetidos para que el bucle no tenga saltos
  document.getElementById('pista').append(...[...servicios, ...servicios].map((s) => crear('span', '', s.titulo)));

  // 5) Carruseles: se adaptan los datos al formato que espera crearCarrusel()
  const elementosPorCarrusel = {
    servicios: servicios.map((s) => ({ titulo: s.titulo, subtitulo: 'Clic para ver más', descripcion: s.descripcion, etiquetas: [] })),
    proyectos: proyectos.map((p) => ({ titulo: p.titulo, subtitulo: `${p.ciudad} · ${p.anio}`, descripcion: p.descripcion, etiquetas: [p.ciudad, p.anio, p.tipo] })),
  };
  document.querySelectorAll('[data-carrusel]').forEach((seccion) => {
    crearCarrusel(seccion, elementosPorCarrusel[seccion.dataset.carrusel], empresa.whatsapp);
  });

  // 6) Datos de contacto del pie (una línea por elemento)
  document.querySelectorAll('[data-contacto]').forEach((parrafo) => {
    contacto[parrafo.dataset.contacto].forEach((linea, i) => {
      if (i) parrafo.append(document.createElement('br'));
      parrafo.append(linea);
    });
  });

  // 7) Animaciones
  iniciarAnimaciones();
})();
