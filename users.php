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


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_user'])) {
    $user_id = $_POST['delete_user'];

    $delete_sql = "DELETE FROM users WHERE user_id = $user_id";

    if ($conn->query($delete_sql) === TRUE) {
        $alert_message = "Success: Selected user was successfully deleted.";
    } else {
        $error_message = "Error deleting record: " . $conn->error;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['user_name'])) {
    $user_name = $_POST['user_name'];
    $uname = $_POST['uname'];
    $upass = $_POST['upass'];
    $type = $_POST['type'];
    $isActive = isset($_POST['isActive']) ? 1 : 0;

    $duplicate_check_sql = "SELECT * FROM users WHERE uname = '$uname'" . ($id ? " AND user_id != $id" : "");
    $duplicate_result = $conn->query($duplicate_check_sql);

    if ($duplicate_result->num_rows > 0) {
        $error_message = "Error: The username is already in used.";
    } else {
        if ($id) {
            $sql = "UPDATE users SET 
                        user_name = '$user_name', 
                        uname = '$uname', 
                        upass = '$upass', 
                        type = '$type',
                        isActive = $isActive
                    WHERE user_id = $id";
        } else {
            $sql = "INSERT INTO users (user_name, uname, upass, type, isActive) 
                    VALUES ('$user_name', '$uname', '$upass', '$type', $isActive)";
        }
        if ($conn->query($sql) === TRUE) {
            $alert_message = $id ? "Success: User was successfully updated." : "Success: New user was successfully saved.";
        } else {
            $error_message = "Error: " . $sql . "<br>" . $conn->error;
        }
    }
}

