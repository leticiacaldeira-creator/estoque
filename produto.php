<?php
// Cadastro (sem id) e edição (com id) de produto
require __DIR__ . '/includes/init.php';
exigir_login();

$id = null;
$produto = ['nome' => '', 'preco' => '', 'estoque_minimo' => '0'];

if (isset($_GET['id'])) {
    $id = inteiro($_GET['id'], 1, PHP_INT_MAX);
    $consulta = $pdo->prepare('SELECT * FROM produtos WHERE id = ?');
    $consulta->execute([$id]);
    $produto = $consulta->fetch();

    if (!$produto) {
        mensagem('Produto não encontrado.', 'erro');
        redirecionar('index.php');
    }

    $produto['preco'] = number_format((float) $produto['preco'], 2, ',', '');
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validar_csrf();

    $produto = [
        'nome'           => post('nome'),
        'preco'          => post('preco'),
        'estoque_minimo' => post('estoque_minimo'),
    ];

    // Aceita preço com vírgula (10,50) ou ponto (10.50), sem separador de milhar
    $preco = str_replace(',', '.', $produto['preco']);
    $minimo = inteiro($produto['estoque_minimo']);

    if ($produto['nome'] === '' || mb_strlen($produto['nome']) > 100) {
        $erro = 'Informe um nome com até 100 caracteres.';
    } elseif (!preg_match('/^\d{1,8}(\.\d{1,2})?$/', $preco)) {
        $erro = 'Informe um preço válido, por exemplo 10,50.';
    } elseif ($minimo === null) {
        $erro = 'O estoque mínimo deve ser um número inteiro entre 0 e 1.000.000.';
    } else {
        $dados = [$produto['nome'], $preco, $minimo];

        if ($id) {
            $sql = 'UPDATE produtos SET nome = ?, preco = ?, estoque_minimo = ? WHERE id = ?';
            $dados[] = $id;
        } else {
            $sql = 'INSERT INTO produtos (nome, preco, estoque_minimo) VALUES (?, ?, ?)';
        }

        $pdo->prepare($sql)->execute($dados);
        mensagem('Produto salvo.');
        redirecionar('index.php');
    }
}

$titulo = $id ? 'Editar produto' : 'Novo produto';
require __DIR__ . '/includes/header.php';
?>

<form method="post" class="formulario">
    <?= campo_csrf() ?>
    <label>Nome
        <input type="text" name="nome" maxlength="100" value="<?= e($produto['nome']) ?>" required autofocus>
    </label>
    <label>Preço (R$)
        <input type="text" name="preco" inputmode="decimal" value="<?= e($produto['preco']) ?>" required>
    </label>
    <label>Estoque mínimo
        <input type="number" name="estoque_minimo" min="0" max="1000000" value="<?= e($produto['estoque_minimo']) ?>" required>
    </label>
    <?php if (!$id): ?>
        <small class="dica-form">O produto começa com quantidade 0. Registre uma entrada para adicionar estoque.</small>
    <?php endif; ?>
    <button type="submit">Salvar</button>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>