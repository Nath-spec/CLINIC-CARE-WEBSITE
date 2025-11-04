<?php
$password_to_hash = 'admin123';
echo "Ang hash para sa password na <b>'" . $password_to_hash . "'</b> ay:<br><br>";
echo "<b>" . password_hash($password_to_hash, PASSWORD_DEFAULT) . "</b>";
?>