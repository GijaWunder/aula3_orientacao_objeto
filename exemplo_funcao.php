<?php

function somar($n1, $n2 = 0){
    $soma = $n1 + $n2;
    return $soma;
}

$soma = somar(4, 2);

print (somar(2) . "\n");

print($soma . "\n");
