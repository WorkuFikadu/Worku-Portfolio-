<?php
$password = 'password123';
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "Your new hash for the password 'password123' is:<br><br>";
echo "<code>" . $hash . "</code>";
?>