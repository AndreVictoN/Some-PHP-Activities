    <?php
    session_start();

    // Recuperar erros e dados da sessão (se houver)
    $erros = isset($_SESSION['erros_cadastro']) ? $_SESSION['erros_cadastro'] : [];
    $nome = isset($_SESSION['dados_cadastro']['nome']) ? $_SESSION['dados_cadastro']['nome'] : '';
    $email = isset($_SESSION['dados_cadastro']['email']) ? $_SESSION['dados_cadastro']['email'] : '';

    // Limpar dados da sessão após recuperá-los
    unset($_SESSION['erros_cadastro']);
    unset($_SESSION['dados_cadastro']);

    ?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Usuário</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
    <div class="container mt-5 col-md-4">
    <div class="card p-4 shadow-sm"">
        <h2 class="text-center mb-4 text-secondary">Cadastro de Usuário</h2>
        <!-- Exibir erros, se houver -->
        <?php if (!empty($erros)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
            <?php foreach ($erros as $erro): ?>
                <li><?php echo htmlspecialchars($erro); ?></li>
            <?php endforeach; ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php endif; ?>
        <form action="processa_cadastro.php" method="POST">
            <div class="mb-3">
                <label for="nome" class="form-label">Nome Completo</label>
                <input type="text" value="<?php echo htmlspecialchars($nome); ?>" class="form-control" id="nome" name="nome" placeholder="Seu Nome" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" value="<?php echo htmlspecialchars($email); ?>" class="form-control" id="email" name="email" placeholder="Seu Email" required>
            </div>
            <div class="mb-3">
                <label for="senha" class="form-label">Senha</label>
                <input type="password" class="form-control" id="senha" name="senha" placeholder="Sua Senha" required minlenght="6">
            </div>
            <div class="mb-3">
                <label for="confirmar_senha" class="form-label">Confirmar Senha</label>
                <input type="password" class="form-control" id="confirmar_senha" name="confirmar_senha" placeholder="Sua Senha" required minlenght="6">
                <small id="senha-erro" class="text-danger"></small>
            </div>
            <button type="submit" class="btn btn-primary w-100">Cadastrar</button>
            <p class="mt-3 text-center">Já tem uma conta? <a href="login.php">Faça Login</a></p>
        </form>
    </div>
    </div>
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <!-- Script para validação de confirmação de senha -->
    <script>
        document.getElementById('confirmar_senha').addEventListener('input', function() {
            const senha = document.getElementById('senha').value;
            const confirmarSenha = this.value;
            const errorField = document.getElementById('senha-erro');

            if (senha !== confirmarSenha) {
                //this.setCustomValidity('As senhas não coincidem');
                errorField.textContent = 'As senhas não coincidem';
            } else {
                //this.setCustomValidity('');
                errorField.textContent = '';
            }
        });
    </script>
</body>
</html>

