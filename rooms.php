<?php
session_start();

if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit();
}

include 'db-connect.php';

$id = isset($_GET['id']) ? $_GET['id'] : '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_room'])) {
    $room_id = $_POST['delete_room'];

    // Check if the room is in use in schedules_subject_tbl
    $check_schedules_sql = "SELECT * FROM schedules_subject_tbl WHERE room_id = $room_id";
    $schedules_result = $conn->query($check_schedules_sql);

    if ($schedules_result->num_rows > 0) {
        $error_message = "Error: Failed to delete room. It is currently in use.";
    } else {
        $delete_sql = "DELETE FROM room_tbl WHERE room_id = $room_id";

        if ($conn->query($delete_sql) === TRUE) {
            $alert_message = "Success: Selected room was successfully deleted.";
        } else {
            $error_message = "Error deleting record: " . $conn->error;
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['room_code'])) {
    $room_code = $_POST['room_code'];
    $room_name = $_POST['room_name'];
    $isActive = isset($_POST['isActive']) ? 1 : 0;

    $duplicate_check_sql = "SELECT * FROM room_tbl 
                            WHERE (room_code = '$room_code' OR room_name = '$room_name')" .
                            ($id ? " AND room_id != $id" : "");

    $duplicate_result = $conn->query($duplicate_check_sql);

    if ($duplicate_result->num_rows > 0) {
        $error_message = "Error: The room code or name already in used.";
    } else {
        if ($id) {
            $sql = "UPDATE room_tbl SET 
                        room_code = '$room_code', 
                        room_name = '$room_name',
                        isActive = '$isActive'
                    WHERE room_id = $id";
        } else {
            $sql = "INSERT INTO room_tbl (room_code, room_name, isActive) 
                    VALUES ('$room_code', '$room_name', '$isActive')";
        }
        if ($conn->query($sql) === TRUE) {
            $alert_message = $id ? "Success: Room was successfully updated." : "Success: New room was successfully saved.";
        } else {
            $error_message = "Error: " . $sql . "<br>" . $conn->error;
        }
    }
}

$sql = "SELECT * FROM room_tbl";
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
            <li class="nav-item"><a class="active" href="rooms.php"><i class="bi bi-door-open"></i> Rooms</a></li>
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
        <div class="col-md-12">
            <div style="margin-top: 5px; margin-left: 10px;"><h4>List of Rooms</h4></div>
            <button type="button" class="btn btn-outline-secondary btn-lg" title="Add" data-bs-toggle="modal" data-bs-target="#roomModalAdd" style="margin-top: 5px; margin-left: 10px;">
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
                    <th>Name</th>
                    <th>Active</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($room_row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $room_row['room_code']; ?></td>
                            <td><?php echo $room_row['room_name']; ?></td>
                            <td><?php echo $room_row['isActive'] ? 'Yes' : 'No'; ?></td>
                            <td>
                                <button type="button" class="btn btn-primary" title="Edit" data-bs-toggle="modal" data-bs-target="#roomModalEdit<?php echo $room_row['room_id']; ?>" style="color: green; background: none; border: none;">
                                    <i class="bi bi-pencil-fill"></i>
                                </button>
                                <button type="button" class="btn btn-danger" title="Delete" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $room_row['room_id']; ?>" style="color: red; background: none; border: none;">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                                <!-- Edit Modal -->
                                <div class="modal fade" id="roomModalEdit<?php echo $room_row['room_id']; ?>" tabindex="-1" aria-labelledby="roomModalLabel<?php echo $room_row['room_id']; ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="roomModalLabel<?php echo $room_row['room_id']; ?>">Room Form</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form method="post" action="rooms.php?id=<?php echo $room_row['room_id']; ?>">
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label for="room_code<?php echo $room_row['room_id']; ?>" class="form-label">Code</label>
                                                        <input type="text" class="form-control" id="room_code<?php echo $room_row['room_id']; ?>" name="room_code" value="<?php echo $room_row['room_code']; ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="room_name<?php echo $room_row['room_id']; ?>" class="form-label">Name</label>
                                                        <input type="text" class="form-control" id="room_name<?php echo $room_row['room_id']; ?>" name="room_name" value="<?php echo $room_row['room_name']; ?>" required>
                                                    </div>
                                                    <div class="form-check">
                                                        <input type="checkbox" class="form-check-input" id="isActive<?php echo $room_row['room_id']; ?>" name="isActive" value="1" <?php echo $room_row['isActive'] ? 'checked' : ''; ?>>
                                                        <label class="form-check-label" for="isActive<?php echo $room_row['room_id']; ?>">Active Room</label>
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
                                <div class="modal fade" id="deleteModal<?php echo $room_row['room_id']; ?>" tabindex="-1" aria-labelledby="deleteModalLabel<?php echo $room_row['room_id']; ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="deleteModalLabel<?php echo $room_row['room_id']; ?>">Confirmation: Do you really want to delete the room, <?php echo $room_row['room_code']; ?>?</h5>
                                                <!-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
                                            </div>
                                            <div class="modal-footer d-flex justify-content-center">
                                                <form method="post">
                                                    <input type="hidden" name="delete_room" value="<?php echo $room_row['room_id']; ?>">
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
<div class="modal fade" id="roomModalAdd" tabindex="-1" aria-labelledby="roomModalLabelAdd" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="roomModalLabelAdd">Room Form</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="room_code" class="form-label">Code</label>
                        <input type="text" class="form-control" id="room_code" name="room_code" required>
                    </div>
                    <div class="mb-3">
                        <label for="room_name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="room_name" name="room_name" required>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="isActive" name="isActive" value="1" checked>
                        <label class="form-check-label" for="isActive">
                            Active Room
                        </label>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-center">
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>
