<?php

require_once "config.php";

$newPassword = "password";

$hash = password_hash(
    $newPassword,
    PASSWORD_DEFAULT
);

$stmt = $pdo->prepare("
    UPDATE admins
    SET password = ?
    WHERE username = 'admin'
");

$stmt->execute([$hash]);

echo "Password successfully reset.<br>";
echo "Username: admin<br>";
echo "Password: password";

?>
