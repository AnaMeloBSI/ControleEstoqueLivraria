<?php
include 'db.php';

if (!isset($_COOKIE['usuario_logado'])) {
    header('Location: login.php');
    exit;
}

$id_usuario = $_COOKIE['usuario_logado'];

$stmt_user = $pdo->prepare("SELECT nome, estoque_critico_limite FROM usuarios WHERE id = ?");
$stmt_user->execute([$id_usuario]);
$user = $stmt_user->fetch();

if (!$user) {
    setcookie('usuario_logado', '', time() - 3600, "/");
    header('Location: login.php');
    exit;
}

$limite_critico = (int)$user['estoque_critico_limite'];
$somente_criticos = isset($_GET['criticos']) && $_GET['criticos'] == '1';

$stmt_totais = $pdo->prepare("SELECT COUNT(*) AS total_itens, IFNULL(SUM(quantidade),0) AS total_unidades FROM itens_estoque WHERE usuario_id = ?");
$stmt_totais->execute([$id_usuario]);
$totais = $stmt_totais->fetch();

$stmt_criticos = $pdo->prepare("SELECT COUNT(*) FROM itens_estoque WHERE usuario_id = ? AND quantidade <= ?");
$stmt_criticos->execute([$id_usuario, $limite_critico]);
$total_criticos = $stmt_criticos->fetchColumn();

$query = "SELECT * FROM itens_estoque WHERE usuario_id = :usuario_id";
$params = [':usuario_id' => $id_usuario];

if ($somente_criticos) {
    $query .= " AND quantidade <= :limite";
    $params[':limite'] = $limite_critico;
}

$query .= " ORDER BY codigo_sku ASC";

