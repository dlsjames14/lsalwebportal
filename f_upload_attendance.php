<?php
session_start();

if (!isset($_SESSION['employee_number'])) {
    header("Location: faculty_login.php?error=unauthorized_access");
    exit();
}

include 'db-connect.php';

if (isset($_GET['section_id']) && isset($_GET['month']) && !empty($_GET['section_id']) && !empty($_GET['month'])) {
    $section_id = $_GET['section_id'];
    $month = $_GET['month'];

    // Fetch the section name
    $sectionQuery = "SELECT section_name FROM section_tbl WHERE section_id = $section_id";
    $sectionResult = mysqli_query($conn, $sectionQuery);

    if (!$sectionResult) {
        die("Error in query: " . mysqli_error($conn));
    }

    $sectionData = mysqli_fetch_assoc($sectionResult);
    $section_name = $sectionData['section_name'];

    // Fetch the strand name
    $strandQuery = "SELECT s.strand_name FROM section_tbl sec
                    JOIN strand_tbl s ON sec.strand_id = s.strand_id 
                    WHERE sec.section_id = $section_id";
    $strandResult = mysqli_query($conn, $strandQuery);

    if (!$strandResult) {
        die("Error in query: " . mysqli_error($conn));
    }

    $strandData = mysqli_fetch_assoc($strandResult);
    $strand_name = $strandData['strand_name'];

    // Fetch students along with their first name, last name, and extension name from enrollment_tbl
    $studentsQuery = "SELECT e.lrn, CONCAT(en.first_name, ' ', en.middle_name, ' ', en.last_name, ' ', IFNULL(en.extension_name, '')) AS full_name, 
                             a.school_days, a.present_days
                      FROM enrolled_student_tbl e 
                      LEFT JOIN attendance_tbl a ON e.enrollment_id = a.enrollment_id AND a.month = '$month'
                      LEFT JOIN enrollment_tbl en ON e.lrn = en.lrn
                      WHERE e.section_id = $section_id AND e.strand_id = (SELECT strand_id FROM strand_tbl WHERE strand_name = '$strand_name')";
    
    $studentsResult = mysqli_query($conn, $studentsQuery);

    if (!$studentsResult) {
        die("Error in query: " . mysqli_error($conn));
    }
} else {
    die("Section ID and month are required.");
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
    <script>
        function fillForm(rowId) {
        // Fetch the latest values directly from the table cells
        const row = document.getElementById('row-' + rowId);

        const lrn = row.querySelector('.lrn').innerText;
        const studentName = row.querySelector('.student-name').innerText;
        const schoolDays = row.querySelector('.school-days').innerText;
        const presentDays = row.querySelector('.present-days').innerText;

        // Fill the form with the latest data
        document.getElementById('lrn').value = lrn;
        document.getElementById('student_name').value = studentName;
        document.getElementById('school_days').value = schoolDays;
        document.getElementById('present_days').value = presentDays;

        // Set the LRN and Student Name fields to read-only after clicking "Edit"
        document.getElementById('lrn').readOnly = true;
        document.getElementById('student_name').readOnly = true;

        // Show the update button and set the rowId
        document.getElementById('updateButton').style.display = 'inline-block';
        document.getElementById('rowId').value = rowId;
        }
        function updateAttendance(event) {
            event.preventDefault();
            const formData = new FormData(document.getElementById('attendanceForm'));

            fetch('f_update_attendance.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const row = document.getElementById('row-' + data.rowId);
                    row.querySelector('.school-days').innerText = data.school_days;
                    row.querySelector('.present-days').innerText = data.present_days;
                    resetForm();
                    //alert("Attendance updated successfully!");
                } else {
                    alert("Error updating attendance: " + data.error);
                }
            })
            .catch(error => {
                console.error("Error:", error);
            });
        }
        function resetForm() {
        document.getElementById('attendanceForm').reset();
        document.getElementById('updateButton').style.display = 'none';

        // Make LRN and Student Name editable again
        document.getElementById('lrn').readOnly = true;
        document.getElementById('student_name').readOnly = true;
        }
    </script>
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
    <div class="container mt-12">
        <div class="row">
            <div class="col-md-12 text-end mb-3">
                <a href="f_attendance.php" class="btn btn-secondary" title="Attendance Query Form" style="color: white; background: ; border: none;"><i class="bi bi-calendar-check fs-4"></i></a>
            </div>
        </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="card mb-3">
                        <div class="card-header">Attendance Form</div>
                        <div class="card-body">
                            <form id="attendanceForm" onsubmit="updateAttendance(event)">
                                <input type="hidden" name="month" value="<?= htmlspecialchars($month) ?>">
                                <input type="hidden" name="section_id" value="<?= htmlspecialchars($section_id) ?>">
                                <input type="hidden" name="rowId" id="rowId"> <!-- Hidden field to store row ID -->
                                <div class="mb-3">
                                    <label for="lrn" class="form-label">LRN</label>
                                    <input type="text" name="lrn" id="lrn" class="form-control" readonly required>
                                </div>
                                <div class="mb-3">
                                    <label for="student_name" class="form-label">Name</label>
                                    <input type="text" name="student_name" id="student_name" class="form-control" readonly required>
                                </div>
                                <div class="mb-3">
                                    <label for="school_days" class="form-label">School Days</label>
                                    <input type="number" name="school_days" id="school_days" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label for="present_days" class="form-label">Present Days</label>
                                    <input type="number" name="present_days" id="present_days" class="form-control" required>
                                </div>
                                <button type="submit" id="updateButton" class="btn btn-primary w-100" style="display: none;">Update</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card mb-3">
                        <div class="card-header">Attendance for (Section: <?php echo htmlspecialchars($section_name); ?> Strand: <?php echo htmlspecialchars($strand_name); ?> Month: <?php echo htmlspecialchars($month); ?>)</div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>LRN</th>
                                        <th>Name</th>
                                        <th>School Days</th>
                                        <th>Present Days</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $rowId = 0; ?>
                                    <?php while($student = mysqli_fetch_assoc($studentsResult)): ?>
                                        <tr id="row-<?= $rowId ?>">
                                            <td>
                                                <button 
                                                    class="btn btn-primary" title="Edit" style="color: green; background: none; border: none;"
                                                    onclick="fillForm(<?= $rowId ?>)">
                                                    <i class="bi bi-pencil-fill"></i>
                                                </button>
                                            </td>
                                            <td class="lrn"><?= htmlspecialchars($student['lrn']) ?></td>
                                            <td class="student-name"><?= htmlspecialchars($student['full_name']) ?></td>
                                            <td class="school-days"><?= htmlspecialchars($student['school_days'] ?? 0) ?></td>
                                            <td class="present-days"><?= htmlspecialchars($student['present_days'] ?? 0) ?></td>
                                        </tr>
                                        <?php $rowId++; ?>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
