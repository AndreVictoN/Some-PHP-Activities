<?php
$a = array("verde", "vermelho", "azul");
	echo "<br>Array Inicial";
	echo "<pre>";
		print_r($a);
	echo "</pre>";

	array_unshift($a, "ciano");
	echo "<br>Após array_unshift";
	echo "<pre>";
		print_r($a);
	echo "</pre>";

	array_push($a,"amarelo");

	echo "<br>Após array_push";
	echo "<pre>";
		print_r($a);
	echo "</pre>";

	$a[] = "preto";
echo "<br>Após array[] = valor";
	echo "<pre>";
		print_r($a);
	echo "</pre>";

    $valor = array_shift($a);
	echo "<br>Valor removido: ".$valor;
	echo "<br>Após array_shift";
	echo "<pre>";
		print_r($a);
	echo "</pre>";
	
	$valor = array_pop($a);
	echo "<br>Valor removido: ".$valor;
	echo "<br>Após array_pop";
	echo "<pre>";
		print_r($a);
	echo "</pre>";

	$b = array_reverse($a);
	echo "<br>Após array_reverse";
	echo "<pre>";
		print_r($b);
	echo "</pre>";


    $a = array("verde", "vermelho");
    $b = array("amarelo", "preto");

    echo '<br>Array $a';
    echo "<pre>";
        print_r($a);
    echo "</pre>";

    echo '<br>Array $b';
    echo "<pre>";
        print_r($b);
    echo "</pre>";

    $c = array_merge($a, $b);

    echo "<br>Após array_merge";
    echo "<pre>";
        print_r($c);
    echo "</pre>";

    $a = array("nome"=>"tiago", "idade"=>15);
    $b = array("nome"=>"mateus", "idade"=>16);

    echo '<hr>';
    echo '<br>Array $a';
    echo "<pre>";
        print_r($a);
    echo "</pre>";

    echo '<br>Array $b';
    echo "<pre>";
        print_r($b);
    echo "</pre>";

    $c = array_merge($a, $b);

    echo "<br>Após array_merge";
    echo "<pre>";
        print_r($c);
    echo "</pre>";

    $a = array("nome1"=>"tiago", "idade1"=>15);
    $b = array("nome2"=>"mateus", "idade2"=>16);

    echo '<hr>';
    echo '<br>Array $a';
    echo "<pre>";
        print_r($a);
    echo "</pre>";

    echo '<br>Array $b';
    echo "<pre>";
        print_r($b);
    echo "</pre>";

    $c = array_merge($a, $b);

    echo "<br>Após array_merge";
    echo "<pre>";
        print_r($c);
    echo "</pre>";

    $a = array("nome"=>"tiago", "idade"=>15, "curso"=>"INFO");

    echo '<br>print_r($a)';
    echo "<pre>";
        print_r($a);
    echo "</pre>";

    echo '<br>print_r(array_keys($a))';
    echo "<pre>";
        print_r(array_keys($a));
    echo "</pre>";

    echo '<br>print_r(array_values($a))';
    echo "<pre>";
        print_r(array_values($a));
    echo "</pre>";

    $qt = count($a);
    echo "<br>Quantidade de Elementos: ".$qt;

	$a = array("arroz", "feijão", "trigo", "biscoito");
	
	echo "<br>print_r";
	echo "<pre>";
		print_r($a);
	echo "</pre>";

	$chave = "trigo";
	if(in_array($chave, $a)){
		echo $chave." encontrado<br>";
	}else{
		echo $chave ." não encontrado<br>";
	}

	sort($a);
	echo "<br>Após sort";
	echo "<pre>";
		print_r($a);
	echo "</pre>";

	rsort($a);
	echo "<br>Após rsort";
	echo "<pre>";
		print_r($a);
	echo "</pre>";

    $a = array("arroz", "feijão", "trigo", "biscoito");
	
	echo "<br>print_r";
	echo "<pre>";
		print_r($a);
	echo "</pre>";

	
	asort($a);
	echo "<br>Após asort";
	echo "<pre>";
		print_r($a);
	echo "</pre>";

	arsort($a);
	echo "<br>Após arsort";
	echo "<pre>";
		print_r($a);
	echo "</pre>";

	$b = array("potencia"=>"1.0", "cor"=>"branco", "modelo"=>"palio","opcional"=>"ar condicionado");
	
	echo "<br>print_r";
	echo "<pre>";
		print_r($b);
	echo "</pre>";

	ksort($b);
	echo "<br>Após ksort";
	echo "<pre>";
		print_r($b);
	echo "</pre>";

	sort($b);	//testar com asort também
	echo "<br>Após sort";
	echo "<pre>";
		print_r($b);
	echo "</pre>";

    $data = "05/08/2019";
	$a = explode("/",$data);

	echo "<br>dia: ".$a[0];
	echo "<br>mês: ".$a[1];
	echo "<br>ano: ". $a[2];
	echo "<br>";
	
	$b = ["05","08","2019"];

	echo "<br>print_r";
	echo "<pre>";
		print_r($b);
	echo "</pre>";

	$c = implode("/", $b);

	echo "<br>Data: ". $c;


?>
