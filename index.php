<?php
session_start();

if (!isset($_SESSION['user_name'])) {
    
    header("Location: login.php");
    exit();
}
?>
<?php
include("db-connect.php");
$school_year = isset($_SESSION['school_year']) ? $_SESSION['school_year'] : "";
$semester = isset($_SESSION['semester']) ? $_SESSION['semester'] : "";

// Fetch total enrolled students and by grade level
$totalQuery = "SELECT COUNT(*) AS total_students FROM enrolled_student_tbl WHERE grade_level IN (11, 12)";
$totalResult = $conn->query($totalQuery);
$totalRow = $totalResult->fetch_assoc();

$grade11Query = "SELECT COUNT(*) AS grade11_count FROM enrolled_student_tbl WHERE grade_level = 11";
$grade11Result = $conn->query($grade11Query);
$grade11Row = $grade11Result->fetch_assoc();

$grade12Query = "SELECT COUNT(*) AS grade12_count FROM enrolled_student_tbl WHERE grade_level = 12";
$grade12Result = $conn->query($grade12Query);
$grade12Row = $grade12Result->fetch_assoc();

// Fetch strand and student data by grade level
$graphQuery = "
    SELECT 
        s.strand_name, 
        COUNT(e.enrollment_id) AS enrolled_count 
    FROM strand_tbl s
    LEFT JOIN enrolled_student_tbl e ON s.strand_id = e.strand_id
    WHERE s.isActive = 1 AND school_year = '$school_year' AND semester = '$semester'
    GROUP BY s.strand_id
    ORDER BY s.strand_id;
";


$graphResult = $conn->query($graphQuery);

$labels = [];
$data = [];

while ($row = $graphResult->fetch_assoc()) {
    $labels[] = htmlspecialchars($row['strand_name']); // Fetch and sanitize strand names
    $data[] = (int)$row['enrolled_count']; // Convert to integer
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
    .sidebar a.active {
        margin-top: 0px;
        margin-bottom: 1px;
        background-color: #BDD5E7;
        color: #1E3F66;
        box-sizing: border-box;
        border-radius: 10px;
        transition: all 0.5s ease;
    }
    .summary-card {
        background-color: #007bff;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    .summary-card h4 {
        color: #1E3F66;
        font-size: 18px;
        font-weight: 600;
    }
    .summary-card .count {
        font-size: 36px;
        font-weight: bold;
        color: #343a40;
    }
    .summary-card1 {
        background-color: #00a65a;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    .summary-card1 h4 {
        color: #1E3F66;
        font-size: 18px;
        font-weight: 600;
    }
    .summary-card1 .count {
        font-size: 36px;
        font-weight: bold;
        color: #343a40;
    }
    .summary-card2 {
        background-color: #da4f49;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    .summary-card2 h4 {
        color: #1E3F66;
        font-size: 18px;
        font-weight: 600;
    }
    .summary-card2 .count {
        font-size: 36px;
        font-weight: bold;
        color: #343a40;
    }
    .strand-card {
        border: 1px solid #007bff;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }
    .strand-card .card-header {
        font-size: 20px;
        font-weight: 600;
    }
    .strand-card .card-body p {
        font-size: 16px;
        margin: 10px 0;
        
    }
    .text-xl{
        font-size: 6rem !important;
    }
    .text-white{
        color: white !important;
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
    <a class="active" href=""><i class="bi bi-house"></i> Home</a>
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
    <div class="container mt-12">
    <div class="container mt-4">

    
    <!-- Summary Section -->
    <div class="row text-center mb-4">
        <?php
        // Fetch total enrolled students and by grade level
        $totalQuery = "SELECT COUNT(*) AS total_students FROM enrolled_student_tbl WHERE grade_level IN (11, 12) AND school_year = '$school_year' AND semester = '$semester'";
        $totalResult = $conn->query($totalQuery);
        $totalRow = $totalResult->fetch_assoc();
        
        $grade11Query = "SELECT COUNT(*) AS grade11_count FROM enrolled_student_tbl WHERE grade_level = 11 AND school_year = '$school_year' AND semester = '$semester'";
        $grade11Result = $conn->query($grade11Query);
        $grade11Row = $grade11Result->fetch_assoc();
        
        $grade12Query = "SELECT COUNT(*) AS grade12_count FROM enrolled_student_tbl WHERE grade_level = 12 AND school_year = '$school_year' AND semester = '$semester'";
        $grade12Result = $conn->query($grade12Query);
        $grade12Row = $grade12Result->fetch_assoc();
        ?>
        
        <div class="col-md-4">
            <div class="card summary-card">
                <div class="card-body" style="color: white">
                    <h4 style="color: white">Total Students</h4>
                    <p class="count text-xl" style="color: white"><?php echo htmlspecialchars($totalRow['total_students']); ?></p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card summary-card1 text-white">
                <div class="card-body" style="color: white">
                    <h4 style="color: white">Grade 11</h4>
                    <p class="count text-xl text white" style="color: white"><?php echo htmlspecialchars($grade11Row['grade11_count']); ?></p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card summary-card2">
                <div class="card-body" style="color: white">
                    <h4 style="color: white">Grade 12</h4>
                    <p class="count text-xl" style="color: white"><?php echo htmlspecialchars($grade12Row['grade12_count']); ?></p>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-5">
            <div class="col-12">
                <h3 class="text-center">Enrolled Students by Strand</h3>
                <canvas id="strandChart" width="400" height="170"></canvas>

            </div>
        </div>

        <script>
            const ctx = document.getElementById('strandChart').getContext('2d');
            const strandChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: <?php echo json_encode($labels); ?>, // Strand names
                    datasets: [{
                        label: 'Number of Enrolled Students',
                        data: <?php echo json_encode($data); ?>, // Count of enrolled students per strand
                        backgroundColor: 'rgba(54, 162, 235, 0.5)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1,
                        barThickness: 20
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Number of Students'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Strands'
                            }
                        }
                    }
                }
            });
        </script>

    
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Get data from PHP arrays
    const strands = <?php echo json_encode($strands); ?>;
    const grade11Counts = <?php echo json_encode($grade11Counts); ?>;
    const grade12Counts = <?php echo json_encode($grade12Counts); ?>;

    // Create a bar chart using Chart.js
    const ctx = document.getElementById('enrollmentChart').getContext('2d');
    const enrollmentChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: strands,
            datasets: [
                {
                    label: 'Grade 11',
                    data: grade11Counts,
                    backgroundColor: 'rgba(54, 162, 235, 0.7)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                },
                {
                    label: 'Grade 12',
                    data: grade12Counts,
                    backgroundColor: 'rgba(255, 99, 132, 0.7)',
                    borderColor: 'rgba(255, 99, 132, 1)',
                    borderWidth: 1
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                },
            },
            scales: {
                x: {
                    title: {
                        display: true,
                        text: 'Strands'
                    }
                },
                y: {
                    beginAtZero: true,
                    title: {
                        min: 1,
                        display: true,
                        text: 'Number of Students'
                    }
                }
            }
        }
    });
});
</script>

</body>
</html>
