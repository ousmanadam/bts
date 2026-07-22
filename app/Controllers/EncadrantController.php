<?php
// app/Controllers/EncadrantController.php

require_once ROOT_PATH . '/app/Core/Controller.php';
require_once ROOT_PATH . '/app/Models/StagiaireModel.php';
require_once ROOT_PATH . '/app/Models/AbsenceModel.php';
require_once ROOT_PATH . '/app/Models/NotificationModel.php';

class EncadrantController extends Controller {

    public function index() {
        $this->dashboard();
    }

    public function dashboard() {
        $this->checkAuth('Encadrant');
        $idEncadrant = $_SESSION['user_id'];

        $stagiaireModel = new StagiaireModel();
        $stagiaires = $stagiaireModel->getByEncadrant($idEncadrant);

        // Calcul des stats en temps réel
        $totalStagiaires = count($stagiaires);
        // Compter les absences validées (permissions) pour les stagiaires de cet encadrant
        $absenceModel = new AbsenceModel();
        $permissions = $absenceModel->countPermissionsToday($idEncadrant);
        $pendingCount = $absenceModel->countPendingByEncadrant($idEncadrant);

        $presents = 0;
        foreach ($stagiaires as $s) {
            $statut = isset($s['statut_journalier']) ? $s['statut_journalier'] : 'Non pointé';
            
            if ($statut === 'Présent' || $statut === 'En retard') {
                $presents++;
            }
        }

        // Les absents sont ceux qui ne sont ni présents ni en permission
        $absents = $totalStagiaires - $presents - $permissions;
        if ($absents < 0) $absents = 0;

        $this->render('encadrant/dashboard', [
            'stagiaires'       => $stagiaires,
            'totalStagiaires'  => $totalStagiaires,
            'presents'         => $presents,
            'absents'          => $absents,
            'permissions'      => $permissions,
            'pendingCount'     => $pendingCount,
        ]);
    }

    public function validateAbsences() {
        $this->checkAuth('Encadrant');
        $idEncadrant = $_SESSION['user_id'];

        $absenceModel = new AbsenceModel();
        $message = '';
        $error   = '';

        if ($this->isPost()) {
            $idAbsence = (int) $this->post('id_absence');
            $statut    = $this->post('statut');

            if (in_array($statut, ['Validée', 'Refusée']) && $idAbsence > 0) {
                // Récupérer les détails avant de valider pour avoir l'id_stagiaire
                $absence = $absenceModel->getById($idAbsence);
                
                $ok = $absenceModel->valider($idAbsence, $statut);
                if ($ok) {
                    $message = "Absence traitée avec succès.";
                    
                    // Notifier le stagiaire
                    if ($absence && $absence['id_stagiaire']) {
                        $notificationModel = new NotificationModel();
                        $notificationModel->create([
                            'type' => 'Absence',
                            'message' => "Votre demande d'absence du " . date('d/m/Y', strtotime($absence['date_debut'])) . " a été $statut.",
                            'id_stagiaire' => $absence['id_stagiaire']
                        ]);
                    }
                } else {
                    $error = "Erreur de validation.";
                }
            }
        }

        $absences = $absenceModel->getByEncadrant($idEncadrant);

        $this->render('encadrant/validate_absences', [
            'absences' => $absences,
            'message'  => $message,
            'error'    => $error,
        ]);
    }
}
