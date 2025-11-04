<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "lincolnschool_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the surname from the URL parameter
$surname = isset($_GET['surname']) ? $_GET['surname'] : '';

// Prepare and execute the SQL query with a WHERE clause if surname is provided
$sql = "SELECT id, surname, first_name, middle_name, submission_date, birthday FROM application_tbl";
if ($surname) {
    $sql .= " WHERE surname = ?";
}

$stmt = $conn->prepare($sql);

if ($surname) {
    $stmt->bind_param("s", $surname);
}

$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LSAL Admission</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css">
    <!-- ... bi icon ... -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- ... fas fa icon ... -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css">
    <style>

        .admissioncontainer {
            width: 1200px; 
            height: 100%;
            margin-left: auto; 
            margin-right: auto; 
            background-color:transparent;
            border-radius: 20px;
        }
        .trapezoid {
        width: 500px;
        height: 50px; 
        border-bottom: 100px solid #3245c2;
        border-left: 50px solid transparent; 
        border-right: 50px solid transparent; 
        margin-left: auto; 
        margin-right: auto;
    
        }
        .lsaladmission {
            position: relative;
            font-size: 19pt;
            font-family: Helvetica, Arial, sans-serif;
            font-weight: Bolder;
            display: inline;
            color: #fff;
            top: 40px;
            margin-left: 13px;
        }
        .admissionwelcome {
            position: relative;
            height: auto;
            background-color: #fff;
            border-radius: 2px;
            border-top: 40px solid #3245c2;
        }
        .personalinfo {
            font-size: 34pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: lighter;
            margin-left: 30px;
        }
        .WelcometoLincolnSchool {
            font-size: 16pt;
            font-family: Helvetica, Arial, sans-serif;
            font-weight: lighter;
            margin-left: 30px;
        }
        .requirementspharagraph {
            position: relative;
            font-family: Arial, sans-serif;
            font-weight: lighter;
            margin-left: 30px;
            margin-right: 30px;
            text-align: justify;
            top: -80px;
        }

        /*diviosions for onformation*/
        .div1 {
        position: relative;
        height: 200px;
        background-color: #fff;
        margin-top: 20px;
        border-radius: 20px;
        border-top: 60px solid #3245c2;
        }
        .div2 {
        position: relative;
        height: 200px;
        background-color: #fff;
        margin-top: 20px;
        border-radius: 10px;
        }
        .div6 {
        position: relative;
        margin-top: 165px;
        height: 80px;
        width: 100%;
        background-color: #3245c2;
        }
        /*admission main pannel*/
        .brownpannel1 {
        position: relative;
        height: 120px;
        background-color: rgba(245, 245, 245, 0.89);;
        border-radius: 10px;
        display: flex;
        justify-content: center; 
        align-items: center; 
        }
        .traptitle {
            position: relative;
        width: 300px;
        height: 30px; 
        border-bottom: 50px solid #28427B;
        border-right: 40px solid transparent;
        top: -50px;
        } 
        .traptitletext {
            position: relative;
            font-size: 16pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: bolder;
            color: #ffffff;
            margin-left: 30px;
            top: 15px;
        }
        /*body content*/
        .bodytitletext {
            position: relative;
            font-size: 18pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: bolder;
            color: #000;
            margin-left: 30px;
            top: -80px;
            
        }
        .appstatdiv {
        display: flex;
        justify-content: center; 
        align-items: center; 
        }
        .search {
        position: relative;
        height: 30px;
        width: 350px;
        border: 1px solid #000;
        margin-left: 3px;
        margin-right: 3px;
        border-radius: 2px;
        }
        .divforlabelappstatdivtext {
            font-size: 18pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: bolder;
            margin-right: 10px;
        }
        /*brown panel bbuttons*/
        .navbutton {
        position: relative;
        height: 40px;
        width: 160px;
        background-color: #28427B;
        top: -25px;
        font-size: 12pt;
        font-weight: bolder;
        font-family: Arial, sans-serif;
        color: #fff;
        border: 1px solid blue;
      }
        .navbutton:hover {
          background-color: grey;
        }
        .navbutton1 {
        position: relative;
        height: 40px;
        width: 1160px;
        margin-left:20px;
        background-color: #28427B;
        top: 50px;
        font-size: 12pt;
        font-weight: bolder;
        font-family: Arial, sans-serif;
        color: #fff;
        border: 1px solid blue;
      }
        .navbutton1:hover {
          background-color: grey;
        }
        .informationlabel1{
            position: relative;
            font-size: 18pt;
            font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
            font-weight: lighter;
            margin-left: 30px;
            top: 40px;
        }
        .navbutton2 {
        position: relative;
        height: 35px;
        width: 250px;
        background-color: #28427B;
        font-size: 12pt;
        font-weight: bolder;
        font-family: Arial, sans-serif;
        color: #fff;
        margin-left: 10px;
        border-radius: 3px;
        border: 1px solid blue;
      }
        .navbutton2:hover {
          background-color: grey;
        }
        .inputdata {
        position: relative;
        width: 550px;
        margin-left: 30px;
        margin-right: 30px;
        height: 40px;
        font-size: 16px;
        border-bottom: 1px solid #000;
        border-top: none;
        border-left: none;
        border-right: none;
        background: none;
        outline: none;
        top: 70px;
        }
        .inputdata1 {
        position: relative;
        width: 300px;
        margin-left: 30px;
        margin-right: 30px;
        height: 40px;
        font-size: 16px;
        border-bottom: 1px solid #000;
        border-top: none;
        border-left: none;
        border-right: none;
        background: none;
        outline: none;
        top: 70px;
        }
        .copyrightlabel {
        position: relative;
        font-size: 18pt;
        font-family: 'docs-Roboto', Helvetica, Arial, sans-serif;
        font-weight: lighter;
        text-align: center;
        top: 20px;
        color: #fff; 
        }
        .table {
        margin-top: 20px;
    }
    </style>
