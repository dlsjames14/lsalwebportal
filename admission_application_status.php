<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LSAL Admission</title>
    <style>

        .admissioncontainer {
            width: 1200px; 
            height: 100%;
            margin-left: auto; 
            margin-right: auto; 
            background-color:transparent;
            border-radius: 20px;
        }
        .trapezoid {
        width: 500px;
        height: 50px; 
        border-bottom: 100px solid #3245c2;
        border-left: 50px solid transparent; 
        border-right: 50px solid transparent; 
        margin-left: auto; 
        margin-right: auto;
    
        }
        .lsaladmission {
            position: relative;
            font-size: 24pt;
            font-family: Helvetica, Arial, sans-serif;
            font-weight: Bolder;
            text-align: center;
            color: #fff;
            top: 80px;
            margin-left: 13px;
        }
        .admissionwelcome {
            position: relative;
            height: 500px;
            background-color: #fff;
            border-radius: 2px;
            border-top: 40px solid #3245c2;
        }
        .personalinfo {
            font-size: 34pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: lighter;
            margin-left: 30px;
        }
        .WelcometoLincolnSchool {
            font-size: 16pt;
            font-family: Helvetica, Arial, sans-serif;
            font-weight: lighter;
            margin-left: 30px;
        }
        .requirementspharagraph {
            position: relative;
            font-family: Arial, sans-serif;
            font-weight: lighter;
            margin-left: 30px;
            margin-right: 30px;
            text-align: justify;
            top: -80px;
        }

        /*diviosions for onformation*/
        .div1 {
        position: relative;
        height: 200px;
        background-color: #fff;
        margin-top: 20px;
        border-radius: 20px;
        border-top: 60px solid #3245c2;
        }
        .div2 {
        position: relative;
        height: 200px;
        background-color: #fff;
        margin-top: 20px;
        border-radius: 10px;
        }
        .div6 {
        position: relative;
        margin-top: 165px;
        height: 80px;
        width: 100%;
        background-color: #3245c2;
        }
        /*admission main pannel*/
        .brownpannel1 {
        position: relative;
        height: 120px;
        background-color: rgba(245, 245, 245, 0.89);;
        border-radius: 10px;
        display: flex;
        justify-content: center; 
        align-items: center; 
        }
        .traptitle {
            position: relative;
        width: 300px;
        height: 30px; 
        border-bottom: 50px solid #28427B;
        border-right: 40px solid transparent;
        top:-100px;
        } 
        .traptitletext {
            position: relative;
            font-size: 16pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: bolder;
            color: #ffffff;
            margin-left: 30px;
            top: 45px;
        }
        /*body content*/
        .bodytitletext {
            position: relative;
            font-size: 18pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: bolder;
            color: #000;
            margin-left: 30px;
            top: -80px;
            
        }
        .appstatdiv {
        display: flex;
        justify-content: center; 
        align-items: center; 
        }
        .search {
        position: relative;
        height: 30px;
        width: 350px;
        border: 1px solid #000;
        margin-left: 3px;
        margin-right: 3px;
        border-radius: 2px;
        }
        .divforlabelappstatdivtext {
            font-size: 18pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: bolder;
            margin-right: 10px;
        }
        /*brown panel bbuttons*/
        .navbutton {
        position: relative;
        height: 40px;
        width: 160px;
        background-color: #28427B;
        top: -25px;
        font-size: 12pt;
        font-weight: bolder;
        font-family: Arial, sans-serif;
        color: #fff;
        border: 1px solid blue;
      }
        .navbutton:hover {
          background-color: grey;
        }
        .navbutton1 {
        position: relative;
        height: 40px;
        width: 1160px;
        margin-left:20px;
        background-color: #28427B;
        top: 50px;
        font-size: 12pt;
        font-weight: bolder;
        font-family: Arial, sans-serif;
        color: #fff;
        border: 1px solid blue;
      }
        .navbutton1:hover {
          background-color: grey;
        }
        .informationlabel1{
            position: relative;
            font-size: 18pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: lighter;
            margin-left: 30px;
            top: 40px;
        }
        .navbutton2 {
        position: relative;
        height: 35px;
        width: 250px;
        background-color: #28427B;
        font-size: 12pt;
        font-weight: bolder;
        font-family: Arial, sans-serif;
        color: #fff;
        margin-left: 10px;
        border-radius: 3px;
        border: 1px solid blue;
      }
        .navbutton2:hover {
          background-color: grey;
        }
        .inputdata {
        position: relative;
        width: 550px;
        margin-left: 30px;
        margin-right: 30px;
        height: 40px;
        font-size: 16px;
        border-bottom: 1px solid #000;
        border-top: none;
        border-left: none;
        border-right: none;
        background: none;
        outline: none;
        top: 70px;
        }
        .inputdata1 {
        position: relative;
        width: 300px;
        margin-left: 30px;
        margin-right: 30px;
        height: 40px;
        font-size: 16px;
        border-bottom: 1px solid #000;
        border-top: none;
        border-left: none;
        border-right: none;
        background: none;
        outline: none;
        top: 70px;
        }
        .copyrightlabel {
        position: relative;
        font-size: 18pt;
        font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
        font-weight: lighter;
        text-align: center;
        top: 20px;
        color: #fff; 
        }
    </style>
</head>
<body style="background-color: rgb(195, 198, 236);">
<div class="admissioncontainer">
<div class="trapezoid">
<h1 class="lsaladmission">LINCOLN SCHOOL APPLICATION FOR ADMISSION</h1>
</div>  
<div class="admissionwelcome">
<div class="brownpannel1">
<div>
<a href="admission_home.php">
<button class="navbutton" type="Submit">Requirements</button>
</a>
<a href="admission_selection_Process.php">
<button class="navbutton" type="Submit">Selection Process</button>
</a>
<a href="admission_application_status.php">
<button class="navbutton" type="Submit">Application Status</button>
</a>
<a href="admission_contact_us.php">
<button class="navbutton" type="Submit">Contact Us</button>
</a>
</div>
</div>
<div class="traptitle">
<h2 class="traptitletext">Application Status</h2>
</div>
<div class="appstatdiv">
<h2 class="divforlabelappstatdivtext">Enter surname</h2>
<input class="search" type="text" >
<button class="navbutton2" type="button" onclick="searchsurname()">Search</button>
</div>
</div>
</div>
<!--last division copyright division-->
<div class="div6">
<h4 class="copyrightlabel">Copyright©2024.Lincoln School of Arts and languges.All rights reserved</h4>
</div>  
<script>
        function searchsurname() {
            var surname = document.querySelector('.search').value;
            if (surname) {
                window.location.href = 'admission_application_status_2.php?surname=' + encodeURIComponent(surname);
            } else {
                alert('Please enter a surname.');
            }
        }
    </script> 
</body>
</html>