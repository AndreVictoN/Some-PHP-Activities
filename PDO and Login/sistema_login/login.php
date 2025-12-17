<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
} 

// Verificar se há mensagem de sucesso do cadastro,
$sucesso_cadastro = isset($_GET['sucesso']) && $_GET['sucesso'] == '1';

// --- 1. Verificação Imediata de Usuário Logado na Sessão ---
// Esta é a primeira e mais rápida verificação. Se o usuário já está autenticado
// pela sessão, não há necessidade de verificar cookies ou exibir o formulário de login.
if (isset($_SESSION['usuario_logado']) && $_SESSION['usuario_logado'] === true) {
    if ($_SESSION['tipo_usuario'] == 'admin') {
        header("Location: admin_dashboard.php");
    } else {
        header("Location: dashboard.php");
    }
    exit();
}

// --- 2. Tentar Autenticação via Cookie 'Lembrar de Mim' ---
// Esta lógica só é executada se o usuário NÃO estiver logado na sessão.
else if (isset($_COOKIE['user_login'])) {
    //Se não estiver logado na sessão, recupera os dados do cookie
    $email_cookie = filter_var($_COOKIE['user_login'], FILTER_SANITIZE_EMAIL);

    // Consultar o banco de dados para autenticar o usuário com base no email do cookie    
    try {
        require_once 'conexao.php'; // Incluir sua conexão com o banco de dados
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = :email");
        $stmt->bindParam(':email', $email_cookie); //outra maneira de passar os parâmetros
        $stmt->execute();
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        //busca os dados do usuário e atualiza a sessão
        if ($usuario) {
            $_SESSION['usuario_logado'] = true;
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            $_SESSION['usuario_email'] = $usuario['email'];

            //busca os dados do usuário e atualiza a sessão
            $_SESSION['tipo_usuario'] = $usuario['tipo_usuario']; //Adiciona tipo_usuário

            if ($_SESSION['tipo_usuario'] == 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: dashboard.php");
            }
            
            exit();
        }
    } catch (PDOException $e) {
        // Tratar erro de conexão ou consulta
        $erros[] = "Erro ao buscar as credenciais do usuário: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login de Usuário</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
    <div class="container mt-5 col-md-4">
    <div class="card p-4 shadow-sm"">
        <h2 class="text-center mb-4 text-secondary">Login de Usuário</h2>
        <!-- Mensagem de sucesso do cadastro -->
        <?php if ($sucesso_cadastro): ?>
            <div class="alert alert-success">
                Cadastro realizado com sucesso! <br> Faça login para continuar.
            </div>
        <?php endif; ?>
        <form action="processa_login.php" method="POST">
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Seu Email" required>
            </div>
            <div class="mb-3">
                <label for="senha" class="form-label">Senha</label>
                <input type="password" class="form-control" id="senha" name="senha" placeholder="Sua Senha" required minlenght="6">
            </div>
            <!-- Opção Lembrar de Mim -->
            <div class="form-check mb-3">
                <input type="checkbox" class="form-check-input" id="rememberMe" name="rememberMe">
                <label class="form-check-label" for="rememberMe">Lembrar de mim</label>
            </div>
            <button type="submit" class="btn btn-primary w-100">Entrar</button>
            <p class="mt-3 text-center">Não tem uma conta? <a href="cadastro.php">Cadastre-se</a></p>
        </form>
    </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>