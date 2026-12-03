/**
 * acceso.js — Comportamiento de la página de acceso (acceso.html)
 * Pestañas Iniciar sesión / Registrarse, ver contraseña, medidor de fuerza,
 * aviso de contraseñas distintas y botón con giro. Solo diseño: no envía datos.
 */
(() => {
  'use strict';
  const pestanas = document.querySelector('.pestanas');
  const botonesPestana = [...document.querySelectorAll('[role=tab]')];
  const paneles = [...document.querySelectorAll('[role=tabpanel]')];

  // Cambiar entre "Iniciar sesión" y "Registrarse" (el fondo de la pestaña se desliza con CSS)
  const mostrar = (id) => {
    botonesPestana.forEach((boton) => {
      const activa = boton.dataset.panel === id;
      boton.setAttribute('aria-selected', String(activa));
      boton.tabIndex = activa ? 0 : -1;
    });
    paneles.forEach((panel) => { panel.hidden = panel.id !== id; });
    pestanas.dataset.activa = id;
    history.replaceState(null, '', '#' + id);
  };
  botonesPestana.forEach((boton) => boton.addEventListener('click', () => mostrar(boton.dataset.panel)));
  document.querySelectorAll('[data-ir]').forEach((enlace) => enlace.addEventListener('click', (e) => {
    e.preventDefault();
    mostrar(enlace.dataset.ir);
  }));
  mostrar(location.hash === '#registro' ? 'registro' : 'iniciar');

  // Ver / ocultar contraseña
  document.querySelectorAll('.ojo').forEach((boton) => boton.addEventListener('click', () => {
    const campo = boton.parentElement.querySelector('input');
    const visible = campo.type === 'password';
    campo.type = visible ? 'text' : 'password';
    boton.setAttribute('aria-pressed', String(visible));
    boton.textContent = visible ? 'Ocultar' : 'Ver';
  }));

  // Medidor de fuerza de la contraseña (solo visual)
  const clave = document.getElementById('reg-clave');
  const confirmacion = document.getElementById('reg-clave2');
  const medidor = document.getElementById('fuerza');
  const texto = document.getElementById('fuerza-texto');
  const mensajes = ['Usa 8+ caracteres, mayúsculas, números y símbolos.', 'Débil', 'Media', 'Fuerte'];
  clave.addEventListener('input', () => {
    const valor = clave.value;
    let nivel = 0;
    if (valor.length >= 8) nivel++;
    if (/[A-Z]/.test(valor) && /[a-z]/.test(valor)) nivel++;
    if (/\d/.test(valor) && /[^A-Za-z0-9]/.test(valor)) nivel++;
    if (valor && !nivel) nivel = 1;
    medidor.dataset.n = String(nivel);
    texto.textContent = mensajes[nivel];
  });

  // Si las contraseñas no coinciden, el campo "se sacude" y se avisa
  const campoConfirmacion = confirmacion.closest('.campo');
  confirmacion.addEventListener('input', () => confirmacion.setCustomValidity(''));
  campoConfirmacion.addEventListener('animationend', () => campoConfirmacion.classList.remove('sacudir'));

  // Solo diseño: al enviar, el botón muestra un giro y luego aparece un aviso
  document.querySelectorAll('form').forEach((formulario) => formulario.addEventListener('submit', (e) => {
    e.preventDefault();
    if (formulario.contains(confirmacion) && clave.value !== confirmacion.value) {
      confirmacion.setCustomValidity('Las contraseñas no coinciden');
      confirmacion.reportValidity();
      campoConfirmacion.classList.add('sacudir');
      return;
    }
    const boton = formulario.querySelector('button[type=submit]');
    const nota = formulario.querySelector('.nota');
    nota.hidden = true;
    boton.classList.add('cargando');
    boton.disabled = true;
    setTimeout(() => {
      boton.classList.remove('cargando');
      boton.disabled = false;
      nota.hidden = false;
    }, 1400);
  }));
})();
