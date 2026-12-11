<?php
$lista = $lista ?? [];
$proyectoEditar = $proyectoEditar ?? null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restauración Ambiental - Un Grano de Mostaza</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/style-general.css">
    
    <style>
        /* Pequeño ajuste para que los inputs de tu CSS ocupen el 100% de su columna */
        .input-contenedor {
            width: 100%;
            margin: 0 0 15px 0; /* Un margen inferior para separar filas */
        }
        .input-contenedor input {
            width: 100% !important; /* Forzamos a que llene la columna */
        }
        .form-label {
            margin-bottom: 5px;
        }
    </style>
</head>
<body class="py-4">
<div class="container">

    <div class="card mb-4 shadow-sm border-0" style="background-color: transparent;">
        <div class="card-header" style="background-color: #556b2f; color: white; border-radius: 8px 8px 0 0;">
            <h4 class="mb-0" style="font-family: 'beezee', sans-serif;">
                <?= isset($proyectoEditar['id_restauracion']) ? "Editar Proyecto" : "Nuevo Proyecto de Restauración" ?>
            </h4>
        </div>
        <div class="card-body" style="background-color: #ffffff; border: 1px solid #e0e0e0; border-top: none; border-radius: 0 0 8px 8px; padding: 2rem;">
            
            <form action="/voluntario/restauracion" method="POST">
                <input type="hidden" name="accion" value="<?= isset($proyectoEditar['id_restauracion']) ? 'actualizar' : 'crear' ?>">
                <?php if(isset($proyectoEditar['id_restauracion'])): ?>
                    <input type="hidden" name="id_restauracion" value="<?= $proyectoEditar['id_restauracion'] ?>">
                <?php endif; ?>

                <div class="row g-3">
                    <!-- Fila 1 -->
                    <div class="col-md-6">
                        <div class="input-contenedor input-outline">
                            <input type="text" name="nombre_proyecto" placeholder=" " required
                                   value="<?= htmlspecialchars($proyectoEditar['nombre_proyecto'] ?? '') ?>">
                            <label>Nombre del Proyecto</label>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold" style="color: #556b2f;">Tipo de Ecosistema</label>
                        <select name="tipo_ecosistema" class="form-select" required>
                            <option value="">Selecciona...</option>
                            <option value="Bosque" <?= ($proyectoEditar['tipo_ecosistema'] ?? '') === 'Bosque' ? 'selected' : '' ?>>Bosque</option>
                            <option value="Río / Cuenca" <?= ($proyectoEditar['tipo_ecosistema'] ?? '') === 'Río / Cuenca' ? 'selected' : '' ?>>Río / Cuenca</option>
                            <option value="Urbano / Parque" <?= ($proyectoEditar['tipo_ecosistema'] ?? '') === 'Urbano / Parque' ? 'selected' : '' ?>>Urbano / Parque</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold" style="color: #556b2f;">Meta de Árboles</label>
                        <input type="number" name="arboles_meta" class="form-control" min="1" required
                               value="<?= htmlspecialchars($proyectoEditar['arboles_meta'] ?? '') ?>">
                    </div>

                    <!-- Fila 2 -->
                    <div class="col-md-3">
                        <div class="input-contenedor input-outline">
                            <input type="text" id="cp" maxlength="5" placeholder=" " required
                                   value="<?= htmlspecialchars($proyectoEditar['codigo_postal'] ?? '') ?>">
                            <label>Código Postal</label>
                            <div id="cp_mensaje" class="form-text" style="position: absolute; bottom: -20px; font-size: 11px;"></div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="input-contenedor input-outline">
                            <input type="text" id="estado" placeholder=" " readonly>
                            <label>Estado</label>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="input-contenedor input-outline">
                            <input type="text" id="municipio" placeholder=" " readonly>
                            <label>Municipio</label>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold" style="color: #556b2f;">Colonia</label>
                        <select name="id_codigo_postal" id="colonia" class="form-select" required>
                            <option value="">Escribe tu CP para cargar colonias...</option>
                        </select>
                    </div>

                    <!-- Fila 3 -->
                    <div class="col-md-8">
                        <div class="input-contenedor input-outline">
                            <input type="text" name="ubicacion_calle_principal" placeholder=" " required
                                   value="<?= htmlspecialchars($proyectoEditar['ubicacion_calle_principal'] ?? '') ?>">
                            <label>Calle Principal</label>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="input-contenedor input-outline">
                            <input type="text" name="ubicacion_num_exterior" maxlength="5" placeholder=" " required
                                   value="<?= htmlspecialchars($proyectoEditar['ubicacion_num_exterior'] ?? '') ?>">
                            <label>Núm. Exterior</label>
                        </div>
                    </div>

                    <!-- Fila 4 -->
                    <div class="col-md-12">
                        <label class="form-label fw-bold" style="color: #556b2f;">Fecha de Inicio</label>
                        <input type="date" name="fecha_inicio" class="form-control" required
                               value="<?= htmlspecialchars($proyectoEditar['fecha_inicio'] ?? '') ?>">
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" style="width: 100%;">
                        <?= isset($proyectoEditar['id_restauracion']) ? 'Guardar Cambios' : 'Publicar Proyecto y Ver Voluntarios' ?>
                    </button>
                    
                    <?php if (isset($proyectoEditar['id_restauracion'])): ?>
                        <a href="/voluntario/restauracion" class="link-fantasma d-block text-center mt-2">Cancelar Edición</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabla de proyectos (se queda igual, solo le puse el fondo blanco al body de la tabla) -->
    <div class="card shadow-sm border-0 mt-4" style="background-color: transparent;">
        <div class="card-header" style="background-color: #556b2f; color: white; border-radius: 8px 8px 0 0;">
            <h4 class="mb-0" style="font-family: 'beezee', sans-serif;">Proyectos Publicados</h4>
        </div>
        <div class="card-body table-responsive" style="background-color: #ffffff; border: 1px solid #e0e0e0; border-top: none; border-radius: 0 0 8px 8px;">
            <table class="table table-striped table-hover align-middle mb-0">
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
                <?php if(empty($lista)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-3">No hay proyectos registrados aún.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($lista as $proyecto): ?>
                        <tr>
                            <td><?= $proyecto['id_restauracion'] ?></td>
                            <td class="fw-bold"><?= htmlspecialchars($proyecto['nombre_proyecto']) ?></td>
                            <td><?= htmlspecialchars($proyecto['tipo_ecosistema']) ?></td>
                            <td><?= $proyecto['arboles_meta'] ?></td>
                            <td>
                                <?= htmlspecialchars($proyecto['colonia'] ?? '') ?>, 
                                <?= htmlspecialchars($proyecto['municipio'] ?? '') ?>
                            </td>
                            <td>
                                <?php 
                                    $idUsuarioActual = $_SESSION['id_user_global'] ?? 0; 
                                    $esPropietario = ($idUsuarioActual == ($proyecto['id_duenio'] ?? 0));
                                ?>

                                <?php if ($esPropietario): ?>
                                    <a href="/voluntario/restauracion?editar=<?= $proyecto['id_restauracion'] ?>" class="link-resaltado me-2">Editar</a>
                                    <a href="/voluntario/restauracion?eliminar=<?= $proyecto['id_restauracion'] ?>" class="link-material" style="color: #dc3545;" onclick="return confirm('¿Seguro que quieres eliminar este proyecto?')">Eliminar</a>
                                <?php else: ?>
                                    <a href="/voluntario/voluntariado-cerca?id_proyecto=<?= $proyecto['id_restauracion'] ?>" class="link-flecha">Unirse como Voluntario</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
/* Script de CP */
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
        const url = `${window.location.pathname}?buscar_cp=1&cp=${encodeURIComponent(cp)}`;
        const resp = await fetch(url);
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
            data.colonias.map(c => {
                const sel = (<?= json_encode($proyectoEditar['id_codigo_postal'] ?? 0) ?> == c.id_codigo_postal) ? 'selected' : '';
                return `<option value="${c.id_codigo_postal}" ${sel}>${c.colonia}</option>`;
            }).join('');
    } catch (err) {
        cpMensaje.textContent = 'Error al buscar CP.';
        console.error(err);
    }
}

cpInput.addEventListener('input', function () {
    const limpio = this.value.replace(/\D/g, '').slice(0, 5);
    this.value = limpio;
    buscarCp(limpio);
});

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
