/**
 * escena.js — Dibuja la obra animada de la portada (SVG)
 * ------------------------------------------------------------------
 * Se genera con bucles en vez de escribir cada piso y ventana a mano.
 * Las animaciones (pisos que suben, ventanas que se encienden, grúa que
 * se balancea, nube) están en estilos.css y usan estas clases:
 *   .piso  .ventana  .brazo  .cable  .nube
 */
function dibujarEscena(contenedor) {
  const PISOS = 5;
  const ALTO_PISO = 56;
  const BASE = 354;              // coordenada Y del piso más bajo
  const VENTANAS_POR_PISO = 4;

  // --- Edificio: cada piso es un grupo con su rectángulo y sus ventanas
  let pisos = '';
  for (let p = 0; p < PISOS; p++) {
    const y = BASE - ALTO_PISO * p;
    let ventanas = '';
    for (let v = 0; v < VENTANAS_POR_PISO; v++) {
      // --indice escalona el encendido de las ventanas (ver estilos.css)
      ventanas += `<rect class="ventana" style="--indice:${p * VENTANAS_POR_PISO + v}" x="${169 + 46 * v}" y="${y + 16}" width="24" height="24" rx="2"/>`;
    }
    pisos += `<g class="piso" style="--indice:${p}"><rect x="150" y="${y}" width="200" height="56" fill="#0077B6" stroke="#fff" stroke-width="2"/>${ventanas}</g>`;
  }

  // --- Torre de la grúa: arriostramiento en zigzag
  let zigzag = 'M408 410';
  for (let i = 0; i < 11; i++) zigzag += ` L${i % 2 === 0 ? 426 : 408} ${410 - 30 * (i + 1)}`;

  contenedor.innerHTML = `
    <svg viewBox="0 0 520 440" role="presentation" focusable="false">
      <g class="nube" fill="#7D8597" opacity=".28"><ellipse cx="90" cy="86" rx="42" ry="12"/><ellipse cx="118" cy="76" rx="26" ry="10"/></g>
      ${pisos}
      <rect x="138" y="118" width="224" height="12" fill="#7D8597"/>
      <rect x="0" y="410" width="520" height="10" fill="#7D8597"/>
      <rect x="408" y="60" width="18" height="350" fill="#FCA311"/>
      <path d="${zigzag}" stroke="#0B2536" stroke-opacity=".35" stroke-width="1.5" fill="none"/>
      <rect x="402" y="52" width="30" height="16" fill="#7D8597"/>
      <g class="brazo">
        <rect x="240" y="52" width="270" height="10" fill="#FCA311"/>
        <rect x="486" y="40" width="28" height="26" fill="#7D8597"/>
        <g class="cable"><line x1="270" y1="62" x2="270" y2="92" stroke="#0B2536" stroke-width="2"/><rect x="248" y="92" width="44" height="10" fill="#7D8597"/></g>
      </g>
    </svg>`;
}
