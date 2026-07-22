<?php
// app/Controllers/RHController.php

require_once ROOT_PATH . '/app/Core/Controller.php';
require_once ROOT_PATH . '/app/Models/StagiaireModel.php';
require_once ROOT_PATH . '/app/Models/AbsenceModel.php';
require_once ROOT_PATH . '/app/Models/SettingsModel.php';

class RHController extends Controller {

    public function index() {
        $this->dashboard();
    }

    public function dashboard() {
        $this->checkAuth('RH');

        require_once ROOT_PATH . '/app/Models/UserModel.php';
        $userModel = new UserModel();
        
        $allUsers = $userModel->getAllUsers();
        
        $stagiaireModel = new StagiaireModel();
        $totalStagiaires = $stagiaireModel->countTotal();
        
        $staff = $userModel->getAllStaff();
        $totalRH = 0;
        $totalEncadrant = 0;
        foreach ($staff as $u) {
            if ($u['role'] === 'RH') $totalRH++;
            else if ($u['role'] === 'Encadrant') $totalEncadrant++;
        }

        // Nombre de stagiaires présents aujourd'hui
        require_once ROOT_PATH . '/app/Core/Database.php';
        $db = Database::getInstance();
        $stmtPointage = $db->prepare("SELECT COUNT(DISTINCT id_stagiaire) FROM Pointage WHERE date_pointage = CURRENT_DATE AND statut_journalier IN ('Présent', 'En retard')");
        $stmtPointage->execute();
        $presentsToday = $stmtPointage->fetchColumn();

        $this->render('rh/dashboard', [
            'users'           => $allUsers,
            'totalStagiaires' => $totalStagiaires,
            'totalRH'         => $totalRH,
            'totalEncadrant'  => $totalEncadrant,
            'presentsToday'   => $presentsToday
        ]);
    }

    public function manageStagiaires() {
        $this->checkAuth('RH');
        $idRH = $_SESSION['user_id'];

        $stagiaireModel = new StagiaireModel();
        $message = '';
        $error   = '';

        if ($this->isPost()) {
            $action = $this->post('action');

            if ($action === 'delete') {
                $idStagiaire = (int) $this->post('id_stagiaire');
                try {
                    $stagiaireModel->delete($idStagiaire);
                    $message = 'Stagiaire supprimé avec succès.';
                } catch (Exception $e) {
                    $error = 'Erreur suppression : ' . $e->getMessage();
                }
            } elseif ($action === 'add') {
                $email = $this->post('email');
                if ($stagiaireModel->isEmailTaken($email)) {
                    $error = 'L\'adresse email "' . htmlspecialchars($email) . '" est déjà utilisée par un autre compte.';
                } else {
                    try {
                        $stagiaireModel->create([
                            'nom'          => $this->post('nom'),
                            'prenom'       => $this->post('prenom'),
                            'email'        => $email,
                            'password'     => $this->post('password'),
                            'filiere'      => $this->post('filiere'),
                            'date_debut'   => $this->post('date_debut'),
                            'date_fin'     => $this->post('date_fin'),
                            'id_encadrant' => (int) $this->post('id_encadrant'),
                            'id_rh'        => $idRH,
                        ]);
                        $message = 'Stagiaire ajouté avec succès.';
                    } catch (Exception $e) {
                        $error = 'Erreur : ' . $e->getMessage();
                    }
                }
            }
        }

        $search     = $this->get('search') ?? '';
        $stagiaires = $stagiaireModel->getAll($search);
        $encadrants = $stagiaireModel->getEncadrants();

        $this->render('rh/manage_stagiaires', [
            'stagiaires' => $stagiaires,
            'encadrants' => $encadrants,
            'message'    => $message,
            'error'      => $error,
        ]);
    }

    public function editStagiaire() {
        $this->checkAuth('RH');
        $id = (int) $this->get('id');

        $stagiaireModel = new StagiaireModel();
        $error = '';

        if ($this->isPost()) {
            $email = $this->post('email');
            if ($stagiaireModel->isEmailTaken($email, $id)) {
                $error = 'L\'adresse email "' . htmlspecialchars($email) . '" est déjà utilisée par un autre compte.';
            } else {
                try {
                    $stagiaireModel->update($id, [
                        'nom'            => $this->post('nom'),
                        'prenom'         => $this->post('prenom'),
                        'email'          => $email,
                        'filiere'        => $this->post('filiere'),
                        'date_debut'     => $this->post('date_debut'),
                        'date_fin'       => $this->post('date_fin'),
                        'id_encadrant'   => (int) $this->post('id_encadrant'),
                        'status_general' => $this->post('status_general'),
                    ]);
                    $_SESSION['flash'] = 'Stagiaire modifié avec succès.';
                    $this->redirect('page=rh&action=manageStagiaires');
                } catch (Exception $e) {
                    $error = 'Erreur : ' . $e->getMessage();
                }
            }
        }

        $stagiaire  = $stagiaireModel->getById($id);
        $encadrants = $stagiaireModel->getEncadrants();

        $this->render('rh/edit_stagiaire', [
            'stagiaire'  => $stagiaire,
            'encadrants' => $encadrants,
            'error'      => $error,
        ]);
    }

