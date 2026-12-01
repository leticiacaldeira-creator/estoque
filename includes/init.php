<?php

//Carregado no inicio de todas as páginas
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/conexao.php';
require_once __DIR__ . '/funcoes.php';

session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'use_strict_mode' => true,
]);

// Conexão PDO com Banco de Dados
$pdo = conectar();