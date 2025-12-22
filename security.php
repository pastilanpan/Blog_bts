<!-- atbash_separated.php -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Atbash Cipher - Encrypt & Decrypt</title>
  <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f0f0f0;
    }
    .container {
      max-width: 600px;
      margin: auto;
      background: white;
      padding: 25px;
      border-radius: 10px;
      
    }
    h2 {
      text-align: center;
      margin-bottom: 30px;
    }
    .section {
      margin-bottom: 40px;
    }
    label {
      font-weight: bold;
      display: block;
      margin-bottom: 5px;
    }
    input[type="text"] {
      width: 100%;
      padding: 10px;
      font-size: 16px;
      margin-bottom: 10px;
      border: 1px solid purple;
    }
    button {
      width: 100%;
      padding: 12px;
      font-size: 16px;
      background: purple;
      color: white;
      border: none;
      border-radius: 8px;
      cursor: pointer;
    }
    button:hover {
      background: blueviolet;
    }
    .result {
      margin-top: 15px;
      padding: 10px;
      background: #e3f2fd;
      border-left: 4px solid #2196f3;
      font-size: 16px;
      border-radius: 6px;
    }
  </style>
</head>
<body>
<header>
    <div class="logo"><b>BTS_FANPAGE</b></div>
    <nav class="navbar">
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="blog.php">Blog</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>
    </nav>
    <div class="menu-toggle" id="mobile-menu">
        <span class="bar"></span>
        <span class="bar"></span>
        <span class="bar"></span>
        
    </div>
  </header>

<div class="container">
  <h2>🔁 Atbash Cipher Tool</h2>

  <!-- 🔐 ENCRYPT SECTION -->
  <div class="section">
    <form method="post">
      <label for="encrypt_input">Plain Text to Encrypt:</label>
      <input type="text" name="encrypt_input" id="encrypt_input" placeholder="e.g., hello">
      <button type="submit" name="encrypt">Encrypt</button>
    </form>
    <?php
    function atbash($text) {
      
      $output = "";
      
      $text = strtoupper($text);
      
      foreach (str_split($text) as $char) {
        if (ctype_alpha($char)) {
          $output .= chr(155 - ord($char)); // 65 (A) + 90 (Z) = 155
        } else {
          $output .= $char;
        }
      }
      return $output;
    }

    if (isset($_POST['encrypt']) && !empty($_POST['encrypt_input'])) {
     
      $plainText = $_POST['encrypt_input'];
     
      $encrypted = atbash($plainText);
     
      echo "<div class='result'>🔐 Encrypted: $encrypted</div>";
    }
    ?>
  </div>

  <!-- 🔓 DECRYPT SECTION -->
  <div class="section">
    <form method="post">
      <label for="decrypt_input">Cipher Text to Decrypt:</label>
      <input type="text" name="decrypt_input" id="decrypt_input" placeholder="e.g., SVOOL">
      <button type="submit" name="decrypt">Decrypt</button>
    </form>
    <?php
    if (isset($_POST['decrypt']) && !empty($_POST['decrypt_input'])) {
      $cipherText = $_POST['decrypt_input'];
      $decrypted = atbash($cipherText);
      echo "<div class='result'>🔓 Decrypted: $decrypted</div>";
    }
    ?>
  </div>
</div>
<script scr="script.js"></script>

</body>
</html>
