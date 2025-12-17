<?php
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
?>