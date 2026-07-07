<?php
require_once dirname(__DIR__) . '/models/chauffeurModel.php';
require_once dirname(__DIR__) . '/views/chauffeurView.php';


function consulterGains(int $idChauffeur)
{
    $gains = calculerGainsJournaliers($idChauffeur);
    afficherGains($gains);
}
