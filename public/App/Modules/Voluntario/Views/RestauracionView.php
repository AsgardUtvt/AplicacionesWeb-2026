<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Publicar Proyecto Ambiental</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">
<div class="container" style="max-width: 700px;">
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h4>Nuevo Proyecto de Restauración</h4>
        </div>
        <div class="card-body">
            <!-- Action vacío para que envíe los datos a la misma URL actual -->
            <form action="/index.php" method="POST">
                <input type="hidden" name="accion" value="crear">
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nombre del Proyecto</label>
                        <input type="text" name="nombre_proyecto" class="form-control" placeholder="Ej. Reforestación Parque X" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tipo de Ecosistema</label>
                        <select name="tipo_ecosistema" class="form-select" required>
                            <option value="">Selecciona...</option>
                            <option value="Bosque">Bosque</option>
                            <option value="Río">Río / Cuenca</option>
                            <option value="Urbano">Urbano / Parque</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Meta de Árboles</label>
                        <input type="number" name="arboles_meta" class="form-control" min="1" placeholder="Ej. 100" required>
                    </div>
                    
                    <div class="col-md-3">
                        <label class="form-label">Código postal</label>
                        <input type="text" id="cp" maxlength="5" class="form-control" placeholder="5 dígitos" required>
                        <div id="cp_mensaje" class="form-text"></div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Estado</label>
                        <input type="text" id="estado" class="form-control" placeholder="Automático" readonly>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Municipio</label>
                        <input type="text" id="municipio" class="form-control" placeholder="Automático" readonly>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Colonia</label>
                        <select name="id_codigo_postal" id="colonia" class="form-select" required>
                            <option value="">Escribe tu CP...</option>
                        </select>
                    </div>

                    <div class="col-md-8">
                        <label class="form-label">Calle principal</label>
                        <input type="text" name="ubicacion_calle_principal" class="form-control" placeholder="Ej. Av. Morelos" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Núm. exterior</label>
                        <input type="text" name="ubicacion_num_exterior" class="form-control" placeholder="Ej. 12" required>
                    </div>
                    
                    <div class="col-md-12 mt-3">
                        <label class="form-label">Fecha de Inicio</label>
                        <input type="date" name="fecha_inicio" class="form-control" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-success w-100 mt-4">Publicar Proyecto y Ver Voluntarios</button>
            </form>
        </div>
    </div>
</div>
    <!-- Tabla para mostrar los proyectos publicados -->
    <div class="card shadow mt-5">
        <div class="card-header bg-dark text-white">
            <h4>Proyectos Publicados</h4>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Proyecto</th>
                        <th>Ecosistema</th>
                        <th>Ubicación</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($lista)): ?>
                        <tr><td colspan="5" class="text-center">No hay proyectos registrados aún.</td></tr>
                    <?php else: ?>
                        <?php foreach ($lista as $proyecto): ?>
                            <tr>
                                <td><?= $proyecto['id_restauracion'] ?></td>
                                <td><?= htmlspecialchars($proyecto['nombre_proyecto']) ?></td>
                                <td><?= htmlspecialchars($proyecto['tipo_ecosistema']) ?></td>
                                <td>
                                    <?= htmlspecialchars($proyecto['colonia']) ?>, 
                                    <?= htmlspecialchars($proyecto['municipio']) ?>
                                </td>
                                <td>
                                    <!-- Botón para ver voluntarios cerca -->
                                    <a href="/voluntario/voluntariado-cerca?id_proyecto=<?= $proyecto['id_restauracion'] ?>"                                                                             class="btn btn-sm btn-primary">Ver Voluntarios</a>
                                    
                                    <!-- Botones de Editar y Eliminar-->
                                    <a href="/voluntario/restauracion-ambiental?editar=<?= $proyecto['id_restauracion'] ?>"                                                                     class="btn btn-sm btn-warning">Editar</a>
                                    <a href="/voluntario/restauracion-ambiental?eliminar=<?= $proyecto['id_restauracion'] ?>"                                                                   class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro que quieres eliminar este proyecto?')">Eliminar</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>


<!-- Script de Autocompletado -->
<script>
const cpInput = document.getElementById('cp');
const estadoInput = document.getElementById('estado');
const municipioInput = document.getElementById('municipio');
const coloniaSelect = document.getElementById('colonia');
const cpMensaje = document.getElementById('cp_mensaje');

async function buscarCp(cp) {
    if (cp.length < 5) {
        estadoInput.value = '';
        municipioInput.value = '';
        coloniaSelect.innerHTML = '<option value="">Escribe tu CP...</option>';
        cpMensaje.textContent = '';
        return;
    }

    cpMensaje.textContent = 'Buscando...';
    try {
        // Aquí apuntamos a tu archivo api_cp.php en la raíz
        const resp = await fetch(`/api_cp.php?cp=${cp}`);
        const data = await resp.json();

        if (!data.encontrado) {
            estadoInput.value = '';
            municipioInput.value = '';
            coloniaSelect.innerHTML = '<option value="">CP no encontrado</option>';
            cpMensaje.textContent = 'No se encontró ese CP.';
            return;
        }

        estadoInput.value = data.estado;
        municipioInput.value = data.municipio;
        cpMensaje.textContent = '';
        coloniaSelect.innerHTML = '<option value="">Selecciona una colonia...</option>' +
            data.colonias.map(c => `<option value="${c.id_codigo_postal}">${c.colonia}</option>`).join('');
    } catch (err) {
        cpMensaje.textContent = 'Error al buscar CP.';
        console.error(err);
    }
}

cpInput.addEventListener('input', function () {
    this.value = this.value.replace(/\D/g, '').slice(0, 5);
    buscarCp(this.value);
});
</script>
</body>
</html>
