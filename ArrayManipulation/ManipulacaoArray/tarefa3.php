<?php
    $europa = array ("Itália" => "Roma", "Luxemburgo" => "Luxemburgo", "Bélgica" => "Bruxelas", "Dinamarca" => "Copenhague", "Finlândia" => "Helsinki", "França" => "Paris", "Eslováquia" => "Bratislava", "Eslovênia" => "Liubliana", "Alemanha" => "Berlim", "Grécia" => "Atenas", "Irlanda" => "Dublin", "Países Baixos" => "Amsterdã", "Portugal" => "Lisboa", "Espanha" => "Madrid", "Suecia" => "Estocolmo", "Reino Unido" => "Londres", "Chipre" => "Nicósia", "Lituânia" => "Vilnius", "República Tcheca" => "Praga", "Estônia" => "Tallin", "Hungria" => "Budapeste", "Letônia" => "Riga", "Malta" => "Valeta", "Áustria" => "Viena", "Polónia" => "Varsóvia");

    echo "<pre>";
        print_r($europa);
    echo "</pre>";

    asort($europa);
    foreach($europa as $pais => $capital){
        echo "A capital do país $pais é $capital<br>";
    }
?>