<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <title>BLOG</title>
</head>
<body>
    <header>
        <div class="logo"><b>BTS_FANPAGE</b></div>
        <nav class="navbar">
            <ul>
            <?php if (session_status()===PHP_SESSION_NONE) session_start(); ?>
       
                <br>
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="blog.php">Blog</a></li>
                <li><a href="#">Contact</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
              
                <li><a href="logout.php" class="login">Log out</a></li>
                <li><a href="#" style="pointer-events:none; color:blueviolet;
                       font-family: 'Gill Sans', 'Gill Sans MT', 'Trebuchet MS', sans-serif;">
                       Hello, <?=htmlspecialchars($_SESSION['user_name'])?></a></li>
                   <?php else: ?>
                  <?php endif ?>
<!-- 
                <li><a href="login.php"    class="login">Log in</a></li>
                <li><a href="register.php" class="register" style="color:white;">Register</a></li> -->
            </ul>
        </nav>
        <div class="menu-toggle" id="mobile-menu">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </div>
      </header>
         <!-- contact content -->
      <section>
          <div class="contact">CONTACT</div>
          <div class="style">Join the BTS Army</div>
          <form class="responsive-form" method="POST" action="submit.php">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" autocomplete="name" required>
          
            <label for="email">Email</label>
            <input type="email" id="email" name="email"autocomplete="off" required>
          
            <label for="bias">Favorite Member (Bias)</label>
            <select id="bias" name="bias"autocomplete="off" required>
              <option value="">-Select-</option>
              <option value="RM">RM</option>
              <option value="Jin">Jin</option>
              <option value="Suga">Suga</option>
              <option value="J-Hope">J-Hope</option>
              <option value="Jimin">Jimin</option>
              <option value="V">V</option>
              <option value="Jungkook">Jungkook</option>
            </select>
            
            <label for="date">When did you become an ARMY?</label>
            <input type="date" id="date" name="date"autocomplete="off" required>
        
            <label for="message">Message</label>
            <textarea id="message" name="message" rows="5" autocomplete="off" required></textarea>
          
            <button type="submit" class="send" >Submit</button>
          </form>
       </section>
        
      <footer>
          <div class="foot">
          <div class="bts_name"> Bangtan Sonyendan (BTS)</div>
          <div class="place1">Davao City, Philippines</div>
          <div class="Privacy">Privacy & Policy</div>
          <div class="soc">
            <ul>
              <li><i class="fa-brands fa-facebook"></i></li>
              <li><i class="fa-brands fa-facebook-messenger"></i></li>
              <li><i class="fa-brands fa-square-x-twitter"></i></li>
              <li><i class="fa-brands fa-youtube"></i></li>
            </ul>
          </div>
          <div class="place2">Manila Philippines</div>
          <div class="faq">FAQs</div>
          <div class="security"><a href="security.php" _blank>ATBASH</a></div>
        </div>
  
        <div class="copyright">©2025 BTS_FANPAGE All Rights Reserved</div>
      </footer>
      <button class="action-btn backToTop" id="backToTop">Back to Top</button>

     
</body>

</html>
<script src="script.js"></script>