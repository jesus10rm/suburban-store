<?php
require_once __DIR__ . '/auth.php';
exigirPost();
require_once('../model/AccesoBD.php');

$codigo = $_POST['codigo'] ?? null;

if ($codigo) {
    AccesoBD::eliminarProducto($codigo);
    header("Location: ../control/ListarProductos.php?estado=del");
} else {
    echo "Código de producto no proporcionado.";
}
