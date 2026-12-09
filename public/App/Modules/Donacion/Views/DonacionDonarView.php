<?php
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Donar</title>
<style>
  body { font-family: Arial, sans-serif; max-width: 600px; margin: 20px auto; padding: 20px; }
  #imagenPreview { width: 100%; max-height: 300px; object-fit: cover; border-radius: 8px; margin-bottom: 15px; display: block; }
  fieldset { margin-bottom: 15px; border: 1px solid #ccc; padding: 15px; border-radius: 6px; }
  legend { font-weight: bold; }
  label { display: block; margin-top: 10px; }
  input, textarea, select { width: 100%; padding: 6px; margin-top: 4px; box-sizing: border-box; }
  input[readonly], textarea[readonly] { background-color: #f0f0f0; cursor: not-allowed; }
  .oculto { display: none; }
  button { margin-top: 15px; padding: 10px 20px; background: #2c7be5; color: white; border: none; border-radius: 4px; cursor: pointer; }
  button:hover { background: #1a5bbf; }
  .info-donacion h2 { margin-top: 0; }
  .info-donacion p { margin: 5px 0; }
  .info-donacion strong { display: inline-block; min-width: 120px; }
</style>
</head>
<body>

<img id="imagenPreview" src="https://via.placeholder.com/600x300?text=Imagen+de+la+Donaci%C3%B3n" alt="Imagen de la donación">

<div class="info-donacion">
  <h2 id="donacionName">Titulo de donación no definido</h2>
  <p><strong>Objetivo:</strong> <span id="donacionObjetivo">Objetivo no definido</span></p>
  <p><strong>Fecha inicio:</strong> <span id="donacionFechaInicio">--</span></p>
  <p><strong>Fecha fin:</strong> <span id="donacionFechaFin">--</span></p>
  <p><strong>Meta:</strong> $<span id="donacionMeta">0.00</span></p>
  <p><strong>Acumulado:</strong> $<span id="donacionAcumulada">0.00</span></p>
</div>

<form id="formDonacion" onsubmit="enviar(event)">

  <fieldset>
    <legend>Tipo de donación</legend>
    <label>Selecciona cómo deseas donar
      <select name="id_tipo_donacion" id="tipoDonacion" onchange="cambiarTipo()" required>
        <option value="">-- Selecciona --</option>
        <option value="1">Monetaria</option>
        <option value="2">Comida</option>
        <option value="3">Ropa</option>
      </select>
    </label>
  </fieldset>

  <!-- Monetaria -->
  <fieldset id="secMonetaria" class="oculto">
    <legend>Donación Monetaria</legend>
    <label>Monto a donar ($)
      <input type="number" step="0.01" name="donacion_monetaria_monto" id="montoMonetario" oninput="actualizarAcumulado()">
    </label>
  </fieldset>

  <!-- Comida -->
  <fieldset id="secComida" class="oculto">
    <legend>Donación de Comida</legend>
    <label>Nombre del alimento
      <input type="text" name="donacion_comida_name" maxlength="50">
    </label>
    <label>Peso (kg)
      <input type="number" step="0.01" name="donacion_comida_peso_kg">
    </label>
    <label>Unidades
      <input type="number" name="donacion_comida_unidades">
    </label>
    <label>Fecha caducidad
      <input type="datetime-local" name="donacion_comida_fecha_caducidad">
    </label>
    <label>Tipo de envase (id)
      <input type="number" name="id_tipo_envase">
    </label>
  </fieldset>

  <!-- Ropa -->
  <fieldset id="secRopa" class="oculto">
    <legend>Donación de Ropa</legend>
    <label>Descripción / Prendas
      <textarea name="donacion_ropa_descripcion"></textarea>
    </label>
    <label>Cantidad de prendas
      <input type="number" name="donacion_ropa_cantidad">
    </label>
    <label>Tallas
      <input type="text" name="donacion_ropa_tallas">
    </label>
  </fieldset>

  <button type="submit">Donar</button>
</form>

<script>
// Datos de ejemplo de la donación existente
const donacion = {
  donacion_name: "Ayuda a familias necesitadas",
  donacion_objetivo: "Recolectar recursos para familias en situación vulnerable",
  donacion_fecha_inicio: "2026-12-01 08:00",
  donacion_fecha_fin: "2026-12-31 23:59",
  donacion_meta: 5000.00,
  donacion_acumulada: 1250.50,
  donacion_imagen: "https://via.placeholder.com/600x300?text=Imagen+de+la+Donaci%C3%B3n"
};

// Cargar datos en la vista
document.getElementById('donacionName').textContent = donacion.donacion_name;
document.getElementById('donacionObjetivo').textContent = donacion.donacion_objetivo;
document.getElementById('donacionFechaInicio').textContent = donacion.donacion_fecha_inicio;
document.getElementById('donacionFechaFin').textContent = donacion.donacion_fecha_fin;
document.getElementById('donacionMeta').textContent = donacion.donacion_meta.toFixed(2);
document.getElementById('donacionAcumulada').textContent = donacion.donacion_acumulada.toFixed(2);
document.getElementById('imagenPreview').src = donacion.donacion_imagen;

function cambiarTipo() {
  const t = document.getElementById('tipoDonacion').value;
  document.getElementById('secMonetaria').classList.toggle('oculto', t !== '1');
  document.getElementById('secComida').classList.toggle('oculto', t !== '2');
  document.getElementById('secRopa').classList.toggle('oculto', t !== '3');
}

function actualizarAcumulado() {
  const monto = parseFloat(document.getElementById('montoMonetario').value) || 0;
  const nuevoAcumulado = donacion.donacion_acumulada + monto;
  document.getElementById('donacionAcumulada').textContent = nuevoAcumulado.toFixed(2);
}

function enviar(e) {
  e.preventDefault();
  const data = Object.fromEntries(new FormData(e.target));
  data.donacion_acumulada_nueva = document.getElementById('donacionAcumulada').textContent;
  console.log(data);
  alert('¡Gracias por tu donación! Datos en consola.');
}
</script>

</body>
</html>
