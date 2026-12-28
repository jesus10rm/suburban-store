<?php
require_once __DIR__ . '/auth.php';
exigirPost();
require_once('../model/AccesoBD.php');

$codigo = $_POST['codigo'] ?? null;

if ($codigo) {
    AccesoBD::eliminarPedido($codigo);
    header("Location: ../control/ListarPedidos.php?estado=del");
} else {
    echo "Código de pedido no proporcionado.";
}
