<?php
    $grupo = array ("Sophia" => "31", "Jacob" => "41", "William" => "39", "Ramesh" => "40");

    echo "<pre>";
        print_r($grupo);
    echo "</pre>";

    asort($grupo);
    echo "<pre>";
        print_r($grupo);
    echo "</pre>";

    ksort($grupo);
    echo "<pre>";
        print_r($grupo);
    echo "</pre>";

    arsort($grupo);
    echo "<pre>";
        print_r($grupo);
    echo "</pre>";

    krsort($grupo);
    echo "<pre>";
        print_r($grupo);
    echo "</pre>";
?>