<?php
require __DIR__ . '/includes/init.php';
exigir_login();

$movimentacoes = $pdo->query(
    'SELECT m.criado_em, m.tipo, m.quantidade, p.nome AS produto, u.usuario
       FROM movimentacoes m
       JOIN produtos p ON p.id = m.produto_id
       JOIN usuarios u ON u.id = m.usuario_id
      ORDER BY m.id DESC
      LIMIT 100'
)->fetchAll();

$titulo = 'Histórico';
require __DIR__ . '/includes/header.php';
?>

<?php if (!$movimentacoes): ?>
    <div class="caixa-vazia">
        <p>Nenhuma movimentação registrada.</p>
    </div>
<?php else: ?>
    <p class="subtexto">Últimas 100 movimentações.</p>
    <table>
        <thead>
            <tr>
                <th>Data</th>
                <th>Produto</th>
                <th>Tipo</th>
                <th>Quantidade</th>
                <th>Usuário</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($movimentacoes as $m): ?>
                <?php $ehEntrada = $m['tipo'] === 'entrada'; ?>
                <tr>
                    <td><?= date('d/m/Y H:i', strtotime($m['criado_em'])) ?></td>
                    <td class="nome-item"><?= e($m['produto']) ?></td>
                    <td>
                        <span class="tipo-mov <?= $ehEntrada ? 'entrada' : 'saida' ?>">
                            <?= $ehEntrada ? 'Entrada' : 'Saída' ?>
                        </span>
                    </td>
                    <td><?= e($m['quantidade']) ?></td>
                    <td><?= e($m['usuario']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>