
<?php
require_once 'controller/BibliotecaController.php';

//cria o controller da Biblioteca
$controller = new BibliotecaController();
$nomeBiblioteca = $controller->getBibliotecaNome();

// Emprestar livro com ID 2
$controller->emprestar(2);

// Listar livros
$livros = $controller->listarLivros();
//observe que em listaLivros a variável $nomeBiblioteca e $livros é usada
include 'view/listaLivros.php';

// Devolver livro com ID 2
$controller->devolver(2);

echo "<hr><h3>Após devolver:</h3>";
$livros = $controller->listarLivros();
include 'view/listaLivros.php';
