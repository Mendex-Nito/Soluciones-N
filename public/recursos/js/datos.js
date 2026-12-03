/**
 * datos.js — TODO EL CONTENIDO EDITABLE DEL SITIO
 * ------------------------------------------------------------------
 * Cambia aquí los textos, servicios, proyectos y datos de contacto.
 * No hace falta tocar el HTML ni el resto del JavaScript: las tarjetas
 * de los carruseles, la cinta y el pie de página se generan desde aquí.
 */
const DATOS = {
  empresa: {
    nombre: '[Nombre constructora]',
    // Link de WhatsApp de TODOS los botones "cotizar".
    // Formato: https://wa.me/ + código de país + número (sin "+" ni espacios).
    whatsapp: 'https://wa.me/57XXXXXXXXXX?text=Hola%2C%20quiero%20cotizar%20un%20proyecto',
  },

  // Carrusel "Nuestros servicios" (también alimenta la cinta amarilla)
  servicios: [
    { titulo: 'Construcción residencial', descripcion: 'Casas y edificios de vivienda levantados con equipo propio, control de calidad y cumplimiento de plazos, desde los planos hasta la entrega.' },
    { titulo: 'Obra comercial e industrial', descripcion: 'Locales, bodegas y oficinas construidos para operar desde el primer día, con estructuras seguras y acabados resistentes.' },
    { titulo: 'Remodelaciones', descripcion: 'Renovamos y ampliamos espacios existentes con la menor interrupción posible y materiales de buena calidad.' },
    { titulo: 'Diseño arquitectónico', descripcion: 'Planos y diseños a la medida de tu terreno, tu presupuesto y tu estilo, listos para construir.' },
    { titulo: 'Interventoría y acabados', descripcion: 'Supervisamos la obra y cuidamos cada detalle final para que el resultado coincida con lo acordado.' },
  ],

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
