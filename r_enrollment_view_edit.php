<?php
include("db-connect.php");

if(isset($_POST['updatebtn'])){
     $school_year = $_POST['school_year'];
    $lrn = $_POST['lrn'];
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
   
    $sql = "UPDATE enrollment_tbl SET
    school_year = '$school_year', 
    grade_level_to_enroll = '$grade_level', 
    last_name = '$last_name', 
    first_name = '$first_name', 
    middle_name = '$middle_name', 
    extension_name = '$extension_name',
    place_of_birth = '$place_of_birth', 
    birthdate = '$birthdate', 
    sex = '$sex', 
    age = '$age', 
    mother_tongue = '$mother_tongue', 
    indigenous_community = '$indigenous_group', 
    family_beneficiary_of_4ps = '$fourps', 
    household_id_number = '$fourps_id', 
    learner_with_disability = '$learner_disability', 
    type_of_disability = '$disability', 
    current_address_house_no = '$current_address_house', 
    current_address_street = '$current_address_street', 
    current_address_subdivision = '$current_address_subdivision', 
    current_address_barangay = '$current_address_barangay', 
    current_address_municipality = '$current_address_city', 
    current_address_province = '$current_address_province', 
    current_address_country = '$current_address_country', 
    current_address_zip_code = '$current_address_zip', 
    permanent_address_house_no = '$permanent_address_house', 
    permanent_address_street = '$permanent_address_street', 
    permanent_address_subdivision = '$permanent_address_subdivision', 
    permanent_address_barangay = '$permanent_address_barangay', 
    permanent_address_municipality = '$permanent_address_city', 
    permanent_address_province = '$permanent_address_province', 
    permanent_address_country = '$permanent_address_country', 
    permanent_address_zip_code = '$permanent_address_zip', 
    father_last_name = '$father_last_name', 
    father_first_name = '$father_first_name', 
    father_middle_name = '$father_middle_name', 
    father_contact_number = '$father_contact_number', 
    mother_maiden_last_name = '$mother_last_name', 
    mother_maiden_first_name = '$mother_first_name', 
    mother_maiden_middle_name = '$mother_middle_name', 
    mother_contact_number = '$mother_contact_number', 
    legal_guardian_last_name = '$guardian_last_name', 
    legal_guardian_first_name = '$guardian_first_name', 
    legal_guardian_middle_name = '$guardian_middle_name', 
    legal_guardian_contact_number = '$guardian_contact_number', 
    last_grade_level_completed = '$last_grade_level', 
    last_school_year_completed = '$last_school_year', 
    school_id = '$school_id', 
    last_school_attended = '$last_school_attended', 
    semester = '$semester', 
    track = '$track', 
    strand = '$strand', 
    preferred_learning_modality = '$modality' 
WHERE lrn = '$lrn'";


if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Successfully Updated');</script>"; 
    ?>
    <script>window.location.href="r_enrollment_tbl.php";</script>
    <?php
} else {
    echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
}
}

$query = "SELECT * FROM `enrollment_tbl` WHERE lrn='" . $_GET["lrn"] . "'";
$query_run = mysqli_query($conn, $query);

