<?php
require_once dirname(__DIR__) . '/models/courseModel.php';
require_once dirname(__DIR__) . '/views/passagerView.php';

function consulterHistorique(int $idPassager)
{
    $historique = consulterHistoriquePassager($idPassager);
    afficherHistorique($historique);
}
