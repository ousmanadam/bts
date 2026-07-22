<?php
// app/Models/AbsenceModel.php

require_once ROOT_PATH . '/app/Core/Model.php';

class AbsenceModel extends Model {

    public function create($data) {
        $stmt = $this->db->prepare(
            "INSERT INTO Absence (date_debut, date_fin, motif, statut_validation, id_stagiaire, id_encadrant)
             VALUES (?, ?, ?, 'En attente', ?, ?)"
        );
        return $stmt->execute([
            $data['date_debut'],
            $data['date_fin'],
            $data['motif'],
            $data['id_stagiaire'],
            $data['id_encadrant'],
        ]);
    }

    public function getByStagiaire($idStagiaire) {
        $stmt = $this->db->prepare(
            'SELECT a.*, eu.nom AS encadrant_nom, eu.prenom AS encadrant_prenom
             FROM Absence a
             LEFT JOIN Users eu ON a.id_encadrant = eu.id
             WHERE a.id_stagiaire = ?
             ORDER BY a.date_debut DESC'
        );
        $stmt->execute([$idStagiaire]);
        return $stmt->fetchAll();
    }

    public function getByEncadrant($idEncadrant) {
        $stmt = $this->db->prepare(
            'SELECT a.*, u.nom, u.prenom, s.filiere
             FROM Absence a
             JOIN Stagiaire s ON a.id_stagiaire = s.id_user
             JOIN Users u ON s.id_user = u.id
             WHERE a.id_encadrant = ?
             ORDER BY a.date_debut DESC'
        );
        $stmt->execute([$idEncadrant]);
        return $stmt->fetchAll();
    }

    public function valider($idAbsence, $statut) {
        $stmt = $this->db->prepare(
            'UPDATE Absence SET statut_validation = ? WHERE id_absence = ?'
        );
        return $stmt->execute([$statut, $idAbsence]);
    }

    public function getById($idAbsence) {
        $stmt = $this->db->prepare('SELECT * FROM Absence WHERE id_absence = ?');
        $stmt->execute([$idAbsence]);
        return $stmt->fetch();
    }

    public function countPending() {
        return (int) $this->db->query(
            "SELECT COUNT(*) FROM Absence WHERE statut_validation = 'En attente'"
        )->fetchColumn();
    }

    public function countPendingByEncadrant($idEncadrant) {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM Absence WHERE statut_validation = 'En attente' AND id_encadrant = ?"
        );
        $stmt->execute([$idEncadrant]);
        return (int) $stmt->fetchColumn();
    }

    public function countPermissionsToday($idEncadrant) {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM Absence 
             WHERE statut_validation = 'Validée' 
             AND CURRENT_DATE BETWEEN date_debut AND date_fin 
             AND id_encadrant = ?"
        );
        $stmt->execute([$idEncadrant]);
        return (int) $stmt->fetchColumn();
    }
}
