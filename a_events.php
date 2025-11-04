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
         background-color: #f4f4f4;
         overflow-x: hidden;
         background-image: url('images/events_bg.jpg'); 
         background-size: cover; 
         background-position: center; 
         background-repeat: no-repeat; 
      }
      /* Header */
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
      /* Title ng events*/
      .aboutlincoln {
         font-family: Roboto;
         font-size: 42px;
         color: #fff;
         text-align: center;
         margin: 20px 0;
      }
      .content {
         margin-top: 140px;
         padding: 20px;
         display: flex;
         flex-direction: column;
         align-items: center;
      }
      /* Events Section */
      .events-section {
         display: grid;
         grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
         gap: 20px;
         width: 100%;
         margin-top: -9px;
         justify-content: center;
      }
      .event {
         background-color:  #8bc2f4;
         padding: 20px;
         border-radius: 8px;
         box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
         text-align: center;
         transition: transform 0.3s ease, box-shadow 0.3s ease;
         overflow: hidden;
      }
      .event:hover {
         transform: translateY(-10px);
         box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
      }
      .event img {
         width: 100%;
         height: 200px;
         object-fit: cover;
         border-radius: 8px;
         margin-bottom: 20px;
      }
      .event h2 {
         font-family: Roboto;
         font-size: 24px;
         font-weight: bold;
         color: #333;
         margin-bottom: 10px;
      }
      .event p {
         font-family: Roboto;
         font-size: 16px;
         color: #555;
         text-align: justify;
      }
      /* Footer */
      .footer {
         position: fixed;
         bottom: 0;
         left: 0;
         width: 100%;
         background-color: rgba(255, 255, 255, 0.5);
         padding: 10px 0;
         color: #242424;
         font-family: Roboto;
         font-size: 16px;
         box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.1);
         display: none; /* Initially hidden */
         justify-content: center;
         align-items: center;
      }
      .social {
         display: flex;
         gap: 20px;
         align-items: center;
      }
      .social img {
         width: 30px;
         height: 30px;
      }
      .social a {
         text-decoration: none;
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

<div class="content">
   <h1 class="aboutlincoln">School Events</h1>
      <div class="events-section">
      <!-- Event 1 -->
      <div class="event">
         <img src="images/event1.jpg" alt="Christmas Cantata">
         <h2>Christmas Cantata 2024</h2>
         <p>The Christmas Cantata Grand Launching was a ight to remember! 
            We were thrilled to see a full house of audience members, all captured by the beautiful music, powerful performances, and festive atmosphere. 
            Thank you to everyone who joined us and brought the holiday spirit to life! Here’s to a season of joy and togetherness. 
         </p>
      </div>
      <!-- Event 2 -->
      <div class="event">
         <img src="images/event2.jpg" alt="Annual Art Exhibition">
         <h2>Korean Day</h2>
         <p>The IYF International Youth Fellowship Philippines and Lincoln School of Arts and Languages are showcasing 
            various booths at the Korean Day event at Maligaya High School in Quezon City. Highlights include Korean Hanbok wearing,
            face painting, Korean beauty, and information about Gimcheon University and Lincoln School of Arts and Languages.
            Rev. Abraham Nam, President of the International Youth Fellowship and Founder of Lincoln School of Arts and Languages,
            served as the main speaker, emphasizing the importance of cultivating a sound mind among the Korean Laguage  students.
         </p>
      </div>
      <!-- Event 3 -->
      <div class="event">
         <img src="images/event3.jpg" alt="Language Arts Festival">
         <h2>2024 IYF World Camp</h2>
         <p>The Lincoln School of Arts and Languages shined brightly at the 2024 IYF World Camp Philippines held on September 24-26! 
            Our performance team not only showcased their extraordinary talents but also embodied the spirit of cultural exchange and international camaraderie. 
            Through dance, they connected with participants, sharing our school’s values of creativity, unity, and diversity. This experience has truly elevated 
            our students, and we couldn't be prouder of their achievements!
            A huge thank you to the IYF International Youth Fellowship Philippines for this incredible opportunity to be part of such an inspiring global event!
         </p>
      </div>
      <!-- Event 4 -->
      <div class="event">
         <img src="images/event4.jpg" alt="Science Fair Showcase">
         <h2>Buwan ng Wikang Pambansa 2024 "Filipino: WIkang Mapagpalaya"</h2> 
         <p>TAGISAN NG TALINO Nasubok ang kaalaman ng mga estudyante sa katatapos lang na "Tagisan ng Talino," isang aktibidad sa pagdiriwang ng Buwan ng Wika. 
            Ipinakita ng mga estudyante ang kanilang galing sa wikang Filipino, panitikang Pilipino, kasaysayan, kultura, kasalukuyang pangyayari, 
            at pangkalahatang kaalaman. Ang kompetisyon ay naglalayong palalimin ang kaalaman, palakasin ang samahan, ipakita ang husay ng mga mag-aaral, 
            at magbigay ng pagkakataon upang ipamalas ang kanilang talento at kasanayan.
         </p>
      </div>
   </div>
</div>
<!-- Footer -->
<div class="footer" id="footer">
   <div class="social">
      <a href="https://www.facebook.com/LincolnSchoolPhilippines" target="_blank">
         <img src="images/facebook.png" alt="Facebook">
      </a>
      <a href="https://www.instagram.com/lsal_ph/" target="_blank">
         <img src="images/instagram.png" alt="Instagram">
      </a>
   </div>
</div>
<script>
   document.addEventListener("scroll", () => {
      const contentHeight = document.body.scrollHeight;
      const viewportHeight = window.innerHeight;
      const scrolledPosition = window.scrollY;

      const footer = document.getElementById("footer");
      if (scrolledPosition + viewportHeight >= contentHeight - 10) {
         footer.style.display = "flex";
      } else {
         footer.style.display = "none";
      }
   });
</script>
</body>
</html>
