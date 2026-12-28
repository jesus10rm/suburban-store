<?php
require_once('../model/AccesoBD.php');

session_set_cookie_params(['httponly' => true, 'samesite' => 'Strict']);
session_start();

if (isset($_SESSION['usuario'])) {
    header("Location: Panel.php");
    exit;
}

if (isset($_POST['p_usuario'], $_POST['p_clave'])) {
    if (AccesoBD::comprobarUsuarioAdmin($_POST['p_usuario'], $_POST['p_clave'])) {
        session_regenerate_id(true);
        $_SESSION['usuario'] = $_POST['p_usuario'];
        header("Location: Panel.php");
        exit;
    }
    // Mismo mensaje para todos los fallos, para no revelar qué usuarios existen.
    $_REQUEST['msg'] = 'Error: usuario y/o clave incorrectos';
    $_REQUEST['a_usuario'] = $_POST['p_usuario'];
}

include_once '../view/LoginForm.php';
