<?php
session_start();
require 'db.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']  ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password']   ?? '';
    $confirm = $_POST['confirm']  ?? '';

    // ------ validate ------
    if ($name === '')                       $errors[] = "Name required";
    if (!filter_var($email,FILTER_VALIDATE_EMAIL)) $errors[] = "Valid e‑mail required";
    if (strlen($pass) < 6)                  $errors[] = "Password ≥ 6 chars";
    if ($pass !== $confirm)                 $errors[] = "Passwords do not match";

    // ------ insert ------
    if (!$errors) {
        $sql = "INSERT INTO users (full_name,email,pass_hash) VALUES (?,?,?)";
        $stmt = db()->prepare($sql);
        try {
            $stmt->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT)]);
            header("Location: login.php?new=1"); // success
            exit;
        } catch(PDOException $e) {
            if ($e->errorInfo[1] == 1062) $errors[] = "E‑mail already registered";
            else throw $e;
        }
    }
}
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="utf-8"><title>Register</title>
<link rel="stylesheet" href="style.css">
</head><body>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<h1 style="text-align: center; padding:30px;" >Create Account</h1>

<?php if ($errors): ?>
  <div class="error"><?=implode('<br>',$errors)?></div>
<?php endif; ?>

<form method="post" autocomplete="off" class="auth-form">
  <label>Name
      <input type="text" name="name" value="<?=htmlspecialchars($name??'')?>" required>
  </label>
  <label>E‑mail
      <input type="email" name="email" value="<?=htmlspecialchars($email??'')?>" required>
  </label>
  <label>Password
      <input type="password" name="password" required>
  </label>
  <label>Confirm Password
      <input type="password" name="confirm" required>
  </label>
  <button type="submit">Register</button>
</form>
<p style="text-align: center;">Already have an account? <a href="login.php">Log in</a></p>
</body></html>
