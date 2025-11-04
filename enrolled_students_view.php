<?php
session_start();
include("db-connect.php");
if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit();
}
$id = isset($_GET['id']) ? $_GET['id'] : '';

$sql1 = "SELECT * FROM enrolled_student_tbl WHERE enrollment_id = $id;";
$result1 = $conn->query($sql1);

if ($result1->num_rows == 1) {
    $row = $result1->fetch_assoc();
    $est_curriculum_id = $row['curriculum_id'];
    $est_grade_level = $row['grade_level'];
    $est_section_id = $row['section_id'];

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<title>LSAL</title>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css">
<link href="" rel="stylesheet" type="text/css">
<link href="css/bootstrap.min.css" rel="stylesheet">
<link href="bootstrap-icons-1.11.1/bootstrap-icons.min.css " rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.0/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css">
<style>
    body {
        background-color: #F5FBFF;
    }
    .top-bar {
        background-color: #1E3F66;
        height: 90px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: white;
        font-size: 30px;
        font-weight: bold;
        padding: 0 20px;
    }
    .top-bar .username {
        font-size: 20px;
        font-weight: bold;
    }
    .top-right-info {
        position: absolute;
        top: 50px;
        right: 20px;
        color: white;
        font-size: 18px;
    }
    .sidebar {
        height: 100%;
        width: 295px;
        position: fixed;
        top: 0px;
        left: 0;
        background-color: #528AAE;
        padding: 166px 0;
        transition: all 0.5s ease;
    }
    .sidebar a {
        padding: 13px 30px;
        text-align: left;
        text-decoration: none;
        font-size: 18px;
        color: white;
        display: block;
    }
    .sidebar a:hover {
        background-color: #BDD5E7;
        box-sizing: border-box;
        border-radius: 10px;
        transition: all 0.5s ease;
        color: #1E3F66;
    }
    .sidebar a.active {
        margin-top: 10px;
        margin-bottom: 10px;
        background-color: #BDD5E7;
        color: #1E3F66;
        box-sizing: border-box;
        border-radius: 10px;
        transition: all 0.5s ease;
    }
    .logo {
        background: url(images/schoollogo.png); 
        position: absolute; 
        width: 120px;
        height: 120px;
        top: 35px ; 
        left: 80px;
        background-repeat: no-repeat;
        background-size: cover; 
        background-position: center; 
    }
    .submenu {
        display: none;
        list-style: none; 
        padding-left: 0; 
    }
    .nav-item:hover .submenu {
        display: block;
    }
    .arrow {
        margin-left: 15px;
    }
    .arrow i {
        font-size: 0.8rem; 
    }
    .content {
        margin-left: 260px;
        padding: 20px;
    }
    .card-header {
        background-color: #808080; 
        color: white;
        font-size: 18px;
        font-weight: bold;
    }
    /*new style*/
    .navbutton {
        position: relative;
        height: 30px;
        background-color: yellowgreen;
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
        height: 30px;
        background-color: yellowgreen;
        font-size: 12pt;
        font-weight: bolder;
        font-family: Arial, sans-serif;
        color: #fff;
        border: 1px solid blue;
        top: -487px;
        left: 1100px;
    }
    .navbutton1:hover {
        background-color: grey;
    }
    .table { 
        font-size: 18px; 
        vertical-align: middle;
    }
    th {
        height: 45px; 
        vertical-align: middle; 
    }
</style>
</head>
<body>

<?php include 'top-bar.php'; ?>

<?php
include 'db-connect.php';
$school_year = isset($_SESSION['school_year']) ? $_SESSION['school_year'] : "";
$semester = isset($_SESSION['semester']) ? $_SESSION['semester'] : "";
?>
<div class="top-right-info">
    School Year: <strong><?php echo htmlspecialchars($school_year); ?></strong>
    Semester: <strong><?php echo htmlspecialchars($semester); ?></strong>
</div>

<div class="sidebar">
<div class="logo"></div>
    <a class="" href="index.php"><i class="bi bi-house"></i> Home</a>
    <ul class="nav flex-column">
        <li class="nav-item"><a class="" href=""><i class="bi bi-grid-3x3-gap"></i> Manage <i class="fas fa-chevron-down arrow fa-xs"></i></a>
        <ul class="submenu">
            <li class="nav-item"><a class="" href="users.php"><i class="bi bi-file-text"></i>Users</a></li>
            <li class="nav-item"><a class="" href="tracks_strands.php"><i class="bi bi-journal"></i> Strands</a></li>
            <li class="nav-item"><a class="" href="subjects.php"><i class="bi bi-book"></i> Subjects</a></li>
            <li class="nav-item"><a class="" href="faculty.php"><i class="bi bi-person-badge"></i> Faculty</a></li>
            <li class="nav-item"><a class="" href="rooms.php"><i class="bi bi-door-open"></i> Rooms</a></li>
            <li class="nav-item"><a class="" href="sections.php"><i class="bi bi-layout-text-sidebar"></i> Sections</a></li>
            <li class="nav-item"><a class="" href="core_values.php"><i class="bi bi-check2-circle"></i> Core Values</a></li>
            <li class="nav-item"><a class="" href="tuition_fee.php"><i class="bi-mortarboard"></i> Tuition Fee</a></li>
            <li class="nav-item"><a class="" href="miscellaneous.php"><i class="bi-journal-text"></i> Miscellaneous</a></li>
            <li class="nav-item"><a class="" href="accommodation.php"><i class="bi-house-door"></i> Accomodation</a></li>
        </ul>
    </ul>
    <ul class="nav flex-column">
        <li class="nav-item"><a class="" href=""><i class="bi bi-gear"></i> Setup<i class="fas fa-chevron-down arrow fa-xs"></i></a>
        <ul class="submenu">
            <li class="nav-item"><a class="" href="current_sem.php"><i class="bi bi-file-text"></i> Current Semester</a></li>
            <li class="nav-item"><a class="" href="curriculum.php"><i class="bi bi-table"></i> Curriculum</a></li>
            <li class="nav-item"><a class="" href="schedules.php"><i class="bi bi-calendar-event"></i> Schedules</a></li>
            <li class="nav-item"><a class="" href="section_advisers.php"><i class="bi bi-person-plus"></i> Section Advisers</a></li>
            <li class="nav-item"><a class="" href="student_fees.php"><i class="bi bi-currency-exchange"></i> Student Fees</a></li>
        </ul>
    </ul>
    <ul class="nav flex-column">
        <li class="nav-item"><a class="" href=""><i class="bi bi-card-checklist"></i> Registrations<i class="fas fa-chevron-down arrow fa-xs"></i></a>
        <ul class="submenu">
            <li class="nav-item"><a class="" href="applicants.php"><i class="bi bi-file-person"></i> Applicants' List</a></li>
            <li class="nav-item"><a class="active" href="enrolled_students.php"><i class="bi bi-journal-text"></i> Students' Registration</a></li>
            <li class="nav-item"><a class="" href="enrollment_tbl.php"><i class="bi bi-person-circle"></i> Students' List</a></li>
        </ul>
    </ul>
    <ul class="nav flex-column">
    <li class="nav-item"><a class="" href=""><i class="bi bi-upload"></i> Uploads<i class="fas fa-chevron-down arrow fa-xs"></i></a>
        <ul class="submenu">
            <li class="nav-item"><a class="" href="attendance.php"><i class="bi bi-calendar-check"></i> Attendance</a></li>
            <li class="nav-item"><a class="" href="student_corevalues.php"><i class="bi bi-check2-circle"></i> Core Values Assessments</a></li>
        </ul>
    </ul>
    </ul>
    <a class="" href="a_change_password.php"><i class="bi bi-lock"></i> Password</a>
    <a class="" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="content">
    <div class="container mt-12">
        <div class="row">
            <div class="col-md-12 text-end">
                <a href="enrolled_students.php" class="btn btn-secondary" title="List of Students" style="color: white; background: ; border: none; margin-bottom: 15px;"><i class="bi bi-list fs-4"></i></a>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                Student Data
            </div>
            <div class="card-body">
            <?php
            // Fetch the LRN from the GET request
            $lrn = $_GET["lrn"];

            // Query to get enrollment data based on the LRN
            $sql = "SELECT * FROM `enrollment_tbl` WHERE lrn='" . $lrn . "'";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                echo "<table class='table rounded-table table-bordered table-sm table-hover'>
                        <thead>
                        <tr><th>Field</th><th>Details</th></tr>
                        </thead>
                        <tbody>";

                // Fetch the enrollment record
                while ($row = $result->fetch_assoc()) {
                    $strand = htmlspecialchars($row["strand"]); // Get the strand value
                    $first_name = htmlspecialchars($row["first_name"]);
                    $middle_name = htmlspecialchars($row["middle_name"]);
                    $last_name = htmlspecialchars($row["last_name"]);
                    $extension_name = htmlspecialchars($row["extension_name"]);
                    echo "<tr><th>Name</th><td>".$row["first_name"] . " " . $row["middle_name"] . " " . $row["last_name"] . " " . $row["extension_name"]."</td></tr>";
                    echo "<tr><th>LRN</th><td>" . htmlspecialchars($row["lrn"]) . "</td></tr>";
                    echo "<tr><th>Strand</th><td>" . $strand . "</td></tr>";
                }
                echo "</tbody></table>";
            }
            ?>
            <!-- New form inside the table -->
            <form method="POST" action="">
    <table class='table rounded-table table-bordered table-sm table-hover'>
        <tbody>
            <tr>
                <th>Curriculum</th>
                <td>
                <select id="curriculum" name="curriculum" disabled >
                    <?php
                    // Fetch curriculum options dynamically
                    $curriculum_sql = "
                        SELECT curriculum_tbl.curriculum_id, curriculum_tbl.curriculum_name, strand_tbl.strand_id
                        FROM enrollment_tbl
                        JOIN strand_tbl ON '$strand' = strand_tbl.strand_name
                        JOIN curriculum_tbl ON strand_tbl.strand_id = curriculum_tbl.strand_id
                        WHERE strand_tbl.isActive = 1 
                        AND curriculum_tbl.isActive = 1
                        GROUP BY curriculum_tbl.curriculum_id, strand_tbl.strand_id;
                    ";
                    $curriculum_result = $conn->query($curriculum_sql);
                    
                    if ($curriculum_result->num_rows > 0) {
                        while ($curriculum_row = $curriculum_result->fetch_assoc()) {
                            // Set the 'selected' attribute if the curriculum ID matches $est_curriculum_id
                            $selected = (isset($est_curriculum_id) && $est_curriculum_id == $curriculum_row['curriculum_id']) ? 'selected' : '';
                            echo '<option value="' . $curriculum_row['curriculum_id'] . '" ' . $selected . '>' . $curriculum_row['curriculum_name'] . '</option>';
                        }
                    } else {
                        echo '<option value="">No curriculum available</option>';
                    }
                    ?>
                </select>
                <input type="hidden" name="curriculum" value="<?php echo isset($est_curriculum_id) ? $est_curriculum_id : ''; ?>">
                </td>
            </tr>
            <tr>
                <th>Grade</th>
                <td>
                <select id="grade_level" name="grade_level" disabled >
                    <option value="11" <?php echo (isset($est_grade_level) && $est_grade_level == '11') ? 'selected' : ''; ?>>11</option>
                    <option value="12" <?php echo (isset($est_grade_level) && $est_grade_level == '12') ? 'selected' : ''; ?>>12</option>
                </select>
                <input type="hidden" name="grade_level" value="<?php echo isset($est_grade_level) ? $est_grade_level : ''; ?>">
                </td>
            </tr>
            <tr>
                <th>Section</th>
                <td>
                <select id="section" name="section" disabled>
                    <?php
                    $grade_level = isset($_POST['grade_level']) ? $_POST['grade_level'] : 11; // Default to 11 if not set
                    $section_sql = "
                        SELECT section_tbl.* 
                        FROM section_tbl
                        JOIN strand_tbl ON section_tbl.strand_id = strand_tbl.strand_id
                        WHERE section_tbl.grade_level = $grade_level AND strand_tbl.strand_name = '$strand'
                    ";

                    $section_result = $conn->query($section_sql);
                    
                    if ($section_result->num_rows > 0) {
                        while ($section_row = $section_result->fetch_assoc()) {
                            // Set the 'selected' attribute if the section ID matches $est_section_id
                            $selected = (isset($est_section_id) && $est_section_id == $section_row['section_id']) ? 'selected' : '';
                            echo '<option value="' . $section_row['section_id'] . '" ' . $selected . '>' . $section_row['section_name'] . '</option>';
                        }
                    } else {
                        echo '<option value="">No section available</option>';
                    }
                    ?>
                </select>

                <input type="hidden" name="section" value="<?php echo isset($est_section_id) ? $est_section_id : ''; ?>">


                </td>
            </tr>
            <tr>
                <th>Semester</th>
                <td>
                <select id="semester" name="semester" disabled>
                    <option value="<?php echo $semester; ?>" selected><?php echo $semester; ?></option>
                    </select>
                    <input type="hidden" name="semester" value="<?php echo $semester; ?>">
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <button class="navbutton" id="loadsections" name="loadsections" type="submit"  style="display: none;">Load Sections</button>
                </td>
            </tr>
        </tbody>
    </table>
    <input type="hidden" name="strand" value="<?php echo $strand; ?>">
    
    <!-- Enroll button moved inside the form -->
    <button class="navbutton1" name="enroll" type="submit"  style="display: none;">Register Student</button>
