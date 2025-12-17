<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Inclui o arquivo de conexão
    require_once 'conexao.php';

    // Verifica se o formulário foi enviado via POST
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        
        // Recebe e sanitiza os dados do formulário utilizando a função filter_input
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT); 
        $descricao = filter_input(INPUT_POST, 'descricao', FILTER_SANITIZE_SPECIAL_CHARS);
        $categoria = filter_input(INPUT_POST, 'categoria', FILTER_SANITIZE_SPECIAL_CHARS);
        $quantidade = filter_input(INPUT_POST, 'quantidade', FILTER_VALIDATE_INT);
        $preco = filter_input(INPUT_POST, 'preco', FILTER_VALIDATE_FLOAT);

        // Validação dos dados do lado do servidor
        $erros = [];
        if ($id === false || $id <= 0) {
            $erros[] = "ID do produto inválido.";
        }
                                    
        if (!$descricao) {
            $erros[] = "A descrição é obrigatória.";
        }

        if (!$categoria) {
            $erros[] = "A categoria é obrigatória.";
        }

        if ($quantidade === false || $quantidade < 0) {
            $erros[] = "A quantidade deve ser um número inteiro não negativo.";
        }

        if ($preco === false || $preco <= 0) {
            $erros[] = "O preço deve ser um número maior que zero.";
        }
        
        // Se houver erros, salva na session e redireciona para tela produtos
        if (!empty($erros)) {   
            $_SESSION['mensagem'] = $erros;
            $_SESSION['tipo_mensagem'] = "danger";
            header("Location: tela_produtos.php?id=$id");
            exit();
        }
        

        try {
            // Primeiro, busca os dados atuais do produto para comparação
            // COMPLETE: Selecione todos os dados do produto da id especifica, salve na variável $produto_atual
            $sql = "SELECT * FROM produtos where id = :id_especifico";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':id_especifico', $id, PDO::PARAM_INT);
            $stmt->execute();

            $produto_atual = $stmt->fetch(PDO::FETCH_ASSOC);
        
            
            if (!$produto_atual) {
                $_SESSION['mensagem'] = ["Produto não encontrado."];
                $_SESSION['tipo_mensagem'] = "danger";
                header("Location: tela_produtos.php");
                exit();
            }

            // Verifica se houve alteração nos dados
            $houve_alteracao = false;

            if (
                $produto_atual['descricao'] != $descricao ||
                $produto_atual['categoria'] != $categoria ||
                $produto_atual['quantidade'] != $quantidade ||
                floatval($produto_atual['preco']) != $preco
            ) {
                $houve_alteracao = true;
            }

            if (!$houve_alteracao) {
                $_SESSION['mensagem'] = ["Nenhuma alteração foi realizada."];
                $_SESSION['tipo_mensagem'] = "warning";
                header("Location: tela_produtos.php?id=$id");
                exit();
            }

            // Prepara a query de atualização
            $sql = "UPDATE produtos SET 
                        descricao = :descricao,
                        categoria = :categoria, 
                        quantidade = :quantidade,
                        preco = :preco
                    WHERE id = :id";

            $stmt = $pdo->prepare($sql);

            // Vincula os parâmetros
            $stmt->bindParam(':descricao', $descricao);
            $stmt->bindParam(':categoria', $categoria);
            $stmt->bindParam(':quantidade', $quantidade, PDO::PARAM_INT);
            $stmt->bindParam(':preco', $preco);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);

            // Executa a atualização
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $_SESSION['mensagem'] = ["Produto atualizado com sucesso!"];
                $_SESSION['tipo_mensagem'] = "success";
                header("Location: tela_produtos.php?id=$id");
                exit();
            } else {
                $_SESSION['mensagem'] = ["Erro: Nenhuma linha foi atualizada."];
                $_SESSION['tipo_mensagem'] = "danger";
                header("Location: tela_produtos.php?id=$id");
                exit();
            }


        } catch (PDOException $e) {
            $_SESSION['mensagem'] = ["Erro ao atualizar o produto: " . $e->getMessage()];
            $_SESSION['tipo_mensagem'] = "danger";
            header("Location: tela_produtos.php?id=$id");
            exit();
        }                               
                                        
    } else {
        // Se não foi enviado via POST, redireciona para a página principal
        header("Location: tela_produtos.php");
        exit();
}
?>