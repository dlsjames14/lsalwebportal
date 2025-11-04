<?php
session_start();

if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    // Sanitize the incoming `id` parameter to prevent SQL injection
    $id = intval($_GET['id']); // Converts the value to an integer
    include 'db_connection.php';
$delete_sql = "DELETE FROM enrolled_student_tbl WHERE enrollment_id = ?";
$stmt = $conn->prepare($delete_sql);

// Check if the statement was prepared successfully
if ($stmt) {
    // Bind the parameter to the prepared statement
    $stmt->bind_param("i", $id);

    // Execute the statement
    if ($stmt->execute()) {
        $alert_message = "Success: Selected student was successfully deleted.";
    } else {
        $error_message = "Error deleting record: " . $stmt->error;
    }

    // Close the statement
    $stmt->close();
} else {
    $error_message = "Error preparing the delete statement: " . $conn->error;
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
    <link href="" rel="stylesheet" type="text/css">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="bootstrap-icons-1.11.1/bootstrap-icons.min.css " rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css">
<style>
    body {
        background-color: #F5FBFF;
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
    .table { 
        font-size: 18px; 
        vertical-align: middle;
    }
    th {
        height: 50px; 
        vertical-align: middle; 
    }
    th.ascending::after {
    content: '▲';
    margin-left: 5px;
    }

    th.descending::after {
        content: '▼';
        margin-left: 5px;
    }
    .card {
        margin-left: 11px;
        width: 100%;
    }
    .card-header {
        background-color: #808080; 
        color: white;
        font-size: 18px;
        font-weight: bold;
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
            <li class="nav-item"><a class="active" href="enrolled_students.php"><i class="bi bi-journal-text"></i> Students' Registration</a></li>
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
    <div class="container mt-2">
        <div class="card">
            <div class="card-header">
                List of Registration this Semester
            </div>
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
            <div class="card-body">
                <?php
                $conn = new mysqli("localhost", "root", "", "lincolnschool_db");

                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }

                // Function to render table rows
                function renderTable($result) {
                    while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row["lrn"]); ?></td>
                            <td><?php echo htmlspecialchars($row["first_name"] . " " . $row["middle_name"] . " " . $row["last_name"] . " " . $row["extension_name"]); ?></td>
                            <td><?php echo htmlspecialchars($row["strand_name"]); ?></td>
                            <td><?php echo htmlspecialchars($row["grade_level"]); ?></td>
                            <td><?php echo htmlspecialchars($row["section_name"]); ?></td>
                            <td><?php echo htmlspecialchars($row["semester"]); ?></td>
                            <td>
                                <a href="enrolled_students_print.php?lrn=<?php echo $row['lrn']; ?>&id=<?php echo $row['enrollment_id']; ?>" class="btn btn-info" title="Print">
                                    <i class="bi bi-printer-fill"></i>
                                </a>
                                <a href="enrolled_students_print_schedule.php?lrn=<?php echo $row['lrn']; ?>&id=<?php echo $row['enrollment_id']; ?>" class="btn btn-info" title="Schedule">
                                    <i class="bi bi-calendar-check"></i>
                                </a>
                                <a href="enrolled_students_view.php?lrn=<?php echo $row['lrn']; ?>&id=<?php echo $row['enrollment_id']; ?>" class="btn btn-info" title="View">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                <a href="enrolled_students_edit.php?lrn=<?php echo $row['lrn']; ?>&id=<?php echo $row['enrollment_id']; ?>" class="btn btn-primary" title="Edit">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <a href="#" class="btn btn-danger" title="Delete" onclick="confirmDelete(<?php echo $row['enrollment_id']; ?>)">
    <i class="bi bi-trash-fill"></i>
</a>
                            </td>
                        </tr>
                    <?php }
                }

                // Grade 11 Table
                $sql_grade11 = "SELECT 
                es.enrollment_id,
                es.lrn,
                es.strand_id,
                es.curriculum_id,
                es.section_id,
                es.schedules_id,
                es.section_advisers_id,
                es.registration_date,
                e.last_name,
                e.first_name,
                e.middle_name,
                e.extension_name,
                st.strand_name,
                sec.section_name,
                es.grade_level,
                es.school_year,
                es.semester
            FROM 
                enrolled_student_tbl AS es
            JOIN 
                enrollment_tbl AS e ON es.lrn = e.lrn
            JOIN 
                strand_tbl AS st ON es.strand_id = st.strand_id
            JOIN 
                curriculum_tbl AS c ON es.curriculum_id = c.curriculum_id
            JOIN 
                section_tbl AS sec ON es.section_id = sec.section_id
            JOIN 
                schedules_tbl AS sch ON es.schedules_id = sch.schedules_id
            JOIN 
                section_advisers_tbl AS sa ON es.section_advisers_id = sa.section_advisers_id
            WHERE 
                es.grade_level = 11 AND es.school_year = '$school_year' AND es.semester = '$semester';
            ";
                $result_grade11 = $conn->query($sql_grade11);

                if ($result_grade11->num_rows > 0) { ?>
                    <table id="grade11-table" class="table table-bordered table-sm table-hover">
                        <thead>
                            <tr>
                                <th colspan="7">Grade 11</th>
                            </tr>
                            <tr>
                                <th>LRN</th>
                                <th>Name</th>
                                <th>Strand</th>
                                <th>Grade</th>
                                <th>Section</th>
                                <th>Semester</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php renderTable($result_grade11); ?>
                        </tbody>
                    </table>
                <?php } else { ?>
                    <p>No Grade 11 registration records found.</p>
                <?php }

                // Grade 12 Table
                $sql_grade12 = "SELECT 
                es.enrollment_id,
                es.lrn,
                es.strand_id,
                es.curriculum_id,
                es.section_id,
                es.schedules_id,
                es.section_advisers_id,
                es.registration_date,
                e.last_name,
                e.first_name,
                e.middle_name,
                e.extension_name,
                st.strand_name,
                sec.section_name,
                es.grade_level,
                es.school_year,
                es.semester
            FROM 
                enrolled_student_tbl AS es
            JOIN 
                enrollment_tbl AS e ON es.lrn = e.lrn
            JOIN 
                strand_tbl AS st ON es.strand_id = st.strand_id
            JOIN 
                curriculum_tbl AS c ON es.curriculum_id = c.curriculum_id
            JOIN 
                section_tbl AS sec ON es.section_id = sec.section_id
            JOIN 
                schedules_tbl AS sch ON es.schedules_id = sch.schedules_id
            JOIN 
                section_advisers_tbl AS sa ON es.section_advisers_id = sa.section_advisers_id
            WHERE 
                es.grade_level = 12 AND es.school_year = '$school_year' AND es.semester = '$semester';
            ";
                $result_grade12 = $conn->query($sql_grade12);

                if ($result_grade12->num_rows > 0) { ?>
                    <table id="grade12-table" class="table table-bordered table-sm table-hover">
                        <thead>
                            <tr>
                                <th colspan="7">Grade 12</th>
                            </tr>
                            <tr>
                                <th>LRN</th>
                                <th>Name</th>
                                <th>Strand</th>
                                <th>Grade</th>
                                <th>Section</th>
                                <th>Semester</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php renderTable($result_grade12); ?>
                        </tbody>
                    </table>
                <?php } else { ?>
                    <p>No Grade 12 registration records found.</p>
                <?php }

                $conn->close();
                ?>
            </div>
        </div>
    </div>
