<?php
session_start();

if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit();
}

include 'db-connect.php';

$id = isset($_GET['id']) ? $_GET['id'] : '';

function generateRandomPassword($length = 10) {
    return bin2hex(random_bytes($length / 2));
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_faculty'])) {
    $faculty_id = $_POST['delete_faculty'];

    // Check if the faculty is in use in schedules_subject_tbl
    $check_schedules_sql = "SELECT * FROM schedules_subject_tbl WHERE faculty_id = $faculty_id";
    $schedules_result = $conn->query($check_schedules_sql);

    // Check if the faculty is in use in section_advisers_tbl
    $check_advisers_sql = "SELECT * FROM section_advisers_tbl WHERE faculty_id = $faculty_id";
    $advisers_result = $conn->query($check_advisers_sql);

    if ($schedules_result->num_rows > 0 || $advisers_result->num_rows > 0) {
        $error_message = "Error: Failed to delete faculty. It is currently in use.";
    } else {
        $delete_sql = "DELETE FROM faculty_tbl WHERE faculty_id = $faculty_id";

        if ($conn->query($delete_sql) === TRUE) {
            $alert_message = "Success: Selected faculty was successfully deleted.";
        } else {
            $error_message = "Error deleting record: " . $conn->error;
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['faculty_firstname'])) {
    $employee_number = $_POST['employee_number'];
    $faculty_firstname = $_POST['faculty_firstname'];
    $faculty_middlename = $_POST['faculty_middlename'];
    $faculty_lastname = $_POST['faculty_lastname'];
    $faculty_address = $_POST['faculty_address'];
    $faculty_phone = $_POST['faculty_phone'];
    $faculty_specialization = $_POST['faculty_specialization'];
    $faculty_password = $_POST['faculty_password'];
    $isActive = isset($_POST['isActive']) ? 1 : 0;

    $duplicate_check_sql = "SELECT * FROM faculty_tbl WHERE (employee_number = '$employee_number' OR 
        (faculty_firstname = '$faculty_firstname' AND faculty_middlename = '$faculty_middlename' AND faculty_lastname = '$faculty_lastname'))" . 
        ($id ? " AND faculty_id != $id" : "");

    $duplicate_result = $conn->query($duplicate_check_sql);

    if ($duplicate_result->num_rows > 0) {
        $error_message = "Error: The faculty employee number or name already in used.";
    } else {
        
        if ($id) {
            $sql = "UPDATE faculty_tbl SET 
                        employee_number='$employee_number', 
                        faculty_firstname='$faculty_firstname', 
                        faculty_middlename='$faculty_middlename', 
                        faculty_lastname='$faculty_lastname', 
                        faculty_address='$faculty_address', 
                        faculty_phone='$faculty_phone', 
                        faculty_specialization='$faculty_specialization', 
                        faculty_uname='$employee_number', 
                        faculty_password='$faculty_password', 
                        isActive='$isActive' 
                    WHERE faculty_id=$id";
        } else {
            $sql = "INSERT INTO faculty_tbl 
                        (employee_number, faculty_firstname, faculty_middlename, faculty_lastname, faculty_address, faculty_phone, faculty_specialization, faculty_uname, faculty_password, isActive) 
                    VALUES 
                        ('$employee_number', '$faculty_firstname', '$faculty_middlename', '$faculty_lastname', '$faculty_address', '$faculty_phone', '$faculty_specialization', '$employee_number', '$faculty_password', '$isActive')";
        }

        if ($conn->query($sql) === TRUE) {
            $alert_message = $id ? "Success: Faculty was successfuly updated." : "Success: New faculty was successfuly saved.";
        } else {
            $error_message = "Error: " . $sql . "<br>" . $conn->error;
        }
    }
}

$strand_sql = "SELECT * FROM strand_tbl WHERE isActive = 1";
$strand_result = $conn->query($strand_sql);

