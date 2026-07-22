<?php
// pages/rh/manage_stagiaires.php
require_once '../../includes/auth_session.php';
require_once '../../config/db.php';

check_auth('RH');

$message = "";
$error = "";

// Traitement : Ajout d'un stagiaire
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $filiere = trim($_POST['filiere']);
    $date_debut = $_POST['date_debut'];
    $date_fin = $_POST['date_fin'];
    $id_encadrant = $_POST['id_encadrant'];
    $id_rh = $_SESSION['user_id']; // Le RH connecté est celui qui crée, donc responsable par défaut ? Ou sélectable ? On va dire le connecté pour simplifier ou sélectable. Le plan disait select. On va mettre le connecté par défaut s'il n'y a pas de select.
    // Mais la DB demande id_rh. On va utiliser SESSION['user_id'] pour simplifier pour l'instant.

    if (empty($nom) || empty($email) || empty($password)) {
        $error = "Champs obligatoires manquants.";
    } else {
        try {
            $pdo->beginTransaction();

            // 1. Créer User
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO Users (nom, prenom, email, password, role) VALUES (?, ?, ?, ?, 'Stagiaire')");
            $stmt->execute([$nom, $prenom, $email, $hashed_password]);
            $id_user = $pdo->lastInsertId();

            // 2. Créer Stagiaire
            $stmt = $pdo->prepare("INSERT INTO Stagiaire (id_user, filiere, date_debut, date_fin, id_encadrant, id_rh) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$id_user, $filiere, $date_debut, $date_fin, $id_encadrant, $id_rh]);

            $pdo->commit();
            $message = "Stagiaire ajouté avec succès.";
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Erreur lors de l'ajout : " . $e->getMessage();
        }
    }
}

// Traitement : Suppression
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'delete') {
    $id_stagiaire = $_POST['id_stagiaire'];
    try {
        // Le CASCADE delete devrait gérer le reste si configuré, sinon faut supprimer manuellement.
        // DB Schema dit: FOREIGN KEY (id_user) REFERENCES Users(id) ON DELETE CASCADE pour Stagiaire
        // Mais si on supprime dans Users, ça cascade. Si on supprime dans Stagiaire, ça supprime juste le profile.
        // On veut supprimer le User complet.
        $stmt = $pdo->prepare("DELETE FROM Users WHERE id = ?");
        $stmt->execute([$id_stagiaire]);
        $message = "Stagiaire supprimé.";
    } catch (Exception $e) {
        $error = "Erreur modification : " . $e->getMessage();
    }
}

// Récupérer les listes
$encadrants = $pdo->query("SELECT id_user, u.nom, u.prenom FROM Encadrant e JOIN Users u ON e.id_user = u.id")->fetchAll();
$stagiaires_list = $pdo->query("SELECT s.*, u.nom, u.prenom, u.email FROM Stagiaire s JOIN Users u ON s.id_user = u.id")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Stagiaires</title>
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
            <h2 class="mb-4">Gestion des Stagiaires</h2>

            <?php if($message): ?> <div class="alert alert-success"><?php echo $message; ?></div> <?php endif; ?>
            <?php if($error): ?> <div class="alert alert-danger"><?php echo $error; ?></div> <?php endif; ?>

            <!-- Formulaire Ajout -->
            <div class="card mb-5">
                <h3 class="mb-4">Ajouter un Stagiaire</h3>
                <form method="POST">
                    <input type="hidden" name="action" value="add">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Nom</label>
                            <input type="text" name="nom" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Prénom</label>
                            <input type="text" name="prenom" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Mot de passe</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Filière</label>
                            <input type="text" name="filiere" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Encadrant</label>
                            <select name="id_encadrant" class="form-control" required>
                                <option value="">Choisir...</option>
                                <?php foreach($encadrants as $e): ?>
                                    <option value="<?php echo $e['id_user']; ?>"><?php echo $e['nom'] . ' ' . $e['prenom']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Date Début</label>
                            <input type="date" name="date_debut" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Date Fin</label>
                            <input type="date" name="date_fin" class="form-control">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success mt-3">Créer Stagiaire</button>
                </form>
            </div>

            <!-- Liste -->
            <div class="card">
                <h3 class="mb-4">Annuaire Stagiaires</h3>
                <div class="table-wrapper">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Prénom</th>
                                <th>Email</th>
                                <th>Filière</th>
                                <th>Date Début</th>
                                <th>Date Fin</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($stagiaires_list as $s): ?>
                            <tr>
                                <td class="font-semibold">
                                    <?php echo htmlspecialchars($s['nom']); ?>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($s['prenom']); ?>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($s['email']); ?>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($s['filiere']); ?>
                                </td>
                                <td>
                                    <?php echo date('d/m/Y', strtotime($s['date_debut'])); ?>
                                </td>
                                <td>
                                    <?php echo date('d/m/Y', strtotime($s['date_fin'])); ?>
                                </td>
                                <td class="text-right">
                                    <div class="d-flex gap-2 justify-end">
                                        <a href="edit_stagiaire.php?id=<?php echo $s['id_user']; ?>" class="btn-icon-only btn-edit" title="Modifier">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                        </a>
                                        <form method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce stagiaire ?');" class="m-0">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id_stagiaire" value="<?php echo $s['id_user']; ?>">
                                            <button type="submit" class="btn-icon-only btn-danger" title="Supprimer">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
