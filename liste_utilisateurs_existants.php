<?php
require_once 'config/db.php';
try {
    $stmt = $pdo->query("SELECT email, role FROM Users");
    $users = $stmt->fetchAll();
    if (empty($users)) {
        echo "DATABASE_EMPTY";
    } else {
        foreach ($users as $user) {
            echo $user['email'] . " (" . $user['role'] . ")\n";
        }
    }
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
?>
