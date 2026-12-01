<?php
require __DIR__ . '/includes/init.php';
exigir_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validar_csrf();

    $consulta = $pdo->prepare('DELETE FROM produtos WHERE id = ?');
    $consulta->execute([inteiro(post('id'), 1, PHP_INT_MAX)]);

    if ($consulta->rowCount()) {
        mensagem('Produto excluído.');
    } else {
        mensagem('Produto não encontrado.', 'erro');
    }
}

redirecionar('index.php');