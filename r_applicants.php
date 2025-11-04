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
<a class="active" href="r_index.php"><i class="bi bi-house"></i> Home</a>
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
        <div class="" style="margin-top: 5px; margin-left: 10px;" ><h4>List of Applicants</div>
        <table class="table table-bordered table-sm table-hover">
            <thead class='table-active'>
            <tr>
                <th>Photo</th>
                <th>Name</th>
                <th>Address</th>
                <th>Contact</th>
                <th>Submission Date</th>
                <th>General Average</th>
                <th>Status</th>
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

            $sql = "SELECT * FROM application_tbl WHERE school_year = '$school_year'";
            $result = $conn->query($sql);

            $counter = 1;
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $status = $row["application_status"];

                    // Define a CSS class or inline style based on the application status.
                    $statusClass = '';
                    $statusText = '';
                    
                    switch($status) {
                        case 'Approved':
                            $statusClass = 'style="background-color: green; color: white;"';
                            $statusText = 'Approved';
                            break;
                        case 'Denied':
                            $statusClass = 'style="background-color: red; color: white;"';
                            $statusText = 'Denied';
                            break;
                        case 'Pending':
                            $statusClass = 'style="background-color: orange; color: white;"';
                            $statusText = 'Pending';
                            break;
                        default:
                        $statusClass = 'style="background-color: orange; color: white;"';
                        $statusText = 'Pending';
                        break;
                    }
                    
                    $photoPath = $row["photo_path"] ? "<img src='".$row["photo_path"]."' alt='Photo' style='width:50px;height:50px;'>" : "N/A";    
                    
                    echo "<tr>
                            <td>".$photoPath."</td>
                            <td>".$row["first_name"] . " " . $row["middle_name"] . " " . $row["surname"]."</td>
                            <td>".$row["address"]."</td>
                            <td>".$row["contact"]."</td>
                            <td>".$row["submission_date"]."</td>
                            <td>".$row["general_average"]."</td>
                            <td><span $statusClass>".$statusText."</span></td>
                            <td><a href='r_applicants_view.php?id=".$row['id']."' class='btn btn-primary btn-custom-size' title='View' style='color: blue; background: none; border: none;'><i class='bi bi-eye-fill'></i></a></td>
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