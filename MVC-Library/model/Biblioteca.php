<?php
    require_once 'Livro.php';

    class Biblioteca
    {
        private $nome;
        private $livros = array();

        function __construct($nome) { $this->nome = $nome; }

        public function getNome() { return $this->nome; }
        public function getLivros() { return $this->livros; }

        public function adicionarLivro(Livro $livro) { $this->livros[] = $livro; }
        
        public function emprestarLivro($id) {
            foreach($this->livros as $livro) {
                if($livro->getId() == $id){
                    if($livro->isDisponivel()) {
                        $livro->emprestar();
                        return true;
                    } else { return false; }
                }
            }

            return false;
        }

        public function devolverLivro($id) {
            foreach($this->livros as $livro) {
                if($livro->getId() == $id){
                    if(!$livro->isDisponivel()) {
                        $livro->devolver();
                        return true;
                    } else { return false; }
                }
            }

            return false;
        }
    }
?>