$stmt_itens = $pdo->prepare($query);
$stmt_itens->execute($params);
$itens = $stmt_itens->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Controle de Estoque - Livraria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f3e8ff; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #2d1b36; }
        .navbar-lilas { background-color: #6b21a8; color: white; }
        .card-stat { border-radius: 12px; border: 1px solid #e9d5ff; border-left: 4px solid #7e22ce; transition: transform 0.15s; }
        .card-stat-click { cursor: pointer; }
        .card-stat-click:hover { transform: translateY(-2px); background-color: #faf5ff !important; }
        .btn-lilas { background-color: #7e22ce; color: white; border: none; }
        .btn-lilas:hover { background-color: #6b21a8; color: white; }
        .table-danger-light { background-color: #fdf2f2 !important; }
        .thead-lilas th { background-color: #ede9fe; color: #4c1d95; font-weight: 600; font-size: 0.85rem; border-bottom: 1px solid #ddd6fe; }
        .table td { font-size: 0.9rem; border-color: #f3e8ff; }
        .btn-acao { padding: 0.2rem 0.45rem; font-size: 0.8rem; border-radius: 6px; }
    </style>
</head>
<body>

<nav class="navbar navbar-lilas px-4 py-3 shadow-sm">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <span class="fs-5 fw-semibold"><i class="bi bi-book-half me-2"></i> Controle de Estoque — Livraria</span>
        <div class="d-flex align-items-center">
            <span class="me-3 small">Olá, <strong><?= htmlspecialchars($user['nome']) ?></strong></span>
            <a href="logout.php" class="btn btn-outline-light btn-sm">Sair</a>
        </div>
    </div>
</nav>

<div class="container my-4">
    <?php if ($total_criticos > 0): ?>
        <div class="alert alert-danger border-0 shadow-sm d-flex align-items-center py-2 px-3 mb-3" role="alert" style="background-color: #fee2e2; color: #991b1b;">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            <span class="small fw-medium">Atenção: Existem <?= $total_criticos ?> livro(s) com quantidade igual ou abaixo de <?= $limite_critico ?> exemplares.</span>
        </div>
    <?php endif; ?>

    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="card card-stat bg-white p-3 shadow-sm">
                <p class="text-muted small mb-1 fw-semibold">Total de Títulos</p>
                <h3 class="fw-bold mb-0"><?= $totais['total_itens'] ?></h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-stat bg-white p-3 shadow-sm">
                <p class="text-muted small mb-1 fw-semibold">Exemplares em Estoque</p>
                <h3 class="fw-bold mb-0"><?= $totais['total_unidades'] ?></h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-stat card-stat-click bg-white p-3 shadow-sm" style="border-left-color: #dc2626;" data-bs-toggle="modal" data-bs-target="#modalConfigCritico">
                <p class="text-muted small mb-1 fw-semibold">Estoque Crítico (Até <?= $limite_critico ?> ex.)</p>
                <div class="d-flex justify-content-between align-items-center">
                    <h3 class="fw-bold text-danger mb-0"><?= $total_criticos ?></h3>
                    <span class="small text-muted"><i class="bi bi-sliders me-1"></i>Configurar</span>
                </div>
            </div>
        </div>
    </div>

    <div class="card bg-white p-3 shadow-sm border-0 mb-3" style="border-radius: 12px;">
        <div class="row g-2 align-items-center justify-content-between">
            <div class="col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" id="campoBusca" class="form-control border-start-0" placeholder="Digite para filtrar por título, SKU, gênero ou editora...">
                </div>
            </div>
            <div class="col-auto d-flex align-items-center">
                <form method="GET" class="form-check form-switch me-3 mb-0">
                    <input class="form-check-input" type="checkbox" name="criticos" value="1" id="switchCriticos" onchange="this.form.submit()" <?= $somente_criticos ? 'checked' : '' ?>>
                    <label class="form-check-label text-muted small" for="switchCriticos">Só críticos</label>
                </form>
                <button type="button" class="btn btn-lilas btn-sm fw-semibold px-3" data-bs-toggle="modal" data-bs-target="#modalItem"><i class="bi bi-plus-lg me-1"></i>Novo Livro</button>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 bg-white overflow-hidden" style="border-radius: 12px;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="tabelaLivros">
                <thead class="thead-lilas">
                    <tr>
                        <th class="ps-3">SKU</th>
                        <th>Título / Autor</th>
                        <th>Gênero</th>
                        <th>Editora</th>
                        <th>Preço</th>
                        <th>Exemplares</th>
                        <th>Mínimo</th>
                        <th>Status</th>
                        <th class="text-end pe-3">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($itens) == 0): ?>
                        <tr><td colspan="9" class="text-center py-4 text-muted">Nenhum livro encontrado.</td></tr>
                    <?php else: 
                        foreach ($itens as $item): 
                            $critico = ((int)$item['quantidade'] <= $limite_critico);
                    ?>
                        <tr class="linha-livro <?= $critico ? 'table-danger-light' : '' ?>">
                            <td class="ps-3 fw-semibold text-secondary"><?= htmlspecialchars($item['codigo_sku']) ?></td>
                            <td class="fw-medium"><?= htmlspecialchars($item['nome']) ?></td>
                            <td class="text-muted"><?= htmlspecialchars($item['categoria']) ?></td>
                            <td class="text-muted"><?= htmlspecialchars($item['fornecedor']) ?></td>
                            <td>R$ <?= number_format($item['preco_unitario'], 2, ',', '.') ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <a href="movimentar_estoque.php?id=<?= $item['id'] ?>&acao=diminuir" class="btn btn-sm btn-light border px-2 py-0">-</a>
                                    <span class="mx-2 fw-semibold"><?= $item['quantidade'] ?></span>
                                    <a href="movimentar_estoque.php?id=<?= $item['id'] ?>&acao=aumentar" class="btn btn-sm btn-light border px-2 py-0">+</a>
                                </div>
                            </td>
                            <td class="text-muted"><?= $item['estoque_minimo'] ?></td>
                            <td>
                                <?php if ($critico): ?>
                                    <span class="badge rounded-pill" style="background-color: #fee2e2; color: #b91c1c;">Crítico</span>
                                <?php else: ?>
                                    <span class="badge rounded-pill" style="background-color: #dcfce7; color: #15803d;">Normal</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end pe-3 text-nowrap">
                                <button type="button" class="btn btn-outline-secondary btn-acao me-1" title="Editar" onclick="editarItem(<?= htmlspecialchars(json_encode($item)) ?>)"><i class="bi bi-pencil"></i></button>
                                <a href="salvar_item.php?excluir=<?= $item['id'] ?>" class="btn btn-outline-danger btn-acao" title="Excluir" onclick="return confirm('Deseja excluir este livro?')"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalConfigCritico" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width: 360px;">
    <div class="modal-content border-0 shadow">
      <div class="modal-header border-0 pb-0">
        <h6 class="fw-bold mb-0"><i class="bi bi-sliders me-1"></i> Configurar Estoque Crítico</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="atualizar_limite.php" method="POST">
          <div class="modal-body">
            <p class="text-muted small">Marcar como crítico livros com quantidade igual ou menor que:</p>
            <div class="input-group input-group-sm">
                <input type="number" name="limite_critico" class="form-control" value="<?= $limite_critico ?>" min="0" required>
                <span class="input-group-text">Exemplares</span>
            </div>
          </div>
          <div class="modal-footer border-0 pt-0">
            <button type="submit" class="btn btn-lilas btn-sm w-100 fw-semibold">Salvar Limite</button>
          </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="modalItem" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header border-0 pb-0">
        <h6 class="fw-bold mb-0" id="modalTitulo">Novo Livro</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="salvar_item.php" method="POST">
          <input type="hidden" name="id" id="item_id">
          <div class="modal-body pb-0">
            <div class="row">
                <div class="col-md-4 mb-2">
                    <label class="form-label small fw-semibold">SKU / Código</label>
                    <input type="text" name="codigo_sku" id="item_sku" class="form-control form-control-sm" required placeholder="LIV-001">
                </div>
                <div class="col-md-8 mb-2">
                    <label class="form-label small fw-semibold">Título e Autor</label>
                    <input type="text" name="nome" id="item_nome" class="form-control form-control-sm" required placeholder="Ex: Dom Casmurro - Machado de Assis">
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-2">
                    <label class="form-label small fw-semibold">Gênero Literário</label>
                    <input type="text" name="categoria" id="item_categoria" class="form-control form-control-sm" placeholder="Ex: Romance, Tecnologia">
                </div>
                <div class="col-md-6 mb-2">
                    <label class="form-label small fw-semibold">Editora</label>
                    <input type="text" name="fornecedor" id="item_fornecedor" class="form-control form-control-sm" placeholder="Nome da editora">
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label small fw-semibold">Preço Unitário</label>
                    <input type="number" step="0.01" name="preco_unitario" id="item_preco" class="form-control form-control-sm" min="0" value="0.00">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label small fw-semibold">Exemplares</label>
                    <input type="number" name="quantidade" id="item_qtd" class="form-control form-control-sm" min="0" required value="0">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label small fw-semibold">Estoque Mínimo</label>
                    <input type="number" name="estoque_minimo" id="item_min" class="form-control form-control-sm" min="0" required value="5">
                </div>
            </div>
          </div>
          <div class="modal-footer border-0">
            <button type="submit" class="btn btn-lilas btn-sm w-100 fw-semibold">Confirmar</button>
          </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('campoBusca').addEventListener('input', function() {
    const termo = this.value.toLowerCase().trim();
    const linhas = document.querySelectorAll('.linha-livro');
    
    linhas.forEach(function(linha) {
        const texto = linha.innerText.toLowerCase();
        linha.style.display = texto.includes(termo) ? '' : 'none';
    });
});

function editarItem(item) {
    document.getElementById('modalTitulo').innerText = "Editar Livro";
    document.getElementById('item_id').value = item.id;
    document.getElementById('item_sku').value = item.codigo_sku;
    document.getElementById('item_nome').value = item.nome;
    document.getElementById('item_categoria').value = item.categoria;
    document.getElementById('item_fornecedor').value = item.fornecedor;
    document.getElementById('item_preco').value = item.preco_unitario;
    document.getElementById('item_qtd').value = item.quantidade;
    document.getElementById('item_min').value = item.estoque_minimo;
    
    var modal = new bootstrap.Modal(document.getElementById('modalItem'));
    modal.show();
}

document.getElementById('modalItem').addEventListener('hidden.bs.modal', function () {
    document.getElementById('modalTitulo').innerText = "Novo Livro";
    document.getElementById('item_id').value = "";
    document.getElementById('item_sku').value = "";
    document.getElementById('item_nome').value = "";
    document.getElementById('item_categoria').value = "";
    document.getElementById('item_fornecedor').value = "";
    document.getElementById('item_preco').value = "0.00";
    document.getElementById('item_qtd').value = "0";
    document.getElementById('item_min').value = "5";
});
</script>
</body>
</html>