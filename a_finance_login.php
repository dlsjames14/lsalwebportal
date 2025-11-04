<?php
session_start();

$mysqli = new mysqli("localhost", "root", "", "lincolnschool_db");

if($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['login'])) {
        
        $email = $_POST['email'];
        $password = $_POST['password'];

        $sql = "SELECT * FROM finance_user_tbl WHERE finance_email = '$email' AND finance_password = '$password'";
        $result = $mysqli->query($sql);

        if ($result->num_rows == 1) {
            $_SESSION['email'] = $email;
            header("Location: payroll_home.php"); // pachange na lang 
            exit;
        } else {
            $error_message = "Invalid email or password"; 
        }
    } elseif (isset($_POST['register'])) {
        // Register form submitted
        $email = $_POST['email'];
        $password = $_POST['password'];

        $sql = "INSERT INTO finance_user_tbl (finance_email, finance_password) VALUES ('$email', '$password')";
        if ($mysqli->query($sql) === TRUE) {
            $_SESSION['email'] = $email;
            header("Location: finance_login.php");
            exit;
        } else {
            $register_error = "Error: " . $sql . "<br>" . $mysqli->error;
        }
    }
}

$mysqli->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="bootstrap-icons-1.11.1/bootstrap-icons.min.css " rel="stylesheet">
    <style>
        body {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url(images/background.jpg);
            background-size: cover;
        }
        .center-card {
            display: flex;
            margin-left: 700px;
            margin-top: 20px;
            align-items: center;
            height: 100vh;
        }
        .custom-card {
            border-radius: 20px;
            border: 1px solid rgba(63, 63, 63, 0.158);
            max-width: 400px; 
            width: 120%; 
            padding: 1rem; 
            background-color: rgba(250, 250, 250, 0.6); 
            opacity: 5px;
        }
        /* login button  */
        .custom-login-btn {
            width: 100%;
        }
        /* OR  */
        .content__or-text {
            display: flex;
            justify-content: space-between;
            align-items: center;
            text-transform: uppercase;
            font-size: 13px;
            column-gap: 18px;
            margin-top: 18px;
        }
        /* OR  */
        .content__or-text span:nth-child(3),
        .content__or-text span:nth-child(1) {
            display: block;
            width: 100%;
            height: 1px;
            background-color: rgb(219, 219, 219);
        }
/*top bar*/  
.paneltophomepage {
  position: fixed; 
  top: 0; 
  left: 0; 
  width: 100%; 
  height: 110px; 
  background-color: #1E3F66;
  z-index: 2;

}
.SchoolLogo {
  position: fixed;
  left: 30px;
  top: 1px;
  width: 100px;
  height: 100px;
  background-color: transparent;
  color: #FFFFFF;
  cursor: pointer;
  z-index: 99999;
  border: none;
  transition: transform 0.3s ease; 
  }
  .lincolnschoolofartsandlanguages {
  color: #FFFFFF ;
  position: fixed;
  left: 150px;
  top: 35px;
  z-index: 2;
  text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
  font-family: sans-serif;
  font-size:30px;
  font-weight: 700;
  }
  .login {
   font-family: 'Poppins', Helvetica, Arial, Lucida, sans-serif !important;
   color: #FFFFFF;
   position: fixed;
   left: 950px;
   top: 15px;
   z-index: 2;
   font-size: 20px !important;
   font-weight: 600 !important;
   text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
}
.StudentPortal {  
   position: fixed;
    left: 950px;
    top: 60px;
    color: #FFFFFF;
    border-radius: 10px;
    border: 1px solid #ffffff;
    font-size: 16px;
    font-family: 'Poppins', Helvetica, Arial, Lucida, sans-serif !important;
    background-color: #1E3F66;
    width: 200px;
    height: 40px;
    z-index: 999;
}
.StudentPortal:hover {
        border-color: #1E3F66; 
    }
