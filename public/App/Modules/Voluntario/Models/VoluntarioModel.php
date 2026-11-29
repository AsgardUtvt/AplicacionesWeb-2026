<?php
namespace App\Modules\Voluntario\Models;

use App\DataBase\MySqlDataBase;
use mysqli;

class VoluntarioModel {
    private MySqlDataBase $dbInstance;
    private mysqli $con;

    // Atributos
    public string $nombre = '';
    public string $email = '';
    public int $id_codigo_postal = 0;

    public function __construct() {
        $this->dbInstance = MySqlDataBase::getMySqlDataBaseInstance();
        $this->con = $this->dbInstance->conectar();
    }

    /**
     * Registra un voluntario
     */
    public function registrarVoluntario(): bool {
        $sql = "INSERT INTO voluntario (nombre, email, id_codigo_postal) VALUES (?, ?, ?)";
        $stmt = $this->con->prepare($sql);
        if (!$stmt) return false;
        $stmt->bind_param("ssi", $this->nombre, $this->email, $this->id_codigo_postal);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    /**
     * Lista todos los voluntarios (opcional)
     */
    public function consultarTodos(): array {
        $sql = "SELECT v.id_voluntario, v.nombre, v.email, cp.colonia, cp.codigo_postal, m.municipio, e.estado
                FROM voluntario v
                INNER JOIN codigo_postal cp ON v.id_codigo_postal = cp.id_codigo_postal
                INNER JOIN municipio m ON cp.id_municipio = m.id_municipio
                INNER JOIN estado e ON m.id_estado = e.id_estado
                ORDER BY v.id_voluntario DESC";
        $res = $this->con->query($sql);
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }

    /**
     * Obtiene voluntarios cerca de un proyecto usando la fórmula de Haversine.
     * @param int $id_proyecto ID del proyecto de restauración
     * @param float $radio_km Radio de búsqueda en kilómetros (por defecto 10 km)
     */
    public function obtenerVoluntariosCerca(int $id_proyecto, float $radio_km = 10.0): array {
        // 1. Obtener coordenadas del proyecto
        $sqlProy = "SELECT m.latitud AS lat_proy, m.longitud AS lon_proy
                    FROM restauracion r
                    INNER JOIN ubicacion u ON r.id_ubicacion = u.id_ubicacion
                    INNER JOIN codigo_postal cp ON u.id_codigo_postal = cp.id_codigo_postal
                    INNER JOIN municipio m ON cp.id_municipio = m.id_municipio
                    WHERE r.id_restauracion = ?";
        $stmt = $this->con->prepare($sqlProy);
        if (!$stmt) return [];
        $stmt->bind_param("i", $id_proyecto);
        $stmt->execute();
        $proy = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$proy || $proy['lat_proy'] === null || $proy['lon_proy'] === null) {
            return [];
        }

        $lat = (float) $proy['lat_proy'];
        $lon = (float) $proy['lon_proy'];

        // 2. Fórmula de Haversine: distancia en km entre proyecto y cada voluntario
        $sql = "SELECT v.id_voluntario, v.nombre, v.email,
                       cp.colonia, cp.codigo_postal, m.municipio, e.estado,
                       (6371 * acos(
                           cos(radians(?)) * cos(radians(m.latitud)) *
                           cos(radians(m.longitud) - radians(?)) +
                           sin(radians(?)) * sin(radians(m.latitud))
                       )) AS distancia_km
                FROM voluntario v
                INNER JOIN codigo_postal cp ON v.id_codigo_postal = cp.id_codigo_postal
                INNER JOIN municipio m ON cp.id_municipio = m.id_municipio
                INNER JOIN estado e ON m.id_estado = e.id_estado
                WHERE m.latitud IS NOT NULL AND m.longitud IS NOT NULL
                HAVING distancia_km <= ?
                ORDER BY distancia_km ASC";

        $stmt = $this->con->prepare($sql);
        if (!$stmt) return [];
        $stmt->bind_param("dddd", $lat, $lon, $lat, $radio_km);
        $stmt->execute();
        $resultado = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $resultado;
    }
}
