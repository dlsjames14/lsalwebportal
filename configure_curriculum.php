<?php
session_start();

if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit();
}

include 'db-connect.php';

if (!isset($_GET['id'])) {
    echo "No curriculum selected.";
    exit;
}

$curriculum_id = $_GET['id'];

$curriculum_sql = "SELECT curriculum_tbl.curriculum_name, curriculum_tbl.strand_id, curriculum_tbl.year_implemented, strand_tbl.strand_code 
                   FROM curriculum_tbl 
                   JOIN strand_tbl ON curriculum_tbl.strand_id = strand_tbl.strand_id 
                   WHERE curriculum_tbl.curriculum_id = $curriculum_id";
$curriculum_result = $conn->query($curriculum_sql);

if ($curriculum_result->num_rows == 0) {
    echo "Curriculum not found.";
    exit;
}

$curriculum = $curriculum_result->fetch_assoc();
$curriculum_name = $curriculum['curriculum_name'];
$strand_code = $curriculum['strand_code']; 
$year_implemented = $curriculum['year_implemented'];

$semesters = [
    'Grade 11 - 1st Semester' => '11_1st Semester',
    'Grade 11 - 2nd Semester' => '11_2nd Semester',
    'Grade 12 - 1st Semester' => '12_1st Semester',
    'Grade 12 - 2nd Semester' => '12_2nd Semester'
];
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
    }
    .card-header {
        background-color: #808080; 
        color: white;
        font-size: 18px;
        font-weight: bold;
    }
    .card-body {
        font-size: 18px;
    }
</style>
</head>
<body">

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
            <li class="nav-item"><a class="" href="users.php"><i class='bi bi-person-plus-fill'></i> Users</a></li>
            <li class="nav-item"><a class="" href="tracks_strands.php"><i class="bi bi-journal"></i> Strands</a></li>
            <li class="nav-item"><a class="" href="subjects.php"><i class="bi bi-book"></i> Subjects</a></li>
            <li class="nav-item"><a class="" href="faculty.php"><i class="bi bi-person-badge"></i> Faculty</a></li>
            <li class="nav-item"><a class="" href="rooms.php"><i class="bi bi-door-open"></i> Rooms</a></li>
            <li class="nav-item"><a class="" href="sections.php"><i class="bi bi-layout-text-sidebar"></i> Sections</a></li>
            <li class="nav-item"><a class="" href="core_values.php"><i class="bi bi-check2-circle"></i> Core Values</a></li>
        </ul>
    </ul>
    <ul class="nav flex-column">
        <li class="nav-item"><a class="" href=""><i class="bi bi-currency-exchange"></i> Student Fees <i class="fas fa-chevron-down arrow fa-xs"></i></a>
        <ul class="submenu">
            <li class="nav-item"><a class="" href="tuition_fee.php"><i class="bi-mortarboard"></i> Tuition Fee</a></li>
            <li class="nav-item"><a class="" href="miscellaneous.php"><i class="bi-journal-text"></i> Miscellaneous</a></li>
            <li class="nav-item"><a class="" href="accommodation.php"><i class="bi-house-door"></i> Accomodation</a></li>
        </ul>
    </ul>
    <ul class="nav flex-column">
        <li class="nav-item"><a class="" href=""><i class="bi bi-gear"></i> Setup<i class="fas fa-chevron-down arrow fa-xs"></i></a>
        <ul class="submenu">
            <li class="nav-item"><a class="" href="current_sem.php"><i class="bi bi-file-text"></i> Current Semester</a></li>
            <li class="nav-item"><a class="active" href=""><i class="bi bi-table"></i> Curriculum</a></li>
            <li class="nav-item"><a class="" href=""><i class="bi bi-calendar-event"></i> Schedules</a></li>
            <li class="nav-item"><a class="" href=""><i class="bi bi-person-plus"></i> Section Advisers</a></li>
        </ul>
    </ul>
    <ul class="nav flex-column">
        <li class="nav-item"><a class="" href=""><i class="bi bi-card-checklist"></i> Registrations<i class="fas fa-chevron-down arrow fa-xs"></i></a>
        <ul class="submenu">
            <li class="nav-item"><a class="" href="applicants.php"><i class="bi bi-file-person"></i> Applicants' List</a></li>
            <li class="nav-item"><a class="" href="enrolled_students.php"><i class="bi bi-journal-text"></i> Students' Registration</a></li>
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
    <a class="" href="a_change_password.php"><i class="bi bi-lock"></i> Password</a>
    <a class="" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="content">
