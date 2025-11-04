<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Lincoln School of Arts and Languages </title>
   <link href= "a_home_css.css" rel="stylesheet" type="text/css">
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
   <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
   <link href="css/bootstrap.min.css" rel="stylesheet">
   <link href="bootstrap-icons-1.11.1/bootstrap-icons.min.css " rel="stylesheet">
   <style>
      body {
         font-family: Roboto;
         font-size: 18px;
         margin: 0;
         color: #0508b6;
         padding-top: 110px; 
         background-image: url('images/news_bg.jpg'); 
         background-size: cover;
         background-position: center; 
         background-repeat: no-repeat; 
      }
      .navbar-custom {
         position: fixed; 
         top: 0; 
         left: 0; 
         width: 100%; 
         height: 105px; 
         background-color: #1E3F66;
      }
      .navbar-nav {
         margin-right: 10px;
      }
      .logo {
         background: url(images/schoollogo.png); 
         position: absolute; 
         width: 113px;
         height: 113px;
         top: -5px; 
         left: -5px;
         background-repeat: no-repeat;
         background-size: cover; 
         background-position: center; 
      }
      .navbar-brand {
         font-weight: bold;
         font-family: Roboto;
         position: absolute;
         left: 105px;
         font-size: 30px;
      }
      .container {
         max-width: 1200px;
         margin: 20px auto;
         padding: 20px;
      }
      .news {
         font-family: Roboto;
         text-align: center;
         font-size: 42px;
         margin: 20px 0;
         color: #fff;
      }
      .news-grid {
         display: grid;
         grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
         gap: 20px;
      }
      .news-item {
         background: #fff;
         border: 1px solid #ddd;
         border-radius: 8px;
         box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
         overflow: hidden;
         text-align: center;
         transition: transform 0.3s ease;
         cursor: pointer;
      }
      .news-item:hover {
         transform: scale(1.05);
      }
      .news-item img {
         width: 100%;
         height: auto;
      }
      .news-title {
         font-family: Roboto;
         padding: 15px;
         font-size: 20px;
         font-weight: bold;
         color: #0508b6;
      }
      .news-content {
         display: none;
         max-width: 800px;
         margin: 50px auto;
         padding: 20px;
         background: #fff;
         border-radius: 8px;
         box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
         text-align: center;
      }
      .news-content h1 {
         font-family: Roboto;
         font-size: 28px;
         margin-bottom: 10px;
         color: #0508b6;
      }
      .news-content .date {
         font-family: Roboto;
         font-size: 18px;
         color: #666;
         margin-bottom: 20px;
      }
      .news-content img {
         max-width: 100%;
         border-radius: 8px;
      }
      .news-content p {
         font-family: Roboto;
         font-size: 18px;
         line-height: 1.6;
         margin: 20px 0;
      }
      .back-link {
         text-decoration: none;
         color: #0508b6;
         font-weight: bold;
      }
   </style>
</head>
<body>

<div class="navbar navbar-expand-lg navbar-dark navbar-custom">
   <div class="logo"></div>
   <div class="navbar-brand">
        Lincoln School of Arts and Languages
    </div>
    <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
            <li class="nav-item">
                <a class="nav-link" href="a_home.php">Home</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="a_about_us.php">About Us</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="a_news.php">News</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="a_events.php">Events</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="a_facilities.php">Facilities</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="a_internationalization.php">Internationalization</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="admission_home.php">Admission</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="student_login.php">Student Portal</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="faculty_login.php">Employee Portal</a>
            </li>
        </ul>
    </div>
</div>
<!-- News Section  -->
<div class="container" id="news-section">
   <h1 class="news">News</h1>
   <div class="news-grid">
      <div class="news-item" onclick="showNews('news1')">
         <img src="images/news1.png" alt="Christian Living Education Mission Trip">
         <div class="news-title">Mind Education Specialist Training (MEST Meeting)</div>
      </div>
      <div class="news-item" onclick="showNews('news2')">
         <img src="images/news2.jpg" alt="Delivering Mind Education Presentations">
         <div class="news-title">Mind Education Competition</div>
      </div>
      <div class="news-item" onclick="showNews('news3')">
         <img src="images/news3.jpg" alt="Lincoln Talk: Bridging Voices">
         <div class="news-title">Lincoln Talk: Bridging Voices</div>
      </div>
      <div class="news-item" onclick="showNews('news4')">
         <img src="images/news4.jpg" alt="Collaboration with Gyeongin Lincoln School">
         <div class="news-title">Collaboration with Gyeongin Lincoln School</div>
      </div>
      <div class="news-item" onclick="showNews('news5')">
         <img src="images/news5.jpg" alt="Collaboration with Gyeongin Lincoln School">
         <div class="news-title">Spreading Holiday Magic: Lincoln School's Christmas Cantata at Maligaya High School</div>
      </div>
      <div class="news-item" onclick="showNews('news6')">
         <img src="images/news6.jpg" alt="Collaboration with Gyeongin Lincoln School">
         <div class="news-title">Korean Day event at Maligaya High School in Quezon City</div>
      </div>
   </div>
</div>
<!--Individual News Sections -->
<div id="news1" class="news-content">
   <h1>Mind Education Specialist Training (MEST Meeting)</h1>
   <div class="date">Published: May 04, 2024</div>
   <img src="images/news1.png" alt="Mind Education Specialist Training (MEST Meeting)">
   <p>Lincoln School of Arts and Languages' special participation to the Mind Education Specialist Training (MEST Meeting) as the Top 3 of the recently concluded Mind Education Competition share their Mind Education Lecture.</p>
   <a href="#" class="back-link" onclick="showMain()">Back to News</a>
