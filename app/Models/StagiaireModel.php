<?php
// app/Models/StagiaireModel.php

require_once ROOT_PATH . '/app/Core/Model.php';

class StagiaireModel extends Model {

    public function getAll($search = '') {
        $sql = 'SELECT s.*, u.nom, u.prenom, u.email,
                       eu.nom AS encadrant_nom, eu.prenom AS encadrant_prenom
                FROM Stagiaire s
                JOIN Users u ON s.id_user = u.id
                LEFT JOIN Users eu ON s.id_encadrant = eu.id';
        
        $params = [];
        if (!empty($search)) {
            $sql .= ' WHERE u.nom LIKE ? OR u.prenom LIKE ? OR u.email LIKE ? OR s.filiere LIKE ?';
            $params = ["%$search%", "%$search%", "%$search%", "%$search%"];
        }
        
        $sql .= ' ORDER BY u.nom, u.prenom';
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getAllWithPresenceToday() {
        return $this->db->query(
            'SELECT s.id_user, u.nom, u.prenom, u.email, s.filiere,
                    s.date_debut, s.date_fin, s.status_general,
                    eu.nom AS encadrant_nom, eu.prenom AS encadrant_prenom,
                    p.heure_arrivee, p.heure_depart, p.statut_journalier
             FROM Stagiaire s
             JOIN Users u ON s.id_user = u.id
             LEFT JOIN Users eu ON s.id_encadrant = eu.id
             LEFT JOIN Pointage p ON s.id_user = p.id_stagiaire AND p.date_pointage = CURRENT_DATE
             ORDER BY u.nom, u.prenom'
        )->fetchAll();
    }

    public function getByEncadrant($idEncadrant) {
        $stmt = $this->db->prepare(
            'SELECT s.id_user, u.nom, u.prenom, s.filiere,
                    p.heure_arrivee, p.heure_depart, p.statut_journalier
             FROM Stagiaire s
             JOIN Users u ON s.id_user = u.id
             LEFT JOIN Pointage p ON s.id_user = p.id_stagiaire AND p.date_pointage = CURRENT_DATE
             WHERE s.id_encadrant = ?'
        );
        $stmt->execute([$idEncadrant]);
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare(
            'SELECT s.*, u.nom, u.prenom, u.email
             FROM Stagiaire s
             JOIN Users u ON s.id_user = u.id
             WHERE s.id_user = ?'
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data) {
        try {
            $this->db->beginTransaction();

            $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
            $stmt = $this->db->prepare(
                'INSERT INTO Users (nom, prenom, email, password, role)
                 VALUES (?, ?, ?, ?, "Stagiaire")'
            );
            $stmt->execute([$data['nom'], $data['prenom'], $data['email'], $hashedPassword]);
            $idUser = $this->db->lastInsertId();

            $stmt = $this->db->prepare(
                'INSERT INTO Stagiaire (id_user, filiere, date_debut, date_fin, id_encadrant, id_rh)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $idUser,
                $data['filiere'],
                $data['date_debut'],
                $data['date_fin'],
                $data['id_encadrant'],
                $data['id_rh'],
            ]);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function update($id, $data) {
        $this->db->prepare(
            'UPDATE Users SET nom=?, prenom=?, email=? WHERE id=?'
        )->execute([$data['nom'], $data['prenom'], $data['email'], $id]);

        $this->db->prepare(
            'UPDATE Stagiaire SET filiere=?, date_debut=?, date_fin=?, id_encadrant=?, status_general=? WHERE id_user=?'
        )->execute([
            $data['filiere'], $data['date_debut'], $data['date_fin'],
            $data['id_encadrant'], $data['status_general'], $id
        ]);

        return true;
    }

    public function isEmailTaken($email, $excludeId = null) {
        $sql = 'SELECT COUNT(*) FROM Users WHERE email = ?';
        $params = [$email];
        
        if ($excludeId) {
            $sql .= ' AND id != ?';
            $params[] = $excludeId;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $count = (int) $stmt->fetchColumn();
        return $count > 0;
    }

    public function delete($id) {
        $stmt = $this->db->prepare('DELETE FROM Users WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function getEncadrants() {
        return $this->db->query(
            'SELECT e.id_user, u.nom, u.prenom
             FROM Encadrant e JOIN Users u ON e.id_user = u.id
             ORDER BY u.nom'
        )->fetchAll();
    }

    public function countTotal() {
        return (int) $this->db->query('SELECT COUNT(*) FROM Stagiaire')->fetchColumn();
    }

    public function countPresentToday() {
        return (int) $this->db->query(
            "SELECT COUNT(*) FROM Pointage WHERE date_pointage = CURRENT_DATE AND statut_journalier = 'Présent'"
        )->fetchColumn();
    }

    public function countAbsentToday() {
        return (int) $this->db->query(
            "SELECT COUNT(*) FROM Pointage WHERE date_pointage = CURRENT_DATE AND statut_journalier = 'Absent'"
        )->fetchColumn();
    }

    /**
     * Récupère les stats de présence/absence/permission pour chaque stagiaire
     */
    public function getAllWithStats($search = '') {
        $stagiaires = $this->getAll($search);
        $today = date('Y-m-d');

        // Récupérer la configuration du week-end
        require_once ROOT_PATH . '/app/Models/SettingsModel.php';
        $settingsModel = new SettingsModel();
        $settings = $settingsModel->getAll();
        $weekend_days = isset($settings['weekend_days']) ? explode(',', $settings['weekend_days']) : [6, 7];

        foreach ($stagiaires as &$s) {
            $idUser = $s['id_user'];
            $dateDebut = $s['date_debut'];
            $dateFin = $s['date_fin'] ? $s['date_fin'] : $today;
            
            // Calculer le nombre de jours de stage effectifs jusqu'à aujourd'hui
            // On s'arrête le jour précédant soit aujourd'hui, soit la date de fin (exclusive)
            $finReference = ($s['date_fin'] && $s['date_fin'] < $today) ? $s['date_fin'] : $today;
            
            $start = new DateTime($dateDebut);
            $end = new DateTime($finReference);
            $end->modify('+1 day'); // Important : inclure le dernier jour
            
            $totalJoursTheoriques = 0;
            $intervalDay = new DateInterval('P1D');
            $daterange = new DatePeriod($start, $intervalDay, $end);

            foreach ($daterange as $date) {
                $dayOfWeek = $date->format('N'); // 1 (Mon) to 7 (Sun)
                if (!in_array($dayOfWeek, $weekend_days)) {
                    $totalJoursTheoriques++;
                }
            }
            if ($totalJoursTheoriques < 0) $totalJoursTheoriques = 0;

            // Jours présents (Présent ou En retard) - On ne compte que les jours ouvrés pour la cohérence des stats
            // On convertit les jours de week-end PHP (1-7) en MySQL (0-6, où 0=Lundi) pour le WEEKDAY()
            $mysql_weekends = array_map(function($d) { return (int)$d - 1; }, $weekend_days);
            $weekend_placeholder = !empty($mysql_weekends) ? implode(',', $mysql_weekends) : '9'; // 9 = jour inexistant

            $stmt = $this->db->prepare("SELECT COUNT(*) FROM Pointage 
                                        WHERE id_stagiaire = ? 
                                        AND statut_journalier IN ('Présent', 'En retard') 
                                        AND WEEKDAY(date_pointage) NOT IN ($weekend_placeholder)");
            $stmt->execute([$idUser]);
            $joursPresent = (int) $stmt->fetchColumn();

            // Permissions validées (somme des jours ouvrés dans les plages)
            $stmt = $this->db->prepare("SELECT date_debut, date_fin FROM Absence WHERE id_stagiaire = ? AND statut_validation = 'Validée'");
            $stmt->execute([$idUser]);
            $permissionsInfos = $stmt->fetchAll();
            
            $joursPermission = 0;
            foreach ($permissionsInfos as $p) {
                $pStart = new DateTime($p['date_debut']);
                $pEnd   = new DateTime($p['date_fin']);
                $pEnd->modify('+1 day'); // Inclure le dernier jour
                
                $pPeriod = new DatePeriod($pStart, $intervalDay, $pEnd);
                foreach ($pPeriod as $pDate) {
                    if (!in_array($pDate->format('N'), $weekend_days)) {
                        $joursPermission++;
                    }
                }
            }

            // ABSENCES = Tout ce qui n'est pas marqué comme présence
            $joursAbsent = $totalJoursTheoriques - $joursPresent;
            if ($joursAbsent < 0) $joursAbsent = 0;

            // Calcul des taux basés sur le total théorique
            $tauxPresence  = ($totalJoursTheoriques > 0) ? round(($joursPresent / $totalJoursTheoriques) * 100, 1) : 0;
            $tauxAbsence   = ($totalJoursTheoriques > 0) ? round(($joursAbsent / $totalJoursTheoriques) * 100, 1) : 0;

            $s['total_jours']       = $totalJoursTheoriques;
            $s['jours_present']     = $joursPresent;
            $s['jours_absent']      = $joursAbsent;
            $s['taux_presence']     = $tauxPresence;
            $s['taux_absence']      = $tauxAbsence;
            $s['permission_dates']  = $permissionsInfos;
        }

        return $stagiaires;
    }
}
