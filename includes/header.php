<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?> - Controle de Estoque</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php if (!empty($_SESSION['usuario_id'])): ?>
    <header>
        <nav>
            <div class="nav-links">
                <a href="index.php">Produtos</a>
                <a href="produto.php">Novo produto</a>
                <a href="historico.php">Histórico</a>
            </div>
            <form method="post" action="logout.php">
                <?= campo_csrf() ?>
                <span><?= e($_SESSION['usuario']) ?></span>
                <button type="submit">Sair</button>
            </form>
        </nav>
    </header>
<?php endif; ?>
<main>
    <h1><?= e($titulo) ?></h1>

    <?php if (isset($_SESSION['mensagem'])): ?>
        <p class="aviso <?= e($_SESSION['mensagem']['tipo']) ?>"><?= e($_SESSION['mensagem']['texto']) ?></p>
        <?php unset($_SESSION['mensagem']); ?>
    <?php endif; ?>

    <?php if (!empty($erro)): ?>
        <p class="aviso erro"><?= e($erro) ?></p>
    <?php endif; ?>