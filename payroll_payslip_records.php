<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lincoln School Payroll</title>
    <link href= "payrollb.css" rel="stylesheet" type="text/css">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css">
    <!-- ... bi icon ... -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- ... fas fa icon ... -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css">
</head>
<body>
<div class ="paneltophomepage ">
<h1 class ="lincolnschoolofartsandlanguages ">Lincoln School Payroll</h1>
</div>
<div class="whitepaneltop ">
 <h1 class="pagelabel "> Payslip Records</h1>   
</div>
<div class="panelside ">
<div class="blacklinecontainer">
<hr class="blackline">
</div>
<img src="images/schoollogo.png"  alt="Lincoln School of Arts and Languages" class ="SchoolLogo " name="SchoolLogo ">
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
<div class="panelbody ">
<div class="content">
    <div class="container">
        <table class="table">
          <thead>
            <tr>
              <th>Payroll ID</th>
              <th>Employee ID</th>
              <th>Payslip Issued Date</th>
              <th>Payslip Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php

            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "lincolnschool_db";
      
            $conn = new mysqli($servername, $username, $password, $dbname);
            if ($conn->connect_error) {
              die("Connection failed: " . $conn->connect_error);
            }
      
            $sql = "SELECT Payroll_id, Employee_id, Payslip_issued_date, payslipstatus FROM payroll_payslip_tbl";
            $result = $conn->query($sql);
      
            if ($result->num_rows > 0) {
              while($row = $result->fetch_assoc()) {
                  $status = $row["payslipstatus"];
                  $color = '';
                  if ($status == 'Pending') {
                      $color = 'orange';
                  } elseif ($status == 'Settled') {
                      $color = 'green';
                  } elseif ($status == 'Voided') {
                      $color = 'red';
                  }
                  echo "<tr>
                          <td>".$row["Payroll_id"]."</td>
                          <td>".$row["Employee_id"]."</td>
                          <td>".$row["Payslip_issued_date"]."</td>
                          <td style='background-color: $color;'>".$status."</td>
                          <td><a href='payroll_payslip_records_view.php?id=" . $row["Employee_id"] . "&Payroll_id=" . $row["Payroll_id"] . "' class='btn btn-primary view-details' data-bs-toggle='modal' data-bs-target='#payrollModal'><i class='bi bi-eye'></i> View</a></td>
                        </tr>";
              }
          } else {
              echo "<tr><td colspan='5'>0 results</td></tr>";
          }
          $conn->close();
          ?>
          </tbody>
        </table>
      </div>
</div>
</div>
</body>
</html>