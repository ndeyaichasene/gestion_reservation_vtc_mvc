<?php
require_once dirname(__DIR__) . '/models/courseModel.php';
require_once dirname(__DIR__) . '/models/paiementModel.php';
require_once dirname(__DIR__) . '/models/evaluationModel.php';
require_once dirname(__DIR__) . '/utils/validatorUtil.php';
require_once dirname(__DIR__) . '/services/paiementService.php';
require_once dirname(__DIR__) . '/views/paiementView.php';
require_once dirname(__DIR__) . '/views/courseView.php';
require_once dirname(__DIR__) . '/utils/util.php';

/**
 * Scénario 4 : Payer une course
 */
function payerCourse(int $idPassager)
{
    $aPayer = array_filter(
        consulterHistoriquePassager($idPassager),
        function ($course) {
            return $course['statut'] === 'Terminée';
        }
    );

    if (empty($aPayer)) {
        afficherMessage("Aucune course à payer.");
        return;
    }

    afficherListeCoursesAPayer($aPayer);
    $numero = (int) lireNombre("Numéro de la course à payer (0 pour annuler) : ");

    if ($numero === 0) {
        return;
    }

    $course  = rechercherCourse($numero);
    $erreurs = validerPaiement($course);

    if (!empty($erreurs)) {
        afficherErreurs($erreurs);
        return;
    }

    $resultatBanque = effectuerPaiement($course['prixFinal'], 'Carte Bancaire');

    if (!$resultatBanque['accepte']) {
        afficherMessage("Le paiement a été refusé par le système bancaire.");
        return;
    }

    $paiement = enregistrerPaiement($numero, $course['prixFinal'], 'Carte Bancaire');

    afficherRecu($paiement);

    $reponse = demanderEvaluation();

    if (strtolower($reponse) === 'o') {
        evaluerChauffeur($course);
    }
}


function evaluerChauffeur($course)
{
    $note = lireNombre("Note du chauffeur (1 à 5) : ");

    $erreurs = validerEvaluation($note);

    if (!empty($erreurs)) {
        afficherErreurs($erreurs);
        return;
    }

    $commentaire = lireTexte("Commentaire (optionnel) : ");

    enregistrerEvaluation($course['numero'], $course['idChauffeur'], $note, $commentaire);

    afficherConfirmation("Merci pour votre évaluation !");
}
