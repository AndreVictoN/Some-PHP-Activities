<?php

// 1. Inclui o arquivo de conexão com o banco de dados.
require_once 'conexao.php';

// 2. Verifica se o parâmetro 'id' foi recebido na URL.
//    O array $_GET é usado para capturar parâmetros de URL.
if (isset($_GET['id'])) {
    
    // 3. Pega o ID da URL. A função intval() garante que o valor seja um inteiro.
    $id = intval($_GET['id']);

    // 4. Prepara a consulta SQL para deletar o produto.
    //    Usar prepared statements previne SQL Injection.
    $sql = "DELETE FROM produtos WHERE id = :id";
    
    try {
        // 5. Prepara e executa a query.
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        // 6. Redireciona o usuário de volta para a página principal.
        //    Isso evita que a página de exclusão fique visível.
        header("Location: tela_produtos.php");
        exit();
        
    } catch (PDOException $e) {
        // 7. Em caso de erro, mostra uma mensagem ao usuário.
        echo "Erro ao excluir o produto: " . $e->getMessage();
    }
} else {
    // 8. Se o ID não foi enviado, avisa o usuário.
    echo "ID do produto não fornecido.";
}

?>
