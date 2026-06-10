<?php
$v = [3, 5, 7, 2, 8, 10, 4, 6, 1, 9]; // vetor
$n1= 7; // número que eu quero procurar
$cont = 0; // contar a prosição do vetor
print_r($v); // mostra todas as posições do vetor 
echo '<br>';

for($i = 0; $i < count($v); $i++){
    if($v[$i] == $n1){
        echo '<br>O indice de '.$n1.' é: ';
        echo $cont; // mostra o índice
        echo '<br>';
    }
    $cont++;
    if ($v[$i] != $n1){
        echo '<br>-1<br>'; // mostra -1 todas as vezes que não encontrou o número
    }
}
 
?>