<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Organizational Chart</title>
    <style>
        body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        padding-top: 110px; /* Matches the height of the fixed header */
        background: url('images/faculty_bg.jpg') no-repeat center center fixed;
        background-size: cover;
        color: #333;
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


    .content {
        margin: 20px;
        text-align: center;
        }
        .org-title {
            font-size: 26px;
            font-weight: bold;
            margin: 40px 0 20px;
            color: #fff;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }
        .org-chart {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 30px;
        }
        .row {
            display: flex;
            justify-content: center;
            gap: 20px;
        }
        .box {
            width: 200px;
            height: auto;
            background-color: #aecce7;
            border: 1px solid #ddd;
            border-radius: 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        .box img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 15px;
            border: 2px solid #ddd;
        }
        .box h3 {
            font-size: 18px;
            margin: 10px 0 5px;
        }
        .box p {
            font-size: 14px;
            color: #666;
            margin: 0;
        }
        .faculty-image-section img {
            width: 80%;
            height: auto;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .fullscreen-image {
            position: relative;
            width: 100%;
            height: 100vh; /* Full viewport height */
            overflow: hidden;
            z-index: 1;
        }

        .fullscreen-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

    </style>
</head>
<body>

<div class="paneltophomepage1">
    <img src="images/logo.png" alt="Lincoln School of Arts and Languages" class="Logo">
    <h1 class="school-name">Lincoln School of Arts and Languages</h1>
    </div>
    <div class="content">

    <div class="fullscreen-image">
    <img src="images/facultytop_img.png" alt="Full Screen Image">
    </div>

        <h1 style="color: #fff; text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.5);">Organizational Chart</h1>

        <!-- Founder Section -->
        <div class="org-chart">
            <div class="row">
                <div class="box">
                    <img src="images/OC_Founder.jpg" alt="Founder">
                    <h3>Rev. Dr. Ock Soo Park</h3>
                    <p>Founder</p>
                </div>
            </div>

            <!-- Honorary Chairman -->
            <div class="row">
                <div class="box">
                    <img src="images/OC_Chairman.jpg" alt="Honorary Chairman">
                    <h3>Rev. Nam Kyung Hyun</h3>
                    <p>Honorary Chairman</p>
                </div>
            </div>

            <!-- Board of Trustees -->
            <div class="org-title">Board of Trustees</div>
            <div class="row">
                <div class="box">
                    <img src="images/president.jpg" alt="President">
                    <h3>Regina Lea DS. Maguddayao</h3>
                    <p>President</p>
                    <p>VP for Administration and Academic Affairs</p>
                </div>
                <div class="box">
                    <img src="images/Olive_Orate.jpg" alt="Trustee 1">
                    <h3>Olive Orate</h3>
                    <p>VP for Finance/Tresurer</p>
                </div>
                <div class="box">
                    <img src="images/MARY GRACE GULLA.jpg" alt="Trustee 2">
                    <h3>Mary Grace Gulla</h3>
                    <p>VP for Internal Affairs</p>
                </div>
                <div class="box">
                    <img src="images/JULIET CAROLINO.jpg" alt="Trustee 3">
                    <h3>Juliet Carolino</h3>
                    <p>VP for External Affairs SHS Coordinator</p>
                </div>
                
            </div>

            <!-- Academic Council -->
            <div class="org-title">Academic Council</div>
            <div class="row">
                <div class="box">
                    <img src="images/president.jpg" alt="Principal">
                    <h3>Regina Lea DS. Maguddayao</h3>
                    <p>Principal</p>
                </div>
            </div>
            <div class="row">
                <div class="box">
                    <img src="images/MANCYNT MARJORIE KIM.jpg" alt="Head of Council">
                    <h3>Mancynt Marjorie DS. Kim</h3>
                    <p>Head, Office of the Student Affairs</p>
                </div>
                <div class="box">
    <div style="display: flex; justify-content: center; gap: 10px;">
        <img src="images/Jen_Constantino.png" alt="Jen Marini M. Constantino" style="width: 80px; height: 80px; border-radius: 50%; border: 2px solid #ddd;">
        <img src="images/MYLA YOON.jpg" alt="Myla Carbonel" style="width: 80px; height: 80px; border-radius: 50%; border: 2px solid #ddd;">
    </div>
    <h3>Jen Marini M. Constantino</h3>
    <h3>Myla Carbonel Yoon</h3>
    <p>Admin Officer/LIS</p>
</div>
                <div class="box">
                    <img src="images/HAZEL MADRONERO.jpg" alt="Member 2">
                    <h3>HAZEL MADRONERO</h3>
                    <p>Registrar</p>
                </div>
                <div class="box">
                    <img src="images/Christopher_Gulla.jpg" alt="Member 3">
                    <h3>Christopher Gulla</h3>
                    <p>Guidance Counselor</p>
                </div>
                <div class="box">
                    <img src="images/Phoebe_Park.jpg" alt="Member 4">
                    <h3>Phoebe Park</h3>
                    <p>Corporate Secretary And Nurse</p>
                </div>
            </div>

            <!-- Program Coordinators -->
            <div class="org-title">Program Coordinators</div>
            <div class="row">
                <div class="box">
                    <img src="images/Hong Jeong Ki.jpg" alt="Coordinator 1">
                    <h3>Hong Jeong Ki</h3>
                    <p>Coordinator/Teacher</p>
                </div>
                <div class="box">
                    <img src="images/Eunsun_Kim.jpg" alt="Coordinator 2">
                    <h3>Eunsun Kim</h3>
                    <p>Coordinator/Teacher</p>
                </div>
                <div class="box">
                    <img src="images/JASHER PAUL DELOS SANTOS.jpg" alt="Coordinator 3">
                    <h3>Jasher Paul Delos Santos</h3>
                    <p>Coordinator/Media And Arts Teacher</p>
                </div>
            </div>

            <!-- Faculty -->
            <div class="org-title">Faculty</div>
            <div class="faculty-image-section">
                <img src="images/faculty.png" alt="Faculty of Lincoln School">
            </div>
        </div>
    </div>
</body>
</html>