<div class="container mt-12">
    <div class="row">
        <div class="col-md-12 text-end">
            <a href="curriculum.php" class="btn btn-secondary" title="List of Curricula" style="color: white; background: ; border: none;"><i class="bi bi-list fs-4"></i></a>
        </div>
    </div>
    <div class="row mt-3">
        <div class="col-md-4">
            <div class="card mb-3">
                <div class="card-header">
                    Curriculum Details
                </div>
                <div class="card-body">
                    <p>Strand: <strong><?php echo $strand_code; ?></strong></p> 
                    <p>Year Implemented: <strong><?php echo $year_implemented; ?></strong></p>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <?php foreach ($semesters as $semester_name => $semester_key): ?>
                <div class="card mb-3">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span><?php echo $semester_name; ?></span>
                        <a href="select_curriculum_subjects.php?id=<?php echo $curriculum_id; ?>&semester=<?php echo urlencode($semester_key); ?>" class="btn btn-secondary btn-sm" style="background-color: #528AAE; color: white;">Select Subjects</a>
                    </div>
                    <div class="card-body">
                        <table class="table rounded-table table-bordered table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Code</th>
                                    <th>Name</th>
                                    <th>Type</th>
                                    <th>Pre Requisite(s)</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                                    list($grade, $semester_name) = explode('_', $semester_key, 2);
                                    $grade_level = ($grade == '11') ? 11 : 12;

                                    $subjects_sql = "SELECT curriculum_subjects.curriculum_subject_id, subject_tbl.subject_code, subject_tbl.subject_name, subject_tbl.subject_type 
                                                     FROM curriculum_subjects 
                                                     JOIN subject_tbl ON curriculum_subjects.subject_id = subject_tbl.subject_id 
                                                     WHERE curriculum_subjects.curriculum_id = $curriculum_id 
                                                     AND curriculum_subjects.grade_level = $grade_level
                                                     AND curriculum_subjects.semester = '$semester_name'";
                                    $subjects_result = $conn->query($subjects_sql);

                                    if ($subjects_result->num_rows > 0) {
                                        while($row = $subjects_result->fetch_assoc()) {
                                            // ifefetch ang prerequisites for this subject
                                            $prereq_sql = "SELECT pr.pr_id, subject_tbl.subject_code, subject_tbl.subject_name 
                                                           FROM prereq_tbl pr 
                                                           JOIN subject_tbl ON pr.prereq_id = subject_tbl.subject_id 
                                                           WHERE pr.curriculum_subject_id = {$row['curriculum_subject_id']}";
                                            $prereq_result = $conn->query($prereq_sql);
                                            $prereq_subjects = [];
                                            while ($prereq_row = $prereq_result->fetch_assoc()) {
                                            // subject name anf mastore instead of the code
                                                $prereq_subjects[] = $prereq_row['subject_name'];
                                            }
                                            $prereqs = !empty($prereq_subjects) ? implode(', ', $prereq_subjects) : 'None';
                                            
                                            echo "<tr>
                                                    <td>{$row['subject_code']}</td>
                                                    <td>{$row['subject_name']}</td>
                                                    <td>{$row['subject_type']}</td>
                                                    <td>{$prereqs}</td>
                                                    <td>
                                                        <a href='select_prerequisite_subjects.php?curriculum_subject_id={$row['curriculum_subject_id']}&semester_name={$semester_name}&return_url=" . urlencode($_SERVER['REQUEST_URI']) . "' 
                                                            class='btn btn-secondary btn-sm' style='background-color: #528AAE; color: white; font-size: 14px;'>
                                                            Pre Requisite
                                                        </a>
                                                    </td>
                                                  </tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='5'>No data available in table.</td></tr>";
                                    }
                                    ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>