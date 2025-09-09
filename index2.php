<?php
$number1 = readline("Введите первое число");
$number2 = readline("Введите второе число");
$number3 = readline("Введите третье число");

if($number2-$number1 === $number3-$number2){
    echo "да";
}else{
    echo "нет";
}
