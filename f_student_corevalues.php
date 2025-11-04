<?php
session_start();

if (!isset($_SESSION['employee_number'])) {
    header("Location: faculty_login.php?error=unauthorized_access");
    exit();
}
include 'db-connect.php';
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
            <li class="nav-item"><a class="" href="f_attendance.php"><i class="bi bi-calendar-check"></i> Attendance</a></li>
            <li class="nav-item"><a class="active" href=""><i class="bi bi-check2-circle"></i> Core Values Assessments</a></li>
        </ul>
    </ul>
    <a class="" href="f_change_password.php"><i class="bi bi-lock"></i> Password</a>
    <a class="" href="faculty_logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="content">
    <div class="container mt-5">
        <div class="card">
            <div class="card-header">
                Core Values Query Form
            </div>
            <div class="card-body">
                <form action="f_upload_corevalues.php" method="GET" class="mt-3">
                <div class="mb-3">
                    <label for="section" class="form-label">Section</label>
                    <select name="section_id" id="section" class="form-select" required>
                        <?php
                        include 'db-connect.php';

                        $employee_number = $_SESSION['employee_number'];

                        $faculty_query = $conn->prepare("SELECT faculty_id FROM faculty_tbl WHERE employee_number = ?");
                        $faculty_query->bind_param("s", $employee_number);
                        $faculty_query->execute();
                        $faculty_result = $faculty_query->get_result();

                        if ($faculty_result->num_rows > 0) {
                            $faculty_row = $faculty_result->fetch_assoc();
                            $faculty_id = $faculty_row['faculty_id'];

                            $sections_query = $conn->prepare("
                                SELECT s.section_id, s.section_name, st.strand_code
                                FROM section_tbl s
                                INNER JOIN section_advisers_tbl sa ON s.section_id = sa.section_id
                                LEFT JOIN strand_tbl st ON s.strand_id = st.strand_id
                                WHERE sa.faculty_id = ? AND sa.school_year = ? AND sa.semester = ? AND s.isActive = 1
                            ");
                            $sections_query->bind_param("iss", $faculty_id, $school_year, $semester);
                            $sections_query->execute();
                            $sections_result = $sections_query->get_result();

                            if ($sections_result->num_rows > 0) {
                                while ($row = $sections_result->fetch_assoc()) {
                                    echo "<option value='{$row['section_id']}'>{$row['section_name']} ({$row['strand_code']})</option>";
                                }
                            } else {
                                echo "<option value=''>No sections assigned</option>";
                            }
                        } else {
                            echo "<option value=''>Faculty not found</option>";
                        }
                        ?>
                    </select>
                </div>

                    <div class="mb-3">
                        <label for="core_value" class="form-label">Core Value</label>
                        <select name="core_value_id" id="core_value" class="form-select" required>
                            <?php
                            $core_values = $conn->query("SELECT * FROM core_values_tbl");
                            while ($row = $core_values->fetch_assoc()) {
                                echo "<option value='{$row['core_value_id']}'>{$row['behavioral_statement']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="quarter" class="form-label">Quarter</label>
                        <select name="quarter" id="quarter" class="form-select" required>
                            <option value="1">1st Quarter</option>
                            <option value="2">2nd Quarter</option>
                            <option value="3">3rd Quarter</option>
                            <option value="4">4th Quarter</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-secondary w-100">View</button>
                </form>
            </div>    
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
