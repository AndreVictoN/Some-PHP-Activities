<?php
session_start();

require_once 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $senha = filter_input(INPUT_POST, 'senha', FILTER_SANITIZE_SPECIAL_CHARS);
    
    $erros = [];

    if (empty($email) || empty($senha)) {
        $erros[] = "Todos os campos são obrigatório.";
    }
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $erros[] = "Email inválido";
    }

    if (empty($erros)) {
        try {
            $sql = "SELECT id, email, senha FROM usuarios WHERE email = :email";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['email' => $email]);

            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($usuario && password_verify($senha, $usuario['senha'])) {

                $_SESSION['usuario_logado'] = true;
                session_regenerate_id(true);
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_email'] = $usuario['email'];

                if (isset($_POST['rememberMe']) && $_POST['rememberMe'] == 'on') {
                    $cookie_name = "user_login";
                    $cookie_value = $usuario['email'];
                    $expiration_time = time() + (60 * 60 * 24 * 30);
                    setcookie(
                        $cookie_name,
                        $cookie_value,
                        [
                            'expires' => $expiration_time,
                            'path' => '/',
                            'httponly' => true,
                            'secure' => true,
                            'samesite' => 'Lax'
                        ]
                    );
                }

                header("Location: dashboard.php");
                
                exit();
            } else {
                $erros[] = "Email ou senha incorretos.";
            }

        } catch (PDOException $e) {
            $erros[] = "Erro ao verificar credenciais: " . $e->getMessage();
        }
    }

    if (!empty($erros)) {
        $_SESSION['erros_login'] = $erros;
        $_SESSION['email_login'] = $email; 

        header("Location: login.php");
        exit;

    }
} else {
    header("Location: login.php");
    exit;
}
?>
