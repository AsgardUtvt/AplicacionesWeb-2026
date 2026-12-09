
<!--  
| donacion_name         | varchar(150)  | NO   | MUL | Titulo de donación no definido         |                |
| donacion_objetivo     | varchar(500)  | NO   |     | Objetivo no definido                   |                |
| donacion_fecha_inicio | datetime      | NO   |     | @`TIMESTAMP`                           |                |
| donacion_fecha_fin    | datetime      | NO   |     | NULL                                   |                |
| donacion_meta    
 -->
<?php
// Lógica temporal para probar el registro de donación
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once(__DIR__ . '/../Models/DonacionModel.php');
    
    // Variables de entorno (por el Docker)
    $_ENV['HOST'] = "mi_maria_db"; 
    $_ENV['DATABASE'] = "un_grano_de_mostaza";
    $_ENV['USER'] = "lairel";
    $_ENV['PASS'] = "admin";
    $_ENV['PORT'] = "3306";

    $modelo = new \App\Modules\Donacion\Models\DonacionModel();
    $modelo->donacion_name = $_POST['donacion_name'] ?? 'Sin titulo';
    $modelo->donacion_objetivo = $_POST['donacion_objetivo'] ?? 'Sin objetivo';
    $modelo->donacion_meta = (float)($_POST['donacion_meta'] ?? 0);
    $modelo->donacion_fecha_inicio = $_POST['donacion_fecha_inicio'] ?? date('Y-m-d H:i:s');
    $modelo->donacion_fecha_fin = $_POST['donacion_fecha_fin'] ?? date('Y-m-d H:i:s');
    
    // Por ahora como no tienes el buscador de CP en esta vista, ponemos un CP fijo o el que tengas de prueba
    $modelo->id_codigo_postal = 67418; // ID de San Ángel (01000) según tu base de datos

    $resultado = $modelo->registrarDonacion();

    if ($resultado['ok']) {
        echo "<script>alert('¡Donación guardada con éxito!');</script>";
    } else {
        echo "<script>alert('Error: " . addslashes($resultado['error']) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generar Donación</title>
    <!-- Le puse Bootstrap para que no se vea tan pelón, pero puedes quitarlo si quieres -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">
    <div class="container" style="max-width: 600px;">
        <h2 class="mb-4">Generar una Donación</h2>
        
        <!-- Formulario con los name correctos -->
        <form action="" method="post" class="card p-4 shadow-sm">
            
            <div class="mb-3">
                <label class="form-label">Título de la Donación</label>
                <input type="text" name="donacion_name" class="form-control" placeholder="Ej. Donación para damnificados" required/>
            </div>

            <div class="mb-3">
                <label class="form-label">Meta (Monto)</label>
                <input type="number" name="donacion_meta" class="form-control" placeholder="Ej. 5000" min="0" max="9999999999999" required/>
            </div>

            <div class="mb-3">
                <label class="form-label">Objetivo / Causa</label>
                <textarea name="donacion_objetivo" class="form-control" rows="3" placeholder="Describe la causa..." required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Imagen (Opcional)</label>
                <input type="file" name="donacion_imagen" class="form-control" accept="image/*" />
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Fecha de Inicio</label>
                    <input type="datetime-local" name="donacion_fecha_inicio" class="form-control" required/>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Fecha de Fin</label>
                    <input type="datetime-local" name="donacion_fecha_fin" class="form-control" required/>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100">Generar Donación</button>
        </form>
    </div>
</body>
</html>
