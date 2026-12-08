<?php 
namespace App\Services;

use App\DataBase\MySqlDataBase;

class GeneralServices{


    private static function getCon()
    {
        return MySqlDataBase::getMySqlDataBaseInstance()->conectar();
    }

    public static function PasswordHash(string $password): string
    {
        /*
         Fucnio para retornar una contraseña encriptada.
         */
        $passrowdHash = password_hash($password, PASSWORD_ARGON2I);
        return $passrowdHash;
    }

    public static function VerificatePasswordHash(string $password, string $dbPassword): bool 
    {
        /*
         Funcion que retorna un bool cuando se verifica la contraseña
         */
        return password_verify($password, $dbPassword);
    }

    public static function obtener_tipos_usuario(){
        $con = self::getCon();
        $sql = "SELECT tu.tipo_usuario FROM  tipo_usuario tu;";
        $stmt = $con->prepare($sql);
        $stmt->execute();
        $resulado = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $resulado;
    }

    public static function obtener_id_tipo_usuario(string $tipo_usuario){
        $con = self::getCon();
        $sql = "SELECT tu.id_tipo_usuario FROM  tipo_usuario tu WHERE BINARY tu.tipo_usuario = ?;";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("s", $tipo_usuario);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();
        return $result;
    }

    public static function obtener_estados(){
        $con = self::getCon();
        $sql = "SELECT e.estado FROM estado e;";
        $stmt = $con->prepare($sql);
        $stmt->execute();
        $resulado = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $resulado;
    }

    public static function obtener_id_estado(string $estado){
        $con = self::getCon();
        $sql = "SELECT e.id_estado FROM estado e WHERE BINARY e.estado = ?;";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("s", $estado);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();
        return $result;
    }

    public static function imagenBase64($imagen)
    {
        $base64 = base64_encode($imagen);
        return $base64;
    }
}
?>