    public function manageStaff() {
        $this->checkAuth('RH');
        
        require_once ROOT_PATH . '/app/Models/UserModel.php';
        $userModel = new UserModel();
        
        $message = '';
        $error   = '';

        if ($this->isPost()) {
            $action = $this->post('action');
            if ($action === 'delete') {
                $idUser = (int) $this->post('id_user');
                try {
                    $userModel->deleteUser($idUser);
                    if ($idUser === $_SESSION['user_id']) {
                        $this->redirect('page=auth&action=logout');
                    }
                    $message = 'Membre du personnel supprimé avec succès.';
                } catch (Exception $e) {
                    $error = 'Erreur lors de la suppression : ' . $e->getMessage();
                }
            } elseif ($action === 'add') {
                $email = $this->post('email');
                if ($userModel->isEmailTaken($email)) {
                    $error = 'Cette adresse email est déjà prise.';
                } else {
                    try {
                        $userModel->createStaff([
                            'nom'      => $this->post('nom'),
                            'prenom'   => $this->post('prenom'),
                            'email'    => $email,
                            'password' => $this->post('password'),
                            'role'     => $this->post('role') // 'RH' ou 'Encadrant'
                        ]);
                        $message = 'Membre du personnel ajouté avec succès.';
                    } catch (Exception $e) {
                        $error = 'Erreur lors de l\'ajout : ' . $e->getMessage();
                    }
                }
            }
        }

        $search = $this->get('search') ?? '';
        $staffMemebers = $userModel->getAllStaff($search);

        $this->render('rh/manage_staff', [
            'staff'   => $staffMemebers,
            'message' => $message,
            'error'   => $error
        ]);
    }

    public function editStaff() {
        $this->checkAuth('RH');
        $id = (int) $this->get('id');
        
        require_once ROOT_PATH . '/app/Models/UserModel.php';
        $userModel = new UserModel();
        
        $error = '';

        if ($this->isPost()) {
            $email = $this->post('email');
            if ($userModel->isEmailTaken($email, $id)) {
                $error = 'Cette adresse email est déjà prise.';
            } else {
                try {
                    $userModel->updateStaff($id, [
                        'nom'      => $this->post('nom'),
                        'prenom'   => $this->post('prenom'),
                        'email'    => $email,
                        'password' => $this->post('password') // Peut être vide
                    ]);
                    
                    $_SESSION['flash'] = 'Membre du personnel modifié avec succès.';
                    $this->redirect('page=rh&action=manageStaff');
                } catch (Exception $e) {
                    $error = 'Erreur : ' . $e->getMessage();
                }
            }
        }

        $staffData = $userModel->getStaffById($id);
        if (!$staffData) {
            $this->redirect('page=rh&action=manageStaff');
        }

        $this->render('rh/edit_staff', [
            'staffData' => $staffData,
            'error'     => $error
        ]);
    }

    public function reports() {
        $this->checkAuth('RH');
        $search = $this->get('search') ?? '';

        $stagiaireModel = new StagiaireModel();
        $stagiaires     = $stagiaireModel->getAllWithStats($search);
        
        $selectedId = $this->get('id_stagiaire');
        $rapport    = null;

        if ($selectedId) {
            foreach ($stagiaires as $s) {
                if ($s['id_user'] == $selectedId) {
                    $rapport = $s;
                    break;
                }
            }
        }

        $this->render('rh/reports', [
            'stagiaires' => $stagiaires,
            'selectedId' => $selectedId,
            'rapport'    => $rapport
        ]);
    }

    public function exportDataCSV() {
        $this->checkAuth('RH');
        
        $stagiaireModel = new StagiaireModel();
        $stagiaires     = $stagiaireModel->getAllWithStats(); // Get all without search filter

        $filename = "export_stagiaires_" . date('Ymd_His') . ".csv";

        // Définir les en-têtes HTTP pour forcer le téléchargement du fichier CSV
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=' . $filename);

        // Ouvrir le fichier en mode écriture sur la sortie standard (output)
        $output = fopen('php://output', 'w');

        // Gérer l'UTF-8 BOM pour Excel
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

        // Mettre l'en-tête des colonnes du tableau CSV
        fputcsv($output, ['ID', 'Nom', 'Prénom', 'Email', 'Filière', 'Statut', 'Jours Présents', 'Jours Absents', 'Taux Présence', 'Taux Absence'], ';');

        // Insérer les données des stagiaires
        foreach ($stagiaires as $s) {
            fputcsv($output, [
                $s['id_user'],
                $s['nom'],
                $s['prenom'],
                $s['email'],
                $s['filiere'] ?? 'N/A',
                $s['status_general'],
                $s['jours_present'],
                $s['jours_absent'],
                $s['taux_presence'] . '%',
                $s['taux_absence'] . '%'
            ], ';');
        }

        fclose($output);
        exit();
    }

    public function settings() {
        $this->checkAuth('RH');
        $settingsModel = new SettingsModel();
        $settings = $settingsModel->getAll();

        $this->render('rh/settings', [
            'heure_entree' => $settings['heure_entree'] ?? HEURE_ENTREE_STAGIAIRE,
            'heure_sortie' => $settings['heure_sortie'] ?? HEURE_SORTIE_STAGIAIRE,
            'weekend_days' => $settings['weekend_days'] ?? '6,7', // Samedi, Dimanche par défaut
        ]);
    }

    public function saveSettings() {
        $this->checkAuth('RH');
        
        if ($this->isPost()) {
            $h_entree = $this->post('heure_entree');
            $h_sortie = $this->post('heure_sortie');
            $weekend  = isset($_POST['weekend_days']) ? implode(',', $_POST['weekend_days']) : '';

            $settingsModel = new SettingsModel();
            $settingsModel->update('heure_entree', $h_entree);
            $settingsModel->update('heure_sortie', $h_sortie);
            $settingsModel->update('weekend_days', $weekend);

            // Vérifier si c'est une requête AJAX
            if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
                header('Content-Type: application/json');
                echo json_encode(['status' => 'success', 'message' => 'Paramètres enregistrés avec succès.']);
                exit();
            }

            $_SESSION['flash'] = 'Paramètres enregistrés avec succès.';
            $this->redirect('page=rh&action=settings');
        }
    }
}
