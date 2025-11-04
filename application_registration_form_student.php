<?php
include("db-connect.php");

if(isset($_POST['submitButton'])){
    $sem_sql = "SELECT * FROM current_sem_tbl";
    $sem_result = $conn->query($sem_sql);

    if ($sem_result->num_rows > 0) {
    $row = $sem_result->fetch_assoc();
    $school_year = $row['school_year'];
    $semester = $row['semester'];

    $photo_path = $_POST["photo"];
    $surname = $_POST["surname"];
    $first_name = $_POST["first_name"];
    $middle_name = $_POST["middle_name"];
    $address = $_POST["address"];
    $birthday = $_POST["birthday"];
    $birthplace = $_POST["birthplace"];
    $age = $_POST["age"];
    $gender = $_POST["gender"];
    $civil_status = $_POST["civil_status"];
    $spouse = $_POST["spouse"];
    $father_surname = $_POST["father_surname"];
    $father_first_name = $_POST["father_first_name"];
    $father_middle_name = $_POST["father_middle_name"];
    $mother_surname = $_POST["mother_surname"];
    $mother_first_name = $_POST["mother_first_name"];
    $mother_middle_name = $_POST["mother_middle_name"];
    $contact = $_POST["contact"];
    $email = $_POST["email"];
    $school_elementary = $_POST["school_elementary"];
    $high_school = $_POST["high_school"];
    $tesda = $_POST["tesda"];
    $parents_occupation = $_POST["parents_occupation"];
    $general_average = $_POST["general_average"];
    $employment_status = isset($_POST["employment_status"]) ? implode(", ", $_POST["employment_status"]) : '';
    
    $sql = "INSERT INTO application_tbl (photo_path, surname, first_name, middle_name, address, birthday, birthplace, age, gender, civil_status, spouse, father_surname, father_first_name, father_middle_name, mother_surname, mother_first_name, mother_middle_name, contact, email, school_elementary, high_school, tesda, parents_occupation, general_average, employment_status, school_year, semester, submission_date) 
    VALUES ('$photo_path', '$surname', '$first_name', '$middle_name', '$address', '$birthday', '$birthplace', '$age', '$gender', '$civil_status', '$spouse', '$father_surname', '$father_first_name', '$father_middle_name', '$mother_surname', '$mother_first_name', '$mother_middle_name', '$contact', '$email', '$school_elementary', '$high_school', '$tesda', '$parents_occupation', '$general_average', '$employment_status', '$school_year','$semester', NOW())";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Application Successfully Added');</script>"; 
        ?>
        <script>window.location.href="admission_home.php";</script>
        <?php
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}
}

$conn->close();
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
    margin-left: 525px;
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

/* Style for both input and select elements */
.form-row input[type="text"],
.form-row input[type="email"],
.form-row input[type="date"],
.form-row input[type="number"],
.form-row input[type="file"],
.form-row select {
    flex: 1;
    padding: 5px;
    margin: 2px 10px 10px 0;
    display: inline-block;
    border: 1px solid #ccc;
    box-sizing: border-box;
    border-radius: 4px; /* Adds rounded corners */
    font-size: 12px;
}

/* Style the select element */
.form-row select {
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    background-color: #fff;
    background-image: url('data:image/svg+xml;charset=US-ASCII,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 4 5"><path fill="none" stroke="%23000" d="M0 0l2 2 2-2"/></svg>');
    background-repeat: no-repeat;
    background-position: right 10px center;
    background-size: 12px;
    padding-right: 30px; /* Adds space for the arrow */
}

input[type="checkbox"],
input[type="radio"] {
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
    }
    form {
        box-shadow: none;
        margin: 0;
    }
    button[type="submit"] {
        display: none;
    }
    label, input {
        page-break-inside: avoid;
    }
}


