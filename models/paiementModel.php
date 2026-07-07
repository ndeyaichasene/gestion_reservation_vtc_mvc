<?php
require_once dirname(__DIR__) . '/data/tabGlobal.php';

function enregistrerPaiement(int $idCourse,float $montant, $modePaiement)
{
    $paiements = consulterPaiements();
    $numero    = genererNumero($paiements);

    $paiement = [
        'numero'       => $numero,
        'idCourse'     => $idCourse,
        'date'         => date('Y-m-d H:i:s'),
        'montant'      => $montant,
        'modePaiement' => $modePaiement,
        'statut'       => 'Payé',
    ];

    ajouterPaiement($paiement);

    return $paiement;
}
