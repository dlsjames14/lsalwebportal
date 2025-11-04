<?php
include("db-connect.php");

if (isset($_POST['Updateemployee'])) {
    $employee_position = $_POST['employee_position'];
    $employee_number = $_POST['employee_number'];
    $employee_status = $_POST['employee_status'];
    $employee_BSP = $_POST['employee_BSP'];
    $employee_sss = $_POST['employee_sss'];
    $employee_ec = $_POST['employee_ec'];
    $employee_pagibig = $_POST['pagibig'];
    $philhealth = $_POST['philhealth'];
    $CBS = $employee_BSP * 8 * 22;
    $CSSS = $CBS* .14;
    $Cpagibig = $CBS * .02;
    $Cphilhealth = $CBS * .045;
    $Cec = 10;

    if ($Cpagibig > 5000) {
        $Cpagibig = 5000;
        $CSSS = 4200;
        $Cphilhealth = 4050;
        
        $sql_update = "UPDATE payroll_employee_details_tbl SET  
        employee_position = '$employee_position', 
        employee_number = '$employee_number', 
        employee_status = '$employee_status', 
        employee_BSP = '$employee_BSP', 
        employee_sss = '$CSSS', 
        employee_ec = '$Cec',  
        employee_pagibig = '$Cpagibig', 
        employee_phil_health = '$Cphilhealth' 
        WHERE Employee_id='" . $_GET["id"] . "'";

    }
    else if ($Cphilhealth > 4050) {
        $CSSS = 4200;
        $Cphilhealth = 4050;
        
        $sql_update = "UPDATE payroll_employee_details_tbl SET  
        employee_position = '$employee_position', 
        employee_number = '$employee_number', 
        employee_status = '$employee_status', 
        employee_BSP = '$employee_BSP', 
        employee_sss = '$CSSS', 
        employee_ec = '$Cec',  
        employee_pagibig = '$Cpagibig', 
        employee_phil_health = '$Cphilhealth' 
        WHERE Employee_id='" . $_GET["id"] . "'";

    } 
    else if ($CSSS > 4200) {
        $CSSS = 4200;
        
        $sql_update = "UPDATE payroll_employee_details_tbl SET  
        employee_position = '$employee_position', 
        employee_number = '$employee_number', 
        employee_status = '$employee_status', 
        employee_BSP = '$employee_BSP', 
        employee_sss = '$CSSS', 
        employee_ec = '$Cec',  
        employee_pagibig = '$Cpagibig', 
        employee_phil_health = '$Cphilhealth' 
        WHERE Employee_id='" . $_GET["id"] . "'";

    } else {
        $sql_update = "UPDATE payroll_employee_details_tbl SET  
                        employee_position = '$employee_position', 
                        employee_number = '$employee_number', 
                        employee_status = '$employee_status', 
                        employee_BSP = '$employee_BSP', 
                        employee_sss = '$CSSS', 
                        employee_ec = '$Cec',  
                        employee_pagibig = '$Cpagibig', 
                        employee_phil_health = '$Cphilhealth' 
                        WHERE Employee_id='" . $_GET["id"] . "'";
        
    }
    $result = mysqli_query($conn, $sql_update);

    if ($result) {
        echo "<script>alert('Record Successfully Updated');</script>"; 
        echo "<script>window.location.href='payroll_employee_details.php?id=" . $_GET["id"] . "';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}

$query = "SELECT * FROM `payroll_employee_details_tbl` WHERE Employee_id='" . $_GET["id"] . "'";
$query_run = mysqli_query($conn, $query);

if (mysqli_num_rows($query_run) > 0) {
    foreach ($query_run as $Employee) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lincoln School Payroll</title>
    <link href="payroll_css.css" rel="stylesheet" type="text/css">
</head>
<body>
<div class="paneltophomepage">
    <h1 class="lincolnschoolofartsandlanguages">Lincoln School Payroll</h1>
</div>
<div class="whitepaneltop">
    <h1 class="pagelabel">EMPLOYEE DETAILS</h1>
</div>
<div class="panelside">
    <div class="blacklinecontainer">
        <hr class="blackline">
    </div>
    <img src="images/schoollogo.png" alt="Lincoln School of Arts and Languages" class="SchoolLogo" name="SchoolLogo">
    <a href="http://localhost/CapstoneLSAL/payroll_home.php">
        <button class="mainUISM" name="home" type="Submit">HOME</button>
    </a>
    <a href="payroll_employee_table.php">
        <button class="mainUIF" name="employee table" type="Submit">EMPLOYEE TABLE</button>
    </a>
    <a href="payroll_payslip_records.php">
        <button class="mainUIC" name="payslip records" type="Submit">PAYSLIP RECORDS</button>
    </a>
    <a href="#.php">
        <button class="mainUII" name="log out" type="Submit">LOG OUT</button>
    </a>
</div>
</div>
</div>
<div class="panelbody">
    <form method="post">
        <h2 class="employeeIDtxt">ID</h2>
        <input class="employeeID" type="text" name="Employee_id" value="<?php echo $Employee['Employee_id'];?>" readonly>
        <h2 class="nameofemployeetxt">Name of Employee</h2>
        <input class="nameofemployee" type="text" name="CashierID" value="<?php echo $Employee['employee_firstname'] . ' ' . $Employee['employee_middlename'] . ' ' . $Employee['employee_lastname'];?>" readonly>
        <h2 class="positiontxt">Position</h2>
        <input class="position" type="text" name="employee_position" value="<?php echo $Employee['employee_position'];?>" >
        <h2 class="employeenotxt">Employee No.</h2>
        <input class="employeeno" type="text" name="employee_number" value="<?php echo $Employee['employee_number'];?>" >
        <h2 class="statustxt">Status</h2>
        <input class="status" type="text" name="employee_status" value="<?php echo $Employee['employee_status'];?>" >
        <h2 class="bassicsalaryprtxt">Basic Salary(Per Hour)</h2>
        <input class="bassicsalarypr" type="text" name="employee_BSP" value="<?php echo $Employee['employee_BSP'];?>" >
        <h2 class="ssstxt">SSS</h2>
        <input class="sss" type="text" name="employee_sss" value="<?php echo $Employee['employee_sss'];?>" readonly>
        <h2 class="ectxt">EC</h2>
        <input class="ec" type="text" name="employee_ec" value="<?php echo $Employee['employee_ec'];?>" readonly >
        <h2 class="pagibigtxt">Pagibig</h2>
        <input class="pagibig" type="text" name="pagibig" value="<?php echo $Employee['employee_pagibig'];?>" readonly >
        <h2 class="philhealthtxt">Phil Health</h2>
        <input class="philhealth" type="text" name="philhealth" value="<?php echo $Employee['employee_phil_health'];?>" readonly>
        <input class="Updateemployee " name="Updateemployee" type="Submit" value="Update">
    </form>
</div>
<a href="payroll_employee_details.php?id=<?= $Employee['Employee_id']; ?>">
        <button class="cancelupdatebtn " name="editemployeebtn" type="Submit">CANCEL</button>
    </a>
<div class="payslipdiv">
</div>
</body>
</html>
<?php
    }
}
?>