</div>
<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this record? This action cannot be undone. 
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <a id="confirmDeleteButton" href="#" class="btn btn-danger">Delete</a>
            </div>
        </div>
    </div>
</div>


<!-- JavaScript -->
<script>
    function confirmDelete(id) {
        // Set the href attribute of the delete button in the modal
        document.getElementById('confirmDeleteButton').href = 'enrolled_students.php?id=' + id;

        // Show the modal
        var deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        deleteModal.show();
    }
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    function sortTable(tableId, columnIndex, ascending) {
        const table = document.getElementById(tableId);
        if (!table) return; // Ensure table exists

        const rows = Array.from(table.querySelector('tbody').rows);
        const compare = (rowA, rowB) => {
            const cellA = rowA.cells[columnIndex].innerText.trim();
            const cellB = rowB.cells[columnIndex].innerText.trim();
            
            const isNumeric = !isNaN(cellA) && !isNaN(cellB);
            if (isNumeric) {
                return ascending ? cellA - cellB : cellB - cellA;
            } else {
                return ascending ? cellA.localeCompare(cellB) : cellB.localeCompare(cellA);
            }
        };
        
        rows.sort(compare);
        rows.forEach(row => table.querySelector('tbody').appendChild(row));
    }

    function setupSorting(tableId) {
        const table = document.getElementById(tableId);
        if (!table) return; // Ensure table exists
        
        const headers = table.querySelectorAll('thead th');
        headers.forEach((header, index) => {
            header.addEventListener('click', () => {
                const ascending = !header.classList.contains('ascending');
                headers.forEach(h => h.classList.remove('ascending', 'descending'));
                header.classList.add(ascending ? 'ascending' : 'descending');
                sortTable(tableId, index, ascending);
            });
        });
    }

    // Set up sorting for both tables if they exist
    setupSorting('grade11-table');
    setupSorting('grade12-table');
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>