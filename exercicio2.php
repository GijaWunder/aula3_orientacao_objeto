<?php

function area_circulo($raio, $pi = 3.14){
    $area = $pi * $raio * $raio;
    return $area;

}

    $raio = readline("informe o raio do circulo: ");
        $area = area_circulo($raio);
        print("A area é " . $area . "\n");

function circunferencia($raio, $pi = 3.14){
        $cir = 2 * $pi * $raio;
        return $cir;

}

    $cir = circunferencia($raio);

    print("A circunferencia é " . $cir . "\n");
