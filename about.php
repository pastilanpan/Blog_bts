<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <title>About</title>
</head>
<body>
    <header>
        <div class="logo"><b>BTS_FANPAGE</b></div>
        <nav class="navbar">
            <ul>
            <?php if (session_status()===PHP_SESSION_NONE) session_start(); ?>
       
               <br>
               <li><a href="index.php">Home</a></li>
               <li><a href="#">About</a></li>
               <li><a href="blog.php">Blog</a></li>
               <li><a href="contact.php">Contact</a></li>
               <?php if (isset($_SESSION['user_id'])): ?>
             
               <li><a href="logout.php" class="login">Log out</a></li>
               <li><a href="#" style="pointer-events:none;  color:blueviolet;
                      font-family: 'Gill Sans', 'Gill Sans MT', 'Trebuchet MS', sans-serif;">
                      Hello, <?=htmlspecialchars($_SESSION['user_name'])?></a></li>
                  <?php else: ?>
                 <?php endif ?>

                <!-- <li><a href="login.php"    class="login">Log in</a></li>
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
      <section>
        <div class="about"> 
          <h1>ABOUT</h1>
          <div class="first"></div>
        </div>
        <div class="group">
          <div class="about_image">
            <img src="images/bg1.jpeg" alt="bts_about">
          </div>
          <div class="about_paragraph">
            This fanpage is dedicated to celebrating the global phenomenon Bangtan Sonyeondan (BTS).
             Whether you're a longtime ARMY or just discovering their music, this site brings you the 
             latest updates, fun facts, fan theories, photos, videos, and more. Dive into their discography,
              get to know the members, explore their achievements, and connect with fellow fans who share
               the same love for BTS.
               <br>
               <br>
               <b> DISCLAIMER</b>
               <br>
               Any content provided on this website were obtained from publicly accessible sources found 
               via the internet. Materials including, but not limited to, graphics, photos, and videos,
                are copyrighted to their rightful owners; no copyright infringement is intended. We are
                 NOT affiliated to nor are we connected to BTS, BigHit Music, or HYBE Corp. Please contact
                  us for improper credit use or removal of content. 
          </div>
        </div>
      </section>
      <section>
        <div class="bts">
          <div class="acroname">THE BTS PROFILE</div>
          <div class="gname">Bangtan Sonyeondan</div>
          <div class="paragraph">BTS, also known as Bangtan Sonyeondan or Beyond The Scene, 
            is a globally renowned South Korean boy band formed in 2013 under BigHit Entertainment. 
            Consisting of seven talented members—RM, Jin, SUGA, j-hope, Jimin, V, and Jungkook—BTS 
            has captured the hearts of millions around the world with their powerful music, inspiring 
            messages, and unforgettable performances. Their songs often explore themes like youth, 
            mental health, self-love, and hope, making them relatable to fans of all ages. With countless
             awards, chart-topping hits, and a massive fanbase known as ARMY, BTS continues to break 
             boundaries and unite people through the universal language of music.
    
          </div>
    
          <div class="members">
           
            <div class="member">
              <img src="images/RM.jpg" alt="rm">
              <div class="container">
                <p>RM</p>
              </div>
            </div>
            
            <div class="member">
              <img src="images/jin.jpg" alt="rm">
              <div class="container">
                <p>Jin</p>
              </div>
            </div>
    
            <div class="member">
              <img src="images/suga.jpg" alt="rm">
              <div class="container">
                <p>Suga</p>
              </div>
            </div>
    
            <div class="member">
              <img src="images/JHOPE.jpg" alt="rm">
              <div class="container">
                <p>J-Hope</p>
              </div>
            </div>
    
            <div class="member">
              <img src="images/jimin.jpg" alt="rm">
              <div class="container">
                <p>Jimin</p>
              </div>
            </div>
    
            <div class="member">
              <img src="images/V.jpg" alt="rm">
              <div class="container">
                <p>Taehyung (V)</p>
              </div>
            </div>
    
            <div class="member">
              <img src="images/jungkook.jpg" alt="rm">
              <div class="container">
                <p>Jungkook</p>
              </div>
            </div>
          </div>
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