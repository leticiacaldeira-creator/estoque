<?php
// Entrada e saída de estoque
require __DIR__ . '/includes/init.php';
exigir_login();

$id = inteiro($_GET['id'] ?? null, 1, PHP_INT_MAX);
$consulta = $pdo->prepare('SELECT * FROM produtos WHERE id = ?');
$consulta->execute([$id]);
$produto = $consulta->fetch();

if (!$produto) {
    mensagem('Produto não encontrado.', 'erro');
    redirecionar('index.php');
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validar_csrf();

    $tipo = post('tipo');
    $quantidade = inteiro(post('quantidade'), 1);

    if (!in_array($tipo, ['entrada', 'saida'], true)) {
        $erro = 'Escolha entrada ou saída.';
    } elseif ($quantidade === null) {
        $erro = 'A quantidade deve ser um número inteiro entre 1 e 1.000.000.';
    } else {
        // Transação: o saldo e o histórico são gravados juntos, ou nada é gravado
        $pdo->beginTransaction();

        // FOR UPDATE trava a linha para duas saídas simultâneas não deixarem o estoque negativo
        $consulta = $pdo->prepare('SELECT quantidade FROM produtos WHERE id = ? FOR UPDATE');
        $consulta->execute([$id]);
        $atual = $consulta->fetchColumn();

        if ($atual === false) {
            $pdo->rollBack();
            mensagem('Produto não encontrado.', 'erro');
            redirecionar('index.php');
        }

        $novo = $tipo === 'entrada' ? $atual + $quantidade : $atual - $quantidade;

        if ($novo < 0) {
            $pdo->rollBack();
            $produto['quantidade'] = $atual;
            $erro = 'Estoque insuficiente para essa saída.';
        } else {
            $pdo->prepare('UPDATE produtos SET quantidade = ? WHERE id = ?')
                ->execute([$novo, $id]);

            $pdo->prepare('INSERT INTO movimentacoes (produto_id, usuario_id, tipo, quantidade) VALUES (?, ?, ?, ?)')
                ->execute([$id, $_SESSION['usuario_id'], $tipo, $quantidade]);

            $pdo->commit();
            mensagem('Movimentação registrada.');
            redirecionar('index.php');
        }
    }
}

$titulo = 'Movimentar estoque';
require __DIR__ . '/includes/header.php';
?>

<p class="resumo-produto">
    <strong><?= e($produto['nome']) ?></strong> — quantidade atual: <strong><?= e($produto['quantidade']) ?></strong>
</p>

<form method="post" class="formulario">
    <?= campo_csrf() ?>
    <label>Tipo
        <select name="tipo">
            <option value="entrada">Entrada</option>
            <option value="saida" <?= post('tipo') === 'saida' ? 'selected' : '' ?>>Saída</option>
        </select>
    </label>
    <label>Quantidade
        <input type="number" name="quantidade" min="1" max="1000000" value="<?= e(post('quantidade')) ?>" required autofocus>
    </label>
    <button type="submit">Registrar</button>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>