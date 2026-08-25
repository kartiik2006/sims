<?php
require_once __DIR__ . '/config/database.php';
$hash = password_hash('admin123', PASSWORD_BCRYPT);
$stmt = $pdo->prepare('UPDATE users SET password = ?');
$stmt->execute([$hash]);
echo "Updated all users with hash: $hash\n";
echo "Rows affected: " . $stmt->rowCount() . "\n";

// Verify
$users = $pdo->query('SELECT username, password FROM users')->fetchAll();
foreach ($users as $u) {
    $ok = password_verify('admin123', $u['password']) ? 'PASS' : 'FAIL';
    echo "{$u['username']}: $ok\n";
}
?>
