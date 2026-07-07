<?php
require_once dirname(__DIR__) . '/data/tabGlobal.php';
require_once __DIR__ . '/courseModel.php';

function rechercherChauffeur(int $numero)
{
    $chauffeurs = consulterChauffeurs();
    return $chauffeurs[$numero] ?? null;
}

function calculerGainsJournaliers(int $idChauffeur)
{
    $aujourdHui = date('Y-m-d');
    $total      = 0;
    $nbCourses  = 0;

    foreach (consulterCoursesChauffeur($idChauffeur) as $course) {
        $estAujourdHui = substr($course['date'], 0, 10) === $aujourdHui;

        if ($course['statut'] === 'Terminée' && $estAujourdHui) {
            $total += $course['prixFinal'];
            $nbCourses++;
        }
    }

    return ['total' => $total, 'nbCourses' => $nbCourses];
}
