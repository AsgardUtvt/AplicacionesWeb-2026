<?php
require_once(__DIR__ . '/vendor/autoload.php');

use App\Modules\Voluntario\Models\RestauracionModel;

// Forzamos las variables para que no dependa del archivo .env
$_ENV['HOST'] = "mi_maria_db"; // El nombre de tu contenedor de MariaDB
$_ENV['DATABASE'] = "un_grano_de_mostaza";
$_ENV['USER'] = "lairel";
$_ENV['PASS'] = "admin";
$_ENV['PORT'] = "3306";

header('Content-Type: application/json; charset=utf-8');
$cp = $_GET['cp'] ?? '';

try {
    $modelo = new RestauracionModel();
    echo json_encode($modelo->buscarPorCodigoPostal($cp));
} catch (\Throwable $e) {
    echo json_encode(['encontrado' => false, 'error' => $e->getMessage()]);
}
