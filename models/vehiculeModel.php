<?php
require_once dirname(__DIR__) . '/data/tabGlobal.php';
require_once __DIR__ . '/chauffeurModel.php';

function rechercherVehiculeParChauffeur(int $idChauffeur)
{
    $chauffeur = rechercherChauffeur($idChauffeur);
    if (!$chauffeur) {
        return null;
    }

    foreach (consulterVehicules() as $vehicule) {
        if ($vehicule['immatriculation'] === $chauffeur['immatriculation']) {
            return $vehicule;
        }
    }

    return null;
}
