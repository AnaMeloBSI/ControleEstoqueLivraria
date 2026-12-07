<?php
include 'db.php';

if (!isset($_COOKIE['usuario_logado'])) {
    header('Location: login.php');
    exit;
}

$usuario_id = $_COOKIE['usuario_logado'];

if (isset($_GET['excluir'])) {
    $excluir_id = filter_input(INPUT_GET, 'excluir', FILTER_SANITIZE_NUMBER_INT);
    $stmt = $pdo->prepare("DELETE FROM itens_estoque WHERE id = ? AND usuario_id = ?");
    $stmt->execute([$excluir_id, $usuario_id]);
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = !empty($_POST['id']) ? intval($_POST['id']) : null;
    $codigo_sku = strip_tags($_POST['codigo_sku']);
    $nome = strip_tags($_POST['nome']);
    $categoria = !empty($_POST['categoria']) ? strip_tags($_POST['categoria']) : 'Geral';
    $fornecedor = !empty($_POST['fornecedor']) ? strip_tags($_POST['fornecedor']) : 'Não informado';
    $preco_unitario = floatval($_POST['preco_unitario']);
    $quantidade = intval($_POST['quantidade']);
    $estoque_minimo = intval($_POST['estoque_minimo']);

    if ($id) {
        $stmt = $pdo->prepare("UPDATE itens_estoque SET codigo_sku = ?, nome = ?, categoria = ?, fornecedor = ?, preco_unitario = ?, quantidade = ?, estoque_minimo = ? WHERE id = ? AND usuario_id = ?");
        $stmt->execute([$codigo_sku, $nome, $categoria, $fornecedor, $preco_unitario, $quantidade, $estoque_minimo, $id, $usuario_id]);
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO itens_estoque (codigo_sku, nome, categoria, fornecedor, preco_unitario, quantidade, estoque_minimo, usuario_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$codigo_sku, $nome, $categoria, $fornecedor, $preco_unitario, $quantidade, $estoque_minimo, $usuario_id]);
        } catch (PDOException $e) {
            echo "<script>alert('Erro: Este SKU já está cadastrado!'); window.location.href='index.php';</script>";
            exit;
        }
    }
}

header('Location: index.php');
exit;