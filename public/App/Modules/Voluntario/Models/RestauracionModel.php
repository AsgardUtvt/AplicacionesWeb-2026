<?php
namespace App\Modules\Voluntario\Models;

use App\DataBase\MySqlDataBase;
use mysqli;

class RestauracionModel {
    private MySqlDataBase $dbInstance;
    private mysqli $con;

    // Atributos del proyecto
    public string $nombre_proyecto = '';
    public string $tipo_ecosistema = '';
    public int $arboles_meta = 0;
    public string $fecha_inicio = '';
    public int $id_codigo_postal = 0;

    public function __construct() {
        $this->dbInstance = MySqlDataBase::getMySqlDataBaseInstance();
        $this->con = $this->dbInstance->conectar();
    }

    /**
     * Busca estado, municipio y colonias a partir de un CP (para el autocompletado)
     */
    public function buscarPorCodigoPostal(string $cp): array {
        $cpLimpio = preg_replace('/\D/', '', $cp);
        if (strlen($cpLimpio) !== 5) {
            return ['encontrado' => false, 'codigo_postal' => $cpLimpio, 'estado' => '', 'municipio' => '', 'colonias' => []];
        }

        $sql = "SELECT cp.id_codigo_postal, cp.codigo_postal, cp.colonia,
                       m.id_municipio, m.municipio, e.id_estado, e.estado
                FROM codigo_postal cp
                INNER JOIN municipio m ON cp.id_municipio = m.id_municipio
                INNER JOIN estado e ON m.id_estado = e.id_estado
                WHERE cp.codigo_postal = ?
                ORDER BY cp.colonia ASC";

        $stmt = $this->con->prepare($sql);
        if (!$stmt) return ['encontrado' => false, 'codigo_postal' => $cpLimpio, 'estado' => '', 'municipio' => '', 'colonias' => []];

        $stmt->bind_param("s", $cpLimpio);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $filas = $resultado ? $resultado->fetch_all(MYSQLI_ASSOC) : [];
        $stmt->close();

        if (empty($filas)) {
            return ['encontrado' => false, 'codigo_postal' => $cpLimpio, 'estado' => '', 'municipio' => '', 'colonias' => []];
        }

        $colonias = [];
        foreach ($filas as $fila) {
            $colonias[] = [
                'id_codigo_postal' => (int) $fila['id_codigo_postal'],
                'colonia' => $fila['colonia']
            ];
        }

        return [
            'encontrado' => true,
            'codigo_postal' => $filas[0]['codigo_postal'],
            'estado' => $filas[0]['estado'],
            'municipio' => $filas[0]['municipio'],
            'colonias' => $colonias
        ];
    }

    /**
     * Registra un proyecto: inserta ubicación y luego restauración
     */
    public function registrarProyecto(): array {
        $this->con->begin_transaction();
        try {
            // 1. Insertar ubicación
            $sqlUbi = "INSERT INTO ubicacion (id_codigo_postal, ubicacion_calle_principal, ubicacion_calle_izquierda, ubicacion_calle_derecha, ubicacion_num_exterior, ubicacion_num_interior) 
                VALUES (?, ?, ?, ?, ?, ?)";
            $stmtUbi = $this->con->prepare($sqlUbi);
            if (!$stmtUbi) throw new \Exception("Error prepare ubicacion: " . $this->con->error);
            
            $calle = $_POST['ubicacion_calle_principal'] ?? 'S/N';
            $numExt = $_POST['ubicacion_num_exterior'] ?? 'S/N';
            $calleIzq = "N/A"; 
            $calleDer = "N/A";
            $numInt = "S/N";
            $stmtUbi->bind_param("isssss", $this->id_codigo_postal, $calle, $calleIzq, $calleDer, $numExt, $numInt);
            if (!$stmtUbi->execute()) throw new \Exception("Error insert ubicacion: " . $stmtUbi->error);
            $id_ubicacion = (int) $this->con->insert_id;
            $stmtUbi->close();

            // 2. Insertar restauración
            $sql = "INSERT INTO restauracion (nombre_proyecto, tipo_ecosistema, arboles_meta, fecha_inicio, id_ubicacion) 
                    VALUES (?, ?, ?, ?, ?)";
            $stmt = $this->con->prepare($sql);
            if (!$stmt) throw new \Exception("Error prepare restauracion: " . $this->con->error);

            $stmt->bind_param("ssisi", $this->nombre_proyecto, $this->tipo_ecosistema, $this->arboles_meta, $this->fecha_inicio, $id_ubicacion);
            if (!$stmt->execute()) throw new \Exception("Error insert restauracion: " . $stmt->error);
            $id = (int) $this->con->insert_id;
            $stmt->close();

            $this->con->commit();
            return ["ok" => true, "id" => $id, "id_ubicacion" => $id_ubicacion];
        } catch (\Throwable $e) {
            $this->con->rollback();
            error_log("Error registrarProyecto: " . $e->getMessage());
            return ["ok" => false, "error" => $e->getMessage()];
        }
    }

