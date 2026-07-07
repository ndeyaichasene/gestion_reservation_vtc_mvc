<?php

require_once dirname(__DIR__) . '/data/tabGlobal.php';
require_once dirname(__DIR__) . '/models/passagerModel.php';
require_once dirname(__DIR__) . '/models/chauffeurModel.php';
require_once dirname(__DIR__) . '/views/menuView.php';
require_once dirname(__DIR__) . '/views/courseView.php';
require_once dirname(__DIR__) . '/utils/util.php';

require_once __DIR__ . '/courseController.php';
require_once __DIR__ . '/paiementController.php';
require_once __DIR__ . '/passagerController.php';
require_once __DIR__ . '/chauffeurController.php';

function connexionPassager()
{
    afficherListePassagersDisponibles(consulterPassagers());
    $id       = (int) lireNombre("Entrez votre numéro de passager : ");
    $passager = rechercherPassager($id);

    match (true) {
        $passager === null => afficherMessage("Passager introuvable."),
        default            => menuPassager($passager),
    };
}

function connexionChauffeur()
{
    afficherListeChauffeursDisponibles(consulterChauffeurs());
    $id        = (int) lireNombre("Entrez votre numéro de chauffeur : ");
    $chauffeur = rechercherChauffeur($id);

    match (true) {
        $chauffeur === null => afficherMessage("Chauffeur introuvable."),
        default             => menuChauffeur($chauffeur),
    };
}

function menuPassager($passager)
{
    do {
        afficherMenuPassager($passager);
        $choix = lireChoix("Votre choix : ");

        match ($choix) {
            '1'     => commanderCourse($passager['numero']),
            '2'     => payerCourse($passager['numero']),
            '3'     => consulterHistorique($passager['numero']),
            '0'     => null,
            default => afficherMessage("Choix invalide."),
        };
    } while ($choix !== '0');
}

function menuChauffeur($chauffeur)
{
    do {
        afficherMenuChauffeur($chauffeur);
        $choix = lireChoix("Votre choix : ");

        match ($choix) {
            '1'     => accepterCourse($chauffeur['numero']),
            '2'     => demarrerCourse($chauffeur['numero']),
            '3'     => terminerCourse($chauffeur['numero']),
            '4'     => consulterGains($chauffeur['numero']),
            '0'     => null,
            default => afficherMessage("Choix invalide."),
        };
    } while ($choix !== '0');
}

function lancerApplication()
{
    initialiserDonnees();

    do {
        afficherMenuPrincipal();
        $choix = lireChoix("Votre choix : ");

        match ($choix) {
            '1'     => connexionPassager(),
            '2'     => connexionChauffeur(),
            '0'     => afficherMessage("Merci d'avoir utilisé l'application VTC. À bientôt !"),
            default => afficherMessage("Choix invalide."),
        };
    } while ($choix !== '0');
}
