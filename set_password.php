<?php
include 'db.php';

$username = "admin";
$password = password_hash("1234", PASSWORD_DEFAULT);

$stmt = $conn->prepare("UPDATE users SET password=? WHERE username=?");
$stmt->bind_param("ss", $password, $username);
$stmt->execute();

echo "Password fixed";
?>