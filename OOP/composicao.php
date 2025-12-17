<?php
    require_once 'Caracteristica.php';
    require_once 'Produto.php';

    $p1 = new Produto('Chocolate',10,12);

    $p1->addCaracteristica('Cor','Preto');
    $p1->addCaracteristica('Peso','100g');
    $p1->addCaracteristica('Cacau','70%');
    $p1->addCaracteristica('Orgânico','Sim');

    print 'Produto: '.$p1->getDescricao().'<br><br>';
    print 'Características:<br>';
    foreach ($p1->getCaracteristicas() as $c) {
        print $c->getNome().' - '.$c->getValor().'<br>';
    }
?>
