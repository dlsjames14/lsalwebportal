<?php
session_start();

$mysqli = new mysqli("localhost", "root", "", "lincolnschool_db");

if($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['login'])) {
        
        $email = $_POST['email'];
        $password = $_POST['password'];

        // Retrieve user from database
        $sql = "SELECT * FROM payroll_user_tbl WHERE payroll_email = '$email' AND payroll_password = '$password'";
        $result = $mysqli->query($sql);

        if ($result->num_rows == 1) {
            $_SESSION['email'] = $email;
            header("Location: payroll_home.php");
            exit;
        } else {
            $error_message = "Invalid email or password";
        }
    } elseif (isset($_POST['register'])) {
        // Register form submitted
        $email = $_POST['email'];
        $password = $_POST['password'];

        // Insert data into database
        $sql = "INSERT INTO payroll_user_tbl (payroll_email, payroll_password) VALUES ('$email', '$password')";
        if ($mysqli->query($sql) === TRUE) {
            $_SESSION['email'] = $email;
            header("Location: payroll_loginpage.php");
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
        .navbar-custom {
            background-color: #1E3F66; 
            height: 105px;
            width: 100%;
            position: fixed;
            font-family: Inter;
        }
        .logo {
            background: url(images/logo.png); 
            position: absolute; 
            width: 113px;
            height: 113px;
            top: -5px ; 
            left: -5px;
            background-repeat: no-repeat;
            background-size: cover; 
            background-position: center; 
        }
        .center-card {
            display: flex;
            margin-left: 450px;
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
        
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
<div class="container">
    <a class="navbar-brand" href="#" style="margin-left: -20px;">
      LINCOLN SCHOOL OF ARTS AND LANGUAGES
    </a>
  </div>
</nav>
<div class="logo"></div>
<div class="container center-card">
        <div class="col-md-4">
            <div class="card custom-card">
                <div class="card-body">
                <h5 class="card-title text-center" style="font-family: Inter; margin-top: -10px; margin-bottom: 20px; font-size: 30px; color: #1E3F66;"></h5>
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
                    <button type="button" class="btn btn-link" style="margin-left: 90px; margin-top: 10px; color: #1E3F66;" data-bs-toggle="modal" data-bs-target="#createAccountModal">
                        Create an Account?
                    </button>
                </div>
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

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