$sql = "SELECT faculty_tbl.*, strand_tbl.strand_code 
        FROM faculty_tbl 
        LEFT JOIN strand_tbl ON faculty_tbl.faculty_specialization = strand_tbl.strand_id";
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
            <li class="nav-item"><a class="active" href="faculty.php"><i class="bi bi-person-badge"></i> Faculty</a></li>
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
        <div class="col-md-12">
            <div class="" style="margin-top: 5px; margin-left: 10px;"><h4>List of Faculty</h4></div>
                <button type="button" class="btn btn-outline-secondary btn-lg" title="Add" data-bs-toggle="modal" data-bs-target="#facultyModalAdd" style="margin-top: 5px; margin-left: 10px;">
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
                    <th>Employee Number</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Specialization</th>
                    <th>Active Account</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($faculty_row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $faculty_row['employee_number']; ?></td>
                            <td><?php echo $faculty_row['faculty_firstname'] . ' ' . $faculty_row['faculty_middlename'] . ' ' . $faculty_row['faculty_lastname']; ?></td>
                            <td><?php echo $faculty_row['faculty_phone']; ?></td>
                            <td><?php echo $faculty_row['strand_code']; ?></td>
                            <td><?php echo $faculty_row['isActive'] == 1 ? 'Yes' : 'No'; ?></td>
                            <td>
                                <button type="button" class="btn btn-success" title="Edit" data-bs-toggle="modal" data-bs-target="#facultyModalEdit<?php echo $faculty_row['faculty_id']; ?>" style="color: green; background: none; border: none;">
                                    <i class="bi bi-pencil-fill"></i>
                                </button>
                                <button type="button" class="btn btn-danger" title="Delete" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $faculty_row['faculty_id']; ?>" style="color: red; background: none; border: none;">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                                <!-- Edit Modal -->
                                <div class="modal fade" id="facultyModalEdit<?php echo $faculty_row['faculty_id']; ?>" tabindex="-1" aria-labelledby="facultyModalLabel<?php echo $faculty_row['faculty_id']; ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="facultyModalLabel<?php echo $faculty_row['faculty_id']; ?>">Faculty Form</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form method="post" action="faculty.php?id=<?php echo $faculty_row['faculty_id']; ?>">
                                                <div class="modal-body">
                                                    <div class="form-floating mb-1">
                                                        <input type="text" class="form-control" id="employee_number<?php echo $faculty_row['faculty_id']; ?>" name="employee_number" title="" placeholder="" value="<?php echo $faculty_row['employee_number']; ?>" required>
                                                        <label for="employee_number<?php echo $faculty_row['faculty_id']; ?>">Employee Number</label>
                                                    </div>

                                                    <label class=''>Name</label>
                                                    <div class="form-floating mb-1">
                                                        <input type="text" class="form-control" id="faculty_firstname<?php echo $faculty_row['faculty_id']; ?>" name="faculty_firstname" placeholder="" value="<?php echo $faculty_row['faculty_firstname']; ?>" required>
                                                        <label for="faculty_firstname<?php echo $faculty_row['faculty_id']; ?>" class="form-label">First</label>
                                                    </div>
                                                    <div class="form-floating mb-1">
                                                        <input type="text" class="form-control" id="faculty_middlename<?php echo $faculty_row['faculty_id']; ?>" name="faculty_middlename" placeholder="" value="<?php echo $faculty_row['faculty_middlename']; ?>">
                                                        <label for="faculty_middlename<?php echo $faculty_row['faculty_id']; ?>" class="form-label">Middle</label>
                                                    </div>
                                                    <div class="form-floating mb-1">
                                                        <input type="text" class="form-control" id="faculty_lastname<?php echo $faculty_row['faculty_id']; ?>" name="faculty_lastname" placeholder="" value="<?php echo $faculty_row['faculty_lastname']; ?>" required>
                                                        <label for="faculty_lastname<?php echo $faculty_row['faculty_id']; ?>" class="form-label">Last</label>
                                                    </div>

                                                    <div class='row mb-1'>
                                                        <div class='col'>
                                                            <div class="form-floating">
                                                                <input type="text" class="form-control" id="faculty_phone<?php echo $faculty_row['faculty_id']; ?>" name="faculty_phone" pattern="\d{11}" maxlength="11" title="" placeholder="" value="<?php echo $faculty_row['faculty_phone']; ?>" required>
                                                                <label for="faculty_phone<?php echo $faculty_row['faculty_id']; ?>" class="form-label">Phone</label>
                                                            </div>
                                                        </div>
                                                        <div class='col'>
                                                            <div class="form-floating">
                                                                <input type="text" class="form-control" id="faculty_address<?php echo $faculty_row['faculty_id']; ?>" name="faculty_address" placeholder="" value="<?php echo $faculty_row['faculty_address']; ?>" required>
                                                                <label for="faculty_address<?php echo $faculty_row['faculty_id']; ?>" class="form-label">Address</label>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class='row mb-3'>
                                                        <div class='col'>
                                                        <div class="form-floating">
                                                            <select class="form-select" id="faculty_specialization<?php echo $faculty_row['faculty_id']; ?>" name="faculty_specialization" required>
                                                                <?php
                                                                $strand_result->data_seek(0);
                                                                while ($strand_row = $strand_result->fetch_assoc()): ?>
                                                                    <option value="<?php echo $strand_row['strand_id']; ?>" <?php if ($strand_row['strand_id'] == $faculty_row['faculty_specialization']) echo 'selected'; ?>>
                                                                        <?php echo $strand_row['strand_code']; ?>
                                                                    </option>
                                                                <?php endwhile; ?>
                                                            </select>
                                                            <label for="faculty_specialization<?php echo $faculty_row['faculty_id']; ?>" class="form-label">Specialization</label>
                                                            </div>
                                                        </div>
                                                        <div class='col'>
                                                            <div class="form-floating">
                                                                <input type="text" class="form-control" id="faculty_password<?php echo $faculty_row['faculty_id']; ?>" name="faculty_password" value="<?php echo htmlspecialchars($faculty_row['faculty_password']); ?>" readonly />
                                                                <label for="faculty_password<?php echo $faculty_row['faculty_id']; ?>">Password</label>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" id="isActive<?php echo $faculty_row['faculty_id']; ?>" name="isActive" value="1" <?php if ($faculty_row['isActive'] == 1) echo 'checked'; ?>>
                                                        <label class="form-check-label" for="isActive<?php echo $faculty_row['faculty_id']; ?>">
                                                            Active Account
                                                        </label>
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
                                <div class="modal fade" id="deleteModal<?php echo $faculty_row['faculty_id']; ?>" tabindex="-1" aria-labelledby="deleteModalLabel<?php echo $faculty_row['faculty_id']; ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="deleteModalLabel<?php echo $faculty_row['faculty_id']; ?>">Confirmation: Do you really want to delete the faculty, <?php echo $faculty_row['faculty_firstname'] . ' ' . $faculty_row['faculty_lastname']; ?>?
                                                </h5>
                                                <!-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
                                            </div>
                                            <div class="modal-footer d-flex justify-content-center">
                                                <form method="post">
                                                    <input type="hidden" name="delete_faculty" value="<?php echo $faculty_row['faculty_id']; ?>">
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
                        <td colspan="6" class="text-center">No records found.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- Add Modal -->
<div class="modal fade" id="facultyModalAdd" tabindex="-1" aria-labelledby="facultyModalLabelAdd" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="facultyModalLabelAdd">Faculty Form</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" action="faculty.php">
                <div class="modal-body">
                    <div class="form-floating mb-1">
                        <input type="text" class="form-control" id="employee_number" name="employee_number" title="" placeholder="" required>
                        <label for="employee_number">Employee Number</label>
                    </div>
                    <label class="">Name</label>
                    <div class="form-floating mb-1">
                        <input type="text" class="form-control" id="faculty_firstname" name="faculty_firstname" placeholder="" required>
                        <label for="faculty_firstname">First</label>
                    </div>
                    <div class="form-floating mb-1">
                        <input type="text" class="form-control" id="faculty_middlename" name="faculty_middlename" placeholder="">
                        <label for="faculty_middlename">Middle</label>
                    </div>
                    <div class="form-floating mb-1">
                        <input type="text" class="form-control" id="faculty_lastname" name="faculty_lastname" placeholder="" required>
                        <label for="faculty_lastname">Last</label>
                    </div>

                    <div class="row mb-1">
                        <div class="col">
                            <div class="form-floating">
                                <input type="tel" class="form-control" id="faculty_phone" name="faculty_phone" pattern="\d{11}" maxlength="11" title="" placeholder="" required>
                                <label for="faculty_phone">Phone</label>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="faculty_address" name="faculty_address" placeholder="" required>
                                <label for="faculty_address">Address</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col">
                            <div class="form-floating">
                                <select class="form-select" id="faculty_specialization" name="faculty_specialization" required>
                                    <?php
                                    $strand_result->data_seek(0);
                                    while ($strand_row = $strand_result->fetch_assoc()): ?>
                                        <option value="<?php echo $strand_row['strand_id']; ?>"><?php echo $strand_row['strand_code']; ?></option>
                                    <?php endwhile; ?>
                                </select>
                                <label for="faculty_specialization" class="form-label">Specialization</label>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="faculty_password" name="faculty_password" value="<?php echo generateRandomPassword(); ?>" readonly >
                                <label for="faculty_password">Password</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="isActive" name="isActive" value="1" checked>
                        <label class="form-check-label" for="isActive">
                            Active Account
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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
