<?php
session_start();
include 'db-connect.php';

if (!isset($_SESSION['employee_number'])) {
    header("Location: faculty_login.php?error=unauthorized_access");
    exit();
}

$employee_number = $_SESSION['employee_number'];
$school_year = isset($_SESSION['school_year']) ? $_SESSION['school_year'] : "";
$semester = isset($_SESSION['semester']) ? $_SESSION['semester'] : "";
$sql = "SELECT faculty_id, faculty_firstname, faculty_middlename, faculty_lastname, faculty_phone, faculty_address 
        FROM faculty_tbl WHERE employee_number = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $employee_number);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $faculty = $result->fetch_assoc();
    $faculty_id = $faculty['faculty_id'];
    $faculty_name = $faculty['faculty_firstname'] . ' ' . $faculty['faculty_middlename'] . ' ' . $faculty['faculty_lastname'];
    $faculty_phone = $faculty['faculty_phone'];
    $faculty_address = $faculty['faculty_address'];

} else {
    header("Location: faculty_login.php?error=faculty_not_found");
    exit();
}

$sql = "SELECT 
    es.enrollment_id,
    es.lrn,
    es.strand_id,
    es.curriculum_id,
    es.section_id,
    es.schedules_id,
    es.section_advisers_id,
    es.registration_date,
    e.last_name,
    e.first_name,
    e.middle_name,
    e.extension_name,
    e.current_address_barangay,
    e.current_address_municipality,
    e.current_address_province,
    st.strand_name,
    sec.section_name,
    es.grade_level,
    es.school_year,
    es.semester
FROM 
    enrolled_student_tbl AS es
JOIN 
    enrollment_tbl AS e ON es.lrn = e.lrn
JOIN 
    strand_tbl AS st ON es.strand_id = st.strand_id
JOIN 
    curriculum_tbl AS c ON es.curriculum_id = c.curriculum_id
JOIN 
    section_tbl AS sec ON es.section_id = sec.section_id
JOIN 
    schedules_tbl AS sch ON es.schedules_id = sch.schedules_id
JOIN 
    section_advisers_tbl AS sa ON es.section_advisers_id = sa.section_advisers_id
WHERE 
    es.section_id IN (
        SELECT section_id
        FROM section_advisers_tbl
        WHERE faculty_id = $faculty_id AND es.school_year = '$school_year' AND es.semester = '$semester'
    );

";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LSAL</title>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css">
    <link href="" rel="stylesheet" type="text/css">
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
            margin-top: 0px;
            margin-bottom: 1px;
            background-color: #BDD5E7;
            color: #1E3F66;
            box-sizing: border-box;
            border-radius: 10px;
            transition: all 0.5s ease;
            font-family: Roboto;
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

<?php include 'f_top-bar.php'; 
?>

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
    <a class="active" href=""><i class="bi bi-house"></i> Home</a>
    <ul class="nav flex-column">
        <li class="nav-item"><a class="" href="f_section_advisee.php"><i class="bi bi-people"></i> Advisee List<i class="badge bg-secondary"></i></a>
        <li class="nav-item"><a class="" href=""><i class="bi bi-upload"></i> Uploads<i class="fas fa-chevron-down arrow fa-xs"></i></a>
        <ul class="submenu">
            <li class="nav-item"><a class="" href="f_attendance.php"><i class="bi bi-calendar-check"></i> Attendance</a></li>
            <li class="nav-item"><a class="" href="f_student_corevalues.php"><i class="bi bi-check2-circle"></i> Core Values Assessments</a></li>
        </ul>
    </ul>
    <a class="" href="f_change_password.php"><i class="bi bi-lock"></i> Password</a>
    <a class="" href="faculty_logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="content">
<div class="container mt-2">
        <div class="card">
        <?php if ($result->num_rows > 0): ?>
            <?php while ($student = $result->fetch_assoc()): ?>
            <div class="card-header">
             <?php echo htmlspecialchars($student["grade_level"]); ?> - <?php echo htmlspecialchars($student["section_name"]); ?>
            </div>
<table class="table table-bordered table-sm table-hover">
                <thead class="table-active">
                <tr>
                <th>LRN</th>
                <th>Name</th>
                <th>Adress</th>
                <th>Semester</th>
                </tr>
                </thead>
                <tbody>
        <tr>
            <td><?php echo htmlspecialchars($student["lrn"]); ?></td>
            <td><?php echo htmlspecialchars($student["first_name"] . " " . $student["middle_name"] . " " . $student["last_name"] . " " . $student["extension_name"]); ?></td>
            <td><?php echo htmlspecialchars($student["current_address_barangay"] . " " . $student["current_address_municipality"] . " " . $student["current_address_province"]); ?></td>
            <td><?php echo htmlspecialchars($student["semester"]); ?></td>
        </tr>
    <?php endwhile; ?>
    <?php else: ?>
                <div class="card-header">
                    No Students Enrolled
                </div>
                <div class="card-body">
                    <p>No student enrolled in this section.</p>
                </div>
<?php endif; ?>
</tbody>
</div>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
