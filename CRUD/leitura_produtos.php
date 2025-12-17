<?php
    require_once 'conexao.php';

    try{
        $sql = "SELECT * FROM produtos ORDER BY id ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }catch(PDOException $e){
        echo "Erro ao buscar produtos: " . $e->getMessage();
        $produtos = [];
    }
?>