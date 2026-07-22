<?php
// pages/encadrant/validate_absences.php
require_once '../../includes/auth_session.php';
require_once '../../config/db.php';

check_auth('Encadrant');

$id_encadrant = $_SESSION['user_id'];
$message = "";

// Traitement de la validation/refus
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_absence = $_POST['id_absence'];
    $action = $_POST['action']; // 'valider' ou 'refuser'
    
    $nouveau_statut = ($action == 'valider') ? 'Validée' : 'Refusée';
    
    $update = $pdo->prepare("UPDATE Absence SET statut_validation = ? WHERE id_absence = ? AND id_encadrant = ?");
    if ($update->execute([$nouveau_statut, $id_absence, $id_encadrant])) {
        $message = "La demande a été " . strtolower($nouveau_statut) . ".";
    }
}
  
// Récupérer les demandes en attente
$sql = "SELECT a.*, s.filiere, u.nom, u.prenom 
        FROM Absence a 
        JOIN Stagiaire s ON a.id_stagiaire = s.id_user 
        JOIN Users u ON s.id_user = u.id 
        WHERE a.id_encadrant = ? AND a.statut_validation = 'En attente'
        ORDER BY a.date_absence ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$id_encadrant]);
$demandes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validation des Absences</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="encadrant.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <h3>Mon Espace</h3>
            <p><strong><?php echo $_SESSION['prenom'] . ' ' . $_SESSION['nom']; ?></strong></p>
            <p class="text-sm text-muted">Encadrant</p>
            <hr class="sidebar-hr">
            <nav>
                <a href="dashboard.php" class="btn btn-outline btn-block mb-2">Mes Stagiaires</a>
                <a href="validate_absences.php" class="btn btn-primary btn-block mb-3">Validations</a>
                <a href="../../logout.php" class="btn btn-danger btn-block">Déconnexion</a>
            </nav>
        </div>

        <div class="main-content">
            <h2 class="mb-4"></h2>

            <?php if($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>

            <?php if(count($demandes) > 0): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Stagiaire</th>
                            <th>Filière</th>
                            <th>Date Absence</th>
                            <th>Motif</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($demandes as $d): ?>
                        <tr>
                            <td data-label="Stagiaire"><?php echo $d['prenom'] . ' ' . $d['nom']; ?></td>
                            <td data-label="Filière"><?php echo $d['filiere']; ?></td>
                            <td data-label="Date Absence"><?php echo date('d/m/Y', strtotime($d['date_absence'])); ?></td>
                            <td data-label="Motif"><?php echo htmlspecialchars($d['motif']); ?></td>
                            <td data-label="Actions">
                                <div class="d-flex gap-2 justify-end">
                                    <form method="POST" class="m-0">
                                        <input type="hidden" name="id_absence" value="<?php echo $d['id_absence']; ?>">
                                        <input type="hidden" name="action" value="valider">
                                        <button type="submit" class="btn btn-success btn-sm">Valider</button>
                                    </form>
                                    <form method="POST" class="m-0">
                                        <input type="hidden" name="id_absence" value="<?php echo $d['id_absence']; ?>">
                                        <input type="hidden" name="action" value="refuser">
                                        <button type="submit" class="btn btn-danger btn-sm">Refuser</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="card">
                    <p class="text-center text-muted">Aucune demande en attente.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
