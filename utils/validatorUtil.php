<?php


function validerCourse($depart, $destination)
{
    $erreurs = [];

    if (empty(trim($depart))) {
        $erreurs[] = "Le point de départ est obligatoire.";
    }

    if (empty(trim($destination))) {
        $erreurs[] = "Le point de destination est obligatoire.";
    }

    if (!empty($depart) && !empty($destination)
        && strtolower(trim($depart)) === strtolower(trim($destination))) {
        $erreurs[] = "Le départ et la destination ne peuvent pas être identiques.";
    }

    return $erreurs;
}

function validerPaiement($course)
{
    $erreurs = [];

    if (!$course) {
        $erreurs[] = "Course introuvable.";
        return $erreurs;
    }

    if ($course['statut'] !== 'Terminée') {
        $erreurs[] = "La course doit être terminée avant de pouvoir être payée.";
    }

    if (empty($course['prixFinal']) || $course['prixFinal'] <= 0) {
        $erreurs[] = "Le montant final de la course est invalide.";
    }

    return $erreurs;
}

function validerEvaluation($note)
{
    $erreurs = [];

    if (!is_numeric($note) || $note < 1 || $note > 5) {
        $erreurs[] = "La note doit être un nombre compris entre 1 et 5.";
    }

    return $erreurs;
}
