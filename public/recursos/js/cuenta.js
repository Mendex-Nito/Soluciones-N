/**
 * cuenta.js — Menú desplegable de la cuenta (Editar perfil / Salir).
 * Se abre con clic, se cierra al hacer clic fuera o con Escape,
 * y se puede recorrer con el teclado (flechas arriba/abajo).
 */
(() => {
  'use strict';
  document.querySelectorAll('[data-cuenta]').forEach((cuenta) => {
    const boton = cuenta.querySelector('.cuenta-boton');
    const elementos = () => [...cuenta.querySelectorAll('.cuenta-menu [role=menuitem]')];
    const estaAbierto = () => cuenta.classList.contains('abierto');

    const abrir = (enfocarPrimero) => {
      cuenta.classList.add('abierto');
      boton.setAttribute('aria-expanded', 'true');
      if (enfocarPrimero) elementos()[0]?.focus();
    };
    const cerrar = (devolverFoco) => {
      cuenta.classList.remove('abierto');
      boton.setAttribute('aria-expanded', 'false');
      if (devolverFoco) boton.focus();
    };

    boton.addEventListener('click', () => (estaAbierto() ? cerrar() : abrir()));
    document.addEventListener('click', (e) => { if (!cuenta.contains(e.target)) cerrar(); });

    cuenta.addEventListener('keydown', (e) => {
      const lista = elementos();
      const actual = lista.indexOf(document.activeElement);
      if (e.key === 'Escape' && estaAbierto()) {
        cerrar(true);
      } else if (e.key === 'ArrowDown') {
        e.preventDefault();
        if (!estaAbierto()) abrir(true);
        else lista[(actual + 1) % lista.length].focus();
      } else if (e.key === 'ArrowUp' && estaAbierto()) {
        e.preventDefault();
        lista[(actual - 1 + lista.length) % lista.length].focus();
      }
    });
  });
})();
