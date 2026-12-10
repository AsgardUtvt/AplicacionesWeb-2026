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
            <form action="/voluntario/restauracion" method="POST">
                <input type="hidden" name="accion" value="<?= isset($proyectoEditar['id_restauracion']) ? 'actualizar' : 'crear' ?>">
                <?php if(isset($proyectoEditar['id_restauracion'])): ?>
                <input type="hidden" name="id_restauracion" value="<?= $proyectoEditar['id_restauracion'] ?>">
                <?php endif; ?>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nombre del Proyecto</label>
                        <input type="text" name="nombre_proyecto" class="form-control" placeholder="Ej. Reforestación Parque X" value="<?= htmlspecialchars($proyectoEditar['nombre_proyecto'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tipo de Ecosistema</label>
                        <select name="tipo_ecosistema" class="form-select" required>
                            <option value="">Selecciona...</option>
                            <option value="Bosque" <?= ($proyectoEditar['tipo_ecosistema'] ?? '') === 'Bosque' ? 'selected' : '' ?>>Bosque</option>
                            <option value="Río" <?= ($proyectoEditar['tipo_ecosistema'] ?? '') === 'Río' ? 'selected' : '' ?>>Río / Cuenca</option>
                            <option value="Urbano" <?= ($proyectoEditar['tipo_ecosistema'] ?? '') === 'Urbano' ? 'selected' : '' ?>>Urbano / Parque</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Meta de Árboles</label>
                        <input type="number" name="arboles_meta" class="form-control" min="1" placeholder="Ej. 100" value="<?= htmlspecialchars($proyectoEditar['arboles_meta'] ?? '') ?>" required>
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
                        <input type="text" name="ubicacion_calle_principal" class="form-control" placeholder="Ej. Av. Morelos" value="<?= htmlspecialchars($proyectoEditar['ubicacion_calle_principal'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Núm. exterior</label>
                        <input type="text" name="ubicacion_num_exterior" class="form-control" placeholder="Ej. 12" value="<?= htmlspecialchars($proyectoEditar['ubicacion_num_exterior'] ?? '') ?>" required>
                    </div>
                    
                    <div class="col-md-12 mt-3">
                        <label class="form-label">Fecha de Inicio</label>
                        <input type="date" name="fecha_inicio" class="form-control" value="<?= htmlspecialchars($proyectoEditar['fecha_inicio'] ?? '') ?>" required>
                    </div>
                </div>
                

                <button type="submit" class="btn btn-success w-100 mt-4">
                    <?= isset($proyectoEditar['id_restauracion']) ? 'Guardar Cambios' : 'Publicar Proyecto y Ver Voluntarios' ?>
                </button>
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
                        <th>Meta Árboles</th>
                        <th>Ubicación</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                     <?php foreach ($lista as $proyecto): ?>
                         <tr>
                            <td><?= $proyecto['id_restauracion'] ?></td>
                            <td><?= htmlspecialchars($proyecto['nombre_proyecto']) ?></td>
                            <td><?= htmlspecialchars($proyecto['tipo_ecosistema']) ?></td>
                            <td><?= $proyecto['arboles_meta'] ?></td> <!-- Nuevo dato -->
                            <td>
                                <?= htmlspecialchars($proyecto['colonia']) ?>, 
                                <?= htmlspecialchars($proyecto['municipio']) ?>
                            </td>
                                <td>
                                    <!-- Botón para ver voluntarios cerca -->
                                    <a href="/voluntario/voluntariado-cerca?id_proyecto=<?= $proyecto['id_restauracion'] ?>"                                                                             class="btn btn-sm btn-primary">Ver Voluntarios</a>
                                    
                                    <!-- Botones de Editar y Eliminar-->
                                    <a href="/voluntario/restauracion?editar=<?= $proyecto['id_restauracion'] ?>" class="btn btn-sm btn-warning">Editar</a>
                                    <a href="/voluntario/restauracion?eliminar=<?= $proyecto['id_restauracion'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro que quieres eliminar este proyecto?')">Eliminar</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>


<!-- Script de Autocompletado -->
    <!-- El script de autocompletado que ya tienes -->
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
                const resp = await fetch(`${window.location.pathname}?buscar_cp=1&cp=${cp}`);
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
                
                // Llenamos el select de colonias
                coloniaSelect.innerHTML = '<option value="">Selecciona una colonia...</option>' +
                    data.colonias.map(c => {
                        // Si estamos editando, marcamos la colonia que ya estaba guardada
                        const isSelected = (<?= json_encode($proyectoEditar['id_codigo_postal'] ?? 0) ?> == c.id_codigo_postal);
                        return `<option value="${c.id_codigo_postal}" ${isSelected ? 'selected' : ''}>${c.colonia}</option>`;
                    }).join('');
                    
            } catch (err) {
                cpMensaje.textContent = 'Error al buscar CP.';
                console.error("Error en el fetch:", err);
            }
        }

        cpInput.addEventListener('input', function () {
            this.value = this.value.replace(/\D/g, '').slice(0, 5);
            buscarCp(this.value);
        });

        //buscar el CP al cargar la página
        <?php if (isset($proyectoEditar) && !empty($proyectoEditar['id_codigo_postal'])): ?>
        document.addEventListener('DOMContentLoaded', function() {
            const cpValue = document.getElementById('cp').value;
            if (cpValue.length === 5) {
                buscarCp(cpValue); 
            }
        });
        <?php endif; ?>
    </script>
</body>
</html>
