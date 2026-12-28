<?php
require_once __DIR__ . '/auth.php';
exigirPost();
require_once '../model/AccesoBD.php';

if (isset($_POST['codigo'], $_POST['admin'], $_POST['activo'])) {
    $codigo = $_POST['codigo'];
    $admin = $_POST['admin'];
    $activo = $_POST['activo'];

    AccesoBD::actualizarEstadoUsuario($codigo, $admin, $activo);
}

header('Location: ../control/ListarUsuarios.php?estado=ok');
exit;
