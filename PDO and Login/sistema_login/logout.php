<?php
session_start();

// Destruir todas as variáveis de sessão
$_SESSION = array();

// Destruir a sessão
session_destroy();

// Destroi o cookie 'user_login'
setcookie('user_login', '', time() - 3600, "/");

// Redirecionar para a página de login
header("Location: login.php");
exit;
?>
