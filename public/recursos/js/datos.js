/**
 * datos.js — TODO EL CONTENIDO EDITABLE DEL SITIO
 * ------------------------------------------------------------------
 * Cambia aquí los textos, proyectos y datos de contacto (los servicios vienen de la base de datos).
 * No hace falta tocar el HTML ni el resto del JavaScript: las tarjetas
 * de los carruseles, la cinta y el pie de página se generan desde aquí.
 */
const DATOS = {
  empresa: {
    nombre: 'Soluciones N',
    // Link de WhatsApp de TODOS los botones "cotizar".
    // Formato: https://wa.me/ + código de país + número (sin "+" ni espacios).
    whatsapp: '',
  },

  // Carrusel "Nuestros servicios" y cinta amarilla:
  // ya NO se escriben aquí. Los crea el administrador desde el panel (/admin/servicios),
  // se guardan en la base de datos y Laravel los entrega a la página (ver principal.js).

  // Carrusel "Proyectos realizados"
  proyectos: [1, 2, 3, 4, 5].map((n) => ({
    titulo: `[Proyecto ${n}]`,
    ciudad: '[Ciudad]',
    anio: '[Año]',
    tipo: '[Tipo de obra]',
    descripcion: '[Describe qué se construyó y el resultado.]',
  })),

  // Pie de página: cada lista se muestra una línea por elemento
  contacto: {
    direccion: ['[Dirección de la oficina]', '[Ciudad, País]'],
    correos: ['[correo@constructora.com]', '[ventas@constructora.com]'],
    telefonos: ['[+57 000 000 0000]', '[+57 000 000 0000]'],
  },
};
