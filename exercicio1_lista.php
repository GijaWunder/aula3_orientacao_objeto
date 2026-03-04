<?php

function funcao($x){
    $f = (5*$x)+(2*$x)+3;

    return $f; 
}

for ($i=0; $i < 5; $i++) { 
    $x = readline("informe o x: ");
    $f = funcao($x);
    print($f . "\n");
}




