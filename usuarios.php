<?php
require_once '../config/conexao.php';
if (!adminLogado()) { redirecionar('login.php'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validarTokenCsrf($_POST['csrf_token'] ?? '')) {
        setFlash('erro', 'A sessão expirou. Tente novamente.');
        redirecionar('produtos.php');
    }
    $id = (int) ($_POST['produto_id'] ?? 0);
    $stmt = $pdo->prepare("UPDATE produtos SET ativo = NOT ativo WHERE id = ?");
    $stmt->execute([$id]);
    setFlash('sucesso', 'Status do produto atualizado.');
    redirecionar('produtos.php');
}

$busca = trim($_GET['busca'] ?? '');
$sql = "SELECT p.*, c.nome AS categoria_nome FROM produtos p LEFT JOIN categorias c ON p.categoria_id = c.id";
$params = [];
if ($busca !== '') {
    $sql .= " WHERE p.nome LIKE ? OR c.nome LIKE ?";
    $params = ["%$busca%", "%$busca%"];
}
$sql .= " ORDER BY p.id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$produtos = $stmt->fetchAll();
$titulo_pagina = 'Produtos';
require_once 'includes/header.php';
?>
<div class="admin-page-header">
    <div><span class="admin-eyebrow">CATÁLOGO</span><h1>Produtos</h1><p>Cadastre produtos, preços e controle o estoque.</p></div>
    <a href="produto-form.php" class="btn btn-primary"><i class="fas fa-plus"></i> Novo produto</a>
</div>

<section class="admin-panel">
    <div class="admin-toolbar">
        <form action="produtos.php" method="GET" class="admin-search">
            <i class="fas fa-search"></i>
            <input type="search" name="busca" value="<?php echo htmlspecialchars($busca); ?>" placeholder="Buscar produto ou categoria">
        </form>
        <span class="admin-count"><?php echo count($produtos); ?> produto(s)</span>
    </div>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead><tr><th>Produto</th><th>Categoria</th><th>Preço</th><th>Estoque</th><th>Status</th><th>Ações</th></tr></thead>
            <tbody>
                <?php if (!$produtos): ?><tr><td colspan="6" class="empty-table">Nenhum produto encontrado.</td></tr><?php endif; ?>
                <?php foreach ($produtos as $prod): ?>
                <tr>
                    <td>
                        <div class="admin-product">
                            <img src="../assets/imagens/<?php echo htmlspecialchars($prod['imagem']); ?>" alt="" onerror="this.src='../assets/imagens/sem-imagem.svg'">
                            <div><strong><?php echo htmlspecialchars($prod['nome']); ?></strong><small>#<?php echo $prod['id']; ?></small></div>
                        </div>
                    </td>
                    <td><?php echo htmlspecialchars($prod['categoria_nome'] ?? 'Sem categoria'); ?></td>
                    <td><strong><?php echo formatarPreco($prod['preco_promocional'] ?: $prod['preco']); ?></strong></td>
                    <td><span class="<?php echo $prod['estoque'] <= 10 ? 'stock-low' : ''; ?>"><?php echo $prod['estoque']; ?> un.</span></td>
                    <td><span class="status-pill <?php echo $prod['ativo'] ? 'active' : 'inactive'; ?>"><?php echo $prod['ativo'] ? 'Ativo' : 'Inativo'; ?></span></td>
                    <td>
                        <div class="table-actions">
                            <a href="produto-form.php?id=<?php echo $prod['id']; ?>" class="icon-btn" title="Editar"><i class="fas fa-pen"></i></a>
                            <form method="POST" onsubmit="return confirm('Deseja alterar o status deste produto?')">
                                <input type="hidden" name="csrf_token" value="<?php echo gerarTokenCsrf(); ?>">
                                <input type="hidden" name="produto_id" value="<?php echo $prod['id']; ?>">
                                <button class="icon-btn <?php echo $prod['ativo'] ? 'danger' : 'success'; ?>" title="<?php echo $prod['ativo'] ? 'Desativar' : 'Ativar'; ?>">
                                    <i class="fas fa-<?php echo $prod['ativo'] ? 'eye-slash' : 'eye'; ?>"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once 'includes/footer.php'; ?>
