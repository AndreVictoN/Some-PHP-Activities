<?php
    class Pessoa
    {
        private $nome;
        private $endereco;
        private $telefone;

        public function __construct($nome, $endereco, $telefone){
            $this->nome = $nome;
            $this->endereco = $endereco;
            $this->telefone = $telefone;
        }

        public function imprime(){
            echo "<br>Nome: ".$this->nome;
            echo "<br>Endereço: ".$this->endereco;
            echo "<br>Telefone: ".$this->telefone;
        }
    }
?>