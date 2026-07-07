<?php


function effectuerPaiement($montant, $modePaiement)
{
    // Simulation : dans cette démonstration, la transaction est toujours acceptée.
    return [
        'accepte'   => true,
        'reference' => 'TXN' . time(),
        'montant'   => $montant,
    ];
}
