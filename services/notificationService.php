<?php
require_once dirname(__DIR__) . '/models/chauffeurModel.php';
require_once dirname(__DIR__) . '/models/vehiculeModel.php';

/**
 * services/notificationService.php
 * Simule l'envoi de notifications (push/SMS) entre acteurs.
 */

function notifierPassager($idCourse, int $idChauffeur)
{
    $chauffeur = rechercherChauffeur($idChauffeur);
    $vehicule  = rechercherVehiculeParChauffeur($idChauffeur);

    $message = "Votre chauffeur {$chauffeur['prenom']} {$chauffeur['nom']} arrive à bord "
        . "d'un(e) {$vehicule['marque']} {$vehicule['modele']} {$vehicule['couleur']} "
        . "(immatriculation {$vehicule['immatriculation']}).";

    return ['message' => $message];
}

function notifierChauffeurs($course)
{
    // Simule la notification envoyée aux chauffeurs disponibles à proximité
    return "Nouvelle course disponible : {$course['depart']} -> {$course['destination']}";
}
