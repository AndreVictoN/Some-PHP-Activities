<?php
    require_once __DIR__ . '/../model/Biblioteca.php';

    class BibliotecaController {
        private $biblioteca;

        public function __construct() {
            //instancie uma nova biblioteca com nome desejado
            $this->biblioteca = new Biblioteca("Biblioteca Estadual");
            // Adicionando livros(simulando um banco de Dados)
            //crie outras instâncias de livros
            $this->biblioteca->adicionarLivro(new Livro(1, "O Senhor dos Anéis"));
            $this->biblioteca->adicionarLivro(new Livro(2, "Five Nights at Freddy's: Into the Pit"));
            $this->biblioteca->adicionarLivro(new Livro(3, "Bakemonogatari, Part 1: Monster Tale"));
            $this->biblioteca->adicionarLivro(new Livro(4, "Bakemonogatari, Part 2: Monster Tale"));
            $this->biblioteca->adicionarLivro(new Livro(5, "Evil Roots: Killer Tales of the Botanical Gothic"));
        }

        public function getBibliotecaNome() {
            return $this->biblioteca->getNome();
        }

        public function listarLivros() {
            //retorna a chamada do método getLivros do objeto biblioteca
            return $this->biblioteca->getLivros();
        }

        public function emprestar($id) {
            //retorna a chamada do método emprestarLivro do objeto biblioteca
            return $this->biblioteca->emprestarLivro($id);
        }

        public function devolver($id) {
            //retorna a chamada do método devolverLivro do objeto biblioteca
            return $this->biblioteca->devolverLivro($id);
        }
    }
?>