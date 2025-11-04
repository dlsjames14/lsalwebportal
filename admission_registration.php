<?php
include("db-connect.php");

if(isset($_POST['submitButton'])){
    $ID = generateUniqueID();
    $LRN  = isset($_POST['LRN']) ? $_POST['LRN'] : '';
    $firstname = isset($_POST['firstname']) ? $_POST['firstname'] : '';
    $middlename = isset($_POST['middlename']) ? $_POST['middlename'] : '';
    $lastname = isset($_POST['lastname']) ? $_POST['lastname'] : '';
    $gender = isset($_POST['gender']) ? $_POST['gender'] : '';
    $birthday  = isset($_POST['birthday']) ? $_POST['birthday'] : '';
    $completeadress = isset($_POST['completeadress']) ? $_POST['completeadress'] : '';
    $contactnumber = isset($_POST['contactnumber']) ? $_POST['contactnumber'] : '';
    $emailaddress = isset($_POST['emailaddress']) ? $_POST['emailaddress'] : '';
    $fathersname = isset($_POST['fathersname']) ? $_POST['fathersname'] : '';
    $fathersoccupation  = isset($_POST['fathersoccupation']) ? $_POST['fathersoccupation'] : '';
    $mothersname = isset($_POST['mothersname']) ? $_POST['mothersname'] : '';
    $mothersoccupation = isset($_POST['mothersoccupation']) ? $_POST['mothersoccupation'] : '';
    $guardiansname = isset($_POST['guardiansname']) ? $_POST['guardiansname'] : '';
    $guardiansoccupation = isset($_POST['guardiansoccupation']) ? $_POST['guardiansoccupation'] : '';
    $contactnumberguardian  = isset($_POST['contactnumberguardian']) ? $_POST['contactnumberguardian'] : '';
    $elementary = isset($_POST['elementary']) ? $_POST['elementary'] : '';
    $juniorhighschool = isset($_POST['juniorhighschool']) ? $_POST['juniorhighschool'] : '';
    $vocationalschool = isset($_POST['vocationalschool']) ? $_POST['vocationalschool'] : '';
    $track = isset($_POST['track']) ? $_POST['track'] : '';
    $dateofapplicatiion = isset($_POST['dateofapplicatiion']) ? $_POST['dateofapplicatiion'] : '';

  $sql = "INSERT INTO admission_tbl (admission_id, LRN, preferredtrackstrand, elementaryname, juniorhighschoolname, vocationalschoolname, firstname, middlename, lastname, gender, birthday, completeaddress, contactnumber, emailaddress, dateofapplication, fathersname, mothersname, guardiansname, fathersoccupation, mothersoccupation, guardiansoccupation)
  VALUES ('ID','$LRN', '$track', '$elementary', '$juniorhighschool', '$vocationalschool', '$firstname', '$middlename', '$lastname', '$gender', '$birthday', '$completeadress', '$contactnumber', '$emailaddress', '$dateofapplicatiion', '$fathersname', '$mothersname', '$guardiansname', '$fathersoccupation', '$mothersoccupation', '$guardiansoccupation')";

  if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Application Successfully Added');</script>"; 
    ?>
    <script>window.location .href="admission_registration.php"</script>
    <?php
  } else {
      echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
  }
}
function generateUniqueID() {
  return mt_rand(1, 999999);
}
$sql = "SELECT * FROM admission_tbl";
$result = $conn->query($sql);
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LSAL Admission</title>
    <style>
        body {
            overflow: auto;
        }
        .admissioncontainer {
            width: 900px; 
            height: 7400px;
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
        .admissionimg {
            position: relative;
            height: 500px;
            background-color: transparent;
            
        }
        .admissionimg {
            position: relative;
            height: 360px;
            width: 900px;
            border-radius: 20px;
        }
        .admissionwelcome {
            position: relative;
            height: 400px;
            background-color: #fff;
            margin-top: 20px;
            border-radius: 20px;
            border-top: 20px solid #3245c2;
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
        .welcomepharagraph {
            font-family: Arial, sans-serif;
            font-weight: lighter;
            margin-left: 30px;
            margin-right: 30px;
            text-align: justify;
        }
        .Indicatesrequiredquestion{
            font-size: 18pt;
            font-family: Arial, sans-serif;
            font-weight: lighter;
            margin-top: 50px;
            margin-left: 30px;
            color: rgb(217, 48, 37);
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
        .div3 {
        position: relative;
        height: 250px;
        background-color: #fff;
        margin-top: 20px;
        border-radius: 20px;
        border-top: 60px solid #3245c2;
        }
        .div4 {
        position: relative;
        height: 300px;
        background-color: #fff;
        margin-top: 20px;
        border-radius: 10px;
        }
        .div5 {
        position: relative;
        height: 100px;
        background-color: #fff;
        margin-top: 20px;
        border-radius: 10px;
        }
        .div6 {
        position: relative;
        height: 80px;
        width: 100%;
        background-color: #3245c2;
        
        }
        .studentsinformation {
            position: relative;
            font-size: 20pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: lighter;
            margin-left: 30px;
            color: #ffffff;
            top: -60px;
        }
        .informationlabel{
            position: relative;
            font-size: 18pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: lighter;
            margin-left: 30px;
            top: -30px;
        }
        .LRNinput {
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
 /*radion buttons*/
 .radio-container {
    display: inline-block;
    position: relative;
    padding-left: 50px;
    margin-top: 50px;
    cursor: pointer;
  }
  .radio-container1 {
    display: inline-block;
    position: relative;
    padding-left: 50px;
    margin-top: 20px;
    cursor: pointer;
  }
  .radio-container2 {
    display: inline-block;
    position: relative;
    padding-left: 50px;
    margin-top: 0px;
    cursor: pointer;
  }
  .radio-container label {
    font-size: 20px;
    line-height: 20px; 
    font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
  }
  .radio-container1 label {
    font-size: 20px;
    line-height: 20px; 
    font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
  }
  .radio-container2 label {
    font-size: 20px;
    line-height: 20px; 
    font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
  }
  .checkbox {
    position: relative;
            font-size: 18pt;
            font-family: Arial, sans-serif;
            font-weight: lighter;
            top: 0px;
            margin-left: 120px;
            margin-right: 50px;
            text-align: justify;
        }
        .inputdatacheckbox {
          position: relative;
          height:30px;
          width:30px;
          top: 100px;
          margin-left: 40px;
        }
        .inputdatasubmitbutton {
        position: relative;
        height: 60px;
        width: 800px;
        background-color: #28427B;
        margin-top: 20px;
        margin-left: 50px;
        border-radius: 30px;
        font-size: 18pt;
        font-family: Arial, sans-serif;
        color: #fff;
      }
        .inputdatasubmitbutton:hover {
          background-color: blue;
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
<div class="admissionimg">
<img src="images/admissionimg.jpg" alt="Lincoln School of Arts and Languages" class="admissionimg" name="School Logo">
</div>
<div class="admissionwelcome">
<h1 class="personalinfo">PERSONAL INFORMATION</h1>
<h3 class="WelcometoLincolnSchool">Welcome to Lincoln School of Arts and Languages</h3>
<div class="welcomepharagraphdiv">
    <p class="welcomepharagraph">Lorem ipsum dolor sit amet consectetur adipisicing elit. Veritatis minima dolor ea voluptates! Unde omnis esse pariatur ea porro? Sequi doloremque esse maiores voluptatem numquam, nisi quae rerum a nulla.</p>
    <p class="welcomepharagraph">Lorem ipsum dolor sit amet consectetur adipisicing elit. Perspiciatis corporis nam sit id! Impedit eius provident quas eveniet, repellat sapiente ipsum, corrupti fugit iusto corporis sed pariatur enim voluptas praesentium!</p>
</div>
<h1 class="Indicatesrequiredquestion">* Indicates required question</h1>
</div>
<form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
<div class="div1">
<h1 class="studentsinformation">STUDENTS INFORMATION</h1>
<h2 class="informationlabel">LRN (Learner's Reference Number) *</h2>
<input class="LRNinput" type="text" name="LRN">
</div>
<div class="div2">
<h2 class="informationlabel1">LAST NAME *</h2>
<input class="inputdata" type="text" name="lastname">
</div>
<div class="div2">
<h2 class="informationlabel1">FIRST NAME*</h2>
<input class="inputdata" type="text" name="firstname">
</div>
<div class="div2">
<h2 class="informationlabel1">MIDDLE NAME (if applicable)</h2>
<input class="inputdata" type="text" name="middlename">
</div>
<div class="div2">
  <h2 class="informationlabel1">GENDER *</h2>
  <div class="radio-container">
    <input type="radio" id="male" name="gender" value="Male">
    <label for="male">Male</label>
  </div>
  <br>
  <div class="radio-container1">
    <input type="radio" id="female" name="gender" value="Female">
    <label for="female">Female</label>
  </div>
</div>
<div class="div2">
<h2 class="informationlabel1">BIRTHDAY *</h2>
<input class="inputdata1" type="date" name="birthday">
</div>
<div class="div2">
<h2 class="informationlabel1">COMPLETE ADDRESS *</h2>
<input class="inputdata" type="text" name="completeadress">
</div>
<div class="div2">
<h2 class="informationlabel1">CONTACT NUMBER *</h2>
<input class="inputdata1" type="text" name="contactnumber">
</div>
<div class="div2">
<h2 class="informationlabel1">E-MAIL ADDRESS *</h2>
<input class="inputdata" type="text" name="emailaddress">
</div>
<div class="div1">
<h1 class="studentsinformation">PARENT'S / GUARDIAN'S INFORMATION</h1>
<h2 class="informationlabel">Father's Name (Last Name, First Name, Middle Name)</h2>
<input class="LRNinput" type="text" name="fathersname">
</div>
<div class="div2">
<h2 class="informationlabel1">Father's Occupation *</h2>
<input class="inputdata1" type="text" name="fathersoccupation">
</div>
<div class="div2">
<h2 class="informationlabel1">Mother's Maiden Name (Last Name, First Name, Middle Name) *</h2>
<input class="inputdata" type="text" name="mothersname">
</div>
<div class="div2">
<h2 class="informationlabel1">Mother's Occupation *</h2>
<input class="inputdata1" type="text" name="mothersoccupation">
</div>
<div class="div2">
<h2 class="informationlabel1">Guardian's Name / Relationship (if not living with Parents) *</h2>
<input class="inputdata" type="text" name="guardiansname">
</div>
<div class="div2">
<h2 class="informationlabel1">Guardian's Occupation *</h2>
<input class="inputdata1" type="text" name="guardiansoccupation">
</div>
<div class="div2">
<h2 class="informationlabel1">Contact Number of Parent / Guardian *</h2>
<input class="inputdata1" type="text" name="contactnumberguardian">
</div>
<div class="div1">
<h1 class="studentsinformation">EDUCATIONAL BACKGROUND</h1>
<h2 class="informationlabel">ELEMENTARY (NAME OF SCHOOL, ACADEMIC YEAR ATTENDED) e.g Bersamin Elementary School, 2011 - 2017 *</h2>
<input class="LRNinput" type="text" name="elementary">
</div>
<div class="div2">
<h2 class="informationlabel1">JUNIOR HIGH SCHOOL (NAME OF SCHOOL, ACADEMIC YEAR ATTENDED) e.g Bersamin National High School, 2017 - 2021 *</h2>
<input class="inputdata" type="text" name="juniorhighschool">
</div>
<div class="div2">
<h2 class="informationlabel1">VOCATIONAL SCHOOL (NAME OF SCHOOL, ACADEMIC YEAR ATTENDED) e.g Bersamin National High School, 2017 - 2021</h2>
<input class="inputdata" type="text" name="vocationalschool">
</div>
<div class="div3">
<h1 class="studentsinformation">ACADEMIC CONFIRMATION</h1>
<h2 class="informationlabel">PREFERRED TRACK & STRAND *</h2>
    <div class="radio-container2">
      <input type="radio" id="option1" name="track" value="Arts & Design Track - Performing Arts">
      <label for="option1">Arts & Design Track - Performing Arts</label>
    </div>
    <br>
    <div class="radio-container1">
      <input type="radio" id="option2" name="track" value="Arts & Design Track - Media and Visual Arts">
      <label for="option2">Arts & Design Track - Media and Visual Arts</label>
    </div>
    <br>
    <div class="radio-container1">
      <input type="radio" id="option3" name="track" value="Academic Track - General Academic Strand (GAS)">
      <label for="option3">Academic Track - General Academic Strand (GAS)</label>
    </div>
</div>
<div class="div2">
<h2 class="informationlabel1">Upload your ID Picture here (2x2;  white background) *</h2>
<input class="inputdata" type="file" name="IDpicture">
</div>
<div class="div2">
<h2 class="informationlabel1">Upload picture of your Birth Certificate (PSA)</h2>
<input class="inputdata" type="file" name="birthcertifiicatepicture">
</div>
<div class="div2">
<h2 class="informationlabel1">Upload picture of your Form 137 /Report Card from your previous school</h2>
<input class="inputdata" type="file" name="form137picture">
</div>
<div class="div2">
<h2 class="informationlabel1">Date of application</h2>
<input class="inputdata1" type="date" name="dateofapplicatiion" value="<?php echo date('Y-m-d');?>" readonly>
</div>
<div class="div4">
    <h2 class="informationlabel1">Please tick the checkbox</h2>
        <input class="inputdatacheckbox" type="checkbox" id="dataPrivacyCheckbox1" >
        <p class="checkbox">I hereby certify that the above information given are true and correct to the best of my knowledge and I allow the Department of Education to use my child's details to create and/or update his/her learner profile in the Learner Information System. The information herein shall be treated as confidential in compliance with the Data Privacy Act of 2012.</p>
</div>
<div class="div4">
    <h2 class="informationlabel1">Disclaimer</h2>
        <input class="inputdatacheckbox" type="checkbox" id="dataPrivacyCheckbox2" >
        <p class="checkbox"> I hereby affirm my right to be informed, object to processing, access and rectify, suspend or withdraw my personal data, and be indemnified in case of damages pursuant to the provisions of the Republic Act No. 10173 of the Philippines, Data Privacy Act of 2012 and its corresponding Implementing Rules and Regulations.</p>
</div>
<div class="div5">
<button class="inputdatasubmitbutton" name="submitButton" id="submitButton" type="Submit" onclick="validateForm()">Submit</button>
</div>
</div>
</form>
<div class="div6">
<h4 class="copyrightlabel">Copyright©2024.Lincoln School of Arts and languges.All rights reserved</h4>
</div>
<script>
    function validateForm() {
        var checkBox1 = document.getElementById("dataPrivacyCheckbox1");
        var checkBox2 = document.getElementById("dataPrivacyCheckbox2");
        var submitButton = document.getElementById("submitButton");
        
        if (!checkBox1.checked || !checkBox2.checked) {
            submitButton.disabled = true;
            submitButton.style.backgroundColor = "gray";
        } else {
            submitButton.disabled = false;
            submitButton.style.backgroundColor = "#28427B";

            submitButton.addEventListener("mouseenter", function() {
            submitButton.style.backgroundColor = "blue"; 
            });

            submitButton.addEventListener("mouseleave", function() {
            submitButton.style.backgroundColor = "#28427B"; 
            });
            submitButton.disabled = false;
            submitButton.style.backgroundColor = "#28427B";
        }
    }
    document.getElementById("dataPrivacyCheckbox1").addEventListener("click", validateForm);
    document.getElementById("dataPrivacyCheckbox2").addEventListener("click", validateForm);
    validateForm();
</script>

</body>
</html>