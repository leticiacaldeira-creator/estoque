<?php

// Impede que o navegador leia um texto comum como código
function e(string|int|null $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

// Lê um campo de texto enviado por POST
function post(string $campo): string
{
    $valor = $_POST[$campo] ?? '';
    // Texto que não é UTF-8 válido é descartado (o MySQL recusaria)
    return is_string($valor) && mb_check_encoding($valor, 'UTF-8') ? trim($valor) : '';
}

// Converte para inteiro dentro do intervalo, ou null se for inválido
function inteiro(mixed $valor, int $min = 0, int $max = 1000000): ?int
{
    $numero = filter_var($valor, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => $min, 'max_range' => $max],
    ]);
    return $numero === false ? null : $numero;
}

// Redireciona o navegador para outra página e encerra o script
function redirecionar(string $pagina): never
{
    header('Location: ' . $pagina);
    exit;
}

// Mensagem exibida uma única vez na próxima página
function mensagem(string $texto, string $tipo = 'sucesso'): void
{
    $_SESSION['mensagem'] = ['texto' => $texto, 'tipo' => $tipo];
}

// Garante que o usuário esteja autenticado antes de acessar a página
function exigir_login(): void
{
    if (empty($_SESSION['usuario_id'])) {
        redirecionar('login.php');
    }
}

// Proteção contra CSRF (Cross-Site Request Forgery)
// Incluir dentro de todo <form>

// Retorna o <input> oculto com o token CSRF
function campo_csrf(): string
{
    return '<input type="hidden" name="csrf" value="' . token_csrf() . '">';
}

// Gerar token CSRF
function token_csrf(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

// Validar token CSRF
function validar_csrf(): void
{
    if (!hash_equals(token_csrf(), post('csrf'))) {
        http_response_code(403);
        exit('Requisição inválida. Volte, atualize a página e tente novamente.');
    }
}