<?php
// This tool helps you generate a new password hash if you want to change the admin password.
// Just open this file in your browser: http://localhost/icecream-shop/hash.php
$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);
echo "<h3>Password Hash Generator</h3>";
echo "Password: <b>$password</b><br>";
echo "Hash to copy into database: <br><input type='text' value='$hash' style='width:100%; padding:10px;' readonly>";
echo "<p>Copy the hash above and update it in the 'users' table using phpMyAdmin if needed.</p>";
?>