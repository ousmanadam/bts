<?php
// seed.php
require_once 'config/db.php';

echo "<h1>Initialisation des données de test</h1>";

$password = password_hash('password', PASSWORD_DEFAULT);

try {
    $pdo->beginTransaction();

    // 1. Créer un RH
    echo "Création du RH...<br>";
    $stmt = $pdo->prepare("INSERT INTO Users (nom, prenom, email, password, role) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute(['Martin', 'Sophie', 'rh@anti.com', $password, 'RH']);
    $id_rh = $pdo->lastInsertId();
    
    $pdo->exec("INSERT INTO ResponsableRH (id_user) VALUES ($id_rh)");

    // 2. Créer un Encadrant
    echo "Création de l'Encadrant...<br>";
    $stmt->execute(['Dubois', 'Thomas', 'encadrant@anti.com', $password, 'Encadrant']);
    $id_encadrant = $pdo->lastInsertId();

    $pdo->exec("INSERT INTO Encadrant (id_user) VALUES ($id_encadrant)");

    // 3. Créer un Stagiaire
    echo "Création du Stagiaire...<br>";
    $stmt->execute(['Bernard', 'Lucas', 'stagiaire@anti.com', $password, 'Stagiaire']);
    $id_stagiaire = $pdo->lastInsertId();

    // Insérer dans la table Stagiaire (avec les clés étrangères)
    $stmtStagiaire = $pdo->prepare("INSERT INTO Stagiaire (id_user, filiere, date_debut, date_fin, status_general, id_encadrant, id_rh) VALUES (?, ?, '2023-09-01', '2024-06-30', 'Actif', ?, ?)");
    $stmtStagiaire->execute([$id_stagiaire, 'Informatique', $id_encadrant, $id_rh]);

    $pdo->commit();
    echo "<h2 style='color:green'>Données insérées avec succès !</h2>";
    echo "<p>Vous pouvez vous connecter avec : <br>
          - <strong>RH</strong> : rh@anti.com / password<br>
          - <strong>Encadrant</strong> : encadrant@anti.com / password<br>
          - <strong>Stagiaire</strong> : stagiaire@anti.com / password</p>";
    echo "<a href='index.php?page=auth&action=login'>Aller à la connexion</a>";

} catch (Exception $e) {
    $pdo->rollBack();
    echo "<h2 style='color:red'>Erreur : " . $e->getMessage() . "</h2>";
}
?>
