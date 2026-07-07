<?php

$tabPassagers   = [];
$tabChauffeurs  = [];
$tabVehicules   = [];
$tabCourses     = [];
$tabPaiements   = [];
$tabEvaluations = [];

function genererNumero(array $tableau)
{
    return count($tableau) + 1;
}

function initialiserDonnees()
{
    global $tabPassagers, $tabChauffeurs, $tabVehicules;

    $tabPassagers[1] = ['numero' => 1, 'nom' => 'Diop', 'prenom' => 'Awa',    'telephone' => '77 123 45 67', 'email' => 'awa.diop@mail.com'];
    $tabPassagers[2] = ['numero' => 2, 'nom' => 'Fall', 'prenom' => 'Moussa', 'telephone' => '78 103 45 67', 'email' => 'moussa.fall@mail.com'];

    $tabVehicules[1] = ['immatriculation' => 'DK-1234-AA', 'marque' => 'Toyota',  'modele' => 'Corolla', 'couleur' => 'Grise'];
    $tabVehicules[2] = ['immatriculation' => 'DK-5678-BB', 'marque' => 'Hyundai', 'modele' => 'Accent',  'couleur' => 'Blanche'];

    $tabChauffeurs[1] = ['numero' => 1, 'nom' => 'Ndiaye', 'prenom' => 'Ibrahima', 'telephone' => '76 123 45 67', 'statut' => 'Disponible', 'immatriculation' => 'DK-1234-AA'];
    $tabChauffeurs[2] = ['numero' => 2, 'nom' => 'Sarr',   'prenom' => 'Birane',    'telephone' => '70 123 45 67', 'statut' => 'Disponible', 'immatriculation' => 'DK-5678-BB'];
}

function enregistrerCourse($course)
{
    global $tabCourses;
    $tabCourses[$course['numero']] = $course;
    return true;
}

function consulterCourses()
{
    global $tabCourses;
    return $tabCourses;
}

function modifierCourse($numero, $donnees)
{
    global $tabCourses;
    if (!isset($tabCourses[$numero])) {
        return false;
    }
    foreach ($donnees as $cle => $valeur) {
        $tabCourses[$numero][$cle] = $valeur;
    }
    return true;
}

function affecterChauffeur($numeroCourse, $numeroChauffeur)
{
    global $tabCourses, $tabChauffeurs;
    if (!isset($tabCourses[$numeroCourse])) {
        return false;
    }
    $tabCourses[$numeroCourse]['idChauffeur'] = $numeroChauffeur;
    $tabCourses[$numeroCourse]['statut']      = 'Chauffeur en route';
    $tabChauffeurs[$numeroChauffeur]['statut'] = 'En course';
    return true;
}

function mettreAJourCourse($numero, $donnees)
{
    global $tabCourses;
    if (!isset($tabCourses[$numero])) {
        return null;
    }
    foreach ($donnees as $cle => $valeur) {
        $tabCourses[$numero][$cle] = $valeur;
    }
    return $tabCourses[$numero];
}


function ajouterPaiement($paiement)
{
    global $tabPaiements;
    $tabPaiements[$paiement['numero']] = $paiement;
    return true;
}

function consulterPaiements()
{
    global $tabPaiements;
    return $tabPaiements;
}



function ajouterEvaluation($evaluation)
{
    global $tabEvaluations;
    $tabEvaluations[$evaluation['numero']] = $evaluation;
    return true;
}

function consulterEvaluations()
{
    global $tabEvaluations;
    return $tabEvaluations;
}



function consulterPassagers()
{
    global $tabPassagers;
    return $tabPassagers;
}

function consulterChauffeurs()
{
    global $tabChauffeurs;
    return $tabChauffeurs;
}

function consulterVehicules()
{
    global $tabVehicules;
    return $tabVehicules;
}