</head>
<body style="background-color: rgb(195, 198, 236);">
<div class="admissioncontainer">
<div class="trapezoid">
<h1 class="lsaladmission">LINCOLN SCHOOL ADMISSION</h1>
</div>  
<div class="admissionwelcome">
<div class="brownpannel1">
<div>
<a href="admission_home.php">
<button class="navbutton" type="Submit">Requirements</button>
</a>
<a href="admission_selection_Process.php">
<button class="navbutton" type="Submit">Selection Process</button>
</a>
<a href="admission_application_status.php">
<button class="navbutton" type="Submit">Application Status</button>
</a>
<a href="admission_contact_us.php">
<button class="navbutton" type="Submit">Contact Us</button>
</a>
</div>
</div>
<div class="traptitle">
<h2 class="traptitletext">Application Status</h2>
</div>
<div class="appstatdiv">
<h2 class="divforlabelappstatdivtext">Enter surname</h2>
<input class="search" type="text" >
<button class="navbutton2" type="button" onclick="searchsurname()">Search</button>
</div>
    <div class="container">
        <table class="table rounded-table table-light table-bordered custom-table table-hover">
            <thead class="table-active">
                <tr>
                    <th>Lastname</th>
                    <th>Date of Application</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // make the view icon only and add tool tip in view 
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row["surname"] . ", " . $row["first_name"] . " " . $row["middle_name"] . "</td>";
                        echo "<td>" . $row["submission_date"] . "</td>"; 
                        echo "<td><button class='btn btn-primary view-details' data-bs-toggle='modal' data-bs-target='#birthdayModal' data-birthday='" . $row['birthday'] . "' data-id='" . $row['id'] . "'><i class='bi bi-eye'></i> View</button></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='2'>No records found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
</div>
<!--last division copyright division-->
<script>
        function searchsurname() {
            var surname = document.querySelector('.search').value;
            if (surname) {
                window.location.href = 'admission_application_status_2.php?surname=' + encodeURIComponent(surname);
            } else {
                alert('Please enter a surname.');
            }
        }
    </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Modal for Birthday Verification -->
<div class="modal fade" id="birthdayModal" tabindex="-1" aria-labelledby="birthdayModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="birthdayModalLabel">Verify Your Birthday</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <label for="inputBirthday">Enter your birthday:</label>
                <input type="date" id="inputBirthday" class="form-control">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="confirmBirthday">Confirm</button>
            </div>
        </div>
    </div>
</div>
 

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
<script>
    var selectedId;
    var selectedBirthday;

    $('#birthdayModal').on('show.bs.modal', function(event) {
    var button = $(event.relatedTarget); // Button that triggered the modal
    selectedBirthday = button.data('birthday'); // Extract info from data-* attributes
    selectedId = button.data('id'); // Extract the ID
    console.log("Selected Birthday:", selectedBirthday); // Debugging line
    console.log("Selected ID:", selectedId); // Debugging line
});

document.getElementById('confirmBirthday').addEventListener('click', function() {
    var inputBirthday = document.getElementById('inputBirthday').value;
    if (inputBirthday === selectedBirthday) {
        // Redirect to the application status view page using the ID
        window.location.href = 'application_status_view.php?id=' + selectedId; // Updated line
    } else {
        alert('Birthday does not match. Please try again.');
    }
});
</script>

</html>