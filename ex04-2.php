<?php
$v = [3, 5, 7, 2, 8, 10, 4, 6, 1, 9]; // vetor
$n1= 11; // número que eu quero procurar
$cont = 0; // contar a prosição do vetor
$verifica = false;
print_r($v); // mostra todas as posições do vetor 
echo '<br>';


for($i = 0; $i < count($v); $i++){
    if($v[$i] == $n1){
        $indice = $cont; 
        $verifica = true;
    }
    $cont++;
}

if($verifica){
    echo '<br>O indice de '.$n1.' é: '.$indice;
} else {
    echo '<br>O indice de '.$n1.' é: -1';
}
?>