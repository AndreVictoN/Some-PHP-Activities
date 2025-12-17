<?php
    require_once "Produto.php";
    date_default_timezone_set('America/Sao_Paulo');
    
    class Cesta
    {
        private $timeStamp;
        private $itens;

        public function __construct()
        {
            $this->timeStamp = date("Y-d-m H:i:s");
            $this->itens = array();
        }

        public function addItem($p)
        {
            $this->itens[] = $p;
        }

        public function getItens() { return $this->itens; }
        public function getTime() { return $this->timeStamp; }
    }
?>