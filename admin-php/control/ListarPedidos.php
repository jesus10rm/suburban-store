<?php
require_once __DIR__ . '/auth.php';
require_once('../model/AccesoBD.php');

if (isset($_SESSION['usuario'])) {

    $usuario = $_GET['usuario'] ?? '';
    $fecha = $_GET['fecha'] ?? '';
    $fechaOp = $_GET['fecha_op'] ?? 'eq';
    $producto = $_GET['producto'] ?? '';

    $pedidos = AccesoBD::obtenerPedidosFiltrados($usuario, $fecha, $fechaOp, $producto);
    $detallesPorPedido = AccesoBD::obtenerDetallesTodosPedidos();
    $usuariosDisponibles = AccesoBD::obtenerUsuariosConPedidos();
    $productosDisponibles = AccesoBD::obtenerProductosConPedidos();

    $_REQUEST['listado-pedidos'] = $pedidos;
    $_REQUEST['detalles-por-pedido'] = $detallesPorPedido;
    $_REQUEST['usuarios-disponibles'] = $usuariosDisponibles;
    $_REQUEST['productos-disponibles'] = $productosDisponibles;

    include_once '../view/ListadoPedidos.php';
} else {
    header("Location: Login.php");
}
