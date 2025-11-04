<?php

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
        }
        .Schoolbackroundhome {
            position: fixed;
            top:83px;
            left: 0px;  
            width: 100% ;
            height: 89%;
            z-index: -1;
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
    </style>
</head>
<body>
<div class="navbar navbar-expand-lg navbar-dark navbar-custom">
    <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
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
<div class ="lincolnviddiv">
    <img src="images/Homebackround.PNG"  alt="Lincoln School of Arts and Languages" class ="Schoolbackroundhome " name="SchoolVid ">
</div>
</body>
</head>
