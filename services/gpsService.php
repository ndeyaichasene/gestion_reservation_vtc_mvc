<?php


function calculerDistance($depart, $destination)
{
    
    return round(mt_rand(10, 300) / 10, 1);
}

function estimerPrix($distance)
{
    $prixBase   = 500;  
    $prixParKm  = 300;  

    return $prixBase + ($distance * $prixParKm);
}
