<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Voluntarios Cerca</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">
<div class="container">
    <h3 class="mb-4">Voluntarios en la zona</h3>
    
    <?php if (empty($lista)): ?>
        <div class="alert alert-warning">No hay voluntarios registrados en un radio de 10km.</div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($lista as $v): ?>
                <div class="col-md-4 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($v['nombre']) ?></h5>
                            <h6 class="card-subtitle mb-2 text-muted"><?= htmlspecialchars($v['email']) ?></h6>
                            <p class="card-text">
                                📍 <?= htmlspecialchars($v['colonia']) ?>, <?= htmlspecialchars($v['municipio']) ?><br>
                                <strong>Distancia: <?= round($v['distancia_km'] ?? 0, 2) ?> km</strong>
                            </p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <a href="/voluntario/restauracion-ambiental" class="btn btn-secondary mt-3">Volver a Proyectos</a>
</div>
</body>
</html>
