<?php
require_once __DIR__ . '/../utilities/redirect.php';
$email = '';
$password = '';
session_start();
$_SESSION["name"]="test";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    redirect("dashboard.php");
}



?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Login</title>
</head>
<body>
  <form method="POST" action="">
    <label>Email: <input type="email" name="email" value="<?= htmlspecialchars($email) ?>"></label><br>
    <label>Password: <input id="password" type="password" name="password"></label><br>
    <button id="sub" type="submit">Log in</button>
  </form>

  <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
    <p>Email sent: <?= htmlspecialchars($email) ?></p>
    <p>Password length: <?= strlen($password) ?></p>
  <?php endif; ?>


</body>
</html>