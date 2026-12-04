/**
 * perfil.js — Comportamiento de la página "Mi perfil"
 * Pestañas Mis datos / Seguridad, ver contraseña, medidor de fuerza,
 * aviso de contraseñas distintas, confirmación al eliminar y botón con giro.
 */
(() => {
  'use strict';
  const pestanas = document.querySelector('.pestanas');
  const botonesPestana = [...document.querySelectorAll('[role=tab]')];
  const paneles = [...document.querySelectorAll('[role=tabpanel]')];

  // El fondo deslizante de las pestañas (acceso.css) espera data-activa="iniciar|registro".
  const posicion = { datos: 'iniciar', seguridad: 'registro' };

  const mostrar = (id) => {
    botonesPestana.forEach((boton) => {
      const activa = boton.dataset.panel === id;
      boton.setAttribute('aria-selected', String(activa));
      boton.tabIndex = activa ? 0 : -1;
    });
    paneles.forEach((panel) => { panel.hidden = panel.id !== id; });
    pestanas.dataset.activa = posicion[id];
    history.replaceState(null, '', '#' + id);
  };
  botonesPestana.forEach((boton) => boton.addEventListener('click', () => mostrar(boton.dataset.panel)));

  const hash = location.hash.slice(1);
  mostrar(posicion[hash] ? hash : (pestanas.dataset.inicial || 'datos'));

  // Ver / ocultar contraseña
  document.querySelectorAll('.ojo').forEach((boton) => boton.addEventListener('click', () => {
    const campo = boton.parentElement.querySelector('input');
    const visible = campo.type === 'password';
    campo.type = visible ? 'text' : 'password';
    boton.setAttribute('aria-pressed', String(visible));
    boton.textContent = visible ? 'Ocultar' : 'Ver';
  }));

  // Medidor de fuerza de la nueva contraseña (solo visual; la regla real la valida Laravel)
  const clave = document.getElementById('per-clave');
  const confirmacion = document.getElementById('per-clave2');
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
    confirmacion.setCustomValidity('');
  });

  // Si las contraseñas no coinciden, el campo "se sacude" y se avisa
  const campoConfirmacion = confirmacion.closest('.campo');
  confirmacion.addEventListener('input', () => confirmacion.setCustomValidity(''));
  campoConfirmacion.addEventListener('animationend', () => campoConfirmacion.classList.remove('sacudir'));

  // Al enviar: confirmar (eliminar), validar coincidencia (cambiar clave) y mostrar el giro
  document.querySelectorAll('form').forEach((formulario) => formulario.addEventListener('submit', (e) => {
    if (formulario.dataset.confirmar && !window.confirm(formulario.dataset.confirmar)) {
      e.preventDefault();
      return;
    }
    if (formulario.contains(confirmacion) && clave.value !== confirmacion.value) {
      e.preventDefault();
      confirmacion.setCustomValidity('Las contraseñas no coinciden');
      confirmacion.reportValidity();
      campoConfirmacion.classList.add('sacudir');
      return;
    }
    const boton = formulario.querySelector('button[type=submit]');
    boton.classList.add('cargando');
    boton.disabled = true; // evita enviar dos veces
  }));

  // El aviso de éxito se desvanece solo
  document.querySelectorAll('.alerta-ok').forEach((aviso) => {
    setTimeout(() => {
      aviso.classList.add('se-va');
      setTimeout(() => aviso.remove(), 600);
    }, 5000);
  });

  // Si el usuario vuelve con "Atrás", los botones no deben quedar bloqueados
  window.addEventListener('pageshow', () => {
    document.querySelectorAll('button[type=submit]').forEach((boton) => {
      boton.classList.remove('cargando');
      boton.disabled = false;
    });
  });
})();
