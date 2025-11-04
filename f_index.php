<?php
session_start();
include 'db-connect.php';

if (!isset($_SESSION['employee_number'])) {
    header("Location: faculty_login.php?error=unauthorized_access");
    exit();
}

$employee_number = $_SESSION['employee_number'];

$sql = "SELECT faculty_firstname, faculty_middlename, faculty_lastname, faculty_phone, faculty_address 
        FROM faculty_tbl WHERE employee_number = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $employee_number);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $faculty = $result->fetch_assoc();
    $faculty_name = $faculty['faculty_firstname'] . ' ' . $faculty['faculty_middlename'] . ' ' . $faculty['faculty_lastname'];
    $faculty_phone = $faculty['faculty_phone'];
    $faculty_address = $faculty['faculty_address'];
} else {
    header("Location: faculty_login.php?error=faculty_not_found");
    exit();
}
// Fetch faculty ID using employee number
$sqlFaculty = "SELECT faculty_id FROM faculty_tbl WHERE employee_number = ?";
$stmt = $conn->prepare($sqlFaculty);
$stmt->bind_param("s", $employee_number);
$stmt->execute();
$resultFaculty = $stmt->get_result();
if ($resultFaculty->num_rows == 0) {
    echo "No faculty found.";
    exit();
}
$faculty = $resultFaculty->fetch_assoc();
$faculty_id = $faculty['faculty_id'];
$stmt->close();

// Fetch assigned section
$sqlSectionAdviser = "SELECT section_id FROM section_advisers_tbl WHERE faculty_id = ? AND school_year = ? AND semester = ?";
$stmt = $conn->prepare($sqlSectionAdviser);
$school_year = $_SESSION['school_year'] ?? '';
$semester = $_SESSION['semester'] ?? '';
$stmt->bind_param("iss", $faculty_id, $school_year, $semester);
$stmt->execute();
$resultSection = $stmt->get_result();
$section_id = null; // Default to null if no section is found
$sectionAssigned = false;

if ($resultSection->num_rows > 0) {
    $sectionAdviser = $resultSection->fetch_assoc();
    $section_id = $sectionAdviser['section_id'];
    $sectionAssigned = true;
}

$stmt->close();

// Fetch section details if assigned
$section_name = $grade_level = $strand_name = "No assigned"; // Default message if no section is assigned
if ($sectionAssigned) {
    $sqlSection = "SELECT section_name, grade_level, strand_name 
                   FROM section_tbl 
                   INNER JOIN strand_tbl ON section_tbl.strand_id = strand_tbl.strand_id
                   WHERE section_id = ?";
    $stmt = $conn->prepare($sqlSection);
    $stmt->bind_param("i", $section_id);
    $stmt->execute();
    $resultSectionDetails = $stmt->get_result();

    if ($resultSectionDetails->num_rows > 0) {
        $sectionDetails = $resultSectionDetails->fetch_assoc();
        $section_name = $sectionDetails['section_name'];
        $grade_level = $sectionDetails['grade_level'];
        $strand_name = $sectionDetails['strand_name'];
    }
    $stmt->close();}

// Fetch students in the section
$sqlStudents = "SELECT enrollment_tbl.lrn, 
                       CONCAT(enrollment_tbl.last_name, ', ', enrollment_tbl.first_name, ' ', IFNULL(enrollment_tbl.middle_name, '')) AS student_name 
                FROM enrolled_student_tbl
                INNER JOIN enrollment_tbl ON enrolled_student_tbl.lrn = enrollment_tbl.lrn
                WHERE enrolled_student_tbl.section_id = ?";
$stmt = $conn->prepare($sqlStudents);
$stmt->bind_param("i", $section_id);
$stmt->execute();
$resultStudents = $stmt->get_result();
$students = [];
while ($row = $resultStudents->fetch_assoc()) {
    $students[] = $row;
}
$stmt->close();

