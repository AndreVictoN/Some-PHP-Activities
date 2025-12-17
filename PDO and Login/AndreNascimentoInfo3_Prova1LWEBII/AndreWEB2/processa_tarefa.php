<?php
require_once 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $descricao = trim($_POST['descricao']);
    $data_entrega = trim($_POST['data_entrega']);

    $erros = [];

    if (empty($descricao) || empty($data_entrega)) {
        $erros[] = "Todos os campos são obrigatório.";
    }

    if (empty($erros)) {
        try {
            $stmt = $pdo->prepare("SELECT id FROM tarefas WHERE descricao = :descricao");
            $stmt->execute(["descricao" => $descricao]);
            
            if ($stmt->rowCount() > 0) {
                $erros[] = "Esta tarefa já está cadastrada.";
            }
        } catch (PDOException $e) {
            $erros[] = "Erro ao verificar tarefa: " . $e->getMessage();
        }
    }

    if (!empty($erros)) {
        session_start();
        $_SESSION['erros_cadastro'] = $erros;
        $_SESSION['dados_cadastro'] = [
            'descricao' => $descricao,
            'data_entrega' => $data_entrega
        ];

        header("Location: cadastrar_tarefa.php");
        exit;
    }

    try {
        $sql = "INSERT INTO tarefas (descricao, data_entrega) VALUES (:descricao, :data_entrega)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            'descricao' => $descricao,
            'data_entrega' => $data_entrega
        ]);

        header("Location: dashboard.php?sucesso=1");
        exit;
    } catch (PDOException $e) {
        echo "Erro ao cadastrar tarefa: " . $e->getMessage();
    }
}

?>
