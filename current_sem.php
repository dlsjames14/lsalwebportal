<?php
session_start();

if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit();
}

include 'db-connect.php';

$school_year = isset($_SESSION['school_year']) ? $_SESSION['school_year'] : "";
$semester = isset($_SESSION['semester']) ? $_SESSION['semester'] : "";
$message = "";

$sql = "SELECT * FROM current_sem_tbl LIMIT 1";
$result = $conn->query($sql);
$existingRecord = $result->fetch_assoc();

if ($existingRecord) {
    if (!isset($_SESSION['school_year'])) {
        $_SESSION['school_year'] = $existingRecord['school_year'];
        $_SESSION['semester'] = $existingRecord['semester'];
    }
    $school_year = $_SESSION['school_year'];
    $semester = $_SESSION['semester'];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $school_year = $_POST["school_year"];
    $semester = $_POST["semester"];

    $_SESSION['school_year'] = $school_year;
    $_SESSION['semester'] = $semester;

    if ($existingRecord) {
        $sql = "UPDATE current_sem_tbl SET school_year = ?, semester = ? WHERE school_year = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $school_year, $semester, $existingRecord['school_year']);
        if ($stmt->execute()) {
            $message = "Record updated successfully!";
        } else {
            $message = "Error updating record: " . $stmt->error;
        }
    } else {
        $sql = "INSERT INTO current_sem_tbl (school_year, semester) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $school_year, $semester);
        if ($stmt->execute()) {
            $message = "New record created successfully!";
        } else {
            $message = "Error inserting record: " . $stmt->error;
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<title>LSAL</title>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css">
<link href="style.css" rel="stylesheet" type="text/css">
<link href="css/bootstrap.min.css" rel="stylesheet">
<link href="bootstrap-icons-1.11.1/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.0/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css">
<style>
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
    
<?php include 'top-bar.php'; ?>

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
            <li class="nav-item"><a class="active" href="current_sem.php"><i class="bi bi-file-text"></i> Current Semester</a></li>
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
    </ul>
    <a class="" href="a_change_password.php"><i class="bi bi-lock"></i> Password</a>
    <a class="" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="content">
<div class="container mt-5">
    <div class="card">
        <div class="card-header">
            Current Semester Form
        </div>
        <div class="card-body">
            <form method="POST" action="" class="mt-3">
                <div class="mb-3">
                    <label for="school_year" class="form-label">School Year</label>
                    <input type="text" class="form-control" id="school_year" name="school_year" value="<?php echo htmlspecialchars($school_year); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="semester" class="form-label">Semester</label>
                    <select class="form-select" id="semester" name="semester" required>
                        <option value="1st Semester" <?php if ($semester == "1st Semester") echo "selected"; ?>>1st Semester</option>
                        <option value="2nd Semester" <?php if ($semester == "2nd Semester") echo "selected"; ?>>2nd Semester</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-secondary w-100">Save</button>
            </form>
        </div>
    </div>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
