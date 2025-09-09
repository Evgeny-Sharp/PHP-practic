<?php
$user_password1 = readline("Введите пароль");
$user_password2 = readline("Подтвердите пароль");

if($user_password1 === $user_password2){
    echo "Пароль принят";
}else{
    echo "Пароль не принят";
}