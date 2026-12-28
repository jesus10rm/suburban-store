<?php
require_once __DIR__ . '/auth.php';
require_once('../model/AccesoBD.php');


if (isset($_SESSION['usuario'])) {

	$nombre = $_GET['nombre'] ?? '';
	$descripcion = $_GET['descripcion'] ?? '';

	$productos = AccesoBD::obtenerProductosFiltrados($nombre, $descripcion);
	$categorias = AccesoBD::obtenerListadoCategorias();

	$_REQUEST['listado-productos'] = $productos;
	$_REQUEST['listado-categorias'] = $categorias;

	include_once '../view/ListadoProductos.php';
} else {
	header("Location: Login.php");
}

?>