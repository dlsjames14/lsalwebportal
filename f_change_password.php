<?php
session_start();
include 'db-connect.php';

// Check if the user is logged in
if (!isset($_SESSION['employee_number'])) {
    header("Location: faculty_login.php");
    exit();
}

$employee_number = $_SESSION['employee_number'];

// Fetch the faculty details based on employee_number
$query = "SELECT * FROM faculty_tbl WHERE employee_number = '$employee_number'";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    header("Location: f_change_password.php?error=employee_not_found");
    exit();
}

$faculty = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form inputs
    $old_password = $_POST['old_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Check for missing fields
    if (empty($old_password) || empty($new_password) || empty($confirm_password)) {
        header("Location: f_change_password.php?error=missing_fields");
        exit();
    }

    // Verify old password
    if ($old_password !== $faculty['faculty_password']) {
        header("Location: f_change_password.php?error=incorrect_old_password");
        exit();
    }

    // Confirm new password
    if ($new_password !== $confirm_password) {
        header("Location: f_change_password.php?error=failed_confirm_password");
        exit();
    }

    // Update the password
    $update_query = "UPDATE faculty_tbl SET faculty_password = '$new_password' WHERE employee_number = '$employee_number'";
    if (mysqli_query($conn, $update_query)) {
        header("Location: f_change_password.php?success=password_changed");
        exit();
    } else {
        header("Location: f_change_password.php?error=update_failed");
        exit();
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
    <link href="style.css" rel="stylesheet" type="text/css">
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
    <a class="" href="f_index.php"><i class="bi bi-house"></i> Home</a>
    <ul class="nav flex-column">
        <li class="nav-item"><a class="" href=""><i class="bi bi-upload"></i> Uploads<i class="fas fa-chevron-down arrow fa-xs"></i></a>
        <ul class="submenu">
            <li class="nav-item"><a class="" href="f_attendance.php"><i class="bi bi-calendar-check"></i> Attendance</a></li>
            <li class="nav-item"><a class="" href="f_student_corevalues.php"><i class="bi bi-check2-circle"></i> Core Values Assessments</a></li>
        </ul>
    </ul>
    <a class="active" href=""><i class="bi bi-lock"></i> Password</a>
    <a class="" href="faculty_logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="content">
<div class="container mt-5">
    <div class="card">
        <div class="card-header">
        Change Password Form
        </div>
        <div class="card-body">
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
                <?php elseif ($_GET['error'] == 'missing_fields'): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        All fields are required.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php elseif ($_GET['error'] == 'employee_not_found'): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        Employee not found. Please check your credentials.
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
            <form method="POST" action="f_change_password.php">
                <!--<div class="mb-3">
                    <label for="faculty_uname" class="form-label">Username</label>
                    <input type="text" class="form-control" id="faculty_uname" value="<?php echo htmlspecialchars($faculty['faculty_uname']); ?>" readonly>
                </div>-->
                <div class="mb-3">
                    <label for="old_password" class="form-label">Old Password</label>
                    <input type="password" class="form-control" id="old_password" name="old_password" required>
                </div>
                <div class="mb-3">
                    <label for="new_password" class="form-label">New Password</label>
                    <input type="password" class="form-control" id="new_password" name="new_password" required>
                </div>
                <div class="mb-3">
                    <label for="confirm_password" class="form-label">Confirm Password</label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Save</button>
            </form>
        </div>
    </div>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
