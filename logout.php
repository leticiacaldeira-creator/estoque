<?php
require __DIR__ . '/includes/init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validar_csrf();
    $_SESSION = [];
    session_destroy();
}

redirecionar('login.php');