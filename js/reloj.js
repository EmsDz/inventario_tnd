
function actualizarReloj() {
  const ahora = new Date();
  const opciones = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
  const fecha = ahora.toLocaleDateString('es-DO', opciones);
  const hora = ahora.toLocaleTimeString('es-DO');
  document.getElementById('reloj').textContent = fecha + " | " + hora;
}
setInterval(actualizarReloj, 1000);
actualizarReloj();
