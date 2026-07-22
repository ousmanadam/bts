<?php
// app/Models/UserModel.php

require_once ROOT_PATH . '/app/Core/Model.php';

class UserModel extends Model {
    
    public function findByEmail($email) {
        $stmt = $this->db->prepare('SELECT * FROM Users WHERE email = ?');
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function getAllUsers($search = '') {
        $sql = "SELECT u.id as id_user, u.nom, u.prenom, u.email, u.role, s.filiere, 
                       enc.prenom as enc_prenom, enc.nom as enc_nom
                FROM Users u
                LEFT JOIN Stagiaire s ON u.id = s.id_user
                LEFT JOIN Users enc ON s.id_encadrant = enc.id
                WHERE 1=1";
        $params = [];
        if (!empty($search)) {
            $sql .= " AND (u.nom LIKE ? OR u.prenom LIKE ? OR u.email LIKE ? OR s.filiere LIKE ?)";
            $params = ["%$search%", "%$search%", "%$search%", "%$search%"];
        }
        $sql .= " ORDER BY u.role DESC, u.nom ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getAllStaff($search = '') {
        $sql = "SELECT id as id_user, nom, prenom, email, role FROM Users WHERE role IN ('RH', 'Encadrant')";
        $params = [];
        if (!empty($search)) {
            $sql .= " AND (nom LIKE ? OR prenom LIKE ? OR email LIKE ?)";
            $params = ["%$search%", "%$search%", "%$search%"];
        }
        $sql .= " ORDER BY role DESC, nom ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function isEmailTaken($email, $excludeId = null) {
        $sql = "SELECT id FROM Users WHERE email = ?";
        $params = [$email];
        if ($excludeId) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn() > 0;
    }

    public function createStaff($data) {
        try {
            $this->db->beginTransaction();
            
            $stmtUser = $this->db->prepare(
                "INSERT INTO Users (nom, prenom, email, password, role) VALUES (?, ?, ?, ?, ?)"
            );
            
            // Check if backend uses plain password or hashed (Stagiaire uses plain or hashed, so we'll use hash).
            $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
            $stmtUser->execute([
                $data['nom'],
                $data['prenom'],
                $data['email'],
                $hashedPassword,
                $data['role']
            ]);
            
            $idUser = $this->db->lastInsertId();
            
            if ($data['role'] === 'RH') {
                $stmtRH = $this->db->prepare("INSERT INTO ResponsableRH (id_user) VALUES (?)");
                $stmtRH->execute([$idUser]);
            } else if ($data['role'] === 'Encadrant') {
                $stmtEnc = $this->db->prepare("INSERT INTO Encadrant (id_user) VALUES (?)");
                $stmtEnc->execute([$idUser]);
            }
            
            $this->db->commit();
            return $idUser;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function deleteUser($idUser) {
        $stmt = $this->db->prepare("DELETE FROM Users WHERE id = ? AND role IN ('RH', 'Encadrant')");
        return $stmt->execute([$idUser]);
    }

    public function getStaffById($idUser) {
        $stmt = $this->db->prepare("SELECT id as id_user, nom, prenom, email, role FROM Users WHERE id = ? AND role IN ('RH', 'Encadrant')");
        $stmt->execute([$idUser]);
        return $stmt->fetch();
    }

    public function updateStaff($idUser, $data) {
        // If password is provided, update it, else keep old
        if (!empty($data['password'])) {
            $stmt = $this->db->prepare("UPDATE Users SET nom = ?, prenom = ?, email = ?, password = ? WHERE id = ?");
            $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
            return $stmt->execute([
                $data['nom'],
                $data['prenom'],
                $data['email'],
                $hashedPassword,
                $idUser
            ]);
        } else {
            $stmt = $this->db->prepare("UPDATE Users SET nom = ?, prenom = ?, email = ? WHERE id = ?");
            return $stmt->execute([
                $data['nom'],
                $data['prenom'],
                $data['email'],
                $idUser
            ]);
        }
    }
}
