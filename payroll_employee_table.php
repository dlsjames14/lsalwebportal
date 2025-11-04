<?php

$servername = "localhost"; 
$username = "root"; 
$password = ""; 
$dbname = "lincolnschool_db"; 


$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if(isset($_POST['submit'])){
    $Employee_id  = $_POST['Employee_id'];
    $employee_firstname = $_POST['employee_firstname'];
    $employee_middlename = $_POST['employee_middlename'];
    $employee_lastname = $_POST['employee_lastname'];
    $employee_position = $_POST['employee_position'];
    $employee_number = $_POST['employee_number'];
    $employee_status = $_POST['employee_status'];

    $sql = "INSERT INTO payroll_employee_details_tbl (employee_firstname, employee_middlename, employee_lastname, employee_position, employee_number, employee_status) 
            VALUES ('$employee_firstname', '$employee_middlename', '$employee_lastname', '$employee_position', '$employee_number', '$employee_status')";

    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
// Fetch data from database
$sql = "SELECT * FROM payroll_employee_details_tbl";
$result = $conn->query($sql);
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lincoln School Payroll</title>
    <link href="payrollb.css" rel="stylesheet" type="text/css">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <!-- ... bi icon ... -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- ... fas fa icon ... -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css">
</head>
<body>
<div class="paneltophomepage">
    <h1 class="lincolnschoolofartsandlanguages">Lincoln School Payroll</h1>
</div>
<div class="whitepaneltop">
    <h1 class="pagelabel"> Employee Table</h1>
    <!-- Button trigger modal -->
    <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#addEmployeeModal" style="margin-top: 25px; margin-left: 950px;">
        <i class="fas fa-add"></i>Add
    </button>
</div>
<div class="panelside">
    <div class="blacklinecontainer">
        <hr class="blackline">
    </div>
    <img src="images/schoollogo.png" alt="Lincoln School of Arts and Languages" class="SchoolLogo" name="SchoolLogo">
    <a href="payroll_home.php">
        <button class="mainUISM" name="home" type="SubmitT">HOME</button>
    </a>
    <a href="payroll_employee_table.php">
        <button class="mainUIF" name="employee table" type="Submit">EMPLOYEE TABLE</button>
    </a>
    <a href="payroll_payslip_records.php">
        <button class="mainUIC" name="payslip records" type="Submit">PAYSLIP RECORDS</button>
    </a>
    <a href=".php">
        <button class="mainUII" name="log out" type="Submit">LOG OUT</button>
    </a>
</div>
</div>
</div>
<div class="content">

    <div class="container mt-12">
        <!-- Add Modal -->
        <div class="modal fade" id="addEmployeeModal" tabindex="-1" aria-labelledby="addEmployeeModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addEmployeeModalLabel">Add Employee</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="" method="POST">
                            <label class="">Name</label>
                            <div class="form-floating mb-1">
                                <input type="text" class="form-control" id="employee_firstname" name="employee_firstname" placeholder="" required>
                                <label for="employee_firstname">First Name</label>
                            </div>
                            <div class="form-floating mb-1">
                                <input type="text" class="form-control" id="employee_middlename" name="employee_middlename" placeholder="" required>
                                <label for="employee_middlename">Middle Name</label>
                            </div>
                            <div class="form-floating mb-1">
                                <input type="text" class="form-control" id="employee_lastname" name="employee_lastname" placeholder="" required>
                                <label for="employee_lastname">Last Name</label>
                            </div>

                            <div class="row mb-1">
                                <div class="col">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="employee_position" name="employee_position" placeholder="" required>
                                        <label for="employee_position">Position</label>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="employee_number" name="employee_number" placeholder="" required>
                                        <label for="employee_number">Employee No.</label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-floating mb-1">
                                <input type="text" class="form-control" id="employee_status" name="employee_status" placeholder="" required>
                                <label for="employee_status">Status</label>
                            </div>

                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary" name="submit">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <!-- Display data in a table -->
        <div class="container mt-3">
            <table class="table table-sm table-hover">
                <thead>
                <tr>
                    <th>Name</th>
                    <th>Position</th>
                    <th>Employee No.</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row['employee_firstname'] . " " . $row['employee_middlename'] . " " . $row['employee_lastname'] . "</td>";
                        echo "<td>" . $row['employee_position'] . "</td>";
                        echo "<td>" . $row['employee_number'] . "</td>";
                        echo "<td>" . $row['employee_status'] . "</td>";
                        echo "<td><a href='payroll_employee_details.php?id=". $row['Employee_id'] ."' class='btn btn-primary'>view</a></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No records found</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
        
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
</body>
</html>
