<?php
require_once __DIR__ . '/includes/init.php';

exigir_login();

$produtos = $pdo->query('SELECT * FROM produtos ORDER BY nome')->fetchAll();

$titulo = 'Produtos';

require_once __DIR__ . '/includes/header.php';
?>

<p class="subtexto">Essa é a página inicial — visão geral de preços, saldo e alertas de estoque.</p>

<?php if (!$produtos): ?>
    <div class="caixa-vazia">
        <p>Nenhum produto cadastrado. <a href="produto.php">Cadastre o primeiro</a>.</p>
    </div>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Produto</th>
                <th>Preço</th>
                <th>Quantidade</th>
                <th>Mínimo</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($produtos as $p): ?>
                <?php $baixo = $p['quantidade'] < $p['estoque_minimo']; ?>
                <tr class="<?= $baixo ? 'baixo' : '' ?>">
                    <td class="nome-item"><?= e($p['nome']) ?></td>
                    <td>R$ <?= number_format((float) $p['preco'], 2, ',', '.') ?></td>
                    <td>
                        <?= e($p['quantidade']) ?>
                        <?php if ($baixo): ?>
                            <span class="badge-alerta">estoque baixo</span>
                        <?php endif; ?>
                    </td>
                    <td><?= e($p['estoque_minimo']) ?></td>
                    <td class="acoes">
                        <a href="movimentar.php?id=<?= e($p['id']) ?>">Movimentar</a>
                        <a href="produto.php?id=<?= e($p['id']) ?>">Editar</a>
                        <form method="post" action="excluir.php"
                              onsubmit="return confirm('Excluir o produto e todo o histórico dele?')">
                            <?= campo_csrf() ?>
                            <input type="hidden" name="id" value="<?= e($p['id']) ?>">
                            <button type="submit" class="perigo">Excluir</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php
require_once __DIR__ . '/includes/footer.php';