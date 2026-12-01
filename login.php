<?php
require __DIR__ . '/includes/init.php';

if (!empty($_SESSION['usuario_id'])) {
    redirecionar('index.php');
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validar_csrf();

    $consulta = $pdo->prepare('SELECT id, usuario, senha FROM usuarios WHERE usuario = ?');
    $consulta->execute([post('usuario')]);
    $usuario = $consulta->fetch();

    // A senha não passa pelo trim do post()
    $senha = is_string($_POST['senha'] ?? null) ? $_POST['senha'] : '';

    if ($usuario && password_verify($senha, $usuario['senha'])) {
        session_regenerate_id(true);
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario'] = $usuario['usuario'];
        redirecionar('index.php');
    }

    $erro = 'Usuário ou senha inválidos.';
}

$titulo = 'Entrar';
require __DIR__ . '/includes/header.php';
?>

<div class="login-box">
    <form method="post" class="formulario">
        <?= campo_csrf() ?>
        <label>Usuário
            <input type="text" name="usuario" value="<?= e(post('usuario')) ?>" required autofocus>
        </label>
        <label>Senha
            <input type="password" name="senha" required>
        </label>
        <button type="submit">Entrar</button>
    </form>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>