usort($students, function ($a, $b) {
    return strcmp($a['student_name'], $b['student_name']);
});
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
    <div class="container mt-5">
        <!-- Alert Messages -->
        <?php if (isset($_GET['error'])): ?>
            <?php if ($_GET['error'] == 'incorrect_old_password'): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Incorrect old password.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php elseif ($_GET['error'] == 'failed_confirm_password'): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Failed to confirm password.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php elseif ($_GET['error'] == 'update_failed'): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Error changing password. Please try again.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php elseif ($_GET['error'] == 'no_employee_found'): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    No faculty found with this Employee Number.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
        <?php elseif (isset($_GET['success'])): ?>
            <?php if ($_GET['success'] == 'password_changed'): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    Password has successfully changed.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
        <?php endif; ?>
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        Profile
                    </div>
                    <div class="card-body">
                        <p><strong><h4><?php echo $faculty_name; ?></h4></strong></p>
                        <div class="row mb-1">
                            <div class="col-4"><strong>Employee Number:</strong></div>
                            <div class="col-8"><?php echo $employee_number; ?></div>
                        </div>
                        <div class="row mb-1">
                            <div class="col-4"><strong>Contact:</strong></div>
                            <div class="col-8"><?php echo $faculty_phone; ?></div>
                        </div>
                        <div class="row mb-1">
                            <div class="col-4"><strong>Address:</strong></div>
                            <div class="col-8"><?php echo $faculty_address; ?></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        Section: <?php echo htmlspecialchars($section_name); ?> | 
                        Grade: <?php echo htmlspecialchars($grade_level); ?> - <?php echo htmlspecialchars($semester); ?> |
                        Strand: <?php echo htmlspecialchars($strand_name); ?>
                        <button id="printBtn" class="btn btn-secondary float-end" title="Print" ><i class="bi bi-printer fs-5"></i></button>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>LRN</th>
                                    <th>Name</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($students)): ?>
                                    <tr>
                                        <td colspan="2" class="text-center">No students found.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($students as $student): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($student['lrn']); ?></td>
                                            <td><?php echo htmlspecialchars($student['student_name']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Change Password Modal -->
<div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="changePasswordModalLabel">Change Password Form</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="f_change_password.php" method="post">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="oldPassword" class="form-label">Old Password</label>
                        <input type="password" class="form-control" id="oldPassword" name="oldPassword" required>
                    </div>
                    <div class="mb-3">
                        <label for="newPassword" class="form-label">New Password</label>
                        <input type="password" class="form-control" id="newPassword" name="newPassword" required>
                    </div>
                    <div class="mb-3">
                        <label for="confirmPassword" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" required>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-center">
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Print Modal -->
<div id="printArea" style="display:none;">
    <h4>Section: <?php echo htmlspecialchars($section_name); ?> | Grade: <?php echo htmlspecialchars($grade_level); ?> - <?php echo htmlspecialchars($semester); ?>| Strand: <?php echo htmlspecialchars($strand_name); ?></h4>
    <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr>
                <th>LRN</th>
                <th>Name</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $student): ?>
                <tr>
                    <td><?php echo htmlspecialchars($student['lrn']); ?></td>
                    <td><?php echo htmlspecialchars($student['student_name']); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
    document.getElementById("printBtn").addEventListener("click", function() {
        var printWindow = window.open('', '', 'height=800, width=1000');
        var printContent = document.getElementById('printArea').innerHTML;

        printWindow.document.write('<html><head><title>Print</title>');
        
        // Import Roboto font from Google Fonts
        printWindow.document.write('<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap">');
        
        printWindow.document.write('<style>');
        printWindow.document.write('body { font-family: "Roboto", sans-serif; font-size: 11px; }');
        printWindow.document.write('table { width: 100%; border-collapse: collapse; }');
        printWindow.document.write('th, td { padding: 10px; text-align: left; border: 1px solid #ddd; font-size: 11px; }');
        printWindow.document.write('</style>');
        
        printWindow.document.write('</head><body>');
        printWindow.document.write(printContent);
        printWindow.document.write('</body></html>');

        printWindow.document.close();
        printWindow.print();
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