</style>
<body>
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
            <label for="photo">2x2 Photo:</label>
            <input type="file" id="photo" name="photo" accept="image/png"><br><br>
        </div>
        </div>
        
        <label for="school_elementary">Applicants Name:</label>
        <div class="form-row">
            <label for="surname">Surnmae:</label>
            <input type="text" id="surname" name="surname" required>
            <label for="first_name">First Name:</label>
            <input type="text" id="first_name" name="first_name" required>
            <label for="middle_name">Middle Name:</label>
            <input type="text" id="middle_name" name="middle_name" required>
        </div><br>

        <label for="address">Complete Address:</label>
        <input type="text" id="address" name="address" required style="width: 500px;"><br><br>

        <div class="form-row">
            <label for="birthday">Birthday:</label>
            <input type="date" id="birthday" name="birthday" required>
            <label for="birthplace">Birthplace:</label>
            <input type="text" id="birthplace" name="birthplace" required>
        </div><br>

        <div class="form-row">
            <label for="age">Age:</label>
            <input type="number" id="age" name="age" required>
            <label for="gender">Gender:</label>
            <select type="text" id="gender" name="gender">
                        <option value="male">male</option>
                        <option value="female">female</option>
                    </select>
        </div><br>

        <div class="form-row">
            <label for="civil_status">Civil Status:</label>
            <input type="text" id="civil_status" name="civil_status" required>
            <label for="spouse">Name of Spouse (if married):</label>
            <input type="text" id="spouse" name="spouse">
        </div><br>

        <div class="form-row">
            <label for="father_surname">Father’s Surname:</label>
            <input type="text" id="father_surname" name="father_surname" required>
            <label for="father_first_name">First Name:</label>
            <input type="text" id="father_first_name" name="father_first_name" required>
            <label for="father_middle_name">Middle Name:</label>
            <input type="text" id="father_middle_name" name="father_middle_name" required>
        </div><br>

        <div class="form-row">
            <label for="mother_surname">Mother’s Surname:</label>
            <input type="text" id="mother_surname" name="mother_surname" required>
            <label for="mother_first_name">First Name:</label>
            <input type="text" id="mother_first_name" name="mother_first_name" required>
            <label for="mother_middle_name">Middle Name:</label>
            <input type="text" id="mother_middle_name" name="mother_middle_name" required>
        </div><br>

        <div class="form-row">
            <label for="contact">Contact Number:</label>
            <input type="text" id="contact" name="contact" required>
            <label for="email">e-mail Address:</label>
            <input type="email" id="email" name="email" required>
        </div><br>

        <label for="school_elementary">School Graduated:</label>
        <div class="form-row">
            <label for="elementary">Elementary:</label>
            <input type="text" id="school_elementary" name="school_elementary" required>
        </div>
        <div class="form-row">
            <label for="high_school">High School:</label>
            <input type="text" id="high_school" name="high_school" required>
        </div>
        <div class="form-row">
            <label for="tesda">Tesda:</label>
            <input type="text" id="tesda" name="tesda">
        </div><br>

        <label for="parents_occupation">Father/Mother’s Occupation:</label>
        <input type="text" id="parents_occupation" name="parents_occupation" required><br><br>

        <label for="general_average">General Average:</label>
        <input type="text" id="general_average" name="general_average" required><br><br>

        <label for="employment_status">Employment Status:</label><br>
        <div class="form-row">
            <input type="checkbox" id="casual" name="employment_status[]" value="Casual">
            <label for="casual">Casual</label>
            <input type="checkbox" id="job_order" name="employment_status[]" value="Job Order">
            <label for="job_order">Job Order</label>
            <input type="checkbox" id="probationary" name="employment_status[]" value="Probationary">
            <label for="probationary">Probationary</label>
            <input type="checkbox" id="ofw" name="employment_status[]" value="OFW">
            <label for="ofw">OFW</label>
            <input type="checkbox" id="permanent" name="employment_status[]" value="Permanent">
            <label for="permanent">Permanent</label>
            <input type="checkbox" id="self_employed" name="employment_status[]" value="Self-Employed">
            <label for="self_employed">Self-Employed</label>
        </div><br><br>

        <button class="inputdatasubmitbutton" name="submitButton" id="submitButton" type="Submit" onclick="validateForm()">Submit</button>
</form>

<script>
    function validateForm() {
        // Perform any necessary form validation here
        // Example: Ensure required fields are filled
        let confirmSubmit = confirm("Are you sure you want to submit the application?");
        return confirmSubmit; // Return true to proceed, false to cancel
    }
</script>