$sql = "SELECT * FROM users";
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
            <li class="nav-item"><a class="active" href=""><i class='bi bi-person-plus-fill'></i> Users</a></li>
            <li class="nav-item"><a class="" href="tracks_strands.php"><i class="bi bi-journal"></i> Strands</a></li>
            <li class="nav-item"><a class="" href="subjects.php"><i class="bi bi-book"></i> Subjects</a></li>
            <li class="nav-item"><a class="" href="faculty.php"><i class="bi bi-person-badge"></i> Faculty</a></li>
            <li class="nav-item"><a class="" href="rooms.php"><i class="bi bi-door-open"></i> Rooms</a></li>
            <li class="nav-item"><a class="" href="sections.php"><i class="bi bi-layout-text-sidebar"></i> Sections</a></li>
            <li class="nav-item"><a class="" href="core_values.php"><i class="bi bi-check2-circle"></i> Core Values</a></li>
        </ul>
    </ul>
    <ul class="nav flex-column">
        <li class="nav-item"><a class="" href=""><i class="bi bi-currency-exchange"></i> Student Fees <i class="fas fa-chevron-down arrow fa-xs"></i></a>
        <ul class="submenu">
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
            <li class="nav-item"><a class="" href=""><i class="bi bi-calendar-event"></i> Schedules</a></li>
            <li class="nav-item"><a class="" href=""><i class="bi bi-person-plus"></i> Section Advisers</a></li>
        </ul>
    </ul>
    <ul class="nav flex-column">
        <li class="nav-item"><a class="" href=""><i class="bi bi-card-checklist"></i> Registrations<i class="fas fa-chevron-down arrow fa-xs"></i></a>
        <ul class="submenu">
            <li class="nav-item"><a class="" href=""><i class="bi bi-person"></i> Parents/Guardians</a></li>
            <li class="nav-item"><a class="" href="applicants.php"><i class="bi bi-file-person"></i> Applicants' List</a></li>
            <li class="nav-item"><a class="" href="enrolled_students.php"><i class="bi bi-journal-text"></i> Students' Registration</a></li>
            <li class="nav-item"><a class="" href="enrollment_tbl.php"><i class="bi bi-person-circle"></i> Students' List</a></li>
        </ul>
    </ul>
    <ul class="nav flex-column">
        <li class="nav-item"><a class="" href=""><i class="bi bi-upload"></i> Uploads<i class="fas fa-chevron-down arrow fa-xs"></i></a>
        <ul class="submenu">
            <li class="nav-item"><a class="" href="attendance.php"><i class="bi bi-calendar-check"></i> Attendance</a></li>
            <li class="nav-item"><a class="" href=""><i class="bi bi-check2-circle"></i> Core Values Assessments</a></li>
        </ul>
    </ul>
    <a class="" href=""><i class="bi bi-lock"></i> Password</a>
    <a class="" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="content">
    <div class="container mt-12">
        <div class="col-md-12">
            <div style="margin-top: 5px; margin-left: 10px;"><h4>List of Users</h4></div>
            <button type="button" class="btn btn-outline-secondary btn-lg" title="Add" data-bs-toggle="modal" data-bs-target="#userModalAdd" style="margin-top: 5px; margin-left: 10px;">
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
                    <th>Name</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Active Account</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($user_row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $user_row['user_name']; ?></td>
                            <td><?php echo $user_row['uname']; ?></td>
                            <td><?php echo $user_row['type']; ?></td>
                            <td><?php echo $user_row['isActive'] ? 'Yes' : 'No'; ?></td>
                            <td>
                                <button type="button" class="btn btn-primary" title="Edit" data-bs-toggle="modal" data-bs-target="#userModalEdit<?php echo $user_row['user_id']; ?>" style="color: green; background: none; border: none;">
                                    <i class="bi bi-pencil-fill"></i>
                                </button>
                                <button type="button" class="btn btn-danger" title="Delete" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $user_row['user_id']; ?>" style="color: red; background: none; border: none;">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                                <!-- Edit Modal -->
                                <div class="modal fade" id="userModalEdit<?php echo $user_row['user_id']; ?>" tabindex="-1" aria-labelledby="userModalLabel<?php echo $user_row['user_id']; ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="userModalLabel<?php echo $user_row['user_id']; ?>">User Form</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form method="post" action="users.php?id=<?php echo $user_row['user_id']; ?>">
                                                <div class="modal-body">
                                                    <div class="form-floating mb-1">
                                                        <input type="text" class="form-control" id="user_name<?php echo $user_row['user_id']; ?>" name="user_name" value="<?php echo $user_row['user_name']; ?>" placeholder="" required>
                                                        <label for="user_name<?php echo $user_row['user_id']; ?>">Name</label>
                                                    </div>
                                                    <div class="form-floating mb-1">
                                                        <input type="text" class="form-control" id="uname<?php echo $user_row['user_id']; ?>" name="uname" value="<?php echo $user_row['uname']; ?>" placeholder="" required>
                                                        <label for="uname<?php echo $user_row['user_id']; ?>">Username</label>  
                                                    </div>
                                                    <div class="form-floating mb-3">
                                                        <select class="form-select" id="type" name="type" placeholer="" required>
                                                            <option value="Admin" <?php echo ($user_row['type'] == 'Admin') ? 'selected' : ''; ?>>Admin</option>
                                                            <option value="Registrar" <?php echo ($user_row['type'] == 'Registrar') ? 'selected' : ''; ?>>Registrar</option>
                                                        </select>
                                                        <label for="type<?php echo $user_row['user_id']; ?>">Role</label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" id="isActive<?php echo $user_row['user_id']; ?>" name="isActive" <?php echo $user_row['isActive'] ? 'checked' : ''; ?>>
                                                        <label class="form-check-label" for="isActive<?php echo $user_row['user_id']; ?>">Active Account</label>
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
                                <div class="modal fade" id="deleteModal<?php echo $user_row['user_id']; ?>" tabindex="-1" aria-labelledby="deleteModalLabel<?php echo $user_row['user_id']; ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="deleteModalLabel<?php echo $user_row['user_id']; ?>">Confirmation: Do you really want to delete the user, <strong><?php echo $user_row['user_name']; ?></strong>?
                                                </h5>
                                                <!-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
                                            </div>
                                            <div class="modal-footer d-flex justify-content-center">
                                                <form method="post" action="users.php">
                                                    <input type="hidden" name="delete_user" value="<?php echo $user_row['user_id']; ?>">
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
                        <td colspan="5" class="text-center">No users found.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- Add Modal -->
<div class="modal fade" id="userModalAdd" tabindex="-1" aria-labelledby="userModalAddLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="userModalAddLabel">User Form</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" action="users.php">
                <div class="modal-body">
                    <div class="form-floating mb-1">
                        <input type="text" class="form-control" id="user_name" name="user_name" placeholder="" required>
                        <label for="user_name" class="form-label">Name</label>
                    </div>
                    <div class="form-floating mb-1">
                        <input type="text" class="form-control" id="uname" name="uname" placeholder="" required>
                        <label for="uname" class="form-label">Username</label>
                    </div>
                    <div class="form-floating mb-1">
                        <input type="text" class="form-control" id="upass" name="upass" placeholder="" value="<?php echo generateRandomPassword(); ?>" readonly required>
                        <label for="upass" class="form-label">Password</label>  
                    </div>
                    <div class="form-floating mb-3">
                        <select class="form-select" id="type" name="type" required>
                            <option value="Admin">Admin</option>
                            <option value="Registrar">Registrar</option>
                        </select>
                        <label for="type">Role</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="isActive" name="isActive" value="1" checked>
                        <label class="form-check-label" for="isActive">Active Account</label>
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
