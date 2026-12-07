<?php
include 'db.php';

if (isset($_COOKIE['usuario_logado'])) {
    header('Location: index.php');
    exit;
}

$erro = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {$email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $senha =$_POST['senha'];
    $manter = isset($_POST['manter']);

    $stmt =$pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $user =$stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($senha,$user['senha'])) {
        $tempo =$manter ? time() + (86400 * 30) : time() + 3600;
        setcookie('usuario_logado', $user['id'],$tempo, "/");
        header('Location: index.php');
        exit;
    } else {
        $erro = "E-mail ou senha incorretos.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Controle de Estoque - Livraria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #f3e5f5 0%, #ce93d8 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .card { border-radius: 15px; box-shadow: 0 10px 30px rgba(106, 27, 154, 0.15); border-top: 5px solid #7b1fa2; }
        .btn-lilas { background-color: #7b1fa2; color: white; border: none; }
        .btn-lilas:hover { background-color: #6a1b9a; color: white; }
        .link-lilas { color: #7b1fa2; }
        .link-lilas:hover { color: #4a148c; }
    </style>
</head>
<body>
<div class="container" style="max-width: 400px;">
    <div class="card p-4 bg-white">
        <div class="text-center mb-3">
            <h3 class="fw-bold text-dark mb-1">Controle de Estoque</h3>
            <p class="text-muted small">Livraria — Acesso Restrito</p>
        </div>
        
        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger py-2 small"><?= $erro ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label small fw-bold">E-mail</label>
                <input type="email" name="email" class="form-control" required placeholder="Digite seu e-mail">
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold">Senha</label>
                <input type="password" name="senha" class="form-control" required placeholder="Digite sua senha">
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" name="manter" id="manter" class="form-check-input">
                <label for="manter" class="form-check-label small">Manter conectado</label>
            </div>
            <button type="submit" class="btn btn-lilas w-100 py-2 fw-bold">Entrar</button>
        </form>
        
        <div class="text-center mt-3">
            <span class="text-muted small">Não tem uma conta? <a href="cadastro.php" class="text-decoration-none fw-bold link-lilas">Criar conta</a></span>
        </div>
    </div>
</div>
</body>
</html>