<?php
require_once __DIR__ . '/auth.php';
exigirPost();
require_once('../model/AccesoBD.php');

$codigo = $_POST['codigo'] ?? null;
$estado = $_POST['estado'] ?? null;

if ($codigo && $estado) {
    $resultado = AccesoBD::cambiarEstadoPedido($codigo, $estado);
    if ($resultado) {
        echo "Estado del pedido $codigo actualizado a código $estado";
    } else {
        echo "Error al actualizar el estado del pedido";
    }
} else {
    echo "Faltan datos";
}
