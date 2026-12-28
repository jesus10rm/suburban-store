<?php
require_once __DIR__ . '/auth.php';
exigirPost();

require_once('../model/AccesoBD.php');

$codigo =    $_POST['codigo'] ?? null;
$nombre =    $_POST['nombre'] ?? null;
$apellidos = $_POST['apellidos'] ?? null;
$domicilio = $_POST['domicilio'] ?? null;
$poblacion = $_POST['poblacion'] ?? null;
$provincia = $_POST['provincia'] ?? null;
$cp =        $_POST['cp'] ?? null;
$telefono =  $_POST['telefono'] ?? null;

if ($codigo && $nombre && $apellidos && $domicilio && $poblacion && $provincia && $cp && $telefono) {
    AccesoBD::actualizarUsuario($codigo, $nombre, $apellidos, $domicilio, $poblacion, $provincia, $cp, $telefono);
    header("Location: ../control/ListarUsuarios.php?estado=ok");
} else {
    echo "Faltan datos para actualizar el usuario.";
}
