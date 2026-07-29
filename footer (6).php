<?php
require_once '../config/conexao.php';
if (!adminLogado()) { redirecionar('login.php'); }

$total_produtos = $pdo->query("SELECT COUNT(*) FROM produtos WHERE ativo = 1")->fetchColumn();
$estoque_baixo = $pdo->query("SELECT COUNT(*) FROM produtos WHERE ativo = 1 AND estoque <= 10")->fetchColumn();
$total_pedidos = $pdo->query("SELECT COUNT(*) FROM pedidos")->fetchColumn();
$total_vendas = $pdo->query("SELECT COALESCE(SUM(total), 0) FROM pedidos WHERE status IN ('pago','enviado','entregue')")->fetchColumn();
$pedidos_recentes = $pdo->query("SELECT p.*, u.nome AS cliente_nome FROM pedidos p LEFT JOIN usuarios u ON p.usuario_id = u.id ORDER BY p.created_at DESC LIMIT 6")->fetchAll();
$titulo_pagina = 'Visão geral';
require_once 'includes/header.php';
?>
<div class="admin-page-header">
    <div>
        <span class="admin-eyebrow">CENTRAL DE OPERAÇÕES</span>
        <h1>Olá, <?php echo htmlspecialchars(explode(' ', $_SESSION['admin_nome'] ?? 'Equipe')[0]); ?>!</h1>
        <p>Acompanhe sua loja, estoque e pedidos em um só lugar.</p>
    </div>
    <a href="produto-form.php" class="btn btn-primary"><i class="fas fa-plus"></i> Adicionar produto</a>
</div>

<section class="stats-grid">
    <article class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-box"></i></div>
        <div><span>Produtos ativos</span><strong><?php echo $total_produtos; ?></strong><small>no catálogo</small></div>
    </article>
    <article class="stat-card">
        <div class="stat-icon orange"><i class="fas fa-triangle-exclamation"></i></div>
        <div><span>Estoque baixo</span><strong><?php echo $estoque_baixo; ?></strong><small>até 10 unidades</small></div>
    </article>
    <article class="stat-card">
        <div class="stat-icon purple"><i class="fas fa-receipt"></i></div>
        <div><span>Total de pedidos</span><strong><?php echo $total_pedidos; ?></strong><small>registrados</small></div>
    </article>
    <article class="stat-card">
        <div class="stat-icon green"><i class="fas fa-sack-dollar"></i></div>
        <div><span>Vendas confirmadas</span><strong><?php echo formatarPreco($total_vendas); ?></strong><small>receita acumulada</small></div>
    </article>
</section>

<section class="admin-panel">
    <div class="admin-panel-header">
        <div><h2>Pedidos recentes</h2><p>Últimas movimentações da loja</p></div>
        <a href="pedidos.php">Ver todos <i class="fas fa-arrow-right"></i></a>
    </div>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead><tr><th>Código</th><th>Cliente</th><th>Total</th><th>Status</th><th>Data</th></tr></thead>
            <tbody>
                <?php if (!$pedidos_recentes): ?>
                    <tr><td colspan="5" class="empty-table">Nenhum pedido registrado ainda.</td></tr>
                <?php endif; ?>
                <?php foreach ($pedidos_recentes as $ped): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($ped['codigo']); ?></strong></td>
                        <td><?php echo htmlspecialchars($ped['cliente_nome'] ?? 'Convidado'); ?></td>
                        <td><?php echo formatarPreco($ped['total']); ?></td>
                        <td><span class="badge badge-<?php echo $ped['status']; ?>"><?php echo ucfirst($ped['status']); ?></span></td>
                        <td><?php echo date('d/m/Y H:i', strtotime($ped['created_at'])); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once 'includes/footer.php'; ?>
