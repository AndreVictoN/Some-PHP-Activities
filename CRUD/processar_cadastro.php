<?php
require_once 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $descricao = trim($_POST['descricao'] ?? '');
    $categoria = trim($_POST['categoria'] ?? '');
    $quantidade = filter_input(INPUT_POST, 'quantidade', FILTER_VALIDATE_INT);
    $preco = filter_input(INPUT_POST, 'preco', FILTER_VALIDATE_FLOAT, FILTER_FLAG_ALLOW_FRACTION);

    $erros = [];

    if (empty($descricao) || empty($categoria) || empty($quantidade) || empty($preco)) {
        $erros[] = "Todos os campos são obrigatório.";
    }

    try {
        $sql = "INSERT INTO produtos (descricao, categoria, quantidade, preco) VALUES (:descricao, :categoria, :quantidade, :preco)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            'descricao' => $descricao,
            'quantidade' => $quantidade,
            'categoria' => $categoria,
            'preco' => $preco
        ]);

        header("Location: tela_produtos.php");
        exit;
    } catch (PDOException $e) {
        echo "Erro ao cadastrar produto: " . $e->getMessage();
    }
}

?>
