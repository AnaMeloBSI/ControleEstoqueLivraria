<?php
include 'db.php';

if (isset($_COOKIE['usuario_logado'])) {
    header('Location: index.php');
    exit;
}

$erro = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = strip_tags($_POST['nome']);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $senha = $_POST['senha'];
    $confirmar = $_POST['confirmar_senha'];

    if ($senha !== $confirmar) {
        $erro = "As senhas não coincidem.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $erro = "Este e-mail já está cadastrado.";
        } else {
            $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
            if ($stmt->execute([$nome, $email, $senha_hash])) {
                $usuario_id = $pdo->lastInsertId();

                $livros_iniciais = [
                    ['LIV-001', 'Orgulho e Preconceito - Jane Austen', 'Romance Clássico', 'Editora Martin Claret', 49.90, 28, 10],
                    ['LIV-002', 'Capitães da Areia - Jorge Amado', 'Literatura Brasileira', 'Companhia das Letras', 54.90, 4, 12],
                    ['LIV-003', 'Código Limpo - Robert C. Martin', 'Tecnologia e TI', 'Alta Books', 98.00, 19, 8],
                    ['LIV-004', 'O Pequeno Príncipe - Antoine de Saint-Exupéry', 'Infantojuvenil', 'HarperCollins Brasil', 32.50, 3, 15],
                    ['LIV-005', 'Dom Casmurro - Machado de Assis', 'Literatura Brasileira', 'Editora Principis', 24.90, 35, 10],
                    ['LIV-006', 'Entendendo Algoritmos - Aditya Y. Bhargava', 'Tecnologia e TI', 'Novatec Editora', 79.90, 5, 10],
                    ['LIV-007', '1984 - George Orwell', 'Ficção Distópica', 'Companhia das Letras', 44.90, 22, 10],
                    ['LIV-008', 'A Revolução dos Bichos - George Orwell', 'Ficção Distópica', 'Companhia das Letras', 34.90, 30, 12],
                    ['LIV-009', 'O Hobbit - J.R.R. Tolkien', 'Fantasia', 'HarperCollins Brasil', 64.90, 7, 10],
                    ['LIV-010', 'O Senhor dos Anéis: A Sociedade do Anel - J.R.R. Tolkien', 'Fantasia', 'HarperCollins Brasil', 74.90, 16, 8],
                    ['LIV-011', 'Vidas Secas - Graciliano Ramos', 'Literatura Brasileira', 'Editora Record', 42.00, 18, 10],
                    ['LIV-012', 'A Hora da Estrela - Clarice Lispector', 'Literatura Brasileira', 'Editora Rocco', 39.90, 6, 12],
                    ['LIV-013', 'Sapiens: Uma Breve História da Humanidade - Yuval Noah Harari', 'História e Sociedade', 'Companhia das Letras', 69.90, 25, 10],
                    ['LIV-014', 'Hábitos Atômicos - James Clear', 'Desenvolvimento Pessoal', 'Alta Life', 59.90, 40, 15],
                    ['LIV-015', 'O Programador Pragmático - Andrew Hunt e David Thomas', 'Tecnologia e TI', 'Bookman', 115.00, 9, 6],
                    ['LIV-016', 'Arquitetura Limpa - Robert C. Martin', 'Tecnologia e TI', 'Alta Books', 94.90, 14, 8],
                    ['LIV-017', 'Harry Potter e a Pedra Filosofal - J.K. Rowling', 'Fantasia', 'Editora Rocco', 49.90, 32, 15],
                    ['LIV-018', 'O Alquimista - Paulo Coelho', 'Ficção', 'Paralela', 44.90, 20, 10],
                    ['LIV-019', 'A Metamorfose - Franz Kafka', 'Clássicos Universais', 'Antofágica', 52.00, 2, 10],
                    ['LIV-020', 'Redes de Computadores - Andrew S. Tanenbaum', 'Tecnologia e TI', 'Pearson', 189.00, 11, 5]
                ];

                $stmt_livro = $pdo->prepare("INSERT INTO itens_estoque (codigo_sku, nome, categoria, fornecedor, preco_unitario, quantidade, estoque_minimo, usuario_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                foreach ($livros_iniciais as $livro) {
                    $sku_unico = $livro[0] . '-U' . $usuario_id;
                    $stmt_livro->execute([$sku_unico, $livro[1], $livro[2], $livro[3], $livro[4], $livro[5], $livro[6], $usuario_id]);
                }

                setcookie('usuario_logado', $usuario_id, time() + 3600, "/");
                header('Location: index.php');
                exit;
            } else {
                $erro = "Erro ao cadastrar. Tente novamente.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Controle de Estoque - Criar Conta</title>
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
            <h3 class="fw-bold text-dark mb-1">Criar Conta</h3>
            <p class="text-muted small">Controle de Estoque — Livraria</p>
        </div>
        
        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger py-2 small"><?= $erro ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-2">
                <label class="form-label small fw-bold">Nome Completo</label>
                <input type="text" name="nome" class="form-control" required placeholder="Seu nome">
            </div>
            <div class="mb-2">
                <label class="form-label small fw-bold">E-mail</label>
                <input type="email" name="email" class="form-control" required placeholder="seuemail@exemplo.com">
            </div>
            <div class="mb-2">
                <label class="form-label small fw-bold">Senha</label>
                <input type="password" name="senha" class="form-control" required placeholder="Sua senha">
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold">Confirmar Senha</label>
                <input type="password" name="confirmar_senha" class="form-control" required placeholder="Repita a senha">
            </div>
            <button type="submit" class="btn btn-lilas w-100 py-2 fw-bold">Registrar e Acessar</button>
        </form>
        
        <div class="text-center mt-3">
            <span class="text-muted small">Já possui conta? <a href="login.php" class="text-decoration-none fw-bold link-lilas">Acessar</a></span>
        </div>
    </div>
</div>
</body>
</html>