<?php
    $turma = array(
        '2020001' => array("nome" => "Camila Machado", "b1" => 18, "b2" => 20, "b3" => 15, "b4" => 15),
        '2020002' => array("nome" => "José Augusto", "b1" => 11, "b2" => 20, "b3" => 11, "b4" => 13),
        '2020003' => array("nome" => "Bárbara Lima", "b1" => 15, "b2" => 10, "b3" => 10, "b4" => 12),
    );
    
    $turma['2020004'] = array("nome" => "Sophia Santos Torres", "b1" => 18, "b2" => 30, "b3" => 20, "b4" => 28);
    $turma['2020005'] = array("nome" => "André Victor Gonçalves Nascimento", "b1" => 20, "b2" => 28, "b3" => 18, "b4" => 30);

    echo "<pre>";
        print_r($turma);
    echo "</pre>";

    echo "<h2>Notas da Turma</h2>";
    echo "<table border='1' cellpadding='8' cellspacing='0'>";
    echo "<tr>
            <th>Matrícula</th>
            <th>Nome</th>
            <th>1° Bimestre</th>
            <th>2° Bimestre</th>
            <th>3° Bimestre</th>
            <th>4° Bimestre</th>
            <th>Nota Final</th>
            <th>Situação</th>
        </tr>";

    foreach ($turma as $matricula => $aluno) {
        $notaFinal = $aluno['b1'] + $aluno['b2'] + $aluno['b3'] + $aluno['b4'];
        if($notaFinal >= 60) {$situacao = "Aprovado";}
        else if ($notaFinal < 60 && $notaFinal >= 40) {$situacao = "Recuperação";}
        else if($notaFinal < 40) {$situacao = "Reprovado";}
    
        echo "<tr>
                <td>$matricula</td>
                <td>{$aluno['nome']}</td>
                <td>{$aluno['b1']}</td>
                <td>{$aluno['b2']}</td>
                <td>{$aluno['b3']}</td>
                <td>{$aluno['b4']}</td>
                <td>$notaFinal</td>
                <td>$situacao</td>
                </tr>";
    }
    
    echo "</table>";
?>