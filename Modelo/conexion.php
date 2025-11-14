<?php
// Clase encargada de manejar la conexión a la base de datos usando PDO
class DB {
    // Propiedades de configuración de la BD
    private $host = "localhost";
    private $db   = "productosdb";
    private $user = "root";
    private $pass = "";
    private $charset = "utf8mb4";

    // Propiedad donde se guardará la instancia de PDO
    private $pdo;
    // Patrón Singleton: solo habrá una instancia de DB
    private static $instance = null;

    // Constructor privado para evitar que se pueda instanciar la clase desde fuera
    private function __construct() {
        // Cadena de conexión (DSN)
        $dsn = "mysql:host=".$this->host.";dbname=".$this->db.";charset=".$this->charset;

        // Opciones de configuración para PDO
        $options = [
            // Lanzar excepciones cuando ocurra un error
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            // Devolver los resultados como arreglo asociativo
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];

        // Crear la conexión PDO
        $this->pdo = new PDO($dsn, $this->user, $this->pass, $options);
    }

    // Método estático para obtener la conexión activa
    public static function getConexion() {
        // Si aún no existe una instancia, la creamos
        if (self::$instance === null) {
            self::$instance = new DB();
        }
        // Retornamos el objeto PDO para ejecutar consultas
        return self::$instance->pdo;
    }
}
