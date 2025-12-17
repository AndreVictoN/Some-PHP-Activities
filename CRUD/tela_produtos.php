<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $sucesso_cadastro = isset($_GET['sucesso']) && $_GET['sucesso'] == '1';

    $mensagens = isset($_SESSION['mensagem']) ? $_SESSION['mensagem'] : [];
    $tipo_mensagem = isset($_SESSION['tipo_mensagem']) ? $_SESSION['tipo_mensagem'] : [];

    unset($_SESSION['mensagem']);
    unset($_SESSION['tipo_mensagem']);

    require_once 'leitura_produtos.php';

    $modo_edicao = false;
    $produto_edicao = null;

    if (isset($_GET['id']) && !empty($_GET['id'])) {
        //continue o código aqui
        // Captura e valida o parâmetro 'id' enviado pela URL (GET), garantindo que seja um número int
        $id_edicao = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        //Garante que o ID seja válido (maior que zero).
        if ($id_edicao > 0) {
            try {
                // Busca o produto específico para edição
                // COMPLETE O CÓDIGO:
                // 1. Escreva uma instrução SQL para selecionar todos os campos de um produto com um "id" específico
                $sql = "SELECT * FROM produtos where id = :id_edicao";
                // 2. Utilize o método prepare() do objeto PDO para preparar a instrução SQL.
                $stmt = $pdo->prepare($sql);
                // 3. Vincule o parâmetro: use o método bindParam() para associar o valor do ID ao parâmetro :id da consulta. Especifique que o tipo de dado é inteiro (PDO::PARAM_INT).
                $stmt->bindParam(':id_edicao', $id_edicao, PDO::PARAM_INT);
                // 4. Chame o método execute() para rodar a consulta no banco de dados.
                $stmt->execute();


                // Recupera os dados como um array associativo utilizando o método fetch(PDO::FETCH_ASSOC). Armazena esse array na variável `$produto_edicao`. Não é necessária a função fetchAll(), pois se espera apenas um produto
                $produto_edicao = $stmt->fetch(PDO::FETCH_ASSOC);

                // Se os dados do produto foram encontrados 
                // com sucesso, o sistema ativa o modo de edição.
                if ($produto_edicao) {
                    $modo_edicao = true;
                    $titulo_pagina = "Atualizar Produto";
                    $titulo_botao = "Salvar Alterações";

                    //Imprimir apenas para debug! Remover ao final!
                    /*echo "<pre>";
                    echo print_r($produto_edicao);
                    echo "</pre>";*/
                }
            }   catch (PDOException $e) {
                echo "Erro ao buscar produto: " . $e->getMessage();
            }
        }
    } else {
        $titulo_pagina = "Cadastrar Produto";
        $titulo_botao = "Cadastrar Produto";
    }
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
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <h1 class="mb-4 text-center text-secondary">
                    <?php echo $titulo_pagina;?>
                </h1>
            <?php if (!empty($mensagens)): ?>
                <div class="alert alert-<?php echo $tipo_mensagem ?> alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        <?php foreach ($mensagens as $mensagem): ?>
                            <li><?php echo htmlspecialchars($mensagem); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php if ($sucesso_cadastro): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    Cadastro realizado com sucesso!
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

                <div class="card shadow-sm">
                    <div class="card-body">
                        <form action="<?php echo $modo_edicao ? 'processar_atualizacao.php' : 'processar_cadastro.php'; ?>" method="POST" id="formCadastro">
                            <div class="mb-3">
                                <label for="descricao" class="form-label">Descrição do Produto</label>
                                <?php if($modo_edicao) { ?>
                                    <input  type="text" 
                                        class="form-control" 
                                        id="descricao" 
                                        name="descricao" 
                                        placeholder="Informe a descrição do produto"
                                        value="<?php echo $modo_edicao ? htmlspecialchars($produto_edicao['descricao']) : ''; ?>" 
                                        required>
                                <?php } else { ?>
                                <input type="text" class="form-control" id="descricao" name="descricao" 
                                        placeholder="Informe a descrição do produto" required>
                                <?php } ?>
                            </div>

                            <div class="mb-3">
                                <label for="categoria" class="form-label">Categoria do Produto</label>
                                <?php if($modo_edicao) { ?>
                                    <input  type="text" 
                                        class="form-control" 
                                        id="categoria" 
                                        name="categoria" 
                                        placeholder="Informe a categoria do produto"
                                        value="<?php echo $modo_edicao ? htmlspecialchars($produto_edicao['categoria']) : ''; ?>" 
                                        required>
                                <?php } else { ?>
                                <input type="text" class="form-control" id="categoria" name="categoria" 
                                        placeholder="Informe a categoria do produto" required>
                                <?php } ?>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="quantidade" class="form-label">Quantidade</label>
                                <?php if($modo_edicao) { ?>
                                    <input  type="number" 
                                        class="form-control" 
                                        id="quantidade" 
                                        name="quantidade" 
                                        placeholder="Informe a quantidade do produto"
                                        value="<?php echo $modo_edicao ? htmlspecialchars($produto_edicao['quantidade']) : ''; ?>" 
                                        required>
                                <?php } else { ?>
                                    <input type="number" class="form-control" id="quantidade" name="quantidade" 
                                            value="1" min="1" required>
                                <?php } ?>
                                </div>
                                <div class="col-md-6">
                                    <label for="preco" class="form-label">Preço Unitário (R$)</label>
                                <?php if($modo_edicao) { ?>
                                    <input  type="number" 
                                        class="form-control" 
                                        id="preco" 
                                        name="preco" 
                                        placeholder="Informe o preco do produto"
                                        value="<?php echo $modo_edicao ? htmlspecialchars($produto_edicao['preco']) : ''; ?>" 
                                        required>
                                <?php } else { ?>
                                    <input type="number" class="form-control" id="preco" name="preco" 
                                            value="0.01" min="0.01" step="0.01" required>
                                <?php } ?>
                                </div>
                                <!-- Campo oculto para o ID (apenas no modo edição) -->
                                <?php if ($modo_edicao): ?>
                                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($produto_edicao['id']); ?>">
                                <?php endif; ?>
                            </div>

                            <div class="p-4 d-flex justify-content-between">
                                <!-- botão principal-->
                                <button type="submit" class="btn btn-primary flex-grow-1 me-2">
                                    <?php echo $titulo_botao ?>
                                </button>
                                
                                <!-- botões secundários-->
                                <?php if ($modo_edicao): ?>
                                    <a href="tela_produtos.php" class="btn btn-outline-secondary flex-grow-1 ms-2">Voltar ao Modo Cadastro</a>
                                <?php else: ?>
                                    <button type="reset" class="btn btn-secondary flex-grow-1 me-2 ms-2">Limpar Campos</button>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Descrição</th>
                                    <th scope="col">Categoria</th>
                                    <th scope="col">Preço</th>
                                    <th scope="col">Quantidade</th>
                                    <th scope="col">Ações</th>
                                </tr>
                            </thead>
                            <div class="col-10">
                                <?php if (empty($produtos)) { ?>
                                    <div class="alert alert-warning mt-4 text-center fs-5 col-8 mx-auto" role="alert">
                                        Nenhum produto cadastrado!
                                    </div>
                                <?php } else { ?>
                                    <?php foreach ($produtos as $produto): ?>
                                        <tr class="<?php echo ($modo_edicao && $produto['id'] == $produto_edicao['id']) ? 'table-warning' : ''; ?>">
                                            <td><?php echo htmlspecialchars($produto['id']); ?></td>
                                            <td><?php echo htmlspecialchars($produto['descricao']); ?></td>
                                            <td><?php echo htmlspecialchars($produto['categoria']); ?></td>
                                            <td><?php echo "R$ " . htmlspecialchars($produto['preco']); ?></td>
                                            <td><?php echo htmlspecialchars($produto['quantidade']); ?></td>
                                            <td> 
                                                <a href="tela_produtos.php?id=<?php echo $produto['id'] ?>" class="btn btn-warning me-2">Atualizar</a>
                                                <a href="excluir_produto.php?id=<?php echo $produto['id'] ?>" class="btn btn-danger" onclick="return confirm('Tem certeza que deseja excluir este produto?');">Excluir</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php } ?>
                            </div>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
