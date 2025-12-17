<?php
    require_once("Pessoa.php");

    class Aluno extends Pessoa
    {
        private $disciplinas;
        private $turma;

        public function __construct($nome, $endereco, $telefone,$turma){
            parent::__construct($nome, $endereco, $telefone);
		
		    $this->turma = $turma;
		    $this->disciplinas = array();
        }

        public function addDisciplina($disciplina){
            $this->disciplinas[] = $disciplina;
        }

        public function imprime(){
            parent::imprime();

            echo "<br>Turma:".$this->turma;

            if(count($this->disciplinas)>0){
                echo "<br>Disciplinas Matriculadas:";
                foreach ($this->disciplinas as $d){
                    echo "<br>".$d;
                }
            }else{
                echo "<br>Nenhuma disciplina matriculada.";
            }
        }

    }
?>