.EmployeePortal {   
    position: fixed;
    left: 1180px;
    top: 60px;
    color: #FFFFFF;
    border-radius: 10px;
    border: 1px solid #ffffff;
    font-size: 16px;
    font-family: 'Poppins', Helvetica, Arial, Lucida, sans-serif !important;
    background-color: #1E3F66;
    width: 200px;
    height: 40px;
    z-index: 999;
}
.EmployeePortal:hover {
        border-color: #1E3F66; 
    }
    .EmployeePortal1 {   
    position: fixed;
    left: 1410px;
    top: 60px;
    color: #FFFFFF;
    border-radius: 10px;
    border: 1px solid #ffffff;
    font-size: 16px;
    font-family: 'Poppins', Helvetica, Arial, Lucida, sans-serif !important;
    background-color: #1E3F66;
    width: 200px;
    height: 40px;
    z-index: 999;
}
.EmployeePortal1:hover {
        border-color: #1E3F66; 
    }
          
    </style>
</head>
<body>
<div class ="paneltophomepage ">
<img src="images/schoollogo.png"  alt="Lincoln School of Arts and Languages" class ="SchoolLogo " name="SchoolLogo ">
<h1 class ="lincolnschoolofartsandlanguages ">Lincoln School of Arts and Languages Admin Portal</h1>";
<div class ="Menu ">
<h1 class="login ">LOGIN TO YOUR PORTALS</h1>
<a href="MIS_loginPage.php">   
<button class="StudentPortal " alt="Menu" type="Submit">MIS</button>
</a>
<a href="a_registrar_login.php">   
<button class="EmployeePortal " alt="Menu" type="Submit">Registrar</button>
</a>
</a>
<a href="a_finance_login.php">   
<button class="EmployeePortal1 " alt="Menu" type="Submit">Finance</button>
</a>
</div>
</div>
<div class="container center-card">
        <div class="col-md-4">
            <div class="card custom-card">
                <div class="card-body">
                <h5 class="card-title text-center" style="font-family: Inter; margin-top: -10px; margin-bottom: 20px; font-size: 30px; color: #1E3F66;">Finance Portal</h5>
                    <!-- Login Form -->
                    <?php if (isset($error_message)): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo $error_message; ?>
                            <button type="button" class="btn-close" style="margin-left: 90px;" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                    <form action="" method="POST" id="loginForm">
                        <div class="mb-3 form-floating">
                            <input type="email" class="form-control" id="emailLogin" name="email" placeholder=" " required>
                            <label for="emailLogin">Email</label>
                        </div>
                        <div class="mb-3 form-floating">
                            <input type="password" class="form-control" id="passwordLogin" name="password" placeholder=" " required>
                            <label for="passwordLogin">Password</label>
                        </div>
                        <button type="submit" class="btn btn-primary custom-login-btn" name="login">Login</button>
                    </form>
                    <div class="content__or-text">
                        <span></span>
                        <span>OR</span>
                        <span></span>
                    </div>
                    <!-- Create Account Button -->
                    <button type="button" class="btn btn-link" style="margin-left: 90px; margin-top: 10px; color: #1E3F66;" data-bs-toggle="modal" data-bs-target="#createAccountModal" title='Create Account'>
                        Create an Account?
                    </button>
                </div>
            </div>
        </div>

<!-- Create Account Modal -->
<div class="modal fade" id="createAccountModal" tabindex="-1" aria-labelledby="createAccountModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createAccountModalLabel">Create Account</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Register Form -->
                <form action="" method="POST" id="registerForm">

                    <div class="row mb-1">
                        <div class="col">
                        <div class="form-floating">
                            <input type="email" class="form-control" id="emailRegister" name="email" placeholder=" " required>
                            <label for="emailRegister">Email</label>
                        </div>
                        </div>
                        <div class="col">
                            <div class="form-floating">
                                <input type="password" class="form-control" id="passwordRegister" name="password" placeholder=" " required>
                                <label for="passwordRegister">Password</label>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary" style="margin-left: 200px; margin-top: 20px;" name="register">Save</button>
                    <?php if(isset($register_error)) { echo "<p class='text-danger'>$register_error</p>"; } ?>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
