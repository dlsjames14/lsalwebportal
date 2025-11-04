<?php
session_start();

if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit();
}

include 'db-connect.php';

$id = isset($_GET['id']) ? $_GET['id'] : '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_accommodation_fee'])) {
    $accommodation_id = $_POST['delete_accommodation_fee'];

    // Check if the accommodation fee is in use in student_fee_tbl
    $check_student_fee_sql = "SELECT * FROM student_fee_tbl WHERE accommodation_id = $accommodation_id";
    $student_fee_result = $conn->query($check_student_fee_sql);

    if ($student_fee_result->num_rows > 0) {
        $error_message = "Error: Failed to delete accommodation fee. It is currently in use.";
    } else {
        // Proceed to delete if not in use
        $delete_sql = "DELETE FROM accommodation_tbl WHERE accommodation_id = $accommodation_id";
        if ($conn->query($delete_sql) === TRUE) {
            $alert_message = "Success: Selected accommodation fee was successfully deleted.";
        } else {
            $error_message = "Error deleting record: " . $conn->error;
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['accommodation_fee_particulars'])) {
    $accommodation_fee_particulars = $_POST['accommodation_fee_particulars'];
    $accommodation_fee_amount = $_POST['accommodation_fee_amount'];
    $accommodation_fee_arrangement = $_POST['accommodation_fee_arrangement'];
    $isActive = isset($_POST['isActive']) ? 1 : 0;

        if ($id) {
            $sql = "UPDATE accommodation_tbl SET 
                        accommodation_particulars = '$accommodation_fee_particulars', 
                        accommodation_amount = '$accommodation_fee_amount',
                        accommodation_arrangement = '$accommodation_fee_arrangement',
                        isActive = '$isActive'
                    WHERE accommodation_id = $id";
        } else {
            $sql = "INSERT INTO accommodation_tbl (accommodation_particulars, accommodation_amount, accommodation_arrangement, isActive) 
                    VALUES ('$accommodation_fee_particulars', '$accommodation_fee_amount', '$accommodation_fee_arrangement', '$isActive')";
        }
        if ($conn->query($sql) === TRUE) {
            $alert_message = $id ? "Success: accommodation fee was successfully updated." : "Success: New accommodation fee was successfully saved.";
        } else {
            $error_message = "Error: " . $sql . "<br>" . $conn->error;
        }
    }

$sql = "SELECT * FROM accommodation_tbl";
$result = $conn->query($sql);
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
            <li class="nav-item"><a class="" href="core_values.php"><i class="bi bi-check2-circle"></i> Core Values</a></li>
            <li class="nav-item"><a class="" href="tuition_fee.php"><i class="bi-mortarboard"></i> Tuition Fee</a></li>
            <li class="nav-item"><a class="" href="miscellaneous.php"><i class="bi-journal-text"></i> Miscellaneous</a></li>
            <li class="nav-item"><a class="active" href="accommodation.php"><i class="bi-house-door"></i> Accomodation</a></li>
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
            <div class="" style="margin-top: 5px; margin-left: 10px;"><h4>List of accommodation fees</h4></div>
                <button type="button" class="btn btn-outline-secondary btn-lg" title="Add" data-bs-toggle="modal" data-bs-target="#accommodation_feeModalAdd" style="margin-top: 5px; margin-left: 10px;">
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
                    <th>Particulars</th>
                    <th>Amount</th>
                    <th>Arrangement</th>
                    <th>Active</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($accommodation_fee_row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $accommodation_fee_row['accommodation_particulars']; ?></td>
                            <td><?php echo $accommodation_fee_row['accommodation_amount']; ?></td>
                            <td><?php echo $accommodation_fee_row['accommodation_arrangement']; ?></td>
                            <td><?php echo $accommodation_fee_row['isActive'] ? 'Yes' : 'No'; ?></td>
                            <td>
                                <button type="button" class="btn btn-primary" title="Edit" data-bs-toggle="modal" data-bs-target="#accommodation_feeModalEdit<?php echo $accommodation_fee_row['accommodation_id']; ?>" style="color: green; background: none; border: none;">
                                    <i class="bi bi-pencil-fill"></i>
                                </button>
                                <button type="button" class="btn btn-danger" title="Delete" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $accommodation_fee_row['accommodation_id']; ?>" style="color: red; background: none; border: none;">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                                <!-- Edit Modal -->
                                <div class="modal fade" id="accommodation_feeModalEdit<?php echo $accommodation_fee_row['accommodation_id']; ?>" tabindex="-1" aria-labelledby="accommodation_feeModalLabel<?php echo $accommodation_fee_row['accommodation_id']; ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="accommodation_feeModalLabel<?php echo $accommodation_fee_row['accommodation_id']; ?>">accommodation_fee Form</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form method="post" action="accommodation.php?id=<?php echo $accommodation_fee_row['accommodation_id']; ?>">
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label for="accommodation_fee_particulars<?php echo $accommodation_fee_row['accommodation_id']; ?>" class="form-label">Code</label>
                                                        <input type="text" class="form-control" id="accommodation_fee_particulars<?php echo $accommodation_fee_row['accommodation_id']; ?>" name="accommodation_fee_particulars" value="<?php echo $accommodation_fee_row['accommodation_particulars']; ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="accommodation_fee_amount<?php echo $accommodation_fee_row['accommodation_id']; ?>" class="form-label">Name</label>
                                                        <input type="text" class="form-control" id="accommodation_fee_amount<?php echo $accommodation_fee_row['accommodation_id']; ?>" name="accommodation_fee_amount" value="<?php echo $accommodation_fee_row['accommodation_amount']; ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="accommodation_fee_arrangement<?php echo $accommodation_fee_row['accommodation_id']; ?>" class="form-label">Name</label>
                                                        <input type="text" class="form-control" id="accommodation_fee_arrangement<?php echo $accommodation_fee_row['accommodation_id']; ?>" name="accommodation_fee_arrangement" value="<?php echo $accommodation_fee_row['accommodation_arrangement']; ?>" required>
                                                    </div>
                                                    <div class="form-check">
                                                        <input type="checkbox" class="form-check-input" id="isActive<?php echo $accommodation_fee_row['accommodation_id']; ?>" name="isActive" value="1" <?php echo ($accommodation_fee_row['isActive'] ? 'checked' : ''); ?>>
                                                        <label class="form-check-label" for="isActive<?php echo $accommodation_fee_row['accommodation_id']; ?>">Active accommodation fee</label> 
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
                                <div class="modal fade" id="deleteModal<?php echo $accommodation_fee_row['accommodation_id']; ?>" tabindex="-1" aria-labelledby="deleteModalLabel<?php echo $accommodation_fee_row['accommodation_id']; ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="deleteModalLabel<?php echo $accommodation_fee_row['accommodation_id']; ?>">Confirmation: Do you really want to delete the accommodation fee, <?php echo $accommodation_fee_row['accommodation_particulars']; ?>?</h5>
                                                <!-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
                                            </div>
                                            <div class="modal-footer d-flex justify-content-center">
                                                <form method="post">
                                                    <input type="hidden" name="delete_accommodation_fee" value="<?php echo $accommodation_fee_row['accommodation_id']; ?>">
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
                        <td colspan="3">No records found.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- Add Modal -->
<div class="modal fade" id="accommodation_feeModalAdd" tabindex="-1" aria-labelledby="accommodation_feeModalAddLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="accommodation_feeModalAddLabel">accommodation fee Form</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" action="accommodation.php">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="accommodation_fee_particulars" class="form-label">Particulars</label>
                        <input type="text" class="form-control" id="accommodation_fee_particulars" name="accommodation_fee_particulars" required>
                    </div>
                    <div class="mb-3">
                        <label for="accommodation_fee_amount" class="form-label">Ammount</label>
                        <input type="text" class="form-control" id="accommodation_fee_amount" name="accommodation_fee_amount" required>
                    </div>
                    <div class="mb-3">
                        <label for="accommodation_fee_arrangement" class="form-label">Arrangement</label>
                        <input type="text" class="form-control" id="accommodation_fee_arrangement" name="accommodation_fee_arrangement" required>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="isActive" name="isActive" value="1" checked>
                        <label class="form-check-label" for="isActive">Active accommodation fee</label> 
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
