<?php
require 'config/database.php';

$email = 'admin@attendease.com';
$password = password_hash('password', PASSWORD_DEFAULT);

$stmt = $pdo->prepare(
    "UPDATE users SET password = ? WHERE email = ?"
);

$stmt->execute([$password, $email]);

if ($stmt->rowCount() >= 0) {
    echo "Admin password successfully updated!";
}
?>