<?php
function afficherMenuPrincipal()
{
    echo "\n=================================\n";
    echo "   APPLICATION VTC - MENU PRINCIPAL\n";
    echo "=================================\n";
    echo "1. Se connecter en tant que Passager\n";
    echo "2. Se connecter en tant que Chauffeur\n";
    echo "0. Quitter\n";
    echo "=================================\n";
}

function afficherMenuPassager(array $passager)
{
    echo "\n--- Menu Passager : {$passager['prenom']} {$passager['nom']} ---\n";
    echo "1. Commander une course\n";
    echo "2. Payer une course terminée\n";
    echo "3. Consulter mon historique\n";
    echo "0. Retour au menu principal\n";
}

function afficherMenuChauffeur(array $chauffeur)
{
    echo "\n--- Menu Chauffeur : {$chauffeur['prenom']} {$chauffeur['nom']} ---\n";
    echo "1. Voir et accepter une course disponible\n";
    echo "2. Démarrer une course\n";
    echo "3. Terminer une course\n";
    echo "4. Consulter mes gains du jour\n";
    echo "0. Retour au menu principal\n";
}

function afficherListePassagersDisponibles(array $passagers)
{
    echo "\nPassagers enregistrés :\n";
    foreach ($passagers as $p) {
        echo "  #{$p['numero']} - {$p['prenom']} {$p['nom']}\n";
    }
}

function afficherListeChauffeursDisponibles(array $chauffeurs)
{
    echo "\nChauffeurs enregistrés :\n";
    foreach ($chauffeurs as $c) {
        echo "  #{$c['numero']} - {$c['prenom']} {$c['nom']}\n";
    }
}
