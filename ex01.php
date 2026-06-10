<?php
$temp = $_POST['num'];

if($temp >= 40){
    echo 'Risco Elevado';
} else if($temp >= 39 && $temp <= 39.9){
    echo 'Febre Alta';
} else if($temp >= 37.8 && $temp <= 38.9){
    echo 'Febre';
} else if($temp >= 37.3 && $temp <= 37.7){
    echo 'Atenção';
} else if($temp >= 36 && $temp <= 37.2){
    echo 'Normal';
} else{
    echo 'Hipotermia';
}
?>