<?php
session_start();

if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit();
}

include 'db-connect.php';

$id = isset($_GET['id']) ? $_GET['id'] : '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_curriculum'])) {
    $curriculum_id = $_POST['delete_curriculum'];

    // Check if the curriculum is in use in curriculum_subjects
    $check_curriculum_subjects_sql = "SELECT * FROM curriculum_subjects WHERE curriculum_id = $curriculum_id";
    $curriculum_subjects_result = $conn->query($check_curriculum_subjects_sql);

    // Check if the curriculum is in use in enrolled_student_tbl
    $check_enrolled_students_sql = "SELECT * FROM enrolled_student_tbl WHERE curriculum_id = $curriculum_id";
    $enrolled_students_result = $conn->query($check_enrolled_students_sql);

    if ($curriculum_subjects_result->num_rows > 0 || $enrolled_students_result->num_rows > 0) {
        $error_message = "Error: Failed to delete curriculum. It is currently in use.";
    } else {
        $delete_sql = "DELETE FROM curriculum_tbl WHERE curriculum_id = $curriculum_id";

        if ($conn->query($delete_sql) === TRUE) {
            $alert_message = "Success: Selected curriculum was successfully deleted.";
        } else {
            $error_message = "Error deleting record: " . $conn->error;
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['strand_id']) && isset($_POST['year_implemented'])) {
    $strand_id = $_POST['strand_id'];
    $year_implemented = $_POST['year_implemented'];

    $strand_sql = "SELECT strand_code FROM strand_tbl WHERE strand_id = $strand_id";
    $strand_result = $conn->query($strand_sql);
    $strand_row = $strand_result->fetch_assoc();
    $strand_code = $strand_row['strand_code'];
    $curriculum_name = $strand_code . " (" . $year_implemented . ")";
    $isActive = isset($_POST['isActive']) ? 1 : 0;

    $duplicate_check_sql = "SELECT * FROM curriculum_tbl WHERE curriculum_name = '$curriculum_name' AND year_implemented = '$year_implemented'";
    if ($id) {
        $duplicate_check_sql .= " AND curriculum_id != $id";
    }
    $duplicate_check_result = $conn->query($duplicate_check_sql);

    if ($duplicate_check_result->num_rows > 0) {
        $error_message = "Error: The curriculum already exist.";
    } else {
        if ($id) {
            $sql = "UPDATE curriculum_tbl SET curriculum_name='$curriculum_name', strand_id=$strand_id, year_implemented='$year_implemented', isActive='$isActive' WHERE curriculum_id=$id";
        } else {
            $sql = "INSERT INTO curriculum_tbl (curriculum_name, strand_id, year_implemented, isActive) VALUES ('$curriculum_name', $strand_id, '$year_implemented', '$isActive')";
        }

        if ($conn->query($sql) === TRUE) {
            $alert_message = $id ? "Success: Curriculum was successfully updated." : "Success: New curriculum was successfully saved.";
        } else {
            $error_message = "Error: " . $conn->error;
        }
    }
}

$strand_sql = "SELECT * FROM strand_tbl WHERE isActive = 1";
$strand_result = $conn->query($strand_sql);

$sql = "SELECT curriculum_tbl.*, strand_tbl.strand_code FROM curriculum_tbl JOIN strand_tbl ON curriculum_tbl.strand_id = strand_tbl.strand_id";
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
            <li class="nav-item"><a class="active" href="curriculum.php"><i class="bi bi-table"></i> Curriculum</a></li>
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
        <div class="row">
            <div class="col-md-12">
                <div class="" style="margin-top: 5px; margin-left: 10px;"><h4>List of Curricula</h4></div>
                <button type="button" class="btn btn-outline-secondary btn-lg" title="Add" data-bs-toggle="modal" data-bs-target="#curriculumModalAdd" style="margin-top: 5px; margin-left: 10px;">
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
                        <th>Strand</th>
                        <th>Year Implemented</th>
                        <th>Active</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($curriculum_row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $curriculum_row['strand_code']; ?></td>
                                <td><?php echo $curriculum_row['year_implemented']; ?></td>
                                <td><?php echo $curriculum_row['isActive'] ? 'Yes' : 'No'; ?></td>
                                <td>
                                    <button type="button" class="btn btn-primary" title="Edit" data-bs-toggle="modal" data-bs-target="#curriculumModalEdit<?php echo $curriculum_row['curriculum_id']; ?>" style="color: green; background: none; border: none;">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>
                                    <button type="button" class="btn btn-danger" title="Delete" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $curriculum_row['curriculum_id']; ?>" style="color: red; background: none; border: none;">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                    <a href="configure_curriculum.php?id=<?php echo $curriculum_row['curriculum_id']; ?>" class="btn btn-info" title="View" style="color: blue; background: none; border: none;">
                                        <i class="bi bi-eye-fill"></i>
                                    </a>
                                    <!-- Edit Modal -->
                                    <div class="modal fade" id="curriculumModalEdit<?php echo $curriculum_row['curriculum_id']; ?>" tabindex="-1" aria-labelledby="curriculumModalLabel<?php echo $curriculum_row['curriculum_id']; ?>" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="curriculumModalLabel<?php echo $curriculum_row['curriculum_id']; ?>">Curriculum Form</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <form method="post" action="curriculum.php?id=<?php echo $curriculum_row['curriculum_id']; ?>">
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label for="strand_id<?php echo $curriculum_row['curriculum_id']; ?>" class="form-label">Strand</label>
                                                            <select class="form-select" id="strand_id<?php echo $curriculum_row['curriculum_id']; ?>" name="strand_id" required>
                                                                <?php
                                                                $strand_result->data_seek(0);
                                                                while ($strand_row = $strand_result->fetch_assoc()): ?>
                                                                    <option value="<?php echo $strand_row['strand_id']; ?>" <?php if ($strand_row['strand_id'] == $curriculum_row['strand_id']) echo 'selected'; ?>>
                                                                        <?php echo $strand_row['strand_code']; ?>
                                                                    </option>
                                                                <?php endwhile; ?>
                                                            </select>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="year_implemented<?php echo $curriculum_row['curriculum_id']; ?>" class="form-label">Year Implemented</label>
                                                            <input type="text" class="form-control" id="year_implemented<?php echo $curriculum_row['curriculum_id']; ?>" name="year_implemented" value="<?php echo $curriculum_row['year_implemented']; ?>" required>
                                                        </div>
                                                        <div class="form-check">
                                                            <input type="checkbox" class="form-check-input" id="isActive" name="isActive" value="1" <?php echo $curriculum_row['isActive'] ? 'checked' : ''; ?>>
                                                            <label class="form-check-label" for="isActive">Active Curriculum</label> 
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
                                    <div class="modal fade" id="deleteModal<?php echo $curriculum_row['curriculum_id']; ?>" tabindex="-1" aria-labelledby="deleteModalLabel<?php echo $curriculum_row['curriculum_id']; ?>" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="deleteModalLabel<?php echo $curriculum_row['curriculum_id']; ?>">Confirmation: Do you really want to delete the curriculum, <?php echo $curriculum_row['curriculum_name']; ?>?</h5>
                                                    <!-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
                                                </div>
                                                <div class="modal-footer d-flex justify-content-center">
                                                    <form method="post" action="curriculum.php">
                                                        <input type="hidden" name="delete_curriculum" value="<?php echo $curriculum_row['curriculum_id']; ?>">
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
                            <td colspan="2" class="text-center">No curricula found</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<!-- Add Modal -->
<div class="modal fade" id="curriculumModalAdd" tabindex="-1" aria-labelledby="curriculumModalLabelAdd" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="curriculumModalLabelAdd">Curriculum Form</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" action="curriculum.php">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="strand_id_add" class="form-label">Strand</label>
                        <select class="form-select" id="strand_id_add" name="strand_id" required>
                            <?php
                            $strand_result->data_seek(0);
                            while ($strand_row = $strand_result->fetch_assoc()): ?>
                                <option value="<?php echo $strand_row['strand_id']; ?>"><?php echo $strand_row['strand_code']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="year_implemented_add" class="form-label">Year Implemented</label>
                        <input type="text" class="form-control" id="year_implemented_add" name="year_implemented" required>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="isActive" name="isActive" value="1" checked>
                        <label class="form-check-label" for="isActive">Active Curriculum</label> 
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-center">
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
