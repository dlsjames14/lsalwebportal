<?php

?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <title>Lincoln School of Arts and Languages </title>
   <link href= "a_home_css.css" rel="stylesheet" type="text/css">
   <style>
      .aboutlincoln {
      position: fixed;
      left: 250px;
      top: 680px;
      width: 200px;
      height: 60px;
      color: #242424;
      font-weight: bold;
      font-family: sans-serif;
      cursor: pointer;
      z-index: 9;
      font-size: 20px;
      }
      .SchoolVid {
         position: fixed;
         top:0px;
         left: 0px;  
         width: 100% ;
         height: 650px;
         z-index: 1;
       
      }
      .paneltophomepage1 {
  position: fixed; 
  top: 0; 
  left: 0; 
  width: 100%; 
  height: 110px; 
  background-color: transparent;
  z-index: 2;

}
.paneldownvid {
    position: fixed; 
    top: 650px; 
    left: 0; 
    width: 100%; 
    height: 100px; 
    background-color: #ffffff;
    border-bottom: 1px solid #bac5c6;
  
  }
  .paneldownvid1 {
    position: fixed; 
    top: 950px; 
    left: 300px; 
    width: 1300px; 
    height: 5px; 
    background-color: #000000;
 
  
  }
  .linevid {
    position: fixed; 
    top: 3px; 
    left: 950px; 
    width: 1px; 
    height: 644px; 
    background-color: #ffffff;
   
    z-index: 2;
  
  }
  .Menu {
  position: fixed; 
  top: 0; 
  left: 1840px; 
  width: 220px; 
  height: 110px; 
  background-color: #0508b6;
  }
  .aboutus {
   color: #FFFFFF;
   position: fixed;
   left: 250px;
   top: 120px;
   z-index: 2;
   font-size: 72px;
   text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
    }
   .aboutusp {
   color: #FFFFFF;
   position: fixed;
   left: 1200px;
   right: 250px;
   top: 300px;
   z-index: 2;
   font-size: 30px;
   text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
    }
    .aboutus1 {
   color: #000000;
   position: fixed;
   width: 500px;
   left: 450px;
   top: 780px;
   z-index: 5;
   font-size: 52px;
    }
   .aboutusp1 {
   color: #000000;
   position: fixed;
   left: 1000px;
   right: 350px;
   top: 740px;
   z-index: 5;
   font-size: 20px;
    }
   </style>
</head>
<body>
   <!--Panel Top-->
   <div class ="paneltophomepage1 ">
<img src="images/schoollogo.png"  alt="Lincoln School of Arts and Languages" class ="SchoolLogo " name="SchoolLogo ">
<h1 class ="lincolnschoolofartsandlanguages ">Lincoln School of Arts and Languages</h1>";
<div class ="Menu ">
<h1 class ="Menutxt ">Menu</h1>";
<a href="a_home_Menu.php">   
<img src="images/Hamburger.png" class="Hamburger " alt="Menu" type="Submit">
</a>
</div>
</div>
<div class ="linevid "></div>
<div class ="lincolnviddiv ">
<h1 class ="aboutus ">About Lincoln</h1>
<p class ="aboutusp ">The Lincoln School of Arts and Languages is an educational
institution that offers a diverse curriculum to prepare
students for success in the global community. </p>
<img src="images/LSALPromo.gif"  alt="Lincoln School of Arts and Languages" class ="SchoolVid " name="SchoolVid ">
</div>
<div class ="paneldownvid ">
   <h1 class ="aboutlincoln ">ABOUT LINCOLN</h1>
   <h1 class ="aboutlincoln1 ">/</h1>
  <a href="b_history.php">
  <button class="aboutbotton1 " name="About" type="Submit">History</button>
  </a>
  <a href="b_contact_us.php">
  <button class="aboutbotton2 " name="About" type="Submit">Contact Us</button>
  </a>
  <a href="https://www.facebook.com/LincolnSchoolPhilippines">
  <button class="aboutbotton3 " name="Facebbook " type="Submit">Facebook</button>
  </a>
  <a href="https://www.instagram.com/lsal_ph/">
  <button class="aboutbotton4 " name="Instagram" type="Submit">Instagram</button>
  </a>  
</div>
<div>
<h1 class ="aboutus1 ">The Lincoln School</h1>
<p class ="aboutusp1 ">It was established last 2017 to provide high-quality education to learners from all backgrounds.
   The Lincoln School of Arts and Languages has quickly become known for its commitment to providing a comprehensive educational experience,
    catering to learners with varied cultural backgrounds. At Lincoln School of Arts and Languages,
     students could learn the sought-after Mind Education, Korean, Japanese, and Mandarin languages,
      and artistic subjects such as music, dance, theater, and visual arts. </p>
</div>
<div class ="paneldownvid1 "></div>
</body>
</head