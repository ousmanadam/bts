<?php
// pages/rh/edit_stagiaire.php
require_once '../../includes/auth_session.php';
require_once '../../config/db.php';

check_auth('RH');

$message = "";
$error = "";
$id_stagiaire = $_GET['id'] ?? null;

if (!$id_stagiaire) {
    header('Location: manage_stagiaires.php');
    exit;
}

// Récupérer les infos actuelles
$stmt = $pdo->prepare("SELECT s.*, u.nom, u.prenom, u.email FROM Stagiaire s JOIN Users u ON s.id_user = u.id WHERE s.id_user = ?");
$stmt->execute([$id_stagiaire]);
$stagiaire = $stmt->fetch();

if (!$stagiaire) {
    die("Stagiaire introuvable.");
}

// Récupérer les encadrants
$encadrants = $pdo->query("SELECT id_user, u.nom, u.prenom FROM Encadrant e JOIN Users u ON e.id_user = u.id")->fetchAll();

// Traitement Mise à jour
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'edit') {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $filiere = trim($_POST['filiere']);
    $date_debut = $_POST['date_debut'];
    $date_fin = $_POST['date_fin'];
    $id_encadrant = $_POST['id_encadrant'];
    $password = $_POST['password']; // Optionnel

    if (empty($nom) || empty($email)) {
        $error = "Champs obligatoires manquants.";
    } else {
        try {
            $pdo->beginTransaction();

            // 1. Update User
            if (!empty($password)) {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE Users SET nom = ?, prenom = ?, email = ?, password = ? WHERE id = ?");
                $stmt->execute([$nom, $prenom, $email, $hashed_password, $id_stagiaire]);
            } else {
                $stmt = $pdo->prepare("UPDATE Users SET nom = ?, prenom = ?, email = ? WHERE id = ?");
                $stmt->execute([$nom, $prenom, $email, $id_stagiaire]);
            }

            // 2. Update Stagiaire
            $stmt = $pdo->prepare("UPDATE Stagiaire SET filiere = ?, date_debut = ?, date_fin = ?, id_encadrant = ? WHERE id_user = ?");
            $stmt->execute([$filiere, $date_debut, $date_fin, $id_encadrant, $id_stagiaire]);

            $pdo->commit();
            $message = "Stagiaire modifié avec succès.";
            
            // Refresh data
            $stmt = $pdo->prepare("SELECT s.*, u.nom, u.prenom, u.email FROM Stagiaire s JOIN Users u ON s.id_user = u.id WHERE s.id_user = ?");
            $stmt->execute([$id_stagiaire]);
            $stagiaire = $stmt->fetch();

        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Erreur modification : " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Stagiaire</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="rh.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <h3>Portail RH</h3>
            <p><strong><?php echo $_SESSION['prenom'] . ' ' . $_SESSION['nom']; ?></strong></p>
            <hr class="sidebar-hr">
            <nav>
                <a href="dashboard.php" class="btn btn-outline btn-block mb-2">Vue d'ensemble</a>
                <a href="manage_stagiaires.php" class="btn btn-primary btn-block mb-2">Gestion Stagiaires</a>
                <a href="reports.php" class="btn btn-outline btn-block mb-3">Rapports</a>
                <a href="../../logout.php" class="btn btn-danger btn-block">Déconnexion</a>
            </nav>
        </div>

        <div class="main-content">
            <div class="card-header mb-4">
                <h2>Modifier Stagiaire</h2>
                <a href="manage_stagiaires.php" class="btn btn-outline">Retour</a>
            </div>

            <?php if($message): ?> <div class="alert alert-success"><?php echo $message; ?></div> <?php endif; ?>
            <?php if($error): ?> <div class="alert alert-danger"><?php echo $error; ?></div> <?php endif; ?>

            <div class="card">
                <form method="POST">
                    <input type="hidden" name="action" value="edit">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Nom</label>
                            <input type="text" name="nom" class="form-control" value="<?php echo htmlspecialchars($stagiaire['nom']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Prénom</label>
                            <input type="text" name="prenom" class="form-control" value="<?php echo htmlspecialchars($stagiaire['prenom']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($stagiaire['email']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Nouveau mot de passe (laisser vide pour ne pas changer)</label>
                            <input type="password" name="password" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Filière</label>
                            <input type="text" name="filiere" class="form-control" value="<?php echo htmlspecialchars($stagiaire['filiere']); ?>">
                        </div>
                        <div class="form-group">
                            <label>Encadrant</label>
                            <select name="id_encadrant" class="form-control" required>
                                <option value="">Choisir...</option>
                                <?php foreach($encadrants as $e): ?>
                                    <option value="<?php echo $e['id_user']; ?>" <?php if($e['id_user'] == $stagiaire['id_encadrant']) echo 'selected'; ?>>
                                        <?php echo $e['nom'] . ' ' . $e['prenom']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Date Début</label>
                            <input type="date" name="date_debut" class="form-control" value="<?php echo $stagiaire['date_debut']; ?>">
                        </div>
                        <div class="form-group">
                            <label>Date Fin</label>
                            <input type="date" name="date_fin" class="form-control" value="<?php echo $stagiaire['date_fin']; ?>">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary mt-3">Enregistrer les modifications</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
