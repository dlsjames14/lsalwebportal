<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <title>Lincoln School of Arts and Languages</title>
   <style>
      body {
         margin: 0;
         padding: 0;
         font-family: sans-serif;

          
       background-image: url('images/about_usbg.jpg'); 
      background-size: cover; 
      background-position: center; 
      background-repeat: no-repeat; 
      }

      .paneltophomepage1 {
         position: fixed;
         top: 0;
         left: 0;
         width: 100%;
         height: 110px;
         background-color: #fff;
         z-index: 2;
         display: flex;
         align-items: center;
         padding: 0 20px;
         box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
      }

      .Logo {
         position: fixed;
         left: 30px;
         top: 1px;
         width: 100px;
         height: 100px;
         background-color: transparent;
         cursor: pointer;
         z-index: 99999;
         border: none;
         transition: transform 0.3s ease; 
      }

      .school-name {
         color: #242424;
         position: fixed;
         left: 150px;
         top: 15px;
         z-index: 2;
      }

      /* Left and Right Content */
      .container {
         display: flex;
         justify-content: flex-start; 
         align-items: flex-start; 
         padding: 140px 40px 20px 40px; 
         flex-wrap: wrap; 
      }

      /* Left Side: Text Content */
      .content-left {
         flex: 1;
         max-width: 650px; 
         color: #000000;
         margin-right: 20px;
      }

      .aboutus1 {
         font-size: 52px;
         margin-bottom: 20px;
         line-height: 1.2;
         color: #fff;
      }

      .aboutusp1 {
         font-size: 20px;
         line-height: 1.6;
         text-align: justify;
         margin-bottom: 20px;
      }

      /* Right Side: Image/GIF Container */
      .content-right {
         flex: 1;
         max-width: 50%; 
         height: 80vh;
         overflow: hidden;
         position: relative;
         padding-right: 20px; 
         display: flex;
         justify-content: center;
         align-items: center;
      }

      .SchoolVid {
         width: 100%;
         height: 100%;
         object-fit: contain; 
         border-radius: 8px;
         display: block;
         transition: transform 0.5s ease;
         
      }

      /* Social Buttons & Contact Button */
      .paneldownvid {
         position: fixed;
         bottom: 0;
         left: 0;
         width: 100%;
         background-color: #ffffff;
         padding: 1px;
         text-align: center;
         z-index: 3;
         box-shadow: 0 -2px 5px rgba(0,0,0,0.1);
      }

      .paneldownvid button {
         cursor: pointer;
         padding: 10px 20px;
         font-size: 18px;
         margin: 5px;
         border: none;
         background-color: transparent;
         color: black;
         transition: background-color 0.3s ease;
         border: 2px solid #4CAF50;
      }

      .paneldownvid button:hover {
         background-color: #4CAF50;
         color: white;
      }

      .social-buttons a {
         display: inline-flex;
         align-items: center;
         text-decoration: none;
         color: #000000;
         font-size: 20px;
         margin-right: 20px;
      }

      .social-buttons img {
         margin-right: 10px;
         width: 20px;
         height: 20px;
      }

      #contact-info {
         display: none;
         position: fixed;
         top: 50%;
         left: 50%;
         transform: translate(-50%, -50%);
         background-color: #ffffff;
         padding: 20px;
         border: 1px solid #bac5c6;
         box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.2);
         width: 300px;
         z-index: 10;
         text-align: center;
         border-radius: 8px;
      }

      #contact-info p {
         margin: 10px 0;
      }

      #contact-info a {
         color: #4CAF50;
         text-decoration: none;
      }

      #contact-info a:hover {
         text-decoration: underline;
      }

      .nav-arrows {
         position: absolute;
         top: 50%;
         width: 100%;
         display: flex;
         justify-content: space-between;
         transform: translateY(-50%);
      }

      .arrow {
         cursor: pointer;
         background-color: rgba(255, 255, 255, 0.5);
         border: none;
         font-size: 30px;
         padding: 10px;
         z-index: 5;
      }

      .image-gallery {
         display: none;
      }
   </style>
</head>
<body>

   <!-- Top Banner Section -->
   <div class="paneltophomepage1">
        <img src="images/logo.png" alt="Lincoln School of Arts and Languages" class="Logo">
        <h1 class="school-name">Lincoln School of Arts and Languages</h1>
    </div>

   
   <div class="container">
      <!-- Left Side: Text Content -->
      <div class="content-left">
         <h1 class="aboutus1">About Us</h1>
         <p class="aboutusp1">
            Lincoln School of Arts and Languages was established in 2017 to provide high-quality education to learners from all backgrounds. It has quickly become known for its commitment to providing a comprehensive educational experience, catering to learners with varied cultural backgrounds.
            Lincoln School of Arts and Languages is a prestigious institution located in the heart of Santa Monica Galatians Street in Quezon City, Metro Manila. We are dedicated to providing high-quality education in the fields of arts and languages, preparing students for future success in their
             chosen careers. Our experienced and passionate faculty members are committed to nurturing each student's individual talents and helping them achieve their full potential. At Lincoln School of Arts and Languages, we offer a wide range of programs and courses designed to cater to the diverse
              interests and abilities of our students. From music and visual arts to foreign languages and literature, our comprehensive curriculum provides a well-rounded education that encourages creativity, critical thinking, and cultural appreciation. Our state-of-the-art facilities and resources 
              ensure that students have access to the best tools and technology to support their learning. Join us at Lincoln School of Arts and Languages and embark on a rewarding educational journey that will inspire and empower you to excel in the arts and languages.    
         </p>
      </div>

      <!-- Right Side: Image/GIF Container -->
      <div class="content-right">
         <div class="nav-arrows">
            <button class="arrow" onclick="changeImage(-1)">&#10094;</button>
            <button class="arrow" onclick="changeImage(1)">&#10095;</button>
         </div>
         <img id="main-gif" class="SchoolVid" src="images/LSALPromo.gif" alt="Default GIF">
      </div>
   </div>

   <!-- Social & Contact Section -->
   <div class="paneldownvid">
      <div class="social-buttons">
         <a href="https://www.facebook.com/LincolnSchoolPhilippines">
            <img src="images/facebook.png" alt="Facebook"> Facebook
         </a>
         <a href="https://www.instagram.com/lsal_ph/">
            <img src="images/instagram.png" alt="Instagram"> Instagram
         </a>
      </div>
      <a href="javascript:void(0)" onclick="toggleContactInfo()">
         <button>Contact Us</button>
      </a>
   </div>

   <!-- Contact Info Pop-Up -->
   <div id="contact-info">
      <h2>Contact Information</h2>
      <p><strong>Phone:</strong> 286644764</p>
      <p><strong>Email:</strong> <a href="mailto:schoolphils@gmail.com">schoolphils@gmail.com</a></p>
      <button onclick="toggleContactInfo()">Close</button>
   </div>

   <script>
      function toggleContactInfo() {
         const contactInfo = document.getElementById("contact-info");
         contactInfo.style.display = contactInfo.style.display === "none" || !contactInfo.style.display ? "block" : "none";
      }

      const images = [
         'images/LSALPromo.gif',
         'images/abt2.jpg',
         'images/abt3.jpg',
         'images/abt4.jpg',
         'images/abt5.jpg'
      ];

      let currentIndex = 0;

      function changeImage(direction) {
         currentIndex += direction;
         if (currentIndex < 0) currentIndex = images.length - 1;
         if (currentIndex >= images.length) currentIndex = 0;
         document.getElementById("main-gif").src = images[currentIndex];
      }
   </script>
</body>
</html>
