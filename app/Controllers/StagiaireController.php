<?php
// app/Controllers/StagiaireController.php

require_once ROOT_PATH . '/app/Core/Controller.php';
require_once ROOT_PATH . '/app/Models/PointageModel.php';
require_once ROOT_PATH . '/app/Models/AbsenceModel.php';
require_once ROOT_PATH . '/app/Models/StagiaireModel.php';
require_once ROOT_PATH . '/app/Models/NotificationModel.php';
require_once ROOT_PATH . '/app/Models/SettingsModel.php';

class StagiaireController extends Controller {

    public function index() {
        $this->dashboard();
    }

    public function dashboard() {
        $this->checkAuth('Stagiaire');
        $idUser = $_SESSION['user_id'];

        $pointageModel = new PointageModel();
        $settingsModel = new SettingsModel();
        $settings = $settingsModel->getAll();
        $officialExit = $settings['heure_sortie'] ?? HEURE_SORTIE_STAGIAIRE;
        
        $message = '';
        $error   = '';

        if ($this->isPost()) {
            $type    = $this->post('type');
            $pointage = $pointageModel->getToday($idUser);

            if ($type === 'arrivee') {
                if (!$pointage) {
                    $pointageModel->pointArrivee($idUser);
                    $message = "Pointage d'arrivée enregistré avec succès !";
                    
                    // Vérifier si le pointage est "En retard" pour envoyer les notifications
                    $newPointage = $pointageModel->getToday($idUser);
                    if ($newPointage && $newPointage['statut_journalier'] === 'En retard') {
                        $notificationModel = new NotificationModel();
                        $stagiaireModel = new StagiaireModel();
                        $stagiaire = $stagiaireModel->getById($idUser);
                        
                        // Notification au stagiaire
                        $notificationModel->create([
                            'type' => 'Retard',
                            'message' => 'Vous êtes en retard !',
                            'id_stagiaire' => $idUser
                        ]);
                        
                        // Notification à l'encadrant
                        if ($stagiaire && $stagiaire['id_encadrant']) {
                            $notificationModel->create([
                                'type' => 'Retard',
                                'message' => htmlspecialchars($stagiaire['prenom'] . ' ' . $stagiaire['nom']) . ' est en retard.',
                                'id_encadrant' => $stagiaire['id_encadrant']
                            ]);
                        }
                    }
                } else {
                    $error = 'Vous avez déjà pointé votre arrivée.';
                }
            } elseif ($type === 'depart') {
                $now = date('H:i:s');
                $earliestAllowed = date('H:i:s', strtotime($officialExit . ' -15 minutes'));

                if ($now < $earliestAllowed) {
                    $error = "Impossible de pointer le départ. Le pointage est ouvert 15 minutes avant l'heure officielle (" . substr($earliestAllowed, 0, 5) . ").";
                } elseif ($pointage && !$pointage['heure_depart']) {
                    $pointageModel->pointDepart($pointage['id_pointage']);
                    $message = 'Pointage de départ enregistré avec succès !';
                } else {
                    $error = 'Impossible de pointer le départ.';
                }
            }
        }

        $pointage = $pointageModel->getToday($idUser);

        $this->render('stagiaire/dashboard', [
            'pointage'     => $pointage,
            'officialExit' => $officialExit,
            'message'      => $message,
            'error'        => $error,
        ]);
    }

    public function absences() {
        $this->checkAuth('Stagiaire');
        $idUser = $_SESSION['user_id'];

        $absenceModel  = new AbsenceModel();
        $stagiaireModel = new StagiaireModel();
        $stagiaire     = $stagiaireModel->getById($idUser);
        $message = '';
        $error   = '';

        if ($this->isPost()) {
            $dateDebut = $this->post('date_debut');
            $dateFin   = $this->post('date_fin');
            $motif     = $this->post('motif');

            if (empty($dateDebut) || empty($dateFin) || empty($motif)) {
                $error = 'Veuillez remplir tous les champs.';
            } elseif ($dateFin < $dateDebut) {
                $error = 'La date de fin ne peut pas être antérieure à la date de début.';
            } else {
                $ok = $absenceModel->create([
                    'date_debut'    => $dateDebut,
                    'date_fin'      => $dateFin,
                    'motif'         => $motif,
                    'id_stagiaire'  => $idUser,
                    'id_encadrant'  => $stagiaire['id_encadrant'],
                ]);
                
                if ($ok) {
                    $_SESSION['flash'] = "Votre demande du $dateDebut au $dateFin a été soumise avec succès.";
                    
                    // Notifier l'encadrant
                    if ($stagiaire['id_encadrant']) {
                        $notificationModel = new NotificationModel();
                        $notificationModel->create([
                            'type' => 'Absence',
                            'message' => htmlspecialchars($stagiaire['prenom'] . ' ' . $stagiaire['nom']) . " a soumis une demande d'absence.",
                            'id_encadrant' => $stagiaire['id_encadrant']
                        ]);
                    }
                    $this->redirect('page=stagiaire&action=absences');
                } else {
                    $error = "Erreur lors de l'envoi.";
                }
            }
        }

        $absences = $absenceModel->getByStagiaire($idUser);

        $this->render('stagiaire/absences', [
            'stagiaire' => $stagiaire,
            'absences'  => $absences,
            'message'   => $message,
            'error'     => $error,
        ]);
    }

    public function history() {
        $this->checkAuth('Stagiaire');
        $idUser = $_SESSION['user_id'];

        $stagiaireModel = new StagiaireModel();
        $stagiaire = $stagiaireModel->getById($idUser);

        $pointageModel = new PointageModel();
        // On récupère l'historique fusionné avec les absences
        $historique = $pointageModel->getHistoriqueComplet(
            $idUser, 
            $stagiaire['date_debut'], 
            $stagiaire['date_fin']
        );

        $this->render('stagiaire/history', [
            'historique' => $historique,
        ]);
    }
}