if (mysqli_num_rows($query_run) > 0) {
    foreach ($query_run as $Enrollment) {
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
                    <input type="text" id="school-year" name="school_year" value="<?php echo $Enrollment['school_year'];?>" >
                    <label for="lrn" style="font-weight: bold; margin-left: 150px;">LRN (Learner Reference Number):</label>
                    <input type="text" id="lrn" name="lrn" value="<?php echo $Enrollment['lrn'];?>" >
                    <br>
                    <label for="grade-level"  style="font-weight: bold;">Grade Level to Enroll:</label>
                    <input type="text" id="grade-level" name="grade_level" value="<?php echo $Enrollment['grade_level_to_enroll'];?>" >
                </div>
                <br><br>
                <div class="form-group1">
                    <label for="last-name">Last Name:</label>
                    <input type="text" id="last-name" name="last_name" value="<?php echo $Enrollment['last_name'];?>" >
                    <label for="first-name">First Name:</label>
                    <input type="text" id="first-name" name="first_name" value="<?php echo $Enrollment['first_name'];?>" >
                    <label for="middle-name">Middle Name:</label>
                    <input type="text" id="middle-name" name="middle_name" value="<?php echo $Enrollment['middle_name'];?>" >
                    <br>
                    <label for="extension-name">Extension Name:</label>
                    <input type="text" id="extension-name" name="extension_name" value="<?php echo $Enrollment['extension_name'];?>" >
                </div>
                <div class="form-group">
                    <label for="place-of-birth">Place of Birth (Municipality/City):</label>
                    <input type="text" id="place-of-birth" name="place_of_birth" value="<?php echo $Enrollment['place_of_birth'];?>" >
                </div>
                <div class="form-group1">
                    <label for="birthdate">Birthdate:</label>
                    <input type="date" id="birthdate" name="birthdate" value="<?php echo $Enrollment['birthdate'];?>" >
                    <label for="sex">Sex:</label>
                    <input type="hidden" id="sex" name="sex" value="<?php echo $Enrollment['sex']; ?>">
                    <input type="text" value="<?php echo $Enrollment['sex'] === 'male' ? 'Male' : 'Female'; ?>" >
                    <label for="age">Age:</label>
                    <input type="number" id="age" name="age" value="<?php echo $Enrollment['age'];?>" >
                </div>
                <div class="form-group1" style="display:flex;" >
                    <label for="mother-tongue" style=" width:18%;">Mother Tongue:</label>
                    <input type="text" id="mother-tongue" name="mother_tongue" value="<?php echo $Enrollment['mother_tongue'];?>" >
                    <label for="ip" style=" width:38%; margin-left:30px; font-size:12px;">Belonging to any Indigenous Peoples (IP) Community/Indigenous Cultural Community:</label>
                    <input type="text" id="ip" name="indigenous_group" value="<?php echo $Enrollment['indigenous_community']; ?>">
                </div>
                <div class="form-group1" style="display:flex;">
                    <label for="4ps">Is your family a beneficiary of 4Ps?</label>
                    <input type="hidden" id="4ps" name="4ps" value="<?php echo $Enrollment['family_beneficiary_of_4ps']; ?>">
                    <input type="text" value="<?php echo $Enrollment['family_beneficiary_of_4ps'] === 'yes' ? 'Yes' : 'No'; ?>" >

                    <label for="4ps-id" style=" width:30%; margin-left:30px; font-size: 13px;">If Yes, write the 4Ps Household ID Number:</label>
                    <input type="text" id="4ps-id" name="4ps_id" value="<?php echo $Enrollment['household_id_number'];?>" >
                </div>
            </div>
            <br><br>

            <!-- Disability Section -->
            <div class="form-section">
                <div class="section-title">Is the child a Learner with Disability?</div>
                <div class="form-group1">
                <label for="learner-disability">Learner with Disability:</label>
                <input type="hidden" id="learner-disability" name="learner_disability" value="<?php echo $Enrollment['learner_with_disability']; ?>">
                <input type="text" value="<?php echo $Enrollment['learner_with_disability'] === 'yes' ? 'Yes' : 'No'; ?>" >

                </div>
                <div class="form-group1">
                    <label>Specify the type of disability:</label>
                    </div>
                    <div class="form-group">
                    <div>
                <input type="checkbox" name="disability[]" value="visual_impairment" <?php if (in_array("visual_impairment", $Enrollment)) echo "checked"; ?>> Visual Impairment
                <input type="checkbox" name="disability[]" value="hearing_impairment" <?php if (in_array("hearing_impairment", $Enrollment)) echo "checked"; ?>> Hearing Impairment
                <input type="checkbox" name="disability[]" value="learning_disability" <?php if (in_array("learning_disability", $Enrollment)) echo "checked"; ?>> Learning Disability
                <input type="checkbox" name="disability[]" value="intellectual_disability" <?php if (in_array("intellectual_disability", $Enrollment)) echo "checked"; ?>> Intellectual Disability
                <input type="checkbox" name="disability[]" value="blind" <?php if (in_array("blind", $Enrollment)) echo "checked"; ?>> Blind
                <br>
                <input type="checkbox" name="disability[]" value="autism_spectrum" <?php if (in_array("autism_spectrum", $Enrollment)) echo "checked"; ?>> Autism Spectrum Disorder
                <input type="checkbox" name="disability[]" value="emotional_behavioral" <?php if (in_array("emotional_behavioral", $Enrollment)) echo "checked"; ?>> Emotional-Behavioral Disorder
                <input type="checkbox" name="disability[]" value="orthopedic_physical" <?php if (in_array("orthopedic_physical", $Enrollment)) echo "checked"; ?>> Orthopedic/Physical Handicap
                <br>
                <input type="checkbox" name="disability[]" value="low_vision" <?php if (in_array("low_vision", $Enrollment)) echo "checked"; ?>> Low Vision
                <input type="checkbox" name="disability[]" value="speech_language" <?php if (in_array("speech_language", $Enrollment)) echo "checked"; ?>> Speech/Language Disorder
                <input type="checkbox" name="disability[]" value="cerebral_palsy" <?php if (in_array("cerebral_palsy", $Enrollment)) echo "checked"; ?>> Cerebral Palsy
                <input type="checkbox" name="disability[]" value="special_health" <?php if (in_array("special_health", $Enrollment)) echo "checked"; ?>> Special Health Problems/Chronic Disease
                <input type="checkbox" name="disability[]" value="multiple_disorder" <?php if (in_array("multiple_disorder", $Enrollment)) echo "checked"; ?>> Multiple Disorder
                <input type="checkbox" name="disability[]" value="cancer" <?php if (in_array("cancer", $Enrollment)) echo "checked"; ?>> Cancer
            </div>

                </div>
            </div>

           <!-- Address Section -->
<div class="form-section">
    <div class="section-title">Current Address</div>
    <div class="form-group1">
        <label for="current-address-house">House No.:</label>
        <input type="text" id="current-address-house" name="current_address_house" value="<?php echo $Enrollment['current_address_house_no'];?>">
        <label for="current-address-street">Street:</label>
        <input type="text" id="current-address-street" name="current_address_street" value="<?php echo $Enrollment['current_address_street'];?>">
        <label for="current-address-subdivision">Subdivision/Village:</label>
        <input type="text" id="current-address-subdivision" name="current_address_subdivision" value="<?php echo $Enrollment['current_address_subdivision'];?>">
        <br>
        <label for="current-address-barangay">Barangay:</label>
        <input type="text" id="current-address-barangay" name="current_address_barangay" value="<?php echo $Enrollment['current_address_barangay'];?>">
        <label for="current-address-city">Municipality/City:</label>
        <input type="text" id="current-address-city" name="current_address_city" value="<?php echo $Enrollment['current_address_municipality'];?>">
        <label for="current-address-province">Province:</label>
        <input type="text" id="current-address-province" name="current_address_province" value="<?php echo $Enrollment['current_address_province'];?>">
        <br>
        <label for="current-address-country">Country:</label>
        <input type="text" id="current-address-country" name="current_address_country" value="<?php echo $Enrollment['current_address_country'];?>">
        <label for="current-address-zip">Zip Code:</label>
        <input type="text" id="current-address-zip" name="current_address_zip" value="<?php echo $Enrollment['current_address_zip_code'];?>">
    </div>
</div>

<div class="form-section">
    <div class="section-title">Permanent Address</div>
    <div class="form-group1">
        <label for="same-as-current">Same with your current address?</label>
        <input type="checkbox" id="same-as-current" name="same_as_current" style="margin-left:20px; width:15px; height:15px;">
        <br><br>
        <label for="permanent-address-house">House No.:</label>
        <input type="text" id="permanent-address-house" name="permanent_address_house" value="<?php echo $Enrollment['permanent_address_house_no'];?>">
        <label for="permanent-address-street">Street:</label>
        <input type="text" id="permanent-address-street" name="permanent_address_street" value="<?php echo $Enrollment['permanent_address_street'];?>">
        <label for="permanent-address-subdivision">Subdivision/Village:</label>
        <input type="text" id="permanent-address-subdivision" name="permanent_address_subdivision" value="<?php echo $Enrollment['permanent_address_subdivision'];?>">
        <br>
        <label for="permanent-address-barangay">Barangay:</label>
        <input type="text" id="permanent-address-barangay" name="permanent_address_barangay" value="<?php echo $Enrollment['permanent_address_barangay'];?>">
        <label for="permanent-address-city">Municipality/City:</label>
        <input type="text" id="permanent-address-city" name="permanent_address_city" value="<?php echo $Enrollment['permanent_address_municipality'];?>">
        <label for="permanent-address-province">Province:</label>
        <input type="text" id="permanent-address-province" name="permanent_address_province" value="<?php echo $Enrollment['permanent_address_province'];?>">
        <br>
        <label for="permanent-address-country">Country:</label>
        <input type="text" id="permanent-address-country" name="permanent_address_country" value="<?php echo $Enrollment['permanent_address_country'];?>">
        <label for="permanent-address-zip">Zip Code:</label>
        <input type="text" id="permanent-address-zip" name="permanent_address_zip" value="<?php echo $Enrollment['permanent_address_zip_code'];?>">
    </div>
</div>
<br><br>

<!-- Parent/Guardian Information Section -->
<div class="form-section">
    <div class="section-title">Parent/Guardian's Information</div>
    <div class="form-group1">
        <label for="father-last-name">Father's Last Name:</label>
        <input type="text" id="father-last-name" name="father_last_name" value="<?php echo $Enrollment['father_last_name'];?>">
        <label for="father-first-name">Father's First Name:</label>
        <input type="text" id="father-first-name" name="father_first_name" value="<?php echo $Enrollment['father_first_name'];?>">
        <br>
        <label for="father-middle-name">Father's Middle Name:</label>
        <input type="text" id="father-middle-name" name="father_middle_name" value="<?php echo $Enrollment['father_middle_name'];?>">
        <label for="father-contact-number">Father's Contact Number:</label>
        <input type="text" id="father-contact-number" name="father_contact_number" value="<?php echo $Enrollment['father_contact_number'];?>">
    </div>
    <br>
    <div class="form-group1">
        <label for="mother-last-name">Mother's Maiden Last Name:</label>
        <input type="text" id="mother-last-name" name="mother_last_name" value="<?php echo $Enrollment['mother_maiden_last_name'];?>">
        <label for="mother-first-name">Mother's Maiden First Name:</label>
        <input type="text" id="mother-first-name" name="mother_first_name" value="<?php echo $Enrollment['mother_maiden_first_name'];?>">
        <br>
        <label for="mother-middle-name">Mother's Maiden Middle Name:</label>
        <input type="text" id="mother-middle-name" name="mother_middle_name" value="<?php echo $Enrollment['mother_maiden_middle_name'];?>">
        <label for="mother-contact-number">Mother's Contact Number:</label>
        <input type="text" id="mother-contact-number" name="mother_contact_number" value="<?php echo $Enrollment['mother_contact_number'];?>">
    </div>
    <br>
    <div class="form-group1">
        <label for="guardian-last-name">Legal Guardian's Last Name:</label>
        <input type="text" id="guardian-last-name" name="guardian_last_name" value="<?php echo $Enrollment['legal_guardian_last_name'];?>">
        <label for="guardian-first-name">Legal Guardian's First Name:</label>
        <input type="text" id="guardian-first-name" name="guardian_first_name" value="<?php echo $Enrollment['legal_guardian_first_name'];?>">
        <br>
        <label for="guardian-middle-name">Legal Guardian's Middle Name:</label>
        <input type="text" id="guardian-middle-name" name="guardian_middle_name" value="<?php echo $Enrollment['legal_guardian_middle_name'];?>">
        <label for="guardian-contact-number">Legal Guardian's Contact Number:</label>
        <input type="text" id="guardian-contact-number" name="guardian_contact_number" value="<?php echo $Enrollment['legal_guardian_contact_number'];?>">
    </div>
</div>
<br><br>

<!-- Returning Learner Section -->
<div class="form-section">
    <div class="section-title">For Returning Learner (Balik-Aral) and Those Who will Transfer/Move In</div>
    <div class="form-group1">
        <label for="last-grade-level">Last Grade Level Completed:</label>
        <input type="text" id="last-grade-level" name="last_grade_level" value="<?php echo $Enrollment['last_grade_level_completed'];?>">
        <label for="last-school-year">Last School Year Completed:</label>
        <input type="text" id="last-school-year" name="last_school_year" value="<?php echo $Enrollment['last_school_year_completed'];?>">
        <br>
        <label for="school-id">School ID:</label>
        <input type="text" id="school-id" name="school_id" value="<?php echo $Enrollment['school_id'];?>">
        <label for="last-school-attended">Last School Attended:</label>
        <input type="text" id="last-school-attended" name="last_school_attended" value="<?php echo $Enrollment['last_school_attended'];?>" style="width:45%;">
    </div>
</div>
<br><br>

<!-- Senior High School Section -->
<div class="form-section">
    <div class="section-title">For Learners in Senior High School</div>
    <div class="form-group1">
    <label for="semester">Semester:</label>
    <select id="semester" name="semester">
        <option value="1st" <?php echo ($Enrollment['semester'] == '1st') ? 'selected' : ''; ?>>1st</option>
        <option value="2nd" <?php echo ($Enrollment['semester'] == '2nd') ? 'selected' : ''; ?>>2nd</option>
    </select>
            
    <label for="track">Track:</label>
    <select id="track" name="track">
        <option value="Academic" <?php echo ($Enrollment['track'] == 'Academic') ? 'selected' : ''; ?>>Academic</option>
        <option value="Arts And Design" <?php echo ($Enrollment['track'] == 'Arts And Design') ? 'selected' : ''; ?>>Arts And Design</option>
    </select>

    <label for="strand">Strand:</label>
    <select id="strand" name="strand">
        <?php
        $sql = "SELECT strand_name FROM strand_tbl WHERE isActive = 1";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            // Loop through each row from the result and set the selected option if it matches
            while ($row = $result->fetch_assoc()) {
                $selected = ($row['strand_name'] == $Enrollment['strand']) ? 'selected' : '';
                echo '<option value="' . $row['strand_name'] . '" ' . $selected . '>' . $row['strand_name'] . '</option>';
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
                    <input type="checkbox" name="modality[]" value="modular_print" <?php if (in_array("modular_print", $Enrollment)) echo "checked"; ?>> Modular (Print)
                    <input type="checkbox" name="modality[]" value="online" <?php if (in_array("online", $Enrollment)) echo "checked"; ?>> Online
                    <input type="checkbox" name="modality[]" value="radio_based" <?php if (in_array("radio_based", $Enrollment)) echo "checked"; ?>> Radio-Based Instruction
                    <input type="checkbox" name="modality[]" value="blended" <?php if (in_array("blended", $Enrollment)) echo "checked"; ?>> Blended
                    <br>
                    <input type="checkbox" name="modality[]" value="modular_digital" <?php if (in_array("modular_digital", $Enrollment)) echo "checked"; ?>> Modular (Digital)
                    <input type="checkbox" name="modality[]" value="educational_television" <?php if (in_array("educational_television", $Enrollment)) echo "checked"; ?>> Educational Television
                    <input type="checkbox" name="modality[]" value="homeschooling" <?php if (in_array("homeschooling", $Enrollment)) echo "checked"; ?>> Homeschooling
                    </div>
                </div>
            </div>

            <!-- Agreement Section -->
            <div class="form-section">
                <div class="agreement-section">
                    <input type="checkbox" id="agreement" name="agreement" required>
                    <label for="agreement">Check this to Update</label>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="form-section submit-group">
                <input type="submit" value="Update" id="updatebtn" name="updatebtn" onclick="validateForm()">
            </div>
        </form>
    </div>
    <script>
    function validateForm() {
        var checkBox1 = document.getElementById("agreement");
        var updateButton = document.getElementById("updatebtn");
        
        if (!checkBox1.checked) {
            updateButton.disabled = true;
            updateButton.style.backgroundColor = "gray";
        } else {
            updateButton.disabled = false;
            updateButton.style.backgroundColor = "yellowgreen";

            updateButton.addEventListener("mouseenter", function() {
            updateButton.style.backgroundColor = "green"; 
            });

            updateButton.addEventListener("mouseleave", function() {
            updateButton.style.backgroundColor = "yellowgreen"; 
            });
            updateButton.disabled = false;
            updateButton.style.backgroundColor = "yellowgreen";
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
?>