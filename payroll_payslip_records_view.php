<?php
include("db-connect.php");

if (isset($_POST['save'])) {
    $payslipstatus = $_POST['payslipstatus']; 
    $Payroll_id = $_GET['Payroll_id'];

        $sql_insert = "UPDATE payroll_payslip_tbl SET 
        payslipstatus = '$payslipstatus'
        WHERE Payroll_id = '$Payroll_id' AND Employee_id = '" . $_GET["id"] . "'";

        
        $result = mysqli_query($conn, $sql_insert);

        if ($result) {
            echo "<script>alert('Record Successfully Updated');</script>"; 
            echo "<script>window.location.href='payroll_payslip_records.php';</script>";
        } else {
            echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
        }
    }



$query = "SELECT * FROM `payroll_employee_details_tbl` WHERE Employee_id='" . $_GET["id"] . "'";
$query_run = mysqli_query($conn, $query);

if (mysqli_num_rows($query_run) > 0) {
    foreach ($query_run as $Employee) {
        $query1 = "SELECT * FROM `payroll_payslip_tbl` WHERE Payroll_id='" . $_GET["Payroll_id"] . "'";
        $query_run1 = mysqli_query($conn, $query1);
        
        if (mysqli_num_rows($query_run1) > 0) {
            foreach ($query_run1 as $pay) {

        ?>
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lincoln School Payroll</title>
    <link href="payroll_css.css" rel="stylesheet" type="text/css">
    <style>
            .payslipstatus {
            position: relative;
            font-size: 14pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: bold;
            color: #000;
            margin-left: 450px;
            top: 30px;
            background-color: #ffc107;
            height: 30px;
            width: 200px;
        }
            .save {
            position: relative;
            left: 700px;
            top: 30px;
            width: 200px;
            height: 40px;
            border-radius: 40px;
            background-color: #02f537;
            border-width: 1px;
            cursor: pointer;
            font: bolder;
            font-size: 16px;
            color: #000000;
        }
            .save:hover {
            background-color: rgb(218, 218, 218);
            color: black;
        }
        .pending {
            background-color: orange;
        }
        .settled {
            background-color: green;
            color: #fff;
        }
        .voided {
            background-color: red;
            color: #fff;
        }
    </style>
</head>
<body>
<div class="paneltophomepage">
    <h1 class="lincolnschoolofartsandlanguages">Lincoln School Payroll</h1>
</div>

<div class="whitepaneltop">
    <h1 class="pagelabel">EMPLOYEE DETAILS</h1>
    <form method="post">
    <select class="payslipstatus" name="payslipstatus" id="payslipstatus">
                <option value="Pending" <?php if ($pay['payslipstatus'] == 'Pending') echo 'selected'; ?>>Pending</option>
                <option value="Settled" <?php if ($pay['payslipstatus'] == 'Settled') echo 'selected'; ?>>Settled</option>
                <option value="Voided" <?php if ($pay['payslipstatus'] == 'Voided') echo 'selected'; ?>>Voided</option>
            </select>
        <button class="save" name="save" type="Submit">Save</button>
    </form>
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
    <h2 class="employeeIDtxt">ID</h2>
    <input class="employeeID" type="text" name="CashierID" value="<?php echo $Employee['Employee_id'];?>" readonly>
    <h2 class="nameofemployeetxt">Name of Employee</h2>
    <input class="nameofemployee" type="text" name="CashierID" value="<?php echo $Employee['employee_firstname'] . ' ' . $Employee['employee_middlename'] . ' ' . $Employee['employee_lastname'];?>" readonly>
    <h2 class="positiontxt">Position</h2>
    <input class="position" type="text" name="CashierID" value="<?php echo $Employee['employee_position'];?>" readonly>
    <h2 class="employeenotxt">Employee No.</h2>
    <input class="employeeno" type="text" name="CashierID" value="<?php echo $Employee['employee_number'];?>" readonly>
    <h2 class="statustxt">Status</h2>
    <input class="status" type="text" name="CashierID" value="<?php echo $Employee['employee_status'];?>" readonly>
    <h2 class="bassicsalaryprtxt">Basic Salary (Per Hour)</h2>
    <input class="bassicsalarypr" type="text" name="CashierID" value="<?php echo $Employee['employee_BSP'];?>" readonly>
    <h2 class="ssstxt">SSS</h2>
    <input class="sss" type="text" name="CashierID" value="<?php echo $Employee['employee_sss'];?>" readonly>
    <h2 class="ectxt">EC</h2>
    <input class="ec" type="text" name="CashierID" value="<?php echo $Employee['employee_ec'];?>" readonly>
    <h2 class="pagibigtxt">Pagibig</h2>
    <input class="pagibig" type="text" name="pagibig" value="<?php echo $Employee['employee_pagibig'];?>" readonly>
    <h2 class="philhealthtxt">Phil Health</h2>
    <input class="philhealth" type="text" name="philhealth" value="<?php echo $Employee['employee_phil_health'];?>" readonly>
    </a>
</div>
<div class="payslipdiv">
<form method="post">
<h1 class="paysliplabel">PAYSLIP</h1>

        <h2 class="employeeID1txt">ID</h2>
        <input class="employeeID1" type="text" name="Payroll_id" value="<?php echo $pay['Payroll_id'];?>" readonly>
        <h2 class="payrolldateissuedtxt">Payroll Date Issued</h2>
        <input class="payrolldateissued" type="text" name="payrolldateissued" value="<?php echo $pay['Payslip_issued_date'];?>" >

        <h2 class="basicpaytxt">Basic Pay</h2>
        <input class="basicpay" type="text" name="basicpay" value="<?php echo $pay['Basic_pay'];?>" readonly>
        <h2 class="Absencestxt">Absences</h2>
        <input class="Absences" type="text" name="Absences" value="<?php echo $pay['Absences'];?>"readonly>
        <h2 class="leavetxt">Leave(LWP)</h2>
        <input class="leave" type="text" name="leave" value="<?php echo $pay['Leave_without_pay'];?>"readonly>
        <h2 class="latetxt">Late</h2>
        <input class="late" type="text" name="late" value="<?php echo $pay['Late'];?>"readonly >
        <h2 class="undertimetxt">Under Time</h2>
        <input class="undertime" type="text" name="undertime" value="<?php echo $pay['Undertime'];?>" readonly>
        <h2 class="overbreaktxt">Over Break</h2>
        <input class="overbreak" type="text" name="overbreak" value="<?php echo $pay['Overtime'];?>" readonly>
        <h2 class="netbasicpaytxt">Net Basic Pay</h2>
        <input class="netbasicpay" type="text" name="netbasicpay" value="<?php echo $pay['Net_basic_pay'];?>" readonly>
        
        <h2 class="sss1txt">SSS</h2>
        <input class="sss1" type="text" name="sss1" value="" >
        <h2 class="pagibig1txt">Pagibig</h2>
        <input class="pagibig1" type="text" name="pagibig1" value="" >
        <h2 class="philhealth1txt ">Phil Health</h2>
        <input class="philhealth1" type="text" name="philhealth1" value="" >
        <h2 class="withholdingtaxtxt">Withholding Tax</h2>
        <input class="withholdingtax" type="text" name="withholdingtax" value="" >
        <h2 class="Deductionstxt">Deductions</h2>
        <input class="Deductions" type="text" name="Deductions" value="<?php echo $pay['Deduction'];?>" readonly>
        <h2 class="ec1txt">EC</h2>
        <input class="ec1" type="text" name="ec1" value="" >
        <h2 class="netpaytxt">Net Pay</h2>
        <input class="netpay" type="text" name="netpay" value="<?php echo $pay['Net_pay'];?>" readonly>
        </form>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const selectElement = document.getElementById('payslipstatus');

        function updateColor() {
            selectElement.classList.remove('pending', 'settled', 'voided');
            const status = selectElement.value;
            if (status === 'Pending') {
                selectElement.classList.add('pending');
            } else if (status === 'Settled') {
                selectElement.classList.add('settled');
            } else if (status === 'Voided') {
                selectElement.classList.add('voided');
            }
        }

        // Initial color set based on the selected option
        updateColor();

        // Change color when a new option is selected
        selectElement.addEventListener('change', updateColor);
    });
</script>
</body>
</html>
<?php
    }
}
    }
}
?>
