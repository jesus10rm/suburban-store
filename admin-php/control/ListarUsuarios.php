<?php
require_once __DIR__ . '/auth.php';
    require_once('../model/AccesoBD.php');


	if (isset($_SESSION['usuario'])) {
    
    	$usuarios = AccesoBD::obtenerListadoUsuarios();
    
    	$_REQUEST['listado-usuarios']=$usuarios;
    	
    	include_once '../view/ListadoUsuarios.php';
	} else {
    	header("Location: Login.php");
	}
      
?>