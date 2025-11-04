<?php
include("db-connect.php");

$query = "SELECT * FROM `admission_tbl` WHERE admission_id='" . $_GET["id"] . "'";
$query_run = mysqli_query($conn, $query);

if (mysqli_num_rows($query_run) > 0) {
    foreach ($query_run as $Admission) {
?>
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
            text-align: justify;
            color: #fff;
            top: 80px;
            margin-left: 13px;
        }
        .admissionwelcome {
            position: relative;
            height: 400px;
            background-color: #fff;
            border-radius: 2px;
            border-top: 40px solid #3245c2;
        }
        .admissionwelcome1 {
            position: relative;
            height: 500px;
            background-color: #fff;
            border-radius: 2px;
            border-top: 2px solid #3245c2;
        }
        .admissionwelcome2 {
            position: relative;
            height: 300px;
            background-color: #fff;
            border-radius: 2px;
            border-top: 2px solid #3245c2;
        }
        .admissionwelcome3 {
            position: relative;
            height: 600px;
            background-color: #fff;
            border-radius: 2px;
            border-top: 2px solid #3245c2;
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

        /*diviosions for confirmation*/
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
        .Admissionstatus {
            position: relative;
            font-size: 14pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: bold;
            color: #000;
            margin-left: 800px;
            top: -2130px;
            background-color: #ffc107;
        }
        .admissiondetailstxt {
            position: relative;
            font-size: 14pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: bolder;
            color: #000;
            margin-left: 30px;
            top: -80px;
        }
        .admissiondetailstxt1 {
            position: relative;
            font-size: 14pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: bolder;
            color: #000;
            margin-left: 30px;
            top: -60px;
        }
        .admissiondetailstxt2 {
            position: relative;
            font-size: 12pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: bolder;
            color: #000;
            margin-left: 30px;
            top: -80px;
            margin-top: 35px;
        }
        .admissiondetailstxt3 {
            position: relative;
            font-size: 12pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: bolder;
            color: #000;
            left: 570px;
            top: -780px;
            margin-top: 35px;
        }
        .admissiondetailstxt4 {
        position: relative;
            font-size: 14pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: bolder;
            color: #000;
            margin-left: 30px;
            top: -80px;
            margin-top: 50px;
        }
        .admissiondetails {
            position: relative;
            font-size: 14pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: normal;
            left: 250px;
            top: -208px;  
            height: 30px;
            width: 500px;
            border: transparent;
        }
        .admissiondetails1 {
            position: relative;
            font-size: 14pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: normal;
            left: 250px;
            top: -200px;  
            height: 30px;
            width: 500px;
            border: transparent;
        }
        .admissiondetails2 {
            position: relative;
            font-size: 14pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: normal;
            left: 350px;
            top: -170px;  
            height: 30px;
            width: 500px;
            border: transparent;
        }
        .admissiondetails3 {
            position: relative;
            font-size: 14pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: normal;
            left: 150px;
            top: -450px; 
            margin-top: 65px; 
            height: 30px;
            width: 400px;
            border: transparent;
        }
        .admissiondetails4 {
            position: relative;
            font-size: 14pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: normal;
            left: 220px;
            top: -450px; 
            margin-top: 23px; 
            height: 30px;
            width: 500px;
            border: transparent;
        }
        .admissiondetails5 {
            position: relative;
            font-size: 14pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: normal;
            left: 220px;
            top: -450px; 
            margin-top: 25px; 
            height: 30px;
            width: 500px;
            border: transparent;
        }
        .admissiondetails6 {
            position: relative;
            font-size: 14pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: normal;
            left: 220px;
            top: -450px; 
            margin-top: 15px; 
            height: 30px;
            width: 500px;
            border: transparent;
        }
        .admissiondetails7 {
            position: relative;
            font-size: 14pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: normal;
            left: 220px;
            top: -450px; 
            margin-top: 25px; 
            height: 30px;
            width: 500px;
            border: transparent;
        }
        .admissiondetails8 {
            position: relative;
            font-size: 14pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: normal;
            left: 220px;
            top: -450px; 
            margin-top: 23px; 
            height: 30px;
            width: 400px;
            border: transparent;
        }
        .admissiondetails9 {
            position: relative;
            font-size: 14pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: normal;
            left: 820px;
            top: -1165px; 
            margin-top: 23px; 
            height: 30px;
            width: 370px;
            border: transparent;
        }
        .admissiondetails10 {
            position: relative;
            font-size: 14pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: normal;
            left: 820px;
            top: -1165px; 
            margin-top: 23px; 
            height: 30px;
            width: 370px;
            border: transparent;
        }
        .admissiondetails11 {
            position: relative;
            font-size: 14pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: normal;
            left: 820px;
            top: -1165px; 
            margin-top: 23px; 
            height: 30px;
            width: 370px;
            border: transparent;
        }
        .admissiondetails12 {
            position: relative;
            font-size: 14pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: normal;
            left: 820px;
            top: -1165px; 
            margin-top: 18px; 
            height: 30px;
            width: 370px;
            border: transparent;
        }
        .admissiondetails13 {
            position: relative;
            font-size: 14pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: normal;
            left: 820px;
            top: -1165px; 
            margin-top: 23px; 
            height: 30px;
            width: 370px;
            border: transparent;
        }
        .admissiondetails14 {
            position: relative;
            font-size: 14pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: normal;
            left: 820px;
            top: -1165px; 
            margin-top: 23px; 
            height: 30px;
            width: 370px;
            border: transparent;
        }
        .admissiondetails15 {
            position: relative;
            font-size: 14pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: normal;
            left: 880px;
            top: -1165px; 
            margin-top: 18px; 
            height: 30px;
            width: 250px;
            border: transparent;
        }
        .admissiondetails16 {
            position: relative;
            font-size: 14pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: normal;
            left: 250px;
            top: -333px; 
            margin-top: 65px; 
            height: 30px;
            width: 400px;
            border: transparent;
        }
        .admissiondetails17 {
            position: relative;
            font-size: 14pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: normal;
            left: 250px;
            top: -333px; 
            margin-top: 40px; 
            height: 30px;
            width: 400px;
            border: transparent;
        }
        .admissiondetails18 {
            position: relative;
            font-size: 14pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: normal;
            left: 250px;
            top: -333px; 
            margin-top: 40px; 
            height: 30px;
            width: 400px;
            border: transparent;
        }
        .admissiondetails19 {
            position: relative;
            font-size: 14pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: normal;
            left: 100px;
            top: -80px; 
            height: 450px;
            width: 1000px;
            border: transparent;
        }
        /*brown panel buttons*/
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
<h1 class="lsaladmission">LINCOLN SCHOOL ADMISSION</h1>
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
<h2 class="traptitletext">Admission Details</h2>
</div>
<h3 class="admissiondetailstxt">Student LRN:</h3>
<h3 class="admissiondetailstxt">Applicant Name:</h3>
<h3 class="admissiondetailstxt1">PREFERRED TRACK & STRAND:</h3>
<input class="admissiondetails" type="text"  value="<?php echo $Admission['LRN'];?>" readonly>
<br>
<input class="admissiondetails1" type="text" name="StudentName" value="<?php echo $Admission['firstname'] . ' ' .$Admission['middlename'] . ' ' .$Admission['lastname'];?>" readonly>
<br>
<input class="admissiondetails2" type="text" name="Preferedtrackstrand" value="<?php echo $Admission['preferredtrackstrand'];?>" readonly>
</div>
<div class="admissionwelcome1">
<div class="traptitle">
<h2 class="traptitletext">Personal Information</h2>
</div>
<h3 class="admissiondetailstxt2">Address:</h3>
<h3 class="admissiondetailstxt2">Date of Birth:</h3>
<h3 class="admissiondetailstxt2">Age:</h3>
<h3 class="admissiondetailstxt2">Gender:</h3>
<h3 class="admissiondetailstxt2">Contact Number:</h3>
<h3 class="admissiondetailstxt2">Email Adress:</h3>
<input class="admissiondetails3" type="text"  value="<?php echo $Admission['completeaddress'];?>" readonly>
<br>
<input class="admissiondetails4" type="text"  value="<?php echo $Admission['birthday'];?>" readonly>
<br>
<input class="admissiondetails5" type="text"  value="<?php echo $Admission['age'];?>" readonly>
<br>
<input class="admissiondetails6" type="text"  value="<?php echo $Admission['gender'];?>" readonly>
<br>
<input class="admissiondetails7" type="text"  value="<?php echo $Admission['contactnumber'];?>" readonly>
<br>
<input class="admissiondetails8" type="text"  value="<?php echo $Admission['emailaddress'];?>" readonly>
<br>
<h3 class="admissiondetailstxt3">Father's Name:</h3>
<h3 class="admissiondetailstxt3">Father's Occupation:</h3>
<h3 class="admissiondetailstxt3">Father's Name:</h3>
<h3 class="admissiondetailstxt3">Mother's Occupation:</h3>
<h3 class="admissiondetailstxt3">Guardian's Name / Relationship:</h3>
<h3 class="admissiondetailstxt3">Guardian's Occupation:</h3>
<h3 class="admissiondetailstxt3">Contact Number of Parent / Guardian:</h3>
<input class="admissiondetails9" type="text"  value="<?php echo $Admission['fathersname'];?>" readonly>
<br>
<input class="admissiondetails10" type="text"  value="<?php echo $Admission['fathersoccupation'];?>" readonly>
<br>
<input class="admissiondetails11" type="text"  value="<?php echo $Admission['mothersname'];?>" readonly>
<br>
<input class="admissiondetails12" type="text"  value="<?php echo $Admission['mothersoccupation'];?>" readonly>
<br>
<input class="admissiondetails13" type="text"  value="<?php echo $Admission['guardiansname'];?>" readonly>
<br>
<input class="admissiondetails14" type="text"  value="<?php echo $Admission['guardiansoccupation'];?>" readonly>
<br>
<input class="admissiondetails15" type="text"  value="<?php echo $Admission['guardianscontactnumber'];?>" readonly>
</div>
<div class="admissionwelcome2">
<div class="traptitle">
<h2 class="traptitletext">Educational Information</h2>
</div>
<h3 class="admissiondetailstxt">Elementary School: </h3>
<h3 class="admissiondetailstxt4">Junior High School: </h3>
<h3 class="admissiondetailstxt4">Vocational School: </h3>
<input class="admissiondetails16" type="text" value="<?php echo $Admission['elementaryname'];?>" readonly>
<br>
<input class="admissiondetails17" type="text" value="<?php echo $Admission['juniorhighschoolname'];?>" readonly>
<br>
<input class="admissiondetails18" type="text" value="<?php echo $Admission['vocationalschoolname'];?>" readonly>
</div>
<div class="admissionwelcome1">
<div class="traptitle">
<h2 class="traptitletext">Uploaded Documents</h2>
</div>
</div>
<div class="admissionwelcome1">
<div class="traptitle">
<h2 class="traptitletext">Reminders</h2>
</div>
<textarea class="admissiondetails19" name="requirements" rows="4" cols="50" readonly><?php echo htmlspecialchars($Admission['requirements']); ?></textarea>

<select class="Admissionstatus" name="Admissionstatus" disabled>
    <option value="<?php echo htmlspecialchars($Admission['admissionstatus']); ?>" selected><?php echo htmlspecialchars($Admission['admissionstatus']); ?></option>
</select>

</div>
</div>
</div>
</div>
<!--last division copyright division-->
<div class="div6">
<h4 class="copyrightlabel">Copyright©2024.Lincoln School of Arts and languges.All rights reserved</h4>
</div>   
</body>
</html>
<?php
    }
}
?>
