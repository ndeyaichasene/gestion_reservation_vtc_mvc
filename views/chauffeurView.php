<?php
function afficherGains($gains)
{
    echo "\n--- Récapitulatif des gains du jour ---\n";
    echo "Nombre de courses terminées : {$gains['nbCourses']}\n";
    echo "Total des gains             : {$gains['total']} FCFA\n\n";
}
