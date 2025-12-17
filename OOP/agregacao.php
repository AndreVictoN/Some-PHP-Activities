<?php
    require_once "Produto.php";
    require_once "Cesta.php";

    $p1 = new Produto('Chocolate', 10, 5);

    print 'Descrição: '.$p1->getDescricao().', Estoque: '.$p1->getEstoque().', Preço: '. $p1->getPreco();

    $p1->setDescricao('Chocolate 70%');
    $p1->setPreco(15);

    print '<br>Descrição: '.$p1->getDescricao().', Estoque: '.$p1->getEstoque().', Preço: '. $p1->getPreco();

    $num = 3;
    if($p1->diminuirEstoque($num))
        print '<br>Estoque atual após adicionar '.$num.': '.$p1->getEstoque();
    else
        print '<br>Não foi possível atualizar o estoque';

    $p1->aumentarEstoque(10);
    print '<br>Estoque atual após adicionar 10: '.$p1->getEstoque();

    $c1 = new Cesta();

    $p1 = new Produto ('Chocolate',10,5);
    $p2 = new Produto ('Café',100,7);
    $p3 = new Produto ('Mostarda',50,3);

    $c1->addItem($p1);
    $c1->addItem($p2);
    $c1->addItem($p3);

    print '<br>Cesta criada em: '.$c1->getTime().'<br>';

    foreach ($c1->getItens() as $item) {
        print 'Item: '.$item->getDescricao().'<br>';
    }
?>