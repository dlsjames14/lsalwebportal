<?php
session_start();

if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit();
}

include 'db-connect.php';

$id = isset($_GET['id']) ? $_GET['id'] : '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_core_value'])) {
    $core_value_id = $_POST['delete_core_value'];

    // Check if the core value is in use in student_core_values_tbl
    $check_usage_sql = "SELECT * FROM student_core_values_tbl WHERE core_value_id = $core_value_id";
    $usage_result = $conn->query($check_usage_sql);

    if ($usage_result->num_rows > 0) {
        $error_message = "Error: Failed to delete core value. It is currently in use.";
    } else {
        $delete_sql = "DELETE FROM core_values_tbl WHERE core_value_id = $core_value_id";

        if ($conn->query($delete_sql) === TRUE) {
            $alert_message = "Success: Selected core value was successfully deleted.";
        } else {
            $error_message = "Error deleting record: " . $conn->error;
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['core_value_type'])) {
    $core_value_type = $_POST['core_value_type'];
    $behavioral_statement = $_POST['behavioral_statement'];

    $duplicate_check_sql = "SELECT * FROM core_values_tbl 
                            WHERE core_value_type = '$core_value_type' 
                            OR behavioral_statement = '$behavioral_statement'" .
                            ($id ? " AND core_value_id != $id" : "");

    $duplicate_result = $conn->query($duplicate_check_sql);

    if ($duplicate_result->num_rows > 0) {
        $error_message = "Error: The core values code already in used.";
    } else {
        if ($id) {
            $sql = "UPDATE core_values_tbl SET 
                        core_value_type = '$core_value_type', 
                        behavioral_statement = '$behavioral_statement'
                    WHERE core_value_id = $id";
        } else {
            $sql = "INSERT INTO core_values_tbl (core_value_type, behavioral_statement) 
                    VALUES ('$core_value_type', '$behavioral_statement')";
        }
        if ($conn->query($sql) === TRUE) {
            $alert_message = $id ? "Success: Core value was successfully updated." : "Success: New core value was successfully saved.";
        } else {
            $error_message = "Error: " . $sql . "<br>" . $conn->error;
        }
    }
}

$sql = "SELECT * FROM core_values_tbl";
$result = $conn->query($sql);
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
            font-family: Roboto;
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
            <li class="nav-item"><a class="active" href="core_values.php"><i class="bi bi-check2-circle"></i> Core Values</a></li>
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
        <div class="col-md-12">
            <div class="" style="margin-top: 5px; margin-left: 10px;"><h4>List of Core-Values</h4></div>
            <button type="button" class="btn btn-outline-secondary btn-lg" title="Add" data-bs-toggle="modal" data-bs-target="#coreValueModalAdd" style="margin-top: 5px; margin-left: 10px;">
                <i class="fas fa-add"></i> Add
            </button>
            <?php if (isset($alert_message)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert" style="margin-top: 10px; margin-left: 10px; width: 100%; font-size: 18px;">
                    <?php echo $alert_message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php if (isset($error_message)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert" style="margin-top: 10px; margin-left: 10px; width: 100%; font-size: 18px;">
                    <?php echo $error_message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <table class="table table-bordered table-sm table-hover">
                <thead class="table-active">
                <tr>
                    <th>Code</th>
                    <th>Behavioral Statement</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($core_value_row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $core_value_row['core_value_type']; ?></td>
                            <td><?php echo $core_value_row['behavioral_statement']; ?></td>
                            <td>
                                <button type="button" class="btn btn-primary" title="Edit" data-bs-toggle="modal" data-bs-target="#coreValueModalEdit<?php echo $core_value_row['core_value_id']; ?>" style="color: green; background: none; border: none;">
                                    <i class="bi bi-pencil-fill"></i>
                                </button>
                                <button type="button" class="btn btn-danger" title="Delete" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $core_value_row['core_value_id']; ?>" style="color: red; background: none; border: none;">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                                <!-- Edit Modal -->
                                <div class="modal fade" id="coreValueModalEdit<?php echo $core_value_row['core_value_id']; ?>" tabindex="-1" aria-labelledby="coreValueModalLabel<?php echo $core_value_row['core_value_id']; ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="coreValueModalLabel<?php echo $core_value_row['core_value_id']; ?>">Core-Values Form</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form method="post" action="core_values.php?id=<?php echo $core_value_row['core_value_id']; ?>">
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label for="core_value_type<?php echo $core_value_row['core_value_id']; ?>" class="form-label">Code</label>
                                                        <input type="text" class="form-control" id="core_value_type<?php echo $core_value_row['core_value_id']; ?>" name="core_value_type" value="<?php echo $core_value_row['core_value_type']; ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="behavioral_statement<?php echo $core_value_row['core_value_id']; ?>" class="form-label">Behavioral Statement</label>
                                                        <textarea class="form-control" id="behavioral_statement<?php echo $core_value_row['core_value_id']; ?>" name="behavioral_statement" required><?php echo $core_value_row['behavioral_statement']; ?></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer d-flex justify-content-center">
                                                    <button type="submit" class="btn btn-primary">Update</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <!-- Delete Modal -->
                                <div class="modal fade" id="deleteModal<?php echo $core_value_row['core_value_id']; ?>" tabindex="-1" aria-labelledby="deleteModalLabel<?php echo $core_value_row['core_value_id']; ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="deleteModalLabel<?php echo $core_value_row['core_value_id']; ?>">Confirmation: Do you really want to delete this Core-Values, <?php echo $core_value_row['core_value_type']; ?>?
                                                </h5>
                                                <!-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
                                            </div>
                                            <div class="modal-footer d-flex justify-content-center">
                                                <form method="post">
                                                    <input type="hidden" name="delete_core_value" value="<?php echo $core_value_row['core_value_id']; ?>">
                                                    <button type="submit" class="btn btn-danger">Yes</button>
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" class="text-center">No core values found</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- Add Modal -->
<div class="modal fade" id="coreValueModalAdd" tabindex="-1" aria-labelledby="coreValueModalLabelAdd" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="coreValueModalLabelAdd">Core-Values Form</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" action="core_values.php">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="core_value_type_add" class="form-label">Code</label>
                        <input type="text" class="form-control" id="core_value_type_add" name="core_value_type" required>
                    </div>
                    <div class="mb-3">
                        <label for="behavioral_statement_add" class="form-label">Behavioral Statement</label>
                        <textarea class="form-control" id="behavioral_statement_add" name="behavioral_statement" required></textarea>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-center">
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