</div>

<div id="news2" class="news-content">
   <h1>Mind Education Competition</h1>
   <div class="date">Published: April 15, 2024</div>
   <img src="images/news2.jpg" alt="Mind Education Competition">
   <p>Today is the awaited time for 2024 LSAL Mind Education Competition.<br>
   Date: April 15, 2024<br>
   Participants: Grade 11 & Grade 12 Students<br>
   Sessions: Morning & Afternoon<br>
   Place: LSAL Campus Quezon City</p>
   <a href="#" class="back-link" onclick="showMain()">Back to News</a>
</div>

<div id="news3" class="news-content">
   <h1>Lincoln Talk: Bridging Voices</h1>
   <div class="date">Published: May 12, 2024</div>
   <img src="images/news3.jpg" alt="Lincoln Talk: Bridging Voices">
   <p>Lincoln students were sent on a two-day Moneyless Mission Trip, meeting various people and sharing the gospel with them.</p>
   <a href="#" class="back-link" onclick="showMain()">Back to News</a>
</div>

<div id="news4" class="news-content">
   <h1>Collaboration with Gyeongin Lincoln School</h1>
   <div class="date">Published: May 10, 2024</div>
   <img src="images/news4.jpg" alt="Collaboration with Gyeongin Lincoln School">
   <p>Korean and Filipino students came together, fostering a vibrant cultural exchange. They engaged in insightful discussions, exploring education and creativity.</p>
   <a href="#" class="back-link" onclick="showMain()">Back to News</a>
</div>

<div id="news5" class="news-content">
   <h1>𝐒𝐩𝐫𝐞𝐚𝐝𝐢𝐧𝐠 𝐇𝐨𝐥𝐢𝐝𝐚𝐲 𝐌𝐚𝐠𝐢𝐜: 𝐋𝐢𝐧𝐜𝐨𝐥𝐧 𝐒𝐜𝐡𝐨𝐨𝐥'𝐬 𝐂𝐡𝐫𝐢𝐬𝐭𝐦𝐚𝐬 𝐂𝐚𝐧𝐭𝐚𝐭𝐚 𝐚𝐭 𝐌𝐚𝐥𝐢𝐠𝐚𝐲𝐚 𝐇𝐢𝐠𝐡 𝐒𝐜𝐡𝐨𝐨𝐥</h1>
   <div class="date">Published: Nov 25, 2024</div>
   <img src="images/news5.jpg" alt="𝐒𝐩𝐫𝐞𝐚𝐝𝐢𝐧𝐠 𝐇𝐨𝐥𝐢𝐝𝐚𝐲 𝐌𝐚𝐠𝐢𝐜: 𝐋𝐢𝐧𝐜𝐨𝐥𝐧 𝐒𝐜𝐡𝐨𝐨𝐥'𝐬 𝐂𝐡𝐫𝐢𝐬𝐭𝐦𝐚𝐬 𝐂𝐚𝐧𝐭𝐚𝐭𝐚 𝐚𝐭 𝐌𝐚𝐥𝐢𝐠𝐚𝐲𝐚 𝐇𝐢𝐠𝐡 𝐒𝐜𝐡𝐨𝐨𝐥">
   <p>Last November 22, Maligaya High School warmly welcomed the talented students from Lincoln School of Arts and Languages for 
      a special Christmas Cantata as part of their English Culminating Activity. The Lincoln students captivated everyone with their heartfelt music, incredible artistry, and holiday spirit, leaving the audience in awe.
      A heartfelt thank you to Maligaya High School for the warm reception and for inviting us to be part of this meaningful celebration. 
      Here's to spreading the joy of the season through music and collaboration! 
      #ChristmasCantata
      #lsalph</p>
   <a href="#" class="back-link" onclick="showMain()">Back to News</a>
</div>

<div id="news6" class="news-content">
   <h1>Korean Day event at Maligaya High School in Quezon City</h1>
   <div class="date">Published: Oct 09, 2024</div>
   <img src="images/news6.jpg" alt="Korean Day event at Maligaya High School in Quezon City">
   <p>The IYF International Youth Fellowship Philippines and Lincoln School of Arts and Languages 
      are showcasing various booths at the Korean Day event at Maligaya High School in Quezon City. 
      Highlights include Korean Hanbok wearing, face painting, Korean beauty, and information about Gimcheon University 
      and Lincoln School of Arts and Languages. Rev. Abraham Nam, President of the International Youth Fellowship and Founder 
      of Lincoln School of Arts and Languages, served as the main speaker, emphasizing the importance of cultivating a sound 
      mind among the Korean Laguage  students.</p>
   <a href="#" class="back-link" onclick="showMain()">Back to News</a>
</div>
   
<script>
   function showNews(newsId) {
      document.getElementById('news-section').style.display = 'none';
      document.querySelectorAll('.news-content').forEach(content => content.style.display = 'none');
      document.getElementById(newsId).style.display = 'block';
   }
   
   function showMain() {
      document.getElementById('news-section').style.display = 'block';
      document.querySelectorAll('.news-content').forEach(content => content.style.display = 'none');
   }
</script>
</body>
</html>
