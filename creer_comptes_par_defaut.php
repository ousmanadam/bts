<?php
// insert_users.php
require_once 'config/db.php';

function insertUser($pdo, $nom, $prenom, $email, $password, $role) {
    try {
        // Check if user exists
        $stmt = $pdo->prepare("SELECT id FROM Users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        if ($stmt->fetch()) {
            echo "User $email already exists.\n";
            return;
        }

        // Insert into Users
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO Users (nom, prenom, email, password, role) VALUES (:nom, :prenom, :email, :password, :role)");
        $stmt->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':email' => $email,
            ':password' => $hashed_password,
            ':role' => $role
        ]);
        $user_id = $pdo->lastInsertId();

        // Insert into specific table
        if ($role === 'RH') {
            $stmt = $pdo->prepare("INSERT INTO ResponsableRH (id_user) VALUES (:id_user)");
            $stmt->execute([':id_user' => $user_id]);
            echo "RH user inserted successfully: $email\n";
        } elseif ($role === 'Encadrant') {
            $stmt = $pdo->prepare("INSERT INTO Encadrant (id_user) VALUES (:id_user)");
            $stmt->execute([':id_user' => $user_id]);
            echo "Encadrant user inserted successfully: $email\n";
        }
    } catch (PDOException $e) {
        echo "Error inserting $email: " . $e->getMessage() . "\n";
    }
}

echo "Starting user insertion...\n";

// Insert RH
insertUser($pdo, 'Diallo', 'Amadou', 'rh@anti.com', 'password123', 'RH');

// Insert Encadrant
insertUser($pdo, 'Bah', 'Moussa', 'encadrant@anti.com', 'password123', 'Encadrant');

echo "Finished.\n";
?>
