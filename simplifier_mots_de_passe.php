<?php
// update_to_plain.php
require_once 'config/db.php';

try {
    // Update existing users to simple plaintext password '123'
    $stmt = $pdo->prepare("UPDATE Users SET password = '123' WHERE email IN ('rh@anti.com', 'encadrant@anti.com')");
    $stmt->execute();
    echo "Updated rh@anti.com and encadrant@anti.com to password '123' (plaintext).\n";

    // Double check
    $stmt = $pdo->query("SELECT email, password FROM Users WHERE email IN ('rh@anti.com', 'encadrant@anti.com')");
    while ($row = $stmt->fetch()) {
        echo "User: " . $row['email'] . " | Password in DB: " . $row['password'] . "\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
