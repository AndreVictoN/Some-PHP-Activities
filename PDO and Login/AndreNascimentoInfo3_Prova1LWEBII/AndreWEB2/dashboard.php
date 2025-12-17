<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
} 

if (!isset($_SESSION['usuario_logado'])) {
    header("Location: login.php");
    exit();
}

require_once 'conexao.php';

try {
    $stmt = $pdo->query("SELECT * FROM tarefas ORDER BY data_entrega ASC");
    $tarefas = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Erro ao buscar tarefas: " . $e->getMessage();
    $tarefas = [];
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-secondary">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Gerenciador de Tarefas</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="cadastrar_tarefa.php">Cadastrar Tarefa</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Listar Tarefas</a>
                    </li>
                </ul>
            </div>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="logout.php">Sair</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-10 mx-auto">
                <h5>Olá!</h5>

                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5>Tarefas Cadastradas</h5>
                    </div>
                    <div class="card-body">

                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Descrição</th>
                                    <th scope="col">Data de Entrega</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($tarefas as $tarefa): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($tarefa['id']); ?></td>
                                    <td><?php echo htmlspecialchars($tarefa['descricao']); ?></td>
                                    <td><?php echo htmlspecialchars($tarefa['data_entrega']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>

                    </div>
                </div>

            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>