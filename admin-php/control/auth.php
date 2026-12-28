<?php
// Control de acceso común a todas las páginas privadas del panel.
session_set_cookie_params(['httponly' => true, 'samesite' => 'Strict']);
session_start();

// Las acciones que modifican datos solo admiten POST.
function exigirPost()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Método no permitido');
    }
}

if (!isset($_SESSION['usuario'])) {
    header('Location: Login.php');
    exit;
}
