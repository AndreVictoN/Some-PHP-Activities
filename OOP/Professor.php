<?php
    require_once "Pessoa.php";

    class Professor extends Pessoa
    {
        private $ministraAulas;

        public function __construct($nome, $endereco, $telefone)
        {
            parent::__construct($nome, $endereco, $telefone);
            $this->ministraAulas = array();
        }

        public function addAulas($aula)
        {
            $this->ministraAulas[] = $aula;
        }

        public function imprime()
        {
            parent::imprime();
            echo "<br>Aulas:";

            foreach ($this->ministraAulas as $a){
                echo "<br>".$a;
            }
        }
    }
?>