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
         font-family: sans-serif;
         background-color: #f4f4f4;
         background-image: url('images/facilities_bg.jpg'); 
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

      .aboutlincoln {
         font-family: Roboto;
         font-size: 42px;
         color: #fff;
         text-align: center;
         margin: 20px 0;
      }

      .content {
         margin-top: 110px;
         padding: 20px;
         overflow-y: auto;
         height: calc(100vh - 150px); 
      }

      .facilities-section {
         display: flex;
         flex-direction: column;
         gap: 20px;
      }

      .facility {
         background-color: #8bc2f4;
         padding: 20px;
         border-radius: 8px;
         box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
         text-align: center;
      }

      .facility-images {
         display: grid;
         grid-template-columns: repeat(2, 1fr); /* Para Two columns */
         grid-gap: 10px; 
         margin-bottom: 10px;
         justify-content: center;
      }

      .facility-images img {
         width: 100%;
         height: auto;
         border-radius: 12px;
      }

      .footer {
         position: fixed;
         bottom: 0;
         left: 0;
         width: 100%;
         background-color: rgba(255, 255, 255, 0.5);
         padding: 10px 0;
         z-index: 3;
         display: flex;
         justify-content: center;
         align-items: center;
         color: #242424;
         font-family: Roboto;
         font-size: 16px;
      }

      .social {
         display: flex;
         gap: 20px;
         align-items: center;
      }

      .social img {
         width: 30px;
         height: 30px;
         border-radius: 50%; 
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
      <h1 class="aboutlincoln">Facilities</h1>

      <div class="facilities-section">
         <!-- Facility 1 -->
         <div class="facility">
            <h1>Abraham Lincoln Hall</h1>
            <div class="facility-images">
               <img src="images/fa1_1.png" alt="Facility 1 - Image 1">
               <img src="images/fa1_2.png" alt="Facility 1 - Image 2">
            </div>
            <p>Our campus boasts state-of-the-art facilities designed to enhance the learning experience. The art studios provide a creative environment for students to develop their skills, with ample space and the latest equipment for painting, sculpture, and digital arts.</p>
         </div>

         <!-- Facility 2 -->
         <div class="facility">
            <h1> Stage </h1>
            <div class="facility-images">
               <img src="images/fa2_1.png" alt="Facility 2 - Image 1">
               <img src="images/fa2_2.png" alt="Facility 2 - Image 2">
            </div>
            <p> <b> Where Creativity Comes to Life: The stage at Lincoln School of Arts and Languages is more than just a performance space; 
               it’s a canvas for our students to express their passion for arts, music, and language. A hub of talent and inspiration, this stage 
               fosters confidence and transforms learning into captivating performances. </b></p>
         </div>

         <div class="facility">
            <h1>Library</h1>
            <div class="facility-images">
               <img src="images/fa3_1.png" alt="Facility 2 - Image 1">
               <img src="images/fa3_2.png" alt="Facility 2 - Image 2">
            </div>
            <p><b>Where Knowledge and Creativity Flourish: The Lincoln School Library is a gateway to a world of learning. 
               From the sciences to physical education, arts, music, and language, it provides students with the resources they need to explore,
                discover, and excel in every subject. A space where imagination and knowledge come together to inspire the leaders of tomorrow.</b></p>
         </div>

         <!-- Facility 4 -->
         <div class="facility">
            <h1> School Building</h1>
            <div class="facility-images">
               <img src="images/fa4_1.png" alt="Facility 3 - Image 1">
               <img src="images/fa4_2.png" alt="Facility 3 - Image 2">
               <img src="images/fa4_3.png" alt="Facility 3 - Image 3">
               <img src="images/fa4_4.png" alt="Facility 3 - Image 4">
            </div>
            <p><b>The Lincoln library is a resource hub, housing a vast collection of books, journals, and multimedia resources. 
               Students are encouraged to explore and make use of the library’s resources for their academic research and personal development.</b></p>
         </div>
      </div>
   </div>

   <div class="footer">
      <div class="social">
         <a href="https://www.facebook.com/LincolnSchoolPhilippines">
            <img src="images/facebook.png" alt="Facebook">
         </a>
         <a href="https://www.instagram.com/lsal_ph/">
            <img src="images/instagram.png" alt="Instagram">
         </a>
      </div>
   </div>
</body>
</html>
