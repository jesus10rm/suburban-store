<?php
require_once __DIR__ . '/auth.php';

if (isset($_SESSION['usuario'])) {
    include_once '../view/Panel.php';
} else {
    header("Location: Login.php");
}

?>