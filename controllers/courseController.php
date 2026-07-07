<?php
require_once dirname(__DIR__) . '/models/courseModel.php';
require_once dirname(__DIR__) . '/models/chauffeurModel.php';
require_once dirname(__DIR__) . '/models/vehiculeModel.php';
require_once dirname(__DIR__) . '/services/gpsService.php';
require_once dirname(__DIR__) . '/utils/validatorUtil.php';
require_once dirname(__DIR__) . '/services/notificationService.php';
require_once dirname(__DIR__) . '/views/courseView.php';
require_once dirname(__DIR__) . '/utils/util.php';

/**
 * Scénario 1 : Commander une course
 */
function commanderCourse(int $idPassager)
{
    $depart      = lireTexte("Adresse de départ : ");
    $destination = lireTexte("Adresse de destination : ");

    $erreurs = validerCourse($depart, $destination);

    if (!empty($erreurs)) {
        afficherErreurs($erreurs);
        return;
    }

    $distance = calculerDistance($depart, $destination);
    $prix     = estimerPrix($distance);

    $course = ajouterCourse($idPassager, $depart, $destination, $distance, $prix);

    afficherConfirmation(
        "Course #{$course['numero']} enregistrée. Distance estimée : {$distance} km. "
        . "Prix estimé : {$prix} FCFA. Recherche d'un chauffeur en cours..."
    );
}

/**
 * Scénario 2 : Accepter une course
 */
function accepterCourse(int $idChauffeur)
{
    $coursesDisponibles = rechercherCoursesDisponibles();

    if (empty($coursesDisponibles)) {
        afficherMessage("Aucune course disponible pour le moment.");
        return;
    }

    afficherListeCourses($coursesDisponibles);
    $numero = (int) lireNombre("Numéro de la course à accepter (0 pour annuler) : ");

    if ($numero === 0) {
        return;
    }

    $course = rechercherCourse($numero);

    if (!$course || !verifierStatut($course, 'En recherche')) {
        afficherMessage("Cette course n'est plus disponible.");
        return;
    }

    affecterChauffeur($numero, $idChauffeur);
    $notification = notifierPassager($numero, $idChauffeur);

    afficherConfirmation("Course #{$numero} acceptée ! " . $notification['message']);
}

/**
 * Scénario 3 (partie 1) : Démarrer une course
 */
function demarrerCourse(int $idChauffeur)
{
    $enCours = array_filter(
        consulterCoursesChauffeur($idChauffeur),
        function ($course) {
            return $course['statut'] === 'Chauffeur en route';
        }
    );

    if (empty($enCours)) {
        afficherMessage("Aucune course à démarrer.");
        return;
    }

    afficherListeCourses($enCours);
    $numero = (int) lireNombre("Numéro de la course à démarrer (0 pour annuler) : ");

    if ($numero === 0) {
        return;
    }

    changerStatut($numero, "En cours");
    afficherConfirmation("Course #{$numero} démarrée. Bonne route !");
}

/**
 * Scénario 3 (partie 2) : Terminer une course
 */
function terminerCourse(int $idChauffeur)
{
    $enCours = array_filter(
        consulterCoursesChauffeur($idChauffeur),
        function ($course) {
            return $course['statut'] === 'En cours';
        }
    );

    if (empty($enCours)) {
        afficherMessage("Aucune course en cours à terminer.");
        return;
    }

    afficherListeCourses($enCours);
    $numero = (int) lireNombre("Numéro de la course à terminer (0 pour annuler) : ");

    if ($numero === 0) {
        return;
    }

    $montantFinal = calculerMontantFinal($numero);
    afficherMontant($montantFinal);
}
