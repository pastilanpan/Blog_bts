
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BTS Fanpage</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body>
  <header>
    <div class="logo"><b>BTS_FANPAGE</b></div>
    <nav class="navbar">
        <ul>
        <?php if (session_status()===PHP_SESSION_NONE) session_start(); ?>
       
            <br>
            <li><a href="#">Home</a></li>
            <li><a href="about.php">About</a></li>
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
    <!-- Automatic Slideshow Images for the welcome page-->
    <div class="mySlides">
        <img src="images/bg1.jpeg">
        <div class="welcome">
          Welcome to BTS Fanpage 
          <p>We purple you!</p>
         </div>
      </div>
      <div class="mySlides">
        <img src="images/bg2.jpeg">
         <div class="welcome">
          Welcome to BTS Fanpage 
          <p>We purple you!</p>
         </div>
      </div>
      <div class="mySlides">
        <img src="images/bg3.jpeg">
        <div class="welcome">
          Welcome to BTS Fanpage 
          <p>We purple you!</p>
        </div>
      </div>
      <!-- about content -->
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
        <!-- blog content -->
        <section>
          <div class="blog">
            <h1>BTS BLOG</h1>
            <div class="title"></div>
          </div>
            <div class="blogs">
    
            <div class="card">  
                <img src="images/Blog1.jpg" alt="blog">
                <div class="details">
                  <h3><b>J-Hope on the Stage in Manila</b></h3>
                  <h5>BTS BLOG,<span class="date"> April 13-14, 2025</span></h5>
                <p> Presented by Live Nation Philippines,
                   the shows drew in thousands of fans from all over the country 
                   — each one buzzing with excitement as they prepared their hearts
                    and screams to reunite with the global pop star after almost eight years. <a href="https://billboardphilippines.com/music/hope-on-the-stage-is-j-hope-at-his-best-yet-manila-concert-bts-hybe-review-2025/" target="_blank">Read More</a></p>
              </div>
        </div>
    
            <div class="card">  
                <img src="images/blog2.jpeg" alt="blog">
                <div class="details">
                  <h3><b>'GOLDEN : The Moments'</b></h3>
                  <h5>BTS BLOG, <span class="date">April 11, 2025</span></h5>
                <p>Jung Kook’s first solo album, “GOLDEN.” It’s based on countless
                   journeys and experiences ranging from his debut to when 
                   he became a global pop star. “GOLDEN : The Moments” exhibition 
                   records the moments in which he presented his musical world to 
                   an even wider world through the “GOLDEN” album. <a href="https://www.usbtsarmy.com/latest-news-and-events/jungkook-golden-exhibition-nyc" target="_blank">Read More</a></p>
              </div>
              </div>
              <div class="card">  
                <img src="images/blog3.jpeg" alt="blog">
                <div class="details">
                  <h3><b>BTS's Jin Discharged From The Military</b></h3>
                  <h5>BTS BLOG, <span class="date">Jun 12, 2024</span></h5>
                <p>On the morning of June 12, Jin was discharged from the military 
                  after serving under the 5th Infantry Division recruit training 
                  center in Yeoncheon County of Gyeonggi Province. <a href="https://www.soompi.com/article/1667507wpp/btss-jin-discharged-from-the-military" target="_blank">Read More</a></p>
              </div>
          </div>
          <div class="card">  
               <img src="https://ibighit.com/bts/images/bts/discography/map_of_the_soul-persona/album-cover.jpg" alt="blog">
              <div class="details">
                 <h3><b>BTS’ MAP OF THE SOUL : PERSONA</b></h3>
                 <h5>BTS BLOG, <span class="date">Jun 12, 2024</span></h5>
               <p>BTS signals the beginning of a
                 brand new story with the release of their newest EP MAP OF THE SOUL : PERSONA on April 12.
                  <a href="https://ibighit.com/bts/eng/discography/detail/map_of_the_soul-persona.html" target="_blank">Read More</a></p>
             </div>
         </div>
         <div class="card">  
              <img src="https://ibighit.com/bts/images/bts/discography/map_of_the_soul-7/img01.jpg" alt="blog">
          <div class="details">
            <h3><b>BTS Releases 4th Studio Album “MAP OF THE SOUL : 7”!</b></h3>
            <h5>BTS BLOG, <span class="date">Fed. 24, 2020</span></h5>
          <p>Unveiled last year, the MAP OF THE SOUL series contains the 
            honest and heartfelt story of BTS and their journey of discovering their true selves.
             <a href="https://ibighit.com/bts/eng/discography/detail/map_of_the_soul-7.html" target="_blank"><br>Read More</a></p>
        </div>
         </div>
         <div class="card">  
            <img src="https://ibighit.com/bts/images/bts/discography/butter/butter-cover.jpg" alt="blog">
        <div class="details">
            <h3><b>BTS’ latest summer anthem “Butter” </b></h3>
            <h5>BTS BLOG, <span class="date">May 21, 2021</span></h5>
           <p>“Butter” puts forth BTS’ unique charm that no one else can pull off. Sometimes smooth, at times charismatic, 
            the duality of BTS, that they claim to “owe it all to my mother,” will melt listeners' hearts. 
              <a href="https://ibighit.com/bts/eng/discography/detail/butter.html" target="_blank">Read More</a></p>
        </div>
     </div>


    <!-- no links -->
          <div class="card">  
                <img src="images/blog4.jpg" alt="blog">
                <div class="details">
                  <h3><b>The Journey of BTS: From Debut to Global Stardom</b></h3>
                  <h5>BTS BLOG, <span class="date"> April 2, 2021</span></h5>
                <p>From a small company in South Korea 
                  to conquering the global music scene, 
                  BTS has defied all odds. In this blog, 
                  we’ll walk through their inspiring journey—from 
                  their humble debut in 2013 to becoming GRAMMY-nominated 
                  artists and cultural icons.</p>
              </div>
        </div>
        <div class="card">
             <img src="images/blog5.jpeg" alt="blog">
                  <div class="details">
                  <h3><b>Exploring BTS's Most Meaningful Songs and Lyrics</b></h3>
                  <h5>BTS BLOG,<span class="date"> April 2, 2014</span></h5>
                      <p>BTS is known for their deep and powerful
                    lyrics that touch on mental health, self-love,
                    and the pressures of youth. Let’s explore 
                    some of their most meaningful songs and the 
                    messages behind them that have inspired millions of fans worldwide.</p>
        </div>
        </div>
        <div class="card">
             <img src="images/blog6.png" alt="billboard">
                  <div class="details">
                  <h3><b>BTS’s Top Achievements That Made History</b></h3>
                  <h5>BTS BLOG,<span class="date"> April 2, 2014</span></h5>
                  <p>From topping the Billboard Hot 100 to speaking at the United Nations, 
                    BTS has made history again and again. This post highlights some of 
                    their biggest achievements that prove their impact goes far beyond music.</p>
         </div>
      </div>
    </div>
        </section>  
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

 <script src="script.js"></script>
</body>
</html>
