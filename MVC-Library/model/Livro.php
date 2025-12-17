<?php
    class Livro {
        private $id;
        private $titulo;
        private $disponivel;

        public function __construct($id, $titulo, $disponivel = true) {     
            $this->id = $id;
            $this->titulo = $titulo;
            $this->disponivel = $disponivel;

        }

        public function getId() {
            return $this->id;
        }

        public function getTitulo() {
            return $this->titulo;
        }

        //completar os outros métodos
        public function isDisponivel() {
            return $this->disponivel;
        }

        public function emprestar() {
            //se livro estiver disponível, mudar para false
            if($this->disponivel) { $this->disponivel = false; }
        }

        public function devolver() {
            //mudar disponibilidade para true
            if(!$this->disponivel) { $this->disponivel = true; }
        }
    }
?>