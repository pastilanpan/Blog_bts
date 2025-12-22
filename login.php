<?php
session_start();
require 'db.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password']   ?? '';

    $stmt = db()->prepare("SELECT id,full_name,pass_hash FROM users WHERE email=?");
    $stmt->execute([$email]);
    $u = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($u && password_verify($pass, $u['pass_hash'])) {
        $_SESSION['user_id']   = $u['id'];
        $_SESSION['user_name'] = $u['full_name'];
        header("Location: index.php");
        exit;
    }
    $msg = "Incorrect e‑mail or password";
}


?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="utf-8"><title>Log in</title>
<link rel="stylesheet" href="style.css">
</head><body>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<h1 style="text-align: center; padding: 30px;">Log in</h1>

<?php if (isset($_GET['new'])) echo "<div class='success'>Account created—please log in.</div>"; ?>
<?php if ($msg) echo "<div class='error'>$msg</div>"; ?>

<form method="post" autocomplete="off" class="auth-form">
  <label>E‑mail
      <input type="email" name="email" required>
  </label>
  <label>Password
      <input type="password" name="password" required>
  </label>
  <button type="submit">Log in</button>
</form>
<p style="text-align: center;">No account yet? <a href="register.php">Register</a></p>
</body></html>