    /**
     * Lista todos los proyectos (opcional, útil para una vista de listado)
     */
    public function consultarTodos(): array {
        // Traemos el id_usuario del dueño desde usuario_voluntariado
        $sql = "SELECT r.id_restauracion, r.nombre_proyecto, r.tipo_ecosistema, r.arboles_meta, r.fecha_inicio,
                       cp.codigo_postal, cp.colonia, m.municipio, e.estado,
                       uv.id_usuario AS id_duenio
                FROM restauracion r
                INNER JOIN ubicacion u ON r.id_ubicacion = u.id_ubicacion
                INNER JOIN codigo_postal cp ON u.id_codigo_postal = cp.id_codigo_postal
                INNER JOIN municipio m ON cp.id_municipio = m.id_municipio
                INNER JOIN estado e ON m.id_estado = e.id_estado
                LEFT JOIN usuario_voluntariado uv ON r.id_restauracion = uv.id_voluntariado
                ORDER BY r.id_restauracion DESC";
        $res = $this->con->query($sql);
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }
    /**
        Eliminar un proyecto y ubicacion asociada
    **/
    public function eliminarProyecto(int $id_restauracion): bool {
        $this->con->begin_transaction();
        try {
            // 1. Obtenemos el id_ubicacion antes de borrar
            $stmt = $this->con->prepare("SELECT id_ubicacion FROM restauracion WHERE id_restauracion = ?");
            $stmt->bind_param("i", $id_restauracion);
            $stmt->execute();
            $res = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (!$res) return false;
            $id_ubicacion = $res['id_ubicacion'];

            // 2. Borramos el proyecto
            $stmt = $this->con->prepare("DELETE FROM restauracion WHERE id_restauracion = ?");
            $stmt->bind_param("i", $id_restauracion);
            $stmt->execute();
            $stmt->close();

            // 3. Borramos la ubicación (para no dejar basura)
            $stmt = $this->con->prepare("DELETE FROM ubicacion WHERE id_ubicacion = ?");
            $stmt->bind_param("i", $id_ubicacion);
            $stmt->execute();
            $stmt->close();

            $this->con->commit();
            return true;
        } catch (\Throwable $e) {
            $this->con->rollback();
            return false;
        }
    }

    /**
     * Obtiene los datos de un proyecto por su ID (Para llenar el formulario de edición)
     */
    public function obtenerProyecto(int $id_restauracion): array {
        $sql = "SELECT r.*, u.id_codigo_postal, u.ubicacion_calle_principal, u.ubicacion_num_exterior 
                FROM restauracion r
                INNER JOIN ubicacion u ON r.id_ubicacion = u.id_ubicacion
                WHERE r.id_restauracion = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("i", $id_restauracion);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $res ?: [];
    }

    // Actualizar un proyecto y su ubicación
    public function actualizarProyecto(int $id_restauracion): array {
        $this->con->begin_transaction();
        try {
            $actual = $this->obtenerProyecto($id_restauracion);
            if (empty($actual)) throw new \Exception("Proyecto no encontrado");
            $id_ubicacion = (int)$actual['id_ubicacion'];

            // Actualizar ubicación
            $sqlUbi = "UPDATE ubicacion SET id_codigo_postal = ?, ubicacion_calle_principal = ?, ubicacion_num_exterior = ? WHERE id_ubicacion = ?";
            $stmt = $this->con->prepare($sqlUbi);
            $calle = $_POST['ubicacion_calle_principal'] ?? 'S/N';
            $numExt = $_POST['ubicacion_num_exterior'] ?? 'S/N';
            $stmt->bind_param("issi", $this->id_codigo_postal, $calle, $numExt, $id_ubicacion);
            $stmt->execute();
            $stmt->close();

            // Actualizar restauración
            $sql = "UPDATE restauracion SET nombre_proyecto = ?, tipo_ecosistema = ?, arboles_meta = ?, fecha_inicio = ? WHERE id_restauracion = ?";
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param("ssisi", $this->nombre_proyecto, $this->tipo_ecosistema, $this->arboles_meta, $this->fecha_inicio, $id_restauracion);
            $stmt->execute();
            $stmt->close();

            $this->con->commit();
            return ["ok" => true];
        } catch (\Throwable $e) {
            $this->con->rollback();
            return ["ok" => false, "error" => $e->getMessage()];
        }
    }
        // Verifica si un usuario es el propietario de un proyecto
    public function esPropietario(int $id_restauracion, int $idUsuario): bool {
        $sql = "SELECT uv.id_usuario 
                FROM usuario_voluntariado uv
                WHERE uv.id_voluntariado = ? AND uv.id_usuario = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("ii", $id_restauracion, $idUsuario);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return (bool)$res;
    }
}
