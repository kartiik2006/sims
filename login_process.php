<?php
session_start();
include 'db.php';

$stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
$stmt->bind_param("s", $_POST['username']);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows > 0) {
    $user = $res->fetch_assoc();

    if (password_verify($_POST['password'], $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = $user['username'];
        header("Location: /sims/index.php");
        exit();
    }
}

header("Location: /sims/login.php?error=1");
?>