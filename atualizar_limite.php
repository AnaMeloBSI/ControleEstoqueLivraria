<?php
include 'db.php';

if (!isset($_COOKIE['usuario_logado'])) {
    header('Location: login.php');
    exit;
}

$usuario_id = $_COOKIE['usuario_logado'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['limite_critico'])) {
    $limite = intval($_POST['limite_critico']);
    
    if ($limite >= 0) {
        $stmt = $pdo->prepare("UPDATE usuarios SET estoque_critico_limite = ? WHERE id = ?");
        $stmt->execute([$limite, $usuario_id]);
    }
}

header('Location: index.php');
exit;