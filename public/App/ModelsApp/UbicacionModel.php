<?php
namespace App\ModelsApp;

use App\DataBase\MySqlDataBase;

class UbicacionModel
{

    private $id_ubicacion;
    private $con;

    function __construct()
    {
        $this->con = MySqlDataBase::getMySqlDataBaseInstance()->conectar();
    }


    public function getIdUbicacion()
    {
        return $this->id_ubicacion;
    }

    public function insertar_ubicacion(string $calle_principal, string $calle_izquierda, string $calle_derecha, string $num_exteiror, string $num_interior, string $id_codigo_postal)
    {
        $sql = 
            "
INSERT INTO ubicacion 
(
    id_codigo_postal,
    ubicacion_calle_principal,
    ubicacion_calle_izquierda,
    ubicacion_calle_derecha,
    ubicacion_num_exterior,
    ubicacion_num_interior
) 
VALUES
(
    ?,
    ?,
    ?,
    ?,
    ?,
    ?
) 
";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("isssss",
            $calle_principal,
            $calle_izquierda,
            $calle_derecha,
            $num_exteiror,
            $num_interior
        );
        $stmt->execute();
        $this->id_ubicacion = $stmt->insert_id;
        $stmt->close();
    }

    public function update_ubicacion()
    {
        $sql = "
UPDATE ubicacion
SET id_codigo_postal = ?,
    ubicacion_calle_principal = ?,
    ubicacion_calle_izquierda = ?,
    ubicacion_calle_derecha = ?,
    ubicacion_num_exterior = ?,
    ubicacion_num_interior = ?
WHERE id_ubicacion = ?;
";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("isssss",
            $calle_principal,
            $calle_izquierda,
            $calle_derecha,
            $num_exteiror,
            $num_interior
        );
        $stmt->execute();
        $this->id_ubicacion = $stmt->insert_id;
        $stmt->close();

    }
}
