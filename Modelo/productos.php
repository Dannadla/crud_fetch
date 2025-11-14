<?php
// Incluimos la clase de conexión
require_once "conexion.php";

// Clase que representa la entidad Producto y sus operaciones
class Producto {
    // Atributos públicos del producto (coinciden con las columnas de la tabla)
    public $id;
    public $codigo;
    public $producto;
    public $precio;
    public $cantidad;

    // Conexión PDO
    private $pdo;

    // En el constructor, obtenemos la conexión a la BD
    public function __construct() {
        $this->pdo = DB::getConexion();
    }

    // Método para validar los datos del producto
    public function validar() {
        // Arreglo para guardar los mensajes de error por campo
        $errors = [];

        // Validación de código
        if (empty($this->codigo)) {
            $errors['codigo'] = "El código es obligatorio";
        }

        // Validación de nombre de producto
        if (empty($this->producto)) {
            $errors['producto'] = "El nombre del producto es obligatorio";
        }

        // Validación de precio (que sea numérico y no negativo)
        if ($this->precio === "" || !is_numeric($this->precio) || $this->precio < 0) {
            $errors['precio'] = "Precio inválido";
        }

        // Validación de cantidad (que sea entero y no negativo)
        if ($this->cantidad === "" || !ctype_digit(strval($this->cantidad)) || $this->cantidad < 0) {
            $errors['cantidad'] = "Cantidad inválida";
        }

        // Retornamos el array de errores (vacío si todo está bien)
        return $errors;
    }

    // Método para insertar un producto nuevo en la BD
    public function guardar() {
        // Consulta preparada con parámetros nombrados
        $sql = "INSERT INTO productos(codigo, producto, precio, cantidad)
                VALUES(:codigo, :producto, :precio, :cantidad)";
        $stmt = $this->pdo->prepare($sql);

        // Ejecutamos la sentencia enviando los valores a los parámetros
        return $stmt->execute([
            ':codigo'   => $this->codigo,
            ':producto' => $this->producto,
            ':precio'   => $this->precio,
            ':cantidad' => $this->cantidad
        ]);
    }

    // Método para actualizar un producto existente
    public function editar() {
        $sql = "UPDATE productos 
                SET codigo=:codigo, producto=:producto, precio=:precio, cantidad=:cantidad
                WHERE id=:id";
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':codigo'   => $this->codigo,
            ':producto' => $this->producto,
            ':precio'   => $this->precio,
            ':cantidad' => $this->cantidad,
            ':id'       => $this->id
        ]);
    }

    // Método para buscar un producto por su código
    public function buscarPorCodigo($codigo) {
        $sql = "SELECT * FROM productos WHERE codigo = :codigo";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':codigo' => $codigo]);

        // Retornamos un solo registro (o false si no existe)
        return $stmt->fetch();
    }

    // Método para obtener todos los productos
    public function listar() {
        $sql = "SELECT * FROM productos";
        $stmt = $this->pdo->query($sql);

        // Retornamos todos los registros en un arreglo
        return $stmt->fetchAll();
    }
}
