<?php
require_once '../config/conexao.php';
if (!adminLogado()) { redirecionar('login.php'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validarTokenCsrf($_POST['csrf_token'] ?? '')) {
        setFlash('erro', 'A sessão expirou. Tente novamente.');
        redirecionar('pedidos.php');
    }
    $status_validos = ['pendente','pago','enviado','entregue','cancelado'];
    $status = $_POST['status'] ?? '';
    $id = (int) ($_POST['pedido_id'] ?? 0);
    if (in_array($status, $status_validos, true)) {
        $stmt = $pdo->prepare("UPDATE pedidos SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
        setFlash('sucesso', 'Status do pedido atualizado.');
    }
    redirecionar('pedidos.php');
}

$pedidos = $pdo->query("SELECT p.*, u.nome AS cliente_nome FROM pedidos p LEFT JOIN usuarios u ON p.usuario_id = u.id ORDER BY p.created_at DESC")->fetchAll();
$titulo_pagina = 'Pedidos';
require_once 'includes/header.php';
?>
<div class="admin-page-header">
    <div><span class="admin-eyebrow">VENDAS</span><h1>Pedidos</h1><p>Acompanhe pagamentos, envios e entregas.</p></div>
</div>
<section class="admin-panel">
    <div class="admin-toolbar"><strong><?php echo count($pedidos); ?> pedido(s)</strong></div>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead><tr><th>Pedido</th><th>Cliente</th><th>Total</th><th>Pagamento</th><th>Status</th><th>Data</th></tr></thead>
            <tbody>
                <?php if (!$pedidos): ?><tr><td colspan="6" class="empty-table">Nenhum pedido registrado.</td></tr><?php endif; ?>
                <?php foreach ($pedidos as $ped): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($ped['codigo']); ?></strong></td>
                    <td><?php echo htmlspecialchars($ped['cliente_nome'] ?? 'Convidado'); ?></td>
                    <td><strong><?php echo formatarPreco($ped['total']); ?></strong></td>
                    <td><?php echo ucfirst(str_replace('_', ' ', $ped['forma_pagamento'])); ?></td>
                    <td>
                        <form method="POST" class="status-form">
                            <input type="hidden" name="csrf_token" value="<?php echo gerarTokenCsrf(); ?>">
                            <input type="hidden" name="pedido_id" value="<?php echo $ped['id']; ?>">
                            <select name="status" onchange="this.form.submit()" aria-label="Alterar status do pedido">
                                <?php foreach (['pendente','pago','enviado','entregue','cancelado'] as $status): ?>
                                    <option value="<?php echo $status; ?>" <?php echo $ped['status'] === $status ? 'selected' : ''; ?>><?php echo ucfirst($status); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </form>
                    </td>
                    <td><?php echo date('d/m/Y H:i', strtotime($ped['created_at'])); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once 'includes/footer.php'; ?>
