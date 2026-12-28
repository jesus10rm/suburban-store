<?php
// Escapa un valor antes de escribirlo en el HTML (evita XSS).
function e($valor)
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}
