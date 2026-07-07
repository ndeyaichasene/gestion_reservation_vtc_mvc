<?php


function lireTexte(string $message)
{
    echo $message;
    return trim(fgets(STDIN));
}

function lireNombre(string $message)
{
    echo $message;
    return (float) trim(fgets(STDIN));
}

function lireChoix(string $message)
{
    echo $message;
    return trim(fgets(STDIN));
}
