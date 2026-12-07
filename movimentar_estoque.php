<?php
include 'db.php';

if (!isset($_COOKIE['usuario_logado'])) {
    header('Location: login.php');
    exit;
}

$id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
$acao = isset($_GET['acao']) ? $_GET['acao'] : "";
$usuario_id = $_COOKIE['usuario_logado'];

if ($id && $acao) {
    $stmt = $pdo->prepare("SELECT quantidade FROM itens_estoque WHERE id = ? AND usuario_id = ?");
    $stmt->execute([$id, $usuario_id]);
    $item = $stmt->fetch();

    if ($item) {
        $qtd_atual = $item['quantidade'];
        
        if ($acao === 'aumentar') {
            $nova_qtd = $qtd_atual + 1;
        } elseif ($acao === 'diminuir' && $qtd_atual > 0) {
            $nova_qtd = $qtd_atual - 1;
        } else {
            $nova_qtd = $qtd_atual;
        }

        $stmt_update = $pdo->prepare("UPDATE itens_estoque SET quantidade = ? WHERE id = ? AND usuario_id = ?");
        $stmt_update->execute([$nova_qtd, $id, $usuario_id]);
    }
}

header('Location: index.php');
exit;