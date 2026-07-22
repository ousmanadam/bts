<?php
// pages/stagiaire/absences.php
require_once '../../includes/auth_session.php';
require_once '../../config/db.php';

check_auth('Stagiaire');

$id_user = $_SESSION['user_id'];
$message = "";
$error = "";

// Récupérer les infos du stagiaire (pour la filière et l'encadrant)
$stmt = $pdo->prepare("SELECT s.*, u.nom, u.prenom FROM Stagiaire s JOIN Users u ON s.id_user = u.id WHERE s.id_user = ?");
$stmt->execute([$id_user]);
$stagiaire = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $date_absence = $_POST['date_absence'];
    $motif = trim($_POST['motif']);
    
    if (empty($date_absence) || empty($motif)) {
        $error = "Veuillez remplir tous les champs.";
    } else {
        // Insertion de la demande
        $insert = $pdo->prepare("INSERT INTO Absence (date_absence, motif, statut_validation, id_stagiaire, id_encadrant) VALUES (?, ?, 'En attente', ?, ?)");
        if ($insert->execute([$date_absence, $motif, $id_user, $stagiaire['id_encadrant']])) {
            $message = "Votre demande d'absence pour le $date_absence a été soumise.";
        } else {
            $error = "Erreur lors de l'enregistrement de la demande.";
        }
    }
}

// Récupérer l'historique des absences
$stmt_abs = $pdo->prepare("SELECT * FROM Absence WHERE id_stagiaire = ? ORDER BY date_absence DESC");
$stmt_abs->execute([$id_user]);
$absences = $stmt_abs->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Absences</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="stagiaire.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar Simplifiée -->
        <div class="sidebar">
            <h3>Mon Espace</h3>
            <p><strong><?php echo $_SESSION['prenom'] . ' ' . $_SESSION['nom']; ?></strong></p>
            <p class="text-sm text-muted"><?php echo $stagiaire['filiere']; ?></p>
            <hr class="sidebar-hr">
            <nav>
                <a href="dashboard.php" class="btn btn-outline btn-block mb-2">Tableau de Bord</a>
                <a href="absences.php" class="btn btn-primary btn-block mb-2">Mes Absences</a>
                <a href="history.php" class="btn btn-outline btn-block mb-3">Historique</a>
                <a href="../../logout.php" class="btn btn-danger btn-block">Déconnexion</a>
            </nav>
        </div>

        <div class="main-content">
            <h2 class="mb-4"></h2>

            <?php if($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>
            <?php if($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="card mb-5">
                <h3>Nouvelle Demande</h3>
                <form method="POST">
                    <div class="form-group">
                        <label>Filière (Info)</label>
                        <input type="text" value="<?php echo htmlspecialchars($stagiaire['filiere']); ?>" class="form-control" disabled>
                    </div>
                    <div class="form-group">
                        <label for="date_absence">Date de l'absence</label>
                        <input type="date" name="date_absence" id="date_absence" class="form-control" required min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="form-group">
                        <label for="motif">Motif</label>
                        <textarea name="motif" id="motif" class="form-control" rows="3" required placeholder="Raison de votre absence..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Soumettre la demande</button>
                </form>
            </div>

            <h3>Historique des demandes</h3>
            <?php if (count($absences) > 0): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Motif</th>
                            <th>Statut</th>
                            <th>Encadrant</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($absences as $abs): ?>
                        <tr>
                            <td data-label="Date"><?php echo date('d/m/Y', strtotime($abs['date_absence'])); ?></td>
                            <td data-label="Motif"><?php echo htmlspecialchars($abs['motif']); ?></td>
                            <td data-label="Statut">
                                <?php 
                                    $class = 'badge-attente';
                                    if ($abs['statut_validation'] == 'Validée') $class = 'badge-validee';
                                    if ($abs['statut_validation'] == 'Refusée') $class = 'badge-refusee';
                                ?>
                                <span class="badge <?php echo $class; ?>"><?php echo $abs['statut_validation']; ?></span>
                            </td>
                            <td data-label="Encadrant">
                                <?php 
                                    // Récupérer le nom de l'encadrant si besoin, ou juste afficher ID pour l'instant
                                    // Idéalement on ferait un JOIN dans la requête principale
                                    echo "Encadrant #" . $abs['id_encadrant']; 
                                ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="text-muted mt-3">Aucune demande d'absence enregistrée.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
