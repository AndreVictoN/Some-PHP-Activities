<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Tarefas</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <!-- Barra de Navegação Bootstrap -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-secondary">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Gerenciador de Tarefas</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Cadastrar Tarefa</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">Listar Tarefas</a>
                    </li>
                </ul>
            </div>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="logout.php">Sair</a>
            </div>
        </div>
    </nav>

    <!-- Conteúdo principal da página -->
    <div class="container mt-5">

        <h4 class="mb-4 text-primary">Cadastrar Nova Tarefa</h4>

        <!-- Formulário de Cadastro de Tarefas -->
        <form action="processa_tarefa.php" method="POST">
            <div class="mb-3">
                <label for="descricao" class="form-label">Descrição da Tarefa:</label>
                <input type="text" class="form-control" id="descricao" name="descricao" required>
            </div>
            <div class="mb-3">
                <label for="data_entrega" class="form-label">Data de Entrega:</label>
                <input type="date" class="form-control" id="data_entrega" name="data_entrega" required>
            </div>
            <button type="submit" class="btn btn-primary">Cadastrar</button>
        </form>
    </div>

    <!-- Bootstrap JS e Popper.js (bundle inclui ambos) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>