/**
 * animaciones.js — Animaciones controladas por JavaScript
 * ------------------------------------------------------------------
 * Las animaciones "puras" (subir palabras, pisos, ventanas, cinta) viven
 * en estilos.css. Aquí solo están las que necesitan JavaScript.
 * Si la persona pidió "reducir movimiento" en su dispositivo, no se activa
 * nada salvo el cambio de tamaño de la barra.
 */

/** La barra de navegación se encoge y gana sombra al bajar. */
function animarBarra() {
  const barra = document.querySelector('.barra');
  const actualizar = () => barra.classList.toggle('reducida', window.scrollY > 20);
  window.addEventListener('scroll', actualizar, { passive: true });
  actualizar();
}

/** Las secciones aparecen suavemente cuando llegan a la pantalla. */
function revelarAlDesplazar() {
  document.documentElement.classList.add('con-js'); // el CSS oculta ".revelar" solo si hay JS
  const observador = new IntersectionObserver((entradas) => entradas.forEach((entrada) => {
    if (entrada.isIntersecting) {
      entrada.target.classList.add('visible');
      observador.unobserve(entrada.target);
    }
  }), { threshold: 0.15 });

  document.querySelectorAll('.seccion .contenedor, .seccion .zona, .columnas-pie > div, .derechos').forEach((elemento) => {
    elemento.classList.add('revelar');
    // Escalonado: cada hermano espera 0,12 s más que el anterior
    const orden = [...elemento.parentElement.children].indexOf(elemento);
    elemento.style.setProperty('--demora', `${orden * 0.12}s`);
    observador.observe(elemento);
  });
}

/** La obra de la portada se desplaza un poco siguiendo el mouse. */
function moverEscenaConRaton() {
  const portada = document.querySelector('.inicio');
  const escena = portada.querySelector('.escena');
  portada.addEventListener('mousemove', (e) => {
    const caja = portada.getBoundingClientRect();
    escena.style.setProperty('--raton-x', ((e.clientX - caja.left) / caja.width - 0.5).toFixed(3));
    escena.style.setProperty('--raton-y', ((e.clientY - caja.top) / caja.height - 0.5).toFixed(3));
  });
}

/** Los carruseles avanzan solos si están a la vista y nadie los está usando. */
function avanzarCarruselesSolos(cadaMilisegundos = 4500) {
  document.querySelectorAll('[data-carrusel]').forEach((seccion) => {
    let visible = false;
    new IntersectionObserver(([entrada]) => { visible = entrada.isIntersecting; }).observe(seccion);
    setInterval(() => {
      const enUso = seccion.matches(':hover') || seccion.classList.contains('abierta') || seccion.contains(document.activeElement);
      if (visible && !enUso) seccion.querySelector('.siguiente').click();
    }, cadaMilisegundos);
  });
}

/** Punto de entrada: activa todo lo anterior. */
function iniciarAnimaciones() {
  animarBarra();
  const reducirMovimiento = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (reducirMovimiento || !('IntersectionObserver' in window)) return;
  revelarAlDesplazar();
  moverEscenaConRaton();
  avanzarCarruselesSolos();
}
