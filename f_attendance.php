<?php
session_start();

if (!isset($_SESSION['employee_number'])) {
    header("Location: faculty_login.php?error=unauthorized_access");
    exit();
}

include 'db-connect.php';

$employee_number = $_SESSION['employee_number'];

$facultyQuery = "SELECT faculty_id FROM faculty_tbl WHERE employee_number = '$employee_number' LIMIT 1";
$facultyResult = mysqli_query($conn, $facultyQuery);

if ($facultyResult && mysqli_num_rows($facultyResult) > 0) {
    $facultyData = mysqli_fetch_assoc($facultyResult);
    $faculty_id = $facultyData['faculty_id'];

    // Query to fetch sections assigned to the faculty
    $sectionsQuery = "
        SELECT s.section_id, s.section_name, st.strand_code 
        FROM section_tbl s
        JOIN strand_tbl st ON s.strand_id = st.strand_id
        JOIN section_advisers_tbl sa ON sa.section_id = s.section_id
        WHERE sa.faculty_id = $faculty_id 
          AND sa.school_year = (SELECT school_year FROM current_sem_tbl LIMIT 1)
          AND sa.semester = (SELECT semester FROM current_sem_tbl LIMIT 1)
          AND s.isActive = 1";
    $sectionsResult = mysqli_query($conn, $sectionsQuery);
} else {
    echo "<script>alert('Faculty data not found. Please check your login credentials.');</script>";
    exit();
}

$months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['section_id'], $_GET['month'])) {
    $section_id = intval($_GET['section_id']);
    $selected_month = mysqli_real_escape_string($conn, $_GET['month']);

    $currentSemQuery = "SELECT school_year, semester FROM current_sem_tbl LIMIT 1";
    $currentSemResult = mysqli_query($conn, $currentSemQuery);
    $currentSemData = mysqli_fetch_assoc($currentSemResult);

    if ($currentSemData) {
        $current_school_year = $currentSemData['school_year'];
        $current_semester = $currentSemData['semester'];

        $studentCheckQuery = "
            SELECT 1 
            FROM enrolled_student_tbl
            WHERE section_id = $section_id
              AND school_year = '$current_school_year'
              AND semester = '$current_semester'
            LIMIT 1";
        $studentCheckResult = mysqli_query($conn, $studentCheckQuery);

        if (mysqli_num_rows($studentCheckResult) === 0) {
            echo "<script>alert('No student registered in this section.');</script>";
        } else {
            header("Location: f_upload_attendance.php?section_id=$section_id&month=$selected_month");
            exit();
        }
    } else {
        echo "<script>alert('Current semester and school year data not found. Please check the configuration.');</script>";
    }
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
        .card {
            font-size: 18px;
            margin-top: 20px;
            margin-left: 340px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            width: 35%;
        }
        .card-header {
            background-color: #808080; 
            color: white;
            font-size: 18px;
            font-weight: bold;
        }
        .card-body {
            font-size: 18px;
            margin-top: -5px; 
            padding: 15px;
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
            <li class="nav-item"><a class="active" href=""><i class="bi bi-calendar-check"></i> Attendance</a></li>
            <li class="nav-item"><a class="" href="f_student_corevalues.php"><i class="bi bi-check2-circle"></i> Core Values Assessments</a></li>
        </ul>
    </ul>
    <a class="" href="f_change_password.php"><i class="bi bi-lock"></i> Password</a>
    <a class="" href="faculty_logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="content">    
    <div class="container mt-5">
        <div class="card">
            <div class="card-header">
                Attendance Query Form
            </div>
            <div class="card-body">
                <form action="f_attendance.php" method="GET" class="mt-3">
                    <div class="mb-3">
                        <label for="section" class="form-label">Section</label>
                        <select name="section_id" id="section" class="form-select" required>
                            <?php while ($row = mysqli_fetch_assoc($sectionsResult)): ?>
                                <option value="<?= $row['section_id'] ?>">
                                    <?= htmlspecialchars($row['section_name']) ?> (<?= htmlspecialchars($row['strand_code']) ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="month" class="form-label">Month</label>
                        <select name="month" id="month" class="form-select" required>
                            <?php foreach($months as $month): ?>
                                <option value="<?= $month ?>"><?= htmlspecialchars($month) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-secondary w-100">View</button>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
