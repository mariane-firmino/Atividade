<?php
$a = 1;
$b = 1;
$c = 2;

$n = 10;
if($n < 3){
    echo 'A sequência deve ter pelo menos 3 termos';
} else{
    echo $a.' ';
    echo $b.' ';
    echo $c.' ';
    for($i = 4; $i <= $n; $i++){
        $novo = $a + $b + $c;
        echo $novo.' ';
        $a = $b;
        $b = $c;
        $c = $novo;
    }
}
?>