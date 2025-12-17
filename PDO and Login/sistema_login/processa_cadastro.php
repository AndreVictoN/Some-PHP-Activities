<?php
//Incluir o arquivo de conexão com o Banco de Dados
require_once 'conexao.php';

// Verificar se o formulário foi enviado via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Receber e sanitizar os dados do formulário
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];
    $confirmar_senha = $_POST['confirmar_senha'];

    // Array para armazenar mensagens de erro
    $erros = [];

    // Validações básicas
    if (empty($nome) || empty($email) || empty($senha) || empty($confirmar_senha)) {
        $erros[] = "Todos os campos são obrigatório.";
    }
    if (strlen($senha) < 6) {
        $erros[] = "A senha deve ter pelo menos 6 caracteres.";
    }
    if ($senha !== $confirmar_senha) {
        $erros[] = "As senhas não coincidem.";
    }

    // Verificar se o email já está cadastrado
    if (empty($erros)) {
        try {
            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = :email");
            $stmt->execute(["email" => $email]);
            
            //verifica se houve algum retorno da consulta
            if ($stmt->rowCount() > 0) {
                $erros[] = "Este email já está cadastrado.";
            }
        } catch (PDOException $e) {
            $erros[] = "Erro ao verificar email: " . $e->getMessage();
        }
    }

    // Se há erros, armazenar na sessão para exibir no formulário
    if (!empty($erros)) {
        session_start();
        $_SESSION['erros_cadastro'] = $erros;
        $_SESSION['dados_cadastro'] = [
            'nome' => $nome,
            'email' => $email
        ];

        //Redireciona para tela de cadastro
        header("Location: cadastro.php");
        exit;
    }

    try {
        // Criptografar a senha usando password_hash()
        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

        //Comando sql para inserir
        $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (:nome, :email, :senha)";

        //Pré-processa a query de inserção
        $stmt = $pdo->prepare($sql);

        //Executa os dados 
        $stmt->execute([
            'nome' => $nome,
            'email' => $email,
            'senha' => $senha_hash
        ]);

        // Redireciona para a tela de login, com indicação de sucesso no cadastro
        header("Location: login.php?sucesso=1");
        exit; // Garantir que o script pare de executar.
    } catch (PDOException $e) {
        echo "Erro ao cadastrar usuário: " . $e->getMessage();
    }
}

?>
