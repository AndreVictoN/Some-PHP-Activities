<?php
    require_once "Fabricante.php";
    require_once "caracteristica.php";

    class Produto
    {
        private $descricao;
        private $estoque;
        private $preco;
        private $fabricante;
        private $caracteristicas;

        public function aumentarEstoque($unidade){
            if(is_numeric($unidade) AND $unidade>0){
                $this->estoque += $unidade;
            }
        }

        public function diminuirEstoque($unidade){
            if(is_numeric($unidade) AND $unidade>0){
                $aux = $this->estoque - $unidade;
                if($aux >= 0){
                    $this->estoque = $aux;
                    return TRUE;
                }
            }
            return FALSE;
        }

        public function setDescricao($descricao){
            $this->descricao = $descricao;
        }

        public function setEstoque($estoque){
            $this->estoque = $estoque;
        }

        public function setPreco($preco){
            $this->preco = $preco;
        }

        public function setFabricante($fabricante){
            $this->fabricante = $fabricante;
        }

        public function addCaracteristica($nome, $valor){
            $novaCaracteristica = new Caracteristica($nome, $valor);
            $this->caracteristicas[] = $novaCaracteristica;
        }

        public function getDescricao(){ return $this->descricao; }
        public function getEstoque(){ return $this->estoque; }
        public function getPreco(){ return $this->preco; }
        public function getFabricante(){ return $this->fabricante; }
        public function getCaracteristicas(){ return $this->caracteristicas; }

        public function __construct($descricao, $estoque, $preco){
            $this->descricao = $descricao;
            $this->estoque = $estoque;
            $this->preco = $preco;
            $this->caracteristicas = array();
        }

        public function __destruct(){}
    }
?>