<?php
// TAREFA: Iniciar sessão
session_start();

// TAREFA: Incluir arquivo de conexão com o banco de dados
require_once 'conexao.php';

// TAREFA: Verificar se o formulário foi enviado via método POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // TAREFA: Receber e sanitizar os dados do formulário (email e senha).
    // Dica: Pesquise e use filter_input para segurança.
    // FILTER_SANITIZE_EMAIL para email
    // FILTER_SANITIZE_SPECIAL_CHARS para senha
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $senha = filter_input(INPUT_POST, 'senha', FILTER_SANITIZE_SPECIAL_CHARS);
    
    // Array para armazenar mensagens de erro
    $erros = [];

    // Validações básicas: 
    // TAREFA: validar email e senha e incluir os erros no array, caso ocorram.
    // Verifique se os campos não estão vazios e se o email é válido.
    // Pesquise sobre filter_var / FILTER_VALIDATE_EMAIL
    if (empty($email) || empty($senha)) {
        $erros[] = "Todos os campos são obrigatório.";
    }
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $erros[] = "Email inválido";
    }


    // Se não há erros de validação inicial, tentar verificar as credenciais no banco de dados
    if (empty($erros)) {
        try {
            //Buscar o usuário pelo email no banco de dados.
            // TAREFA: Crie um código SQL para selecionar o 'id', 'nome', 'email' e 'senha' do usuário onde o 'email' corresponda ao email enviado no formulário.
            // Use prepared statements para evitar injeção de SQL.
            $sql = "SELECT id, nome, email, senha, tipo_usuario, data_cadastro FROM usuarios WHERE email = :email";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['email' => $email]);

            // Buscando os dados do usuário
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC); // Use FETCH_ASSOC para obter um array associativo

            // Verificar se o usuário exist e e se a senha está correta.
            // password_verify é essencial para senhas hash.
            if ($usuario && password_verify($senha, $usuario['senha'])) {

                // Login bem-sucedido: criar variáveis de sessão para o usuário logado
                $_SESSION['usuario_logado'] = true;
                session_regenerate_id(true); // Gera um novo ID e descarta o antigo
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nome'] = $usuario['nome'];
                $_SESSION['usuario_email'] = $usuario['email'];
                $_SESSION['tipo_usuario'] = $usuario['tipo_usuario'];

                // TAREFA:
                // Implementar "Lembrar de mim"
                if (isset($_POST['rememberMe']) && $_POST['rememberMe'] == 'on') {
                    $cookie_name = "user_login";
                    $cookie_value = $usuario['email']; // Criar cookies com o email do usuário
                    $expiration_time = time() + (60 * 60 * 24 * 30); //  30 dias em segundos
                    setcookie(
                        $cookie_name,
                        $cookie_value,
                        [
                            'expires' => $expiration_time,
                            'path' => '/',          // Disponível em todo o site
                            'httponly' => true,     // IMPEDE acesso via JavaScript (mitiga XSS)
                            'secure' => true,       // APENAS enviado via HTTPS (protege contra interceptação)
                            'samesite' => 'Lax'     // Proteção contra CSRF (recomenda-se 'Lax' ou 'Strict')
                        ]
                    );
                }

                // Redirecionar com base no tipo de usuário
                if ($_SESSION['tipo_usuario'] == 'admin') {
                    header("Location: admin_dashboard.php");
                } else {
                    header("Location: dashboard.php");
                }
                exit();
                // Lembre-se de usar exit; após o header para garantir que o script pare.
            } else {
                // Se o usuário não existe ou a senha está incorreta
                $erros[] = "Email ou senha incorretos.";
            }

        } catch (PDOException $e) {
            // Erro na conexão ou consulta ao banco de dados
            $erros[] = "Erro ao verificar credenciais: " . $e->getMessage();
        }
    }

    // Se há erros (seja de validação ou de credenciais), armazená-los na sessão e redirecionar de volta para a página de login para exibi-los.
    if (!empty($erros)) {
        $_SESSION['erros_login'] = $erros;
        // Armazena o email para preencher o campo novamente
        $_SESSION['email_login'] = $email; 

        header("Location: login.php");
        exit;

    }
} else {
    // Se o acesso a este arquivo não foi via POST (ex: tentou acessar diretamente pela URL)
    // Redirecionar para a página de login.
    header("Location: login.php");
    exit;
}
?>
