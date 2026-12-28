<?php
require_once __DIR__ . '/auth.php';
exigirPost();

require_once('../model/AccesoBD.php');

$codigo      = $_POST['codigo']      ?? null;
$nombre      = $_POST['nombre']      ?? null;
$descripcion = $_POST['descripcion'] ?? null;
$precio      = $_POST['precio']      ?? null;
$existencias = $_POST['existencias'] ?? null;
$imagen      = $_POST['imagen']      ?? null;
$categoria   = $_POST['categoria']   ?? null;

if ($codigo && $nombre && $descripcion && $precio !== null && $existencias !== null && $imagen && $categoria) {
    AccesoBD::actualizarProducto($codigo, $nombre, $descripcion, $precio, $existencias, $imagen, $categoria);
    header("Location: ../control/ListarProductos.php?estado=ok");
} else {
    echo "Faltan datos para actualizar el producto.";
}
