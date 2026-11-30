<?php
namespace App\Modules\Voluntario\Controllers;

use App\Core\Controller;
use App\Modules\Voluntario\Models\RestauracionModel;
use App\Modules\Voluntario\Models\VoluntarioModel;

class VoluntarioController extends Controller {

    public function index(): void {
        
        // 1. Autocompletado (API)
        if (isset($_GET['buscar_cp'])) { 
            header('Content-Type: application/json; charset=utf-8');
            $model = new RestauracionModel();
            echo json_encode($model->buscarPorCodigoPostal($_GET['cp'] ?? ''));
            exit;
        }

        // 2. POST: Guardar el proyecto
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'crear') {
            
            $modelo = new RestauracionModel();
            $modelo->nombre_proyecto = $_POST['nombre_proyecto'] ?? '';
            $modelo->tipo_ecosistema = $_POST['tipo_ecosistema'] ?? '';
            $modelo->arboles_meta = (int)($_POST['arboles_meta'] ?? 0);
            $modelo->fecha_inicio = $_POST['fecha_inicio'] ?? date('Y-m-d');
            $modelo->id_codigo_postal = (int)($_POST['id_codigo_postal'] ?? 0);

            $resultado = $modelo->registrarProyecto();

            if ($resultado['ok']) {
                // se redirige la URL en el ViewService
                header("Location: /voluntario/voluntariado-cerca?id_proyecto=" . $resultado['id']);
                exit;
            } else {
                echo "<script>alert('Error al guardar: " . addslashes($resultado['error']) . "');</script>";
            }
        }
        // 3. GET: Mostrar la lista de voluntarios
        if (isset($_GET['id_proyecto'])) {
            $id_proyecto = (int)$_GET['id_proyecto'];
            $modelVol = new VoluntarioModel();
            $lista = $modelVol->obtenerVoluntariosCerca($id_proyecto);
            
            // Pasamos los datos a la vista
            $lista = $lista; // Variable que usará la vista
            \App\Services\ViewService::require_view('voluntariado'); 
            return;
        }

        // 4. Por defecto: Mostrar el formulario de restauración
        $modelo = new RestauracionModel();
        $lista = $modelo->consultarTodos(); // Para mostrar la lista de proyectos
        \App\Services\ViewService::require_view('restauracion'); // ruta ViewService
    }
}
