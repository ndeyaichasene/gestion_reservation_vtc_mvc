<?php
require_once dirname(__DIR__) . '/data/tabGlobal.php';

function enregistrerEvaluation(int $idCourse,int $idChauffeur, float $note,string $commentaire)
{
    $evaluations = consulterEvaluations();
    $numero      = genererNumero($evaluations);

    $evaluation = [
        'numero'      => $numero,
        'idCourse'    => $idCourse,
        'idChauffeur' => $idChauffeur,
        'note'        => (float) $note,
        'commentaire' => $commentaire,
        'date'        => date('Y-m-d H:i:s'),
    ];

    ajouterEvaluation($evaluation);

    return $evaluation;
}

function calculerNoteMoyenneChauffeur(int $idChauffeur)
{
    $total = 0;
    $nb    = 0;

    foreach (consulterEvaluations() as $evaluation) {
        if ($evaluation['idChauffeur'] == $idChauffeur) {
            $total += $evaluation['note'];
            $nb++;
        }
    }

    return $nb > 0 ? round($total / $nb, 2) : null;
}
