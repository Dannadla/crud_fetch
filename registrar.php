<?php
// Indicamos que la respuesta será JSON
header("Content-Type: application/json");

// Incluimos el modelo de productos
require_once "Modelo/Productos.php";

// Estructura base de la respuesta
$response = [
    "success" => false,  // Indica si la operación fue exitosa
    "message" => "",     // Mensaje para el usuario
    "accion"  => "",     // Acción que se ejecutó (Guardar, Modificar, etc.)
    "errors"  => []      // Errores de validación (si los hay)
];

try {
    // Obtenemos la acción enviada desde JavaScript (Fetch)
    $accion = isset($_POST['Accion']) ? $_POST['Accion'] : '';

    // Instanciamos la clase Producto
    $producto = new Producto();

    // Cargamos los valores recibidos en los atributos del objeto
    $producto->id       = $_POST['id']       ?? null;
    $producto->codigo   = $_POST['codigo']   ?? '';
    $producto->producto = $_POST['producto'] ?? '';
    $producto->precio   = $_POST['precio']   ?? '';
    $producto->cantidad = $_POST['cantidad'] ?? '';

    // Usamos switch para decidir qué operación ejecutar según 'Accion'
    switch ($accion) {
        case "Guardar":
            // Validar datos antes de guardar
            $errors = $producto->validar();
            if (!empty($errors)) {
                // Si hay errores de validación, los devolvemos
                $response['errors']  = $errors;
                $response['message'] = "Hay errores de validación";
            } else {
                // Si no hay errores, intentamos guardar
                if ($producto->guardar()) {
                    $response['success'] = true;
                    $response['accion']  = "Guardar";
                    $response['message'] = "Producto guardado correctamente";
                } else {
                    $response['message'] = "No se pudo guardar el producto";
                }
            }
            break;

        case "Modificar":
            // Validar datos antes de modificar
            $errors = $producto->validar();
            if (!empty($errors)) {
                $response['errors']  = $errors;
                $response['message'] = "Hay errores de validación";
            } else {
                // Intentar actualizar el registro
                if ($producto->editar()) {
                    $response['success'] = true;
                    $response['accion']  = "Modificar";
                    $response['message'] = "Producto actualizado correctamente";
                } else {
                    $response['message'] = "No se pudo actualizar el producto";
                }
            }
            break;

        case "Buscar":
            // Buscar producto por código
            $codigo = $_POST['codigo'] ?? '';
            $data = $producto->buscarPorCodigo($codigo);

            if ($data) {
                $response['success'] = true;
                $response['accion']  = "Buscar";
                $response['data']    = $data; // Devolvemos los datos del producto
            } else {
                $response['message'] = "Producto no encontrado";
            }
            break;

        case "Listar":
            // Obtener todos los productos
            $data = $producto->listar();
            $response['success'] = true;
            $response['accion']  = "Listar";
            $response['data']    = $data; // Devolvemos la lista completa
            break;

        default:
            // Si la acción no es válida
            $response['message'] = "Acción no válida";
    }

} catch (Exception $e) {
    // Si ocurre una excepción, la capturamos y mandamos el mensaje de error
    $response['message'] = "Error: " . $e->getMessage();
}

// Enviamos la respuesta en formato JSON al front-end (Fetch)
echo json_encode($response);
