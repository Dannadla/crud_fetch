📝 README.md — CRUD con Fetch + PHP OOP + MySQL

Autores:

Danna Dawkins – 8-1010-1542

Juan Botacio – 8-1011-560

📌 CRUD – API Fetch + PHP OOP + MySQL

Este proyecto implementa un sistema CRUD sencillo para gestionar productos utilizando:

HTML + Bootstrap

JavaScript (Fetch API)

SweetAlert2 para mensajes

PHP orientado a objetos

MySQL + PDO

Respuestas en formato JSON

Switch en PHP y JavaScript, como lo solicita el laboratorio

El formulario permite guardar, editar, buscar y listar productos de forma dinámica sin recargar la página.

📂 Estructura del Proyecto
crud_fetch/
 ├── index.html
 ├── script.js
 ├── registrar.php
 └── Modelo/
       ├── conexion.php
       └── Productos.php

🗄️ Base de Datos

Crear la base de datos:

CREATE DATABASE productosdb;


Crear la tabla:

CREATE TABLE productos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  codigo   VARCHAR(20) NOT NULL,
  producto VARCHAR(100) NOT NULL,
  precio   DECIMAL(10,2) NOT NULL,
  cantidad INT NOT NULL
);


⚠️ Todos los campos son obligatorios según la rúbrica del laboratorio.

⚙️ Descripción de los Archivos
Modelo/conexion.php

Clase DB que maneja la conexión a MySQL usando PDO (patrón Singleton).

Modelo/Productos.php

Clase Producto con:

Atributos públicos

Validaciones

Métodos: guardar, editar, buscarPorCodigo, listar

registrar.php

Controlador central que:

Recibe $_POST

Ejecuta switch($_POST['Accion'])

Devuelve JSON con: success, message, accion, errors, data

index.html

Formulario con Bootstrap que permite ingresar:

Código

Producto

Precio

Cantidad

Incluye botones Guardar, Actualizar, Cancelar, y una tabla para listar los productos.

script.js

Lógica de:

Captura de eventos

Envío de datos con Fetch + FormData

Manejo de respuestas

SweetAlert2

Llamados: Guardar, Modificar, Listar, Cargar datos para edición

🚀 Cómo Ejecutarlo

Instalar XAMPP o WAMP.

Colocar el proyecto dentro de:

C:\xampp\htdocs\crud_fetch\


Iniciar Apache y MySQL.

Crear la base de datos y tabla.

Abrir en el navegador:

http://localhost/crud_fetch/

🧪 Funciones Completadas

✔ Guardar producto
✔ Editar producto
✔ Buscar por código
✔ Listar productos
✔ Validaciones en PHP
✔ Respuestas JSON
✔ SweetAlert2
✔ Switch en PHP y JS
✔ Bootstrap para diseño
✔ Código comentado y organizado

Totalmente alineado con la rúbrica del laboratorio (100 pts).

📜 Autores

Danna Dawkins – 8-1010-1542

Juan Botacio – 8-1011-560
