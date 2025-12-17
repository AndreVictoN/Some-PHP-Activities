<?php
    require_once 'Fabricante.php';
    require_once 'Produto.php';

    $p1 = new Produto('Chocolate',10,7);
    $f1 = new Fabricante('Chocolate Factory', 'Willy Wonka Street', '1234985235');
    
    $p1->setFabricante($f1);

    print 'A descrição é '.$p1->getDescricao().'<br>';
    print 'O fabricante é '.$p1->getFabricante()->getNome().'<br>';
?>