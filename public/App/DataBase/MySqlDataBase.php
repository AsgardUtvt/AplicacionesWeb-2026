<?php
namespace App\DataBase;

use mysqli;
use App\Interfaces\DataBaseInterface;

class MySqlDataBase implements DataBaseInterface {

    private string $host;
    private string $db ;
    private string $user;
    private string $pass;
    private int $port;
    private ?mysqli $con = null;

    // Generamos un sigleton
    private static ?self $instance = null;

    private function __construct(){
        $this->host = $_ENV['HOST'] ?? '' ;
        $this->db = $_ENV['DATABASE'] ?? '';
        $this->user = $_ENV['USER']?? '';
        $this->pass = $_ENV['PASS']?? '';
        $this->port = (int)($_ENV['PORT']?? '');
    }

    private function iniciarConexion(){
        $this->con = new mysqli($this->host, $this->user, $this->pass, $this->db, $this->port);
        if($this->con->connect_error){
            throw new \Exception("Error de conexión: " . $this->con->connect_error);
        }
    }

    private function __clone(){
    }

    public function __wakeup(){
    }

    public static function getMySqlDataBaseInstance(): self{
        if(self::$instance === null){
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function conectar(): mysqli
    {
        if ($this->con !== null) {
            return $this->con;
        }

        $this->con = new mysqli($this->host, $this->user, $this->pass, $this->db, $this->port);
        
        if ($this->con->connect_error) {
            // excepción
            throw new \Exception("Error de conexión a la BD: " . $this->con->connect_error);
        }
        
        // Forzar UTF-8 para evitar los caracteres raros (MÃ©xico)
        $this->con->set_charset("utf8mb4");
        
        return $this->con;
    }

    public function desconectar(): void
    {
        if($this->con != null){$this->con->close(); $this->con = null;}
    }

    public function __destruct()
    {
        $this->desconectar();
    }

}
