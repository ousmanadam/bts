<?php
// app/Models/NotificationModel.php

require_once ROOT_PATH . '/app/Core/Model.php';

class NotificationModel extends Model {

    /**
     * Crée une notification dans la table Notification
     */
    public function create($data) {
        $stmt = $this->db->prepare(
            "INSERT INTO Notification (type, message, id_stagiaire, id_encadrant) 
             VALUES (?, ?, ?, ?)"
        );
        return $stmt->execute([
            $data['type'] ?? 'Alerte',
            $data['message'],
            $data['id_stagiaire'] ?? null,
            $data['id_encadrant'] ?? null
        ]);
    }

    /**
     * Récupère les notifications non lues pour un utilisateur donné (stagiaire ou encadrant)
     */
    public function getUnread($idUser, $role) {
        if ($role === 'Stagiaire') {
            $stmt = $this->db->prepare("SELECT * FROM Notification WHERE id_stagiaire = ? AND est_lue = FALSE ORDER BY id_notification DESC");
        } else {
            $stmt = $this->db->prepare("SELECT * FROM Notification WHERE id_encadrant = ? AND est_lue = FALSE ORDER BY id_notification DESC");
        }
        $stmt->execute([$idUser]);
        return $stmt->fetchAll();
    }

    /**
     * Marque les notifications comme lues
     */
    public function markAsRead($idUser, $role) {
        if ($role === 'Stagiaire') {
            $stmt = $this->db->prepare("UPDATE Notification SET est_lue = TRUE WHERE id_stagiaire = ?");
        } else {
            $stmt = $this->db->prepare("UPDATE Notification SET est_lue = TRUE WHERE id_encadrant = ?");
        }
        return $stmt->execute([$idUser]);
    }
}
