<?php
session_start();

if (!isset($_SESSION['employee_number'])) {
    header("Location: faculty_login.php?error=unauthorized_access");
    exit();
}
include 'db-connect.php';

$section_id = $_GET['section_id'];
$core_value_id = $_GET['core_value_id'];
$quarter = $_GET['quarter'];

$core_value = $conn->query("SELECT behavioral_statement FROM core_values_tbl WHERE core_value_id = $core_value_id")->fetch_assoc();
$section = $conn->query("SELECT s.section_name, st.strand_name FROM section_tbl s JOIN strand_tbl st ON s.strand_id = st.strand_id WHERE s.section_id = $section_id")->fetch_assoc();

$current_sem = $conn->query("SELECT school_year, semester FROM current_sem_tbl LIMIT 1")->fetch_assoc();
$current_school_year = $current_sem['school_year'];
$current_semester = $current_sem['semester'];

// Check if LRN is set to edit remarks
$lrn = isset($_GET['lrn']) ? $_GET['lrn'] : null;
$student_name = '';
$remarks = '';
$edit_mode = false; 

// Fetch student details and remarks if LRN is provided for editing
if ($lrn) {
    $student_query = $conn->query("
        SELECT 
            e.lrn, 
            CONCAT(e.first_name, ' ', e.middle_name, ' ', e.last_name, ' ', e.extension_name) AS student_name,
            scv.quarter{$quarter}_remarks AS remarks
        FROM enrolled_student_tbl es
        JOIN enrollment_tbl e ON e.lrn = es.lrn
        LEFT JOIN student_core_values_tbl scv ON scv.enrollment_id = es.enrollment_id 
            AND scv.core_value_id = $core_value_id
        WHERE e.lrn = '$lrn'
            AND es.school_year = '$current_school_year' 
            AND es.semester = '$current_semester'
    ");
    $student = $student_query->fetch_assoc();

    if ($student) {
        $student_name = $student['student_name'];
        $remarks = $student['remarks'];
        $edit_mode = true; // Set to edit mode if LRN is provided
    }
}

$students = $conn->query("
    SELECT 
        e.lrn, 
        CONCAT(e.first_name, ' ', e.middle_name, ' ', e.last_name, ' ', e.extension_name) AS student_name, 
        scv.quarter{$quarter}_remarks AS remarks
    FROM enrolled_student_tbl es
    JOIN enrollment_tbl e ON e.lrn = es.lrn
    LEFT JOIN student_core_values_tbl scv ON scv.enrollment_id = es.enrollment_id 
        AND scv.core_value_id = $core_value_id
    WHERE es.section_id = $section_id
        AND es.school_year = '$current_school_year' 
        AND es.semester = '$current_semester'
");

$student_count = $students->num_rows; // Check how many students were found
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <title>LSAL</title>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css">
    <link href=".css" rel="stylesheet" type="text/css">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="bootstrap-icons-1.11.1/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css">
    <style>
        body {
            background-color: #F5FBFF;
            font-family: Roboto;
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
        .top-bar .title {
            display: flex;
            flex-direction: column;
            justify-content: center;
            margin-left: 280px;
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
        .table { 
            font-size: 18px; 
            vertical-align: middle;
        }
        th {
            height: 50px; 
            vertical-align: middle; 
            font-weight: normal;
        }
        .card-header {
            background-color: #808080; 
            color: white;
            font-size: 18px;
            font-weight: bold;
        }
        .card-body {
            font-size: 17px;
        }
    </style>
</head>
<body>

<?php include 'f_top-bar.php'; ?>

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
    <a class="" href="f_index.php"><i class="bi bi-house"></i> Home</a>
    <ul class="nav flex-column">
        <li class="nav-item"><a class="" href=""><i class="bi bi-upload"></i> Uploads<i class="fas fa-chevron-down arrow fa-xs"></i></a>
        <ul class="submenu">
            <li class="nav-item"><a class="" href="f_attendance.php"><i class="bi bi-calendar-check"></i> Attendance</a></li>
            <li class="nav-item"><a class="active" href=""><i class="bi bi-check2-circle"></i> Core Values Assessments</a></li>
        </ul>
    </ul>
    <a class="" href="f_change_password.php"><i class="bi bi-lock"></i> Password</a>
    <a class="" href="faculty_logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="content">
    <div class="container mt-12">
        <div class="row">
            <div class="col-md-12 text-end mb-3">
                <a href="f_student_corevalues.php" class="btn btn-secondary" title="Core Values Query Form" style="color: white; background: ; border: none;"><i class="bi bi-check2-circle fs-4"></i></a>
            </div>
        </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="card mb-3">
                        <div class="card-header">Core Values Form</div>
                        <div class="card-body">
                            <form action="f_update_remarks.php" method="POST">
                                <input type="hidden" name="core_value_id" value="<?php echo $core_value_id; ?>">
                                
                                <div class="mb-3">
                                    <label class="form-label">Core Value</label>
                                    <input type="text" class="form-control" value="<?php echo $core_value['behavioral_statement']; ?>" readonly>
                                </div>
                                <!-- Hidden Inputs -->
                                <input type="hidden" name="core_value_id" value="<?php echo $core_value_id; ?>">
                                <input type="hidden" name="section_id" value="<?php echo $section_id; ?>">
                                <input type="hidden" name="quarter" value="<?php echo $quarter; ?>">

                                <!-- Student LRN Field -->
                                <div class="mb-3">
                                    <label for="lrn" class="form-label">LRN</label>
                                    <input type="text" id="lrn" name="lrn" class="form-control" value="<?php echo $lrn; ?>" readonly>
                                </div>

                                <!-- Student Name Field -->
                                <div class="mb-3">
                                    <label for="student_name" class="form-label">Name</label>
                                    <input type="text" id="student_name" name="student_name" class="form-control" value="<?php echo $student_name; ?>" readonly>
                                </div>

                                <!-- Remarks Dropdown -->
                                <div class="mb-3">
                                    <label for="remarks" class="form-label">Remarks</label>
                                    <select name="remarks" id="remarks" class="form-select" required <?php echo !$edit_mode ? '' : ''; ?>>
                                        <option value="AO" <?php echo ($remarks == 'AO') ? 'selected' : ''; ?>>AO</option>
                                        <option value="SO" <?php echo ($remarks == 'SO') ? 'selected' : ''; ?>>SO</option>
                                        <option value="RO" <?php echo ($remarks == 'RO') ? 'selected' : ''; ?>>RO</option>
                                        <option value="NO" <?php echo ($remarks == 'NO') ? 'selected' : ''; ?>>NO</option>
                                    </select>
                                </div>

                                <!-- Update Button (Visible only in Edit mode) -->
                                <?php if ($edit_mode): ?>
                                    <div class="mb-3">
                                        <button type="submit" class="btn btn-primary w-100">Update</button>
                                    </div>
                                <?php endif; ?>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card mb-3">
                        <div class="card-header">Student Core Value (Section: <?php echo $section['section_name']; ?> Strand: <?php echo $section['strand_name']; ?> Quarter: <?php echo $quarter; ?>)</div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>Name</th>
                                        <th>Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php
                                if ($student_count > 0) {
                                    // Loop through and display students if any
                                    while ($row = $students->fetch_assoc()) {
                                        $remarks = $row['remarks'] ? $row['remarks'] : '';
                                        echo "<tr>
                                                <td>
                                                    <a href='f_upload_corevalues.php?lrn={$row['lrn']}&core_value_id={$core_value_id}&quarter={$quarter}&section_id={$section_id}' class='btn btn-primary' style='color: green; background: none; border: none;'><i class='bi bi-pencil-fill'></i></a>
                                                </td>
                                                <td>{$row['student_name']}</td>
                                                <td>{$remarks}</td>
                                            </tr>";
                                    }
                                } else {
                                    // Display message if no students are found or if school year/semester don't match
                                    echo "<tr><td colspan='3' class='text-center'>No student registered in this section.</td></tr>";
                                }
                                ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
