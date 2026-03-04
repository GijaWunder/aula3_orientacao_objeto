<?php

function fatorial($resposta){
    $fatorial = 1;
    for ($i=$resposta; $i >= 1; $i--) { 
        $fatorial = $fatorial * $i;
    }

    return $fatorial;
}

do{

    // colocar if
    $resposta = readline("informe um numero: ");
    $fat = fatorial($resposta);
    print("fatorial: " . $fat . "\n");

}while($resposta != 0);

