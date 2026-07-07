<?php
require_once dirname(__DIR__) . '/data/tabGlobal.php';



function ajouterCourse(int $idPassager, string $depart,string $destination, $distance, $prixEstime)
{
    $courses = consulterCourses();
    $numero  = genererNumero($courses);

    $course = [
        'numero'      => $numero,
        'idPassager'  => $idPassager,
        'idChauffeur' => null,
        'date'        => date('Y-m-d H:i:s'),
        'depart'      => $depart,
        'destination' => $destination,
        'distance'    => $distance,
        'prixEstime'  => $prixEstime,
        'prixFinal'   => null,
        'statut'      => 'En recherche',
    ];

    enregistrerCourse($course);

    return $course;
}

function rechercherCourse($numero)
{
    $courses = consulterCourses();
    return $courses[$numero] ?? null;
}

function rechercherCoursesDisponibles()
{
    $resultat = [];
    foreach (consulterCourses() as $course) {
        if (verifierStatut($course, 'En recherche')) {
            $resultat[] = $course;
        }
    }
    return $resultat;
}

function verifierStatut($course, $statutAttendu)
{
    return isset($course['statut']) && $course['statut'] === $statutAttendu;
}

function changerStatut($numero, $nouveauStatut)
{
    return modifierCourse($numero, ['statut' => $nouveauStatut]);
}

function calculerMontantFinal($numero)
{
    $course = rechercherCourse($numero);
    if (!$course) {
        return null;
    }

    // Règle simple de conception : le montant final correspond au prix estimé.
    $montantFinal = $course['prixEstime'];

    mettreAJourCourse($numero, [
        'prixFinal' => $montantFinal,
        'statut'    => 'Terminée',
    ]);

    return $montantFinal;
}

function consulterHistoriquePassager($idPassager)
{
    $historique = [];
    foreach (consulterCourses() as $course) {
        if ($course['idPassager'] == $idPassager) {
            $historique[] = $course;
        }
    }
    return $historique;
}

function consulterCoursesChauffeur($idChauffeur)
{
    $resultat = [];
    foreach (consulterCourses() as $course) {
        if ($course['idChauffeur'] == $idChauffeur) {
            $resultat[] = $course;
        }
    }
    return $resultat;
}
