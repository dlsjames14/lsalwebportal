<?php
include("db-connect.php");


$query = "SELECT * FROM `application_tbl` WHERE id='" . $_GET["id"] . "'";
$query_run = mysqli_query($conn, $query);

if (mysqli_num_rows($query_run) > 0) {
    foreach ($query_run as $Application) {
        
        $photoPath = $Application["photo_path"] ? "<img src='".$Application["photo_path"]."' alt='Photo' style='width:100px;height:100px;'>" : "N/A";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Registration Form</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<style>
    body {
    font-family: Arial, sans-serif;
    margin: 20px;
    font-size: 12px;
    background-color: rgb(195, 198, 236);
}

header {
    text-align: center;
    margin-bottom: 10px;
}

header img.logo {
    width: 100px;
    height: auto;
}

header p {
    font-size: 10px;
    line-height: 1.2;
}

h2 {
    text-align: center;
    text-decoration: underline;
    margin-bottom: 10px;
}

form {
    max-width: 800px;
    margin: auto;
    border: 1px solid #000;
    padding: 20px;
    background-color: #fff;
}

.photo-section {
    float: right;
    width: 150px;
    text-align: center;
    margin-left: 600px;
    margin-top: 20px;
}

label {
    display: block;
    margin-top: 5px;
    font-weight: bold;
}

.form-row {
    display: flex;
    align-items: center;
}

.form-row label {
    width: 100px;
    margin-right: 10px;
}

.form-row input[type="text"], .form-row input[type="email"], .form-row input[type="date"], .form-row input[type="number"], .form-row input[type="file"] {
    flex: 1;
    padding: 5px;
    margin: 2px 10px 10px 0;
    display: inline-block;
    border: 1px solid #ccc;
    box-sizing: border-box;
}

input[type="checkbox"], input[type="radio"] {
    margin-right: 5px;
}

button[type="submit"] {
    width: 100%;
    background-color: #4CAF50;
    color: white;
    padding: 10px;
    margin: 8px 0;
    border: none;
    cursor: pointer;
}

button[type="submit"]:hover {
    background-color: #45a049;
}

@media print {
    body {
        margin: 0;
        background-color: white;
    }
    
    /* Hide everything except the form */
    .trapezoid, .admissionwelcome, .navbutton, .navbutton1, .brownpannel1 {
        display: none;
    }

    form {
        box-shadow: none;
        margin: 0;
    }
    
    label, input {
        page-break-inside: avoid;
    }
    
    /* Optionally, hide background colors and borders */
    * {
        background: transparent !important;
        color: black !important;
    }
}
/* css for update box */
.admissioncontainer {
            width: 800px; 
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
            height: 200px;
            background-color: #fff;
            border-radius: 2px;
            border-top: 40px solid #3245c2;
            border-bottom: 5px solid #3245c2;
        }
        .brownpannel1 {
        position: relative;
        height: 120px;
        background-color: rgba(245, 245, 245, 0.89);;
        border-radius: 10px;
        display: flex;
        justify-content: center; 
        align-items: center; 
        }
        .navbutton {
        position: relative;
        height: 40px;
        width: 160px;
        background-color: #28427B;
        top: -125px;
        font-size: 12pt;
        font-weight: bolder;
        font-family: Arial, sans-serif;
        color: #fff;
        border: 1px solid blue;
      }
        .navbutton:hover {
          background-color: grey;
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
            top: -130px;
        }
        .admissiondetails {
        position: relative; 
            font-size: 14pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: normal;
            left: 200px;
            top: -125px;  
            height: 30px;
            width: 500px;
            border: transparent;
        }
        .admissiondetails1 {
        position: relative; 
            font-size: 14pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: normal;
            left: 200px;
            top: -175px;  
            height: 30px;
            width: 500px;
            border: transparent;
        }
        .applicationstatus {
            position: relative;
            font-size: 14pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: bold;
            color: #000;
            margin-left: 30px;
            top: -90px;
            background-color: #ffc107;
        }
        .pending {
            background-color: orange;
        }
        .Approved {
            background-color: green;
            color: #fff;
        }
        .Denied {
            background-color: red;
            color: #fff;
        }
        .navbutton:disabled {
        background-color: grey; /* Change the background color to grey */
        color: white; /* Change text color for contrast */
        cursor: not-allowed; /* Change cursor to indicate it's not clickable */
        }

</style>
<body>
<div class="admissioncontainer">
<div class="trapezoid">
<h1 class="lsaladmission">LINCOLN SCHOOL ADMISSION</h1>
</div>  
<div class="admissionwelcome">

<div class="traptitle">
<h2 class="traptitletext">Application Details</h2>
</div>
<select class="applicationstatus" name="applicationstatus" id="applicationstatus" disabled>
    <option value="Pending" <?php if ($Application['application_status'] == 'Pending') echo 'selected'; ?>>Pending</option>
    <option value="Approved" <?php if ($Application['application_status'] == 'Approved') echo 'selected'; ?>>Approved</option>
    <option value="Denied" <?php if ($Application['application_status'] == 'Denied') echo 'selected'; ?>>Denied</option>
    </select>
<h3 class="admissiondetailstxt">Applicant Name:</h3>
<input class="admissiondetails" type="text" name="StudentName" value="<?php echo $Application['first_name'] . ' ' .$Application['middle_name'] . ' ' .$Application['surname'];?>" readonly>
<h3 class="admissiondetailstxt1">Remarks:</h3>
<input class="admissiondetails1" type="text" name="Remarks" value="<?php echo $Application['application_remarks'];?>" readonly>
<a href='enrollment_form.php?id=<?php echo $Application['id']; ?>' class='btn btn-primary'>
<button class="navbutton" type="submit" <?php if ($Application['application_status'] !== 'Approved') echo 'disabled'; ?>>Proceed To Enrollment</button>
</a>
</div>
<br><br><br>
<form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
    <header>
        <img src="images/schoollogo.png" alt="School Logo" class="logo">
        <p>Lot 2 & 4, Blk 229, Mindanao Ave. Extn., Neopolitan Subd., Brgy. Pasong Putik, Fairview, Quezon City 1118, Philippines<br>
        Email: lincolnschoolphils@gmail.com<br>
        Contact No.: 09664128166, (02) 664-4764, (02) 939-7155</p>
    </header>
    
    <h2>APPLICATION FOR ADMISSION</h2>
    <div class="form-row">
        <div class="photo-section">
            <?php echo $photoPath?><br><br>
        </div>
        </div>
        
        <label for="school_elementary">Applicant's Name:</label>
<div class="form-row">
    <label for="surname">Surname:</label>
    <input type="text" id="surname" name="surname" value="<?php echo $Application['surname'];?>" readonly>
    <label for="first_name">First Name:</label>
    <input type="text" id="first_name" name="first_name" value="<?php echo $Application['first_name'];?>" readonly>
    <label for="middle_name">Middle Name:</label>
    <input type="text" id="middle_name" name="middle_name" value="<?php echo $Application['middle_name'];?>" readonly>
</div><br>

<label for="address">Complete Address:</label>
<input type="text" id="address" name="address" style="width: 500px;" value="<?php echo $Application['address'];?>" readonly><br><br>

<div class="form-row">
    <label for="birthday">Birthday:</label>
    <input type="date" id="birthday" name="birthday" value="<?php echo $Application['birthday'];?>" readonly>
    <label for="birthplace">Birthplace:</label>
    <input type="text" id="birthplace" name="birthplace" value="<?php echo $Application['birthplace'];?>" readonly>
</div><br>

<div class="form-row">
    <label for="age">Age:</label>
    <input type="number" id="age" name="age" value="<?php echo $Application['age'];?>" readonly>
    <label for="gender">Gender:</label>
    <input type="text" id="gender" name="gender" value="<?php echo $Application['gender'];?>" readonly>
</div><br>

<div class="form-row">
    <label for="civil_status">Civil Status:</label>
    <input type="text" id="civil_status" name="civil_status" value="<?php echo $Application['civil_status'];?>" readonly>
    <label for="spouse">Name of Spouse (if married):</label>
    <input type="text" id="spouse" name="spouse" value="<?php echo $Application['spouse'];?>" readonly>
</div><br>

<div class="form-row">
    <label for="father_surname">Father’s Surname:</label>
    <input type="text" id="father_surname" name="father_surname" value="<?php echo $Application['father_surname'];?>" readonly>
    <label for="father_first_name">First Name:</label>
    <input type="text" id="father_first_name" name="father_first_name" value="<?php echo $Application['father_first_name'];?>" readonly>
    <label for="father_middle_name">Middle Name:</label>
    <input type="text" id="father_middle_name" name="father_middle_name" value="<?php echo $Application['father_middle_name'];?>" readonly>
</div><br>

<div class="form-row">
    <label for="mother_surname">Mother’s Surname:</label>
    <input type="text" id="mother_surname" name="mother_surname" value="<?php echo $Application['mother_surname'];?>" readonly>
    <label for="mother_first_name">First Name:</label>
    <input type="text" id="mother_first_name" name="mother_first_name" value="<?php echo $Application['mother_first_name'];?>" readonly>
    <label for="mother_middle_name">Middle Name:</label>
    <input type="text" id="mother_middle_name" name="mother_middle_name" value="<?php echo $Application['mother_middle_name'];?>" readonly>
</div><br>

<div class="form-row">
    <label for="contact">Contact Number:</label>
    <input type="text" id="contact" name="contact" value="<?php echo $Application['contact'];?>" readonly>
    <label for="email">E-mail Address:</label>
    <input type="email" id="email" name="email" value="<?php echo $Application['email'];?>" readonly>
</div><br>

<label for="school_elementary">School Graduated:</label>
<div class="form-row">
    <label for="elementary">Elementary:</label>
    <input type="text" id="school_elementary" name="school_elementary" value="<?php echo $Application['school_elementary'];?>" readonly>
</div>
<div class="form-row">
    <label for="high_school">High School:</label>
    <input type="text" id="high_school" name="high_school" value="<?php echo $Application['high_school'];?>" readonly>
</div>
<div class="form-row">
    <label for="tesda">TESDA:</label>
    <input type="text" id="tesda" name="tesda" value="<?php echo $Application['tesda'];?>" readonly>
</div><br>

<label for="parents_occupation">Father/Mother’s Occupation:</label>
<input type="text" id="parents_occupation" name="parents_occupation" value="<?php echo $Application['parents_occupation'];?>" readonly><br><br>

<label for="general_average">General Average:</label>
<input type="text" id="general_average" name="general_average" value="<?php echo $Application['general_average'];?>" readonly><br><br>

<label for="employment_status">Employment Status:</label><br>
<div class="form-row">
    <input type="checkbox" id="casual" name="employment_status[]" value="Casual" <?php if (in_array("Casual", $Application)) echo "checked"; ?>>
    <label for="casual">Casual</label>
    <input type="checkbox" id="job_order" name="employment_status[]" value="Job Order" <?php if (in_array("Job Order", $Application)) echo "checked"; ?>>
    <label for="job_order">Job Order</label>
    <input type="checkbox" id="probationary" name="employment_status[]" value="Probationary" <?php if (in_array("Probationary", $Application)) echo "checked"; ?>>
    <label for="probationary">Probationary</label>
    <input type="checkbox" id="ofw" name="employment_status[]" value="OFW" <?php if (in_array("OFW", $Application)) echo "checked"; ?>>
    <label for="ofw">OFW</label>
    <input type="checkbox" id="permanent" name="employment_status[]" value="Permanent" <?php if (in_array("Permanent", $Application)) echo "checked"; ?>>
    <label for="permanent">Permanent</label>
    <input type="checkbox" id="self_employed" name="employment_status[]" value="Self-Employed" <?php if (in_array("Self-Employed", $Application)) echo "checked"; ?>>
    <label for="self_employed">Self-Employed</label>
</div><br><br>

<label for="date">Date:</label>
<input type="date" id="date" name="date" value="<?php echo $Application['submission_date'];?>" readonly><br><br>

    </form>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const selectElement = document.getElementById('applicationstatus');

        function updateColor() {
            selectElement.classList.remove('pending', 'Approved', 'Denied');
            const status = selectElement.value;
            if (status === 'Pending') {
                selectElement.classList.add('pending');
            } else if (status === 'Approved') {
                selectElement.classList.add('Approved');
            } else if (status === 'Denied') {
                selectElement.classList.add('Denied');
            }
        }

        // Initial color set based on the selected option
        updateColor();

        // Change color when a new option is selected
        selectElement.addEventListener('change', updateColor);
    });
</script>
</body>
</html>
<?php
    }
}
?>