</form>

<!-- Update the PHP block to handle form submission -->
<div class="card-header">
                Subjects to Enroll
            </div>
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['loadsections'])) {
        $curriculum_id = $_POST['curriculum'];
                $grade_level = $_POST['grade_level'];
                $semester = $_POST['semester'];
                $section = $_POST['section'];

                // Fetch subjects based on selected curriculum, grade level, and semester
                $sql = "SELECT * FROM `curriculum_subjects` WHERE curriculum_id = ? AND grade_level = ? AND semester = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("iis", $curriculum_id, $grade_level, $semester);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    echo "<table class='table rounded-table table-bordered table-sm table-hover'>
                            <thead><tr><th>Code</th><th>Name</th></tr></thead>
                            <tbody>";

                    while ($row = $result->fetch_assoc()) {
                        // Fetch the subject details
                        $subject_sql = "SELECT * FROM subject_tbl WHERE subject_id = " . $row["subject_id"];
                        $subject_result = $conn->query($subject_sql);
                        if ($subject_result->num_rows > 0) {
                            while ($subject_row = $subject_result->fetch_assoc()) {
                        echo "<tr><td>".$subject_row["subject_code"]."</td><td>";
                                echo $subject_row['subject_name'];
                            }
                        } else {
                            echo "No subjects available";
                        }
                        echo "</td></tr>";
                    }

                    echo "</tbody></table>";
                } else {
                    echo "<p>No subjects available for the selected criteria.</p>";
                }

            }
        

            ?>
            </div>
            <div class="card-header">
                Subject Schedules
            </div>
            <div class="card-body">
            <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['loadsections'])) {
                $section = $_POST['section'];
                $curriculum_id = $_POST['curriculum'];
                $schedules_sql = "SELECT * FROM schedules_tbl WHERE section_id = $section";
                $schedules_result = $conn->query($schedules_sql);
                
                if ($schedules_result->num_rows > 0) {
                    $row = $schedules_result->fetch_assoc();
                    
             $schedules_id = $row['schedules_id'];    

            $sql1 = "SELECT * FROM schedules_subject_tbl WHERE schedules_id = $schedules_id";
            $result1 = $conn->query($sql1);   

            if ($result1->num_rows > 0) { 
                echo "<table class='table rounded-table table-bordered table-sm table-hover'>
                        <thead><tr><th>Subject</th><th>Teacher</th><th>Schedules</th><th>Schedule Time</th><th>Room</th></tr></thead>
                        <tbody>";
                
                // Fetch schedule data once (move this outside of the loop)
                $schedule_for_registration_sql = "
                    SELECT 
                        ss.schedule_days,
                        ss.schedule_time,
                        f.faculty_firstname,
                        f.faculty_middlename,
                        f.faculty_lastname,
                        r.room_name,
                        s.subject_name
                    FROM 
                        schedules_subject_tbl AS ss
                    JOIN 
                        faculty_tbl AS f ON ss.faculty_id = f.faculty_id
                    JOIN 
                        room_tbl AS r ON ss.room_id = r.room_id
                    JOIN 
                        curriculum_subjects AS cs ON ss.curriculum_subject_id = cs.curriculum_subject_id
                    JOIN 
                        subject_tbl AS s ON cs.subject_id = s.subject_id
                    JOIN 
                        schedules_tbl AS st ON ss.schedules_id = st.schedules_id
                    WHERE 
                        ss.school_year = '$school_year' 
                        AND ss.semester = '$semester'
                        AND st.curriculum_id = '$curriculum_id'
                ";
                                
                $schedule_for_registration = $conn->query($schedule_for_registration_sql);
            
                if ($schedule_for_registration->num_rows > 0) {
                    while ($row1 = $result1->fetch_assoc()) {
                        // Now echo the data for each row1 from result1
                        while ($schedule_for_registration_row = $schedule_for_registration->fetch_assoc()) {
                            echo "<tr>
                                    <td>{$schedule_for_registration_row['subject_name']}</td>
                                    <td>
                                        {$schedule_for_registration_row['faculty_firstname']} 
                                        {$schedule_for_registration_row['faculty_middlename']} 
                                        {$schedule_for_registration_row['faculty_lastname']}
                                    </td>
                                    <td>{$schedule_for_registration_row['schedule_days']}</td>
                                    <td>{$schedule_for_registration_row['schedule_time']}</td>
                                    <td>{$schedule_for_registration_row['room_name']}</td>
                                  </tr>";

                        }
                    }
                }
            
                echo "</tbody></table>";
            } else {
                echo "<p>No subjects available for the selected criteria.</p>";
            }          
}
}

    ?>
    </div>
    <div class="card-header">
        Account Summary
    </div>
    <div class="card-body">
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['loadsections'])) {
        
    // Query for the tuition_fee_tbl
    $sql1 = "SELECT 
    sft.student_fee_id,
    sft.code_name,
    sft.tuition_fee_id,
    tft.tuition_fee_particulars,
    tft.tuition_fee_amount,
    tft.tuition_fee_arrangement,
    sft.miscellaneous_id,
    mt.miscellaneous_particulars,
    mt.miscellaneous_amount,
    mt.miscellaneous_arrangement,
    sft.accommodation_id,
    at.accommodation_particulars,
    at.accommodation_amount,
    at.accommodation_arrangement,
    sft.year_implemented,
    sft.isActive
FROM 
    student_fee_tbl sft
LEFT JOIN 
    tuition_fee_tbl tft 
ON 
    sft.tuition_fee_id = tft.tuition_fee_id
LEFT JOIN 
    miscellaneous_tbl mt 
ON 
    sft.miscellaneous_id = mt.miscellaneous_id
LEFT JOIN 
    accommodation_tbl at 
ON 
    sft.accommodation_id = at.accommodation_id
WHERE 
    sft.isActive = 1;
";

    $result1 = $conn->query($sql1);

    if ($result1->num_rows > 0 ) { 
        echo "<table class='table rounded-table table-bordered table-sm table-hover'>
                <thead><tr><th>Particulars</th><th>Ammount</th><th>Arrangement</th></tr></thead>
                <tbody>";

                while ($row1 = $result1->fetch_assoc()) {
                    echo "<tr><td>{$row1['tuition_fee_particulars']}</td><td>{$row1['tuition_fee_amount']}</td> <td>{$row1['tuition_fee_arrangement']}</td></tr>";
                    echo "<tr><td>{$row1['miscellaneous_particulars']}</td><td>{$row1['miscellaneous_amount']}</td> <td>{$row1['miscellaneous_arrangement']}</td></tr>";
                    echo "<tr><td>{$row1['accommodation_particulars']}</td><td>{$row1['accommodation_amount']}</td> <td>{$row1['accommodation_arrangement']}</td></tr>";
                }

        echo "</tbody></table>";
    } else {
        echo "<p>No subjects available for the selected criteria.</p>";
    }

}
    
    
    
    if (isset($_POST['enroll'])) {
        // Get form data
        $section = $_POST['section'];
        $sql2 = "SELECT strand_id FROM section_tbl WHERE section_id = '$section'";
        $result2 = $conn->query($sql2);
        
        if ($result2->num_rows > 0) {
            $row = $result2->fetch_assoc();
            $strand_id = $row['strand_id'];
        }
        $schedules_sql = "
    SELECT s.*, sa.*
    FROM schedules_tbl s
    JOIN section_advisers_tbl sa ON s.section_id = sa.section_id
    WHERE s.section_id = $section
    AND s.school_year = '$school_year'
    AND s.semester = '$semester'
    AND sa.school_year = '$school_year'
    AND sa.semester = '$semester'
";

                $schedules_result = $conn->query($schedules_sql);
                if ($schedules_result->num_rows > 0) {
                    $row = $schedules_result->fetch_assoc();
                    $schedules_id = $row['schedules_id'];
                    $section_advisers_id = $row['section_advisers_id'];
                } else {
                    echo "<script>
                    alert('No section advisers found and schedule for the selected curriculum, section, school year, and semester.');
                    document.getElementById('yourFormId').submit(); // Resubmit the form
                    window.history.back(); // Navigate back after form submission
                  </script>";            
                    exit();
                }
        $lrn = $_GET['lrn']; // Use GET data as it's not included in the POST form
        $id = $_GET['id'];
        $curriculum_id = $_POST['curriculum'];
        $grade_level = $_POST['grade_level'];
        
        $sql2 = "SELECT student_fee_id FROM student_fee_tbl WHERE isActive = 1";
        $result2 = $conn->query($sql2);
        
        if ($result2->num_rows > 0) {
            $row = $result2->fetch_assoc();
            $student_fee_id = $row['student_fee_id'];
        }



        // Prepare and execute the insert query
        $sql = "UPDATE enrolled_student_tbl 
        SET lrn = ?, strand_id = ?, curriculum_id = ?, section_id = ?, section_advisers_id = ?, schedules_id = ?, student_fee_id = ?, grade_level = ?, school_year = ?, semester = ?
        WHERE enrollment_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssssssss", $lrn, $strand_id, $curriculum_id, $section, $section_advisers_id, $schedules_id, $student_fee_id, $grade_level, $school_year, $semester, $id);
        if ($stmt->execute()) {
            echo "<script>
                    alert('Student enrollment updated successfully!');
                  </script>";
        } else {
            echo "<script>
                    alert('Error updating student: " . $stmt->error . "');
                  </script>";
        }
        $stmt->close();
}
}


$conn->close();
?>
                
    </div>
</div>
<script type="text/javascript">
    // Check if the page has already been processed (form submitted)
    if (<?php echo isset($_POST['loadsections']) ? 'true' : 'false'; ?>) {
        // Disable the button after the form is submitted
        document.getElementById('loadsections').disabled = true;
    } else {
        // Trigger the button click automatically when the page loads (only if not submitted)
        window.onload = function() {
            document.getElementById('loadsections').click();
        };
    }
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>