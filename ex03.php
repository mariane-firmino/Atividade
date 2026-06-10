<?php
$num = 5; // definição do parametro, quantas vezes o for vai se repitir
for($i = 1; $i <= $num; $i++){
    for($k = $i; $k <= $num; $k++){
        echo '&nbsp;'; 
    } // define a quantidade de espaços
    for($j = 1; $j <= $i; $j++){
        echo $i. " ";
    } // mostra o número seguido de um espaço
    echo '<br>'; // pula linha
}
?>