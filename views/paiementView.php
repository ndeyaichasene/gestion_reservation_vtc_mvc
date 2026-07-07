<?php
require_once dirname(__DIR__) . '/utils/util.php';

function afficherListeCoursesAPayer(array $courses)
{
    echo "\n--- Courses à payer ---\n";
    foreach ($courses as $course) {
        echo "#{$course['numero']} | {$course['depart']} -> {$course['destination']} | "
            . "Montant : {$course['prixFinal']} FCFA\n";
    }
    echo "\n";
}

function afficherRecu( $paiement)
{
    echo "\n===== REÇU NUMÉRIQUE =====\n";
    echo "Paiement N° : {$paiement['numero']}\n";
    echo "Date        : {$paiement['date']}\n";
    echo "Montant     : {$paiement['montant']} FCFA\n";
    echo "Mode        : {$paiement['modePaiement']}\n";
    echo "Statut      : {$paiement['statut']}\n";
    echo "===========================\n\n";
}

function demanderEvaluation()
{
    return lireTexte("Souhaitez-vous évaluer votre chauffeur ? (o/n) : ");
}
