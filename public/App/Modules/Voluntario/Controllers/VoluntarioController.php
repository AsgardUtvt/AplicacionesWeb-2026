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

        // 2. POST: Guardar o Actualizar el proyecto
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {
            $modelo = new RestauracionModel();
            
            $modelo->nombre_proyecto = $_POST['nombre_proyecto'] ?? '';
            $modelo->tipo_ecosistema = $_POST['tipo_ecosistema'] ?? '';
            $modelo->arboles_meta = (int)($_POST['arboles_meta'] ?? 0);
            $modelo->fecha_inicio = $_POST['fecha_inicio'] ?? date('Y-m-d');
            $modelo->id_codigo_postal = (int)($_POST['id_codigo_postal'] ?? 0);
            
            $_POST['ubicacion_calle_principal'] = $_POST['ubicacion_calle_principal'] ?? 'S/N';
            $_POST['ubicacion_num_exterior'] = $_POST['ubicacion_num_exterior'] ?? 'S/N';

            if ($_POST['accion'] === 'crear') {
                $resultado = $modelo->registrarProyecto();
            } elseif ($_POST['accion'] === 'actualizar' && !empty($_POST['id_restauracion'])) {
                $resultado = $modelo->actualizarProyecto((int)$_POST['id_restauracion']);
            }

            if ($resultado['ok'] ?? false) {
                header("Location: /voluntario/restauracion");
                exit;
            } else {
                echo "<script>alert('Error: " . addslashes($resultado['error'] ?? 'Desconocido') . "');</script>";
            }
        }

        // 3. GET: Eliminar proyecto
        if (isset($_GET['eliminar'])) {
            $modelo = new RestauracionModel();
            $modelo->eliminarProyecto((int)$_GET['eliminar']);
            header("Location: /voluntario/restauracion");
            exit;
        }

        // 4. GET: Cargar datos para Editar
        $proyectoEditar = null;
        if (isset($_GET['editar'])) {
            $modelo = new RestauracionModel();
            $proyectoEditar = $modelo->obtenerProyecto((int)$_GET['editar']);
        }

        // 5. Mostrar Voluntarios Cerca (si se pide)
        if (isset($_GET['id_proyecto'])) {
            $modelVol = new VoluntarioModel();
            $lista = $modelVol->obtenerVoluntariosCerca((int)$_GET['id_proyecto']);
            \App\Services\ViewService::require_view('voluntariado'); 
            return;
        }

        // 6. Por defecto: Mostrar la vista principal
        $modelo = new RestauracionModel();
        $lista = $modelo->consultarTodos(); 
        
        // Incluimos la vista pasándole las variables
        require_once __DIR__ . '/../Views/RestauracionView.php'; 
        exit;
    }
}
