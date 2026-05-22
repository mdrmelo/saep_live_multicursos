let eventosAntiCola = 0;

function registrarAntiCola(tipo, detalhes='') {
  eventosAntiCola++;
  const campo = document.getElementById('eventos_anticola');
  if (campo) campo.value = eventosAntiCola;
  console.warn('Evento anti-cola:', tipo, detalhes);
}

document.addEventListener('copy', e => { e.preventDefault(); registrarAntiCola('copy'); });
document.addEventListener('paste', e => { e.preventDefault(); registrarAntiCola('paste'); });
document.addEventListener('contextmenu', e => { e.preventDefault(); registrarAntiCola('contextmenu'); });

document.addEventListener('visibilitychange', () => {
  if (document.hidden) registrarAntiCola('troca_aba');
});

window.addEventListener('blur', () => registrarAntiCola('perda_foco'));
