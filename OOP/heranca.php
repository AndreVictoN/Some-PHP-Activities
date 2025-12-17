<?php
    require_once "Pessoa.php";
    require_once "Aluno.php";
    require_once "Professor.php";

	$a = new Aluno("Jose","Rua da Alegria,31", "93333-3333","INFO3");
	$a->addDisciplina("WEB2");
	$a->addDisciplina("Redes");
	$a->imprime();

    $a2 = new Aluno("Maria","Rua da Felicidade,32", "93333-3332","INFO3");
    echo "<br>";
    $a2->imprime();

    $a3 = new Professor("Alisson", "Rua dos GOATS,67", "96967-6769");
    $a3->addAulas("LP2");
    $a3->addAulas("LLP2");
    echo "<br>";
    $a3->imprime();
?>