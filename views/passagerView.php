<?php
function afficherHistorique($historique)
{
    echo "\n--- Historique de vos courses ---\n";

    if (empty($historique)) {
        echo "Aucune course effectuée pour le moment.\n\n";
        return;
    }

    foreach ($historique as $course) {
        echo "#{$course['numero']} | {$course['date']} | {$course['depart']} -> {$course['destination']} | "
            . "Statut : {$course['statut']}";

        if (!empty($course['prixFinal'])) {
            echo " | Montant : {$course['prixFinal']} FCFA";
        }

        echo "\n";
    }
    echo "\n";
}
