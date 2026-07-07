<?php


function afficherErreurs(array $erreurs)
{
    echo "\n--- Erreurs ---\n";
    foreach ($erreurs as $erreur) {
        echo " - $erreur\n";
    }
    echo "\n";
}

function afficherConfirmation(string $message)
{
    echo "\n[OK] $message\n\n";
}

function afficherMessage(string $message)
{
    echo "\n[INFO] $message\n\n";
}

function afficherMontant( $montant)
{
    echo "\n[MONTANT] Montant final de la course : {$montant} FCFA\n\n";
}

function afficherListeCourses( $courses)
{
    echo "\n--- Liste des courses ---\n";
    foreach ($courses as $course) {
        echo "#{$course['numero']} | {$course['depart']} -> {$course['destination']} | "
            . "{$course['distance']} km | {$course['prixEstime']} FCFA | Statut : {$course['statut']}\n";
    }
    echo "\n";
}
