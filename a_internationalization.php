<?php
// a_internationalization.php file content - PHP section if needed for dynamic content
?>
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
            background-color: #b0e0e6;  /* Powder-blue color */
            margin: 0;
            padding: 0;
            font-family: 'Roboto', sans-serif;
        }

        /* Panel Top */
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

        .closeicon_a_home_menu {
            position: fixed;
            left: 1770px;
            top: 23px;
            width: 65px;
            height: 65px;
            background-color: transparent;
            cursor: pointer;
            z-index: 99999;
        }

        /* Internationalization Content */
        .internalization-body {
            position: absolute;
            top: 120px;
            left: 250px;
            width: 80%;
            color: #333;
            font-size: 18px;
            text-align: center;
            margin-top: 40px;
        }

        .internalization-header {
            font-size: 40px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #333;
        }

        .internalization-text {
            font-size: 22px;
            line-height: 1.8;
            color: #333;
            margin-bottom: 30px;
        }

        .internalization-links {
            margin-top: 40px;
        }

        .internalization-links a {
            font-size: 24px;
            color: #1E3F66;
            text-decoration: none;
            margin: 0 15px;
        }

        .internalization-links a:hover {
            text-decoration: underline;
        }

        /* Footer Panel */
        .paneldownbarhomepage {
            position: fixed; 
            top: 870px; 
            left: 0; 
            width: 100%; 
            height: 100px; 
            background-color: #03045E;
            text-align: center;
            padding-top: 20px;
        }

        .facebook_a_home_menu, .instagram_a_home_menu {
            width: 65px;
            height: 65px;
            background-color: transparent;
            cursor: pointer;
            margin: 0 15px;
        }

        .facebook_a_home_menu img, .instagram_a_home_menu img {
            width: 100%;
            height: 100%;
        }
   </style>
</head>
<body>
    <!-- Panel Top -->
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

    <!-- Internationalization Content -->
    <div class="internalization-body">
        <div class="internalization-header">
            Internationalization at Lincoln School of Arts and Languages
        </div>
        <div class="internalization-text">
            Our commitment to internationalization involves building global partnerships, facilitating student exchange programs, and offering opportunities for our students to thrive in an interconnected world. We aim to equip our students with the knowledge and skills they need to succeed internationally.
        </div>
        <div class="internalization-links">
            <a href="#global-partnerships">Global Partnerships</a>
            <a href="#student-exchange">Student Exchange Programs</a>
            <a href="#international-events">International Events</a>
        </div>
    </div>

    <!-- Footer Panel -->
    <div class="paneldownbarhomepage">
        <h1 style="font-weight: 400; color: #8996a0; font-size: 22px; letter-spacing: -.1px; display: inline-block; margin-right: 28px; margin-top: 15px; margin-left: -1800px;">
            Quick Links
        </h1>
        <a href="https://www.facebook.com/LincolnSchoolPhilippines">   
            <img src="images/facebook.png" class="facebook_a_home_menu" alt="Facebook" type="Submit">
        </a>
        <a href="https://www.instagram.com/lsal_ph/">   
            <img src="images/instagram.png" class="instagram_a_home_menu" alt="Instagram" type="Submit">
        </a>
    </div>
</body>
</html>
