<?php
session_start();

if (!isset($_SESSION['user_name'])) {
    
    header("Location: login.php");
    exit();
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
    <link href="bootstrap-icons-1.11.1/bootstrap-icons.min.css " rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css">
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
    <a class="" href="r_index.php"><i class="bi bi-house"></i> Home</a>
    <ul class="nav flex-column">
        <li class="nav-item"><a class="" href=""><i class="bi bi-card-checklist"></i> Registrations<i class="fas fa-chevron-down arrow fa-xs"></i></a>
        <ul class="submenu">
            <li class="nav-item"><a class="" href="r_applicants.php"><i class="bi bi-file-person"></i> Applicants' List</a></li>
            <li class="nav-item"><a class="" href="r_enrolled_students.php"><i class="bi bi-journal-text"></i> Students' Registration</a></li>
            <li class="nav-item"><a class="" href="r_enrollment_tbl.php"><i class="bi bi-person-circle"></i> Students' List</a></li>
        </ul>
    </ul>
    <a class="" href="r_change_password.php"><i class="bi bi-lock"></i> Password</a>
    <a class="" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>
<div class="content">
<div class="container">
<div class="" style="margin-top: 5px; margin-left: 10px;" ><h4>List of Students</div>
<table class="table table-bordered table-sm table-hover">
    <thead class='table-active'>
      <tr>
        <th>LRN</th>
        <th>Name</th>
        <th>Address</th>
        <th>School Year</th>
        <th>Grade</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
    <?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "lincolnschool_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM enrollment_tbl WHERE school_year = '$school_year'";
$result = $conn->query($sql);

$counter = 1;
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {    
        $lrn = $row["lrn"];

        // Query to check if the LRN exists in the enrolled_student_tbl
        $query = "SELECT * FROM enrolled_student_tbl WHERE lrn = '$lrn' AND school_year = '$school_year' AND semester = '$semester'";
        $check_result = mysqli_query($conn, $query);

        // Set the color based on whether LRN exists
        if (mysqli_num_rows($check_result) > 0) {
            // LRN exists in the enrolled_student_tbl, set color to green
            $color = "green";
        } else {
            // LRN does not exist, set color to orange
            $color = "orange";
        }
        
        echo "<tr>
                <td style='background-color: $color;'>".$row["lrn"]."</td>
                <td>".$row["first_name"] . " " . $row["middle_name"] . " " . $row["last_name"] ."". $row["extension_name"] ."</td>
                <td>".$row["current_address_street"] . " " . $row["current_address_barangay"] . " " . $row["current_address_municipality"] ." ". $row["current_address_province"] ."</td>
                <td>".$row["school_year"]."</td>
                <td>".$row["grade_level_to_enroll"]."</td>
                <td>
                    <a href='r_register_student.php?lrn=".$row['lrn']."' class='btn btn-success' title='Register' style='color: green; background: none; border: none;'>
                        <i class='bi bi-person-plus-fill'></i>
                    </a>
                    <a href='enrollment_view.php?lrn=".$row['lrn']."' class='btn btn-primary' title='View' style='color: blue; background: none; border: none;'>
                        <i class='bi bi-eye-fill'></i>
                    </a>
                    <a href='r_enrollment_view_edit.php?lrn=".$row['lrn']."' class='btn  btn-primary btn-custom-size' title='Edit' style='color: green; background: none; border: none;'>
                        <i class='bi bi-pencil-fill'></i>
                    </a>
                </td>
              </tr>";
        $counter++;
    }
} else {
    echo "<tr><td colspan='7'>0 results</td></tr>";
}
$conn->close();
?>

    </tbody>
  </table>
</div>
</div>

<div class="content">
<div class="container">
<div class="" style="margin-top: 5px; margin-left: 10px;" ><h4>List of Students From Previous School Year</div>
<table class="table table-bordered table-sm table-hover">
    <thead class='table-active'>
      <tr>
        <th>LRN</th>
        <th>Name</th>
        <th>Address</th>
        <th>School Year</th>
        <th>Grade</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
    <?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "lincolnschool_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$year_parts = explode('-', $school_year);
$previous_year_start = $year_parts[0] - 1; // Subtract 1 from the first year part
$previous_year_end = $year_parts[1] - 1;   // Subtract 1 from the second year part

$previous_school_year = $previous_year_start . '-' . $previous_year_end;

// Now, modify your SQL query to select based on the previous school year
$sql = "SELECT * FROM enrollment_tbl WHERE school_year = '$previous_school_year'";
$result = $conn->query($sql);

$counter = 1;
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {    
        $lrn = $row["lrn"];

        // Query to check if the LRN exists in the enrolled_student_tbl
        $query = "SELECT * FROM enrolled_student_tbl WHERE lrn = '$lrn' AND school_year = '$school_year' AND semester = '$semester'";
        $check_result = mysqli_query($conn, $query);

        // Set the color based on whether LRN exists
        if (mysqli_num_rows($check_result) > 0) {
            // LRN exists in the enrolled_student_tbl, set color to green
            $color = "green";
        } else {
            // LRN does not exist, set color to orange
            $color = "orange";
        }
        
        echo "<tr>
                <td style='background-color: $color;'>".$row["lrn"]."</td>
                <td>".$row["first_name"] . " " . $row["middle_name"] . " " . $row["last_name"] ."". $row["extension_name"] ."</td>
                <td>".$row["current_address_street"] . " " . $row["current_address_barangay"] . " " . $row["current_address_municipality"] ." ". $row["current_address_province"] ."</td>
                <td>".$row["school_year"]."</td>
                <td>".$row["grade_level_to_enroll"]."</td>
                <td>
                    <a href='register_student.php?lrn=".$row['lrn']."' class='btn btn-success' title='Register' style='color: green; background: none; border: none;'>
                        <i class='bi bi-person-plus-fill'></i>
                    </a>
                    <a href='enrollment_view.php?lrn=".$row['lrn']."' class='btn btn-primary' title='View' style='color: blue; background: none; border: none;'>
                        <i class='bi bi-eye-fill'></i>
                    </a>
                    <a href='enrollment_view_edit.php?lrn=".$row['lrn']."' class='btn  btn-primary btn-custom-size' title='Edit' style='color: green; background: none; border: none;'>
                        <i class='bi bi-pencil-fill'></i>
                    </a>
                </td>
              </tr>";
        $counter++;
    }
} else {
    echo "<tr><td colspan='7'>0 results</td></tr>";
}
$conn->close();
?>

    </tbody>
  </table>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>
