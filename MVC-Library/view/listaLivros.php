
<?php
    echo "<h2>{$nomeBiblioteca}</h2>";
    echo "<h3>Lista de Livros:</h3>";
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Produtos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="card">
        <div class="card-body">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th scope="col">Título</th>
                        <th scope="col">Status</th>
                    </tr>
                </thead>
                <div class="col-10">
                        <?php foreach ($livros as $livro): ?>
                            <td><?php echo htmlspecialchars($livro->getTitulo()); ?></td>
                                <td><?php echo htmlspecialchars($livro->isDisponivel() ? "Disponível" : "Emprestado"); ?></td>
                            </tr>
                        <?php endforeach; ?>
                </div>
            </table>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
