<?php
include("db-connect.php");
$sem_sql = "SELECT * FROM current_sem_tbl";
$sem_result = $conn->query($sem_sql);

if ($sem_result->num_rows > 0) {
$row = $sem_result->fetch_assoc();
$school_year = $row['school_year'];
$semester = $row['semester'];

if(isset($_POST['submitbtn'])){
    $school_year = $_POST['school_year'];
    $lrn = $_POST['lrn'];
    $password = $_POST['password'];
    $status = $_POST['status'];
    $grade_level = $_POST['grade_level'];
    $last_name = $_POST['last_name'];
    $first_name = $_POST['first_name'];
    $middle_name = $_POST['middle_name'];
    $extension_name = $_POST['extension_name'];
    $place_of_birth = $_POST['place_of_birth'];
    $birthdate = $_POST['birthdate'];
    $sex = $_POST['sex'];
    $age = $_POST['age'];
    $mother_tongue = $_POST['mother_tongue'];
    $indigenous_group = $_POST['indigenous_group'];
    $fourps = $_POST['4ps'];
    $fourps_id = isset($_POST['4ps_id']) ? $_POST['4ps_id'] : '';
    $learner_disability = $_POST['learner_disability'];
    $disability = isset($_POST['disability']) ? implode(",", $_POST['disability']) : '';
    $current_address_house = $_POST['current_address_house'];
    $current_address_street = $_POST['current_address_street'];
    $current_address_subdivision = $_POST['current_address_subdivision'];
    $current_address_barangay = $_POST['current_address_barangay'];
    $current_address_city = $_POST['current_address_city'];
    $current_address_province = $_POST['current_address_province'];
    $current_address_country = $_POST['current_address_country'];
    $current_address_zip = $_POST['current_address_zip'];
    $permanent_address_house = $_POST['permanent_address_house'];
    $permanent_address_street = $_POST['permanent_address_street'];
    $permanent_address_subdivision = $_POST['permanent_address_subdivision'];
    $permanent_address_barangay = $_POST['permanent_address_barangay'];
    $permanent_address_city = $_POST['permanent_address_city'];
    $permanent_address_province = $_POST['permanent_address_province'];
    $permanent_address_country = $_POST['permanent_address_country'];
    $permanent_address_zip = $_POST['permanent_address_zip'];
    $father_last_name = $_POST['father_last_name'];
    $father_first_name = $_POST['father_first_name'];
    $father_middle_name = $_POST['father_middle_name'];
    $father_contact_number = $_POST['father_contact_number'];
    $mother_last_name = $_POST['mother_last_name'];
    $mother_first_name = $_POST['mother_first_name'];
    $mother_middle_name = $_POST['mother_middle_name'];
    $mother_contact_number = $_POST['mother_contact_number'];
    $guardian_last_name = $_POST['guardian_last_name'];
    $guardian_first_name = $_POST['guardian_first_name'];
    $guardian_middle_name = $_POST['guardian_middle_name'];
    $guardian_contact_number = $_POST['guardian_contact_number'];
    $last_grade_level = $_POST['last_grade_level'];
    $last_school_year = $_POST['last_school_year'];
    $school_id = $_POST['school_id'];
    $last_school_attended = $_POST['last_school_attended'];
    $semester = $_POST['semester'];
    $track = $_POST['track'];
    $strand = $_POST['strand'];
    $modality = isset($_POST['modality']) ? implode(",", $_POST['modality']) : '';
   


    $sql = "SELECT * FROM enrollment_tbl WHERE lrn = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $lrn);  // "s" is for string type
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<script>
        alert('Error: LRN already exists!');
        window.history.back();
      </script>";
exit;
    } else {
    $sql = "INSERT INTO enrollment_tbl ( school_year, lrn, grade_level_to_enroll, last_name, first_name, middle_name, extension_name, 
    place_of_birth, birthdate, sex, age, mother_tongue, indigenous_community, family_beneficiary_of_4ps, household_id_number, learner_with_disability, 
    type_of_disability, current_address_house_no, current_address_street, current_address_subdivision, current_address_barangay, current_address_municipality, 
    current_address_province, current_address_country, current_address_zip_code, permanent_address_house_no, permanent_address_street, permanent_address_subdivision, 
    permanent_address_barangay, permanent_address_municipality, permanent_address_province, permanent_address_country, permanent_address_zip_code, father_last_name, 
    father_first_name, father_middle_name, father_contact_number, mother_maiden_last_name, mother_maiden_first_name, mother_maiden_middle_name, mother_contact_number, 
    legal_guardian_last_name, legal_guardian_first_name, legal_guardian_middle_name, legal_guardian_contact_number, last_grade_level_completed, last_school_year_completed, 
    school_id, last_school_attended, semester, track, strand, preferred_learning_modality, enrollment_password, isActive
) 
    VALUES (
        '$school_year', '$lrn', '$grade_level', '$last_name', '$first_name', '$middle_name', '$extension_name',
        '$place_of_birth', '$birthdate', '$sex', '$age', '$mother_tongue', '$indigenous_group', '$fourps', '$fourps_id', 
        '$learner_disability', '$disability', '$current_address_house', '$current_address_street', '$current_address_subdivision', 
        '$current_address_barangay', '$current_address_city', '$current_address_province', '$current_address_country', 
        '$current_address_zip', '$permanent_address_house', '$permanent_address_street', '$permanent_address_subdivision', 
        '$permanent_address_barangay', '$permanent_address_city', '$permanent_address_province', '$permanent_address_country', 
        '$permanent_address_zip', '$father_last_name', '$father_first_name', '$father_middle_name', '$father_contact_number', 
        '$mother_last_name', '$mother_first_name', '$mother_middle_name', '$mother_contact_number', '$guardian_last_name', 
        '$guardian_first_name', '$guardian_middle_name', '$guardian_contact_number', '$last_grade_level', '$last_school_year', 
        '$school_id', '$last_school_attended', '$semester', '$track', '$strand', '$modality', '$password', '$status')";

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

$query = $conn->prepare("SELECT * FROM application_tbl WHERE id = ?");
$query->bind_param("i", $_GET["id"]); 

$query->execute();
$query_run = $query->get_result();

if ($query_run->num_rows > 0) {
    foreach ($query_run as $Application) {
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Basic Education Enrollment Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: rgb(195, 198, 236); /* New background color */
        }
        .container {
            width: 210mm;
            height:100%;
            margin: 40px auto; /* Added margin to top of the page */
            background-color: #fff; /* White background for form */
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            box-sizing: border-box; /* Ensure padding is included in height */
            overflow: hidden; /* Prevent scrolling */
        }
        .section-title {
            font-weight: bold;
            text-align: center;
            margin-bottom: 10px;
            text-transform: uppercase;
        }
        .form-section {
            margin-bottom: 20px;
        }
        .form-group {
            display: flex;
            margin-bottom: 10px;
        }
        .form-group label {
            width: 30%;
            padding-right: 10px;
            font-weight: bold;
        }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 70%;
            padding: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .form-group input[type="checkbox"],
        .form-group input[type="radio"] {
            width: auto;
            margin-top: 5px;
        }
        .submit-group {
            text-align: center;
        }
        .submit-group input[type="submit"] {
            background-color: #28a745; /* Green button */
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        .submit-group input[type="submit"]:hover {
            background-color: #218838;
        }
        .agreement-section {
            display: flex;
            align-items: center;
        }
        .agreement-section label {
            width: auto;
            padding-right: 10px;
            font-weight: normal;
        }
        .agreement-section input[type="checkbox"] {
            margin-right: 10px;
        }
        /*my own code***********************/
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
        .form-group1 {
            margin-bottom: 10px;
        }
        .form-group1 label {
            font-size: 15px;
            width: 20%;
            padding-right: 1px;
            font-weight: bold;
        }
        .form-group1 input,
        .form-group1 select,
        .form-group1 textarea {
            width: 15%;
            padding: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
         /*my own code***********************/
        @media print {
            body {
                background-color: #fff;
            }
            .container {
                width: 100%;
                border: none;
                box-shadow: none;
                page-break-inside: avoid;
                page-break-after: always;
            }
        }
    </style>
</head>
<body>
    <div class="container">
    <header>
        <img src="images/schoollogo.png" alt="School Logo" class="logo">
        <p>Lot 2 & 4, Blk 229, Mindanao Ave. Extn., Neopolitan Subd., Brgy. Pasong Putik, Fairview, Quezon City 1118, Philippines<br>
        Email: lincolnschoolphils@gmail.com<br>
        Contact No.: 09664128166, (02) 664-4764, (02) 939-7155</p>
    </header>
    <br><br>
        <div class="section-title">
            Basic Education Enrollment Form
        </div>

        <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
            <!-- Learner Information Section -->
            <div class="form-section">
                <div class="section-title">Learner Information</div>

                <div class="form-group1">
                    <label for="school-year" style="font-weight: bold;">School Year:</label>
                    <input type="text" id="school-year" name="school_year" value="<?php echo htmlspecialchars($school_year); ?>" readonly>
                    <label for="lrn" style="font-weight: bold; margin-left: 150px;">LRN (Learner Reference Number):</label>
                    <input type="text" id="lrn" name="lrn">
                    <br>
                    <label for="grade-level"  style="font-weight: bold;">Grade Level to Enroll:</label>
                    <input type="text" id="grade-level" name="grade_level">
                    <input type="hidden" id="password" name="password" value="lsal1234">
                    <input type="hidden" class="form-check-input" name="status" id="isActive"  value="1" checked>
                </div>
                <br><br>
                <div class="form-group1">
                    <label for="last-name">Last Name:</label>
                    <input type="text" id="last-name" name="last_name" value="<?php echo $Application['surname'];?>" readonly>
                    <label for="first-name">First Name:</label>
                    <input type="text" id="first-name" name="first_name" value="<?php echo $Application['first_name'];?>" readonly>
                    <label for="middle-name">Middle Name:</label>
                    <input type="text" id="middle-name" name="middle_name" value="<?php echo $Application['middle_name'];?>" readonly>
                    <br>
                    <label for="extension-name">Extension Name:</label>
                    <select id="extension-name" name="extension_name">
                        <option value="" selected>None</option>
                        <option value="Jr.">Jr.</option>
                        <option value="Sr.">Sr.</option>
                        <option value="II">II</option>
                        <option value="III">III</option>
                        <option value="IV">IV</option>
                        <option value="V">V</option>
                    </select>

                </div>
                <div class="form-group">
                    <label for="place-of-birth">Place of Birth (Municipality/City):</label>
                    <input type="text" id="place-of-birth" name="place_of_birth">
                </div>
                <div class="form-group1">
                    <label for="birthdate">Birthdate:</label>
                    <input type="date" id="birthdate" name="birthdate" value="<?php echo $Application['birthday'];?>" readonly>
                    <label for="sex">Sex:</label>
                    <input type="text" id="sex" name="sex" value="<?php echo $Application['gender'];?>" readonly>
                    <label for="age">Age:</label>
                    <input type="number" id="age" name="age" value="<?php echo $Application['age'];?>" readonly>
                </div>
                <div class="form-group1" style="display:flex;" >
                    <label for="mother-tongue" style=" width:18%;">Mother Tongue:</label>
                    <input type="text" id="mother-tongue" name="mother_tongue">
                    <label for="ip" style=" width:38%; margin-left:30px; font-size:12px;">Belonging to any Indigenous Peoples (IP) Community/Indigenous Cultural Community:</label>
                    <select id="ip" name="indigenous_group" >
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <div class="form-group1" style="display:flex;">
                    <label for="4ps">Is your family a beneficiary of 4Ps?</label>
                    <select id="4ps" name="4ps">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                    <label for="4ps-id" style=" width:30%; margin-left:30px; font-size: 13px;">If Yes, write the 4Ps Household ID Number:</label>
                    <input type="text" id="4ps-id" name="4ps_id">
                </div>
            </div>
            <br><br>

            <!-- Disability Section -->
            <div class="form-section">
                <div class="section-title">Is the child a Learner with Disability?</div>
                <div class="form-group1">
                    <label for="learner-disability">Learner with Disability:</label>
                    <select id="learner-disability" name="learner_disability">
                        <option value="no">No</option>
                        <option value="yes">Yes</option>
                    </select>
                </div>
                <div class="form-group1">
                    <label>Specify the type of disability:</label>
                    </div>
                    <div class="form-group">
                    <div>
                        <input type="checkbox" name="disability[]" value="visual_impairment"> Visual Impairment
                        <input type="checkbox" name="disability[]" value="hearing_impairment"> Hearing Impairment
                        <input type="checkbox" name="disability[]" value="learning_disability"> Learning Disability
                        <input type="checkbox" name="disability[]" value="intellectual_disability"> Intellectual Disability
                        <input type="checkbox" name="disability[]" value="blind"> Blind
                        <br>
                        <input type="checkbox" name="disability[]" value="autism_spectrum"> Autism Spectrum Disorder
                        <input type="checkbox" name="disability[]" value="emotional_behavioral"> Emotional-Behavioral Disorder
                        <input type="checkbox" name="disability[]" value="orthopedic_physical"> Orthopedic/Physical Handicap
                        <br>
                        <input type="checkbox" name="disability[]" value="low_vision"> Low Vision
                        <input type="checkbox" name="disability[]" value="speech_language"> Speech/Language Disorder
                        <input type="checkbox" name="disability[]" value="cerebral_palsy"> Cerebral Palsy
                        <input type="checkbox" name="disability[]" value="special_health"> Special Health Problems/Chronic Disease
                        <input type="checkbox" name="disability[]" value="multiple_disorder"> Multiple Disorder
                        <input type="checkbox" name="disability[]" value="cancer"> Cancer
                    </div>
                </div>
            </div>

            <!-- Address Section -->
            <div class="form-section">
                <div class="section-title">Current Address</div>
                <div class="form-group1">
                    <label for="current-address-house">House No.:</label>
                    <input type="text" id="current-address-house" name="current_address_house">
                    <label for="current-address-street">Street:</label>
                    <input type="text" id="current-address-street" name="current_address_street">
                    <label for="current-address-subdivision">Subdivision/Village:</label>
                    <input type="text" id="current-address-subdivision" name="current_address_subdivision">
                    <br>
                    <label for="current-address-barangay">Barangay:</label>
                    <input type="text" id="current-address-barangay" name="current_address_barangay">
                    <label for="current-address-city">Municipality/City:</label>
                    <input type="text" id="current-address-city" name="current_address_city">
                    <label for="current-address-province">Province:</label>
                    <input type="text" id="current-address-province" name="current_address_province">
                    <br>
                    <label for="current-address-country">Country:</label>
                    <input type="text" id="current-address-country" name="current_address_country">
                    <label for="current-address-zip">Zip Code:</label>
                    <input type="text" id="current-address-zip" name="current_address_zip">
                </div>
            </div>

            <div class="form-section">
                <div class="section-title">Permanent Address</div>
                <div class="form-group1">
                    <label for="same-as-current">Same with your current address?</label>
                    <input type="checkbox" id="same-as-current" name="same_as_current" style="margin-left:20px; width:15px; height:15px;">
                    <br><br>
                    <label for="permanent-address-house">House No.:</label>
                    <input type="text" id="permanent-address-house" name="permanent_address_house">
                    <label for="permanent-address-street">Street:</label>
                    <input type="text" id="permanent-address-street" name="permanent_address_street"> 
                    <label for="permanent-address-subdivision">Subdivision/Village:</label>
                    <input type="text" id="permanent-address-subdivision" name="permanent_address_subdivision">
                    <br>
                    <label for="permanent-address-barangay">Barangay:</label>
                    <input type="text" id="permanent-address-barangay" name="permanent_address_barangay">
                    <label for="permanent-address-city">Municipality/City:</label>
                    <input type="text" id="permanent-address-city" name="permanent_address_city">
                    <label for="permanent-address-province">Province:</label>
                    <input type="text" id="permanent-address-province" name="permanent_address_province">
                    <br>
                    <label for="permanent-address-country">Country:</label>
                    <input type="text" id="permanent-address-country" name="permanent_address_country">
                    <label for="permanent-address-zip">Zip Code:</label>
                    <input type="text" id="permanent-address-zip" name="permanent_address_zip">
                </div>
            </div>
            <br><br>

            <!-- Parent/Guardian Information Section -->
            <div class="form-section">
                <div class="section-title">Parent/Guardian's Information</div>
                <div class="form-group1">
                    <label for="father-last-name">Father's Last Name:</label>
                    <input type="text" id="father-last-name" name="father_last_name">
                    <label for="father-first-name">Father's First Name:</label>
                    <input type="text" id="father-first-name" name="father_first_name">
                    <br>
                    <label for="father-middle-name">Father's Middle Name:</label>
                    <input type="text" id="father-middle-name" name="father_middle_name">
                    <label for="father-contact-number">Father's Contact Number:</label>
                    <input type="text" id="father-contact-number" name="father_contact_number">
                </div>
                <br>
                <div class="form-group1">
                    <label for="mother-last-name">Mother's Maiden Last Name:</label>
                    <input type="text" id="mother-last-name" name="mother_last_name">
                    <label for="mother-first-name">Mother's Maiden First Name:</label>
                    <input type="text" id="mother-first-name" name="mother_first_name">
                    <br>
                    <label for="mother-middle-name">Mother's Maiden Middle Name:</label>
                    <input type="text" id="mother-middle-name" name="mother_middle_name">
                    <label for="mother-contact-number">Mother's Contact Number:</label>
                    <input type="text" id="mother-contact-number" name="mother_contact_number">
                </div>
                <br>
                <div class="form-group1">
                    <label for="guardian-last-name">Legal Guardian's Last Name:</label>
                    <input type="text" id="guardian-last-name" name="guardian_last_name">
                    <label for="guardian-first-name">Legal Guardian's First Name:</label>
                    <input type="text" id="guardian-first-name" name="guardian_first_name">
                    <br>
                    <label for="guardian-middle-name">Legal Guardian's Middle Name:</label>
                    <input type="text" id="guardian-middle-name" name="guardian_middle_name">
                    <label for="guardian-contact-number">Legal Guardian's Contact Number:</label>
                    <input type="text" id="guardian-contact-number" name="guardian_contact_number">
                </div>
            </div>
            <br><br>

            <!-- Returning Learner Section -->
            <div class="form-section">
                <div class="section-title">For Returning Learner (Balik-Aral) and Those Who will Transfer/Move In</div>
                <div class="form-group1">
                    <label for="last-grade-level">Last Grade Level Completed:</label>
                    <input type="text" id="last-grade-level" name="last_grade_level">
                    <label for="last-school-year">Last School Year Completed:</label>
                    <input type="text" id="last-school-year" name="last_school_year">
                    <br>
                    <label for="school-id">School ID:</label>
                    <input type="text" id="school-id" name="school_id">
                    <label for="last-school-attended">Last School Attended:</label>
                    <input type="text" id="last-school-attended" name="last_school_attended" style=" width:45%;">
                </div>
            </div>
            <br><br>
            <!-- Senior High School Section -->
        
            <div class="form-section">
                <div class="section-title">For Learners in Senior High School</div>
                <div class="form-group1">
                    <label for="semester">Semester:</label>
                    <input type="text" id="semester" name="semester" value="<?php echo htmlspecialchars($semester); ?>" readonly>
                    <label for="track">Track:</label>
                    <select id="track" name="track" >
                        <option value="yes">Academic</option>
                        <option value="no">Arts And Design</option>
                    </select>
                    <label for="strand">Strand:</label>
                    <select id="strand" name="strand">
                    <?php
                    $sql = "SELECT strand_name FROM strand_tbl WHERE isActive = 1";
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                        // Loop through each row from the result and echo it as an option
                        while ($row = $result->fetch_assoc()) {
                            echo '<option value="' . $row['strand_name'] . '">' . $row['strand_name'] . '</option>';
                        }
                    } else {
                        echo '<option value="">No strands available</option>';
                    }
                    ?>
                     </select>
                </div>
            </div>
            <br><br>
            <!-- Learning Modality Section -->
            <div class="form-section">
                <div class="section-title">Preferred Learning Modality</div>
                <div class="form-group">
                    <label for="modality">Choose all that apply:</label>
                    <div>
                        <input type="checkbox" name="modality[]" value="modular_print"> Modular (Print)
                        <input type="checkbox" name="modality[]" value="online"> Online
                        <input type="checkbox" name="modality[]" value="radio_based"> Radio-Based Instruction
                        <input type="checkbox" name="modality[]" value="blended"> Blended
                        <br>
                        <input type="checkbox" name="modality[]" value="modular_digital"> Modular (Digital)
                        <input type="checkbox" name="modality[]" value="educational_television"> Educational Television
                        <input type="checkbox" name="modality[]" value="homeschooling"> Homeschooling
                    </div>
                </div>
            </div>

            <!-- Agreement Section -->
            <div class="form-section">
                <div class="agreement-section">
                    <input type="checkbox" id="agreement" name="agreement" required>
                    <label for="agreement">I confirm that the information given in this form is true, complete and accurate. I also agree to abide by the terms and conditions set by the school.</label>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="form-section submit-group">
                <input type="submit" value="Submit" id="submitbtn" name="submitbtn" onclick="validateForm()">
            </div>
        </form>
    </div>
    <script>
    function validateForm() {
        var checkBox1 = document.getElementById("agreement");
        var submitButton = document.getElementById("submitbtn");
        
        if (!checkBox1.checked) {
            submitButton.disabled = true;
            submitButton.style.backgroundColor = "gray";
        } else {
            submitButton.disabled = false;
            submitButton.style.backgroundColor = "yellowgreen";

            submitButton.addEventListener("mouseenter", function() {
            submitButton.style.backgroundColor = "green"; 
            });

            submitButton.addEventListener("mouseleave", function() {
            submitButton.style.backgroundColor = "yellowgreen"; 
            });
            submitButton.disabled = false;
            submitButton.style.backgroundColor = "yellowgreen";
        }
    }

    document.getElementById("agreement").addEventListener("click", validateForm);
    validateForm();
</script>
</body>
</html>
<?php
    }
}
}
?>