<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LSAL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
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
            font-family: Roboto;
            font-size: 18px;
        }
        .navbar-custom {
            height: 105px;
            width: 100%;
            position: fixed;
            background-color: #1E3F66;
        }
        .navbar-brand {
            font-weight: bold;
            font-family: Roboto;
            position: absolute;
            left: 105px;
            font-size: 30px;
        }
        .navbar-brand span {
            display: block;
            font-size: 30px;
            font-weight: bold;
            font-family: Roboto;
        }
        .navbar-nav {
            margin-right: 10px;
        }
        .logo {
            background: url(images/schoollogo.png); 
            position: absolute; 
            width: 113px;
            height: 113px;
            top: -5px; 
            left: -5px;
            background-repeat: no-repeat;
            background-size: cover; 
            background-position: center; 
        }
        .center-card {
            display: flex;
            justify-content: center; 
            align-items: center;
            height: 100vh;
        }
        .custom-card {
            display: flex;
            justify-content: center;
            padding: 1rem; 
            border-radius: 20px;
            background-color: rgba(255, 255, 255, 0.85);
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }
        .user-logo {
            width: 120px; 
            height: 120px; 
            margin-bottom: 20px; 
            display: block; 
            margin-left: auto; 
            margin-right: auto; 
        }
    </style>
</head>
<body>
<div class="navbar navbar-expand-lg navbar-dark navbar-custom">
    <div class="navbar-brand">
        Lincoln School of Arts and Languages
        <span>Management System</span>
    </div>
    <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
            <li class="nav-item">
                <a class="nav-link" href="http://localhost/CapstoneLSAL/a_about_us.php">About Us</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="http://localhost/CapstoneLSAL/a_news.php">News</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="http://localhost/CapstoneLSAL/a_events.php">Events</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">Facilities</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">Internationalization</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="http://localhost/CapstoneLSAL/admission_home.php">Admission</a>
            </li>
        </ul>
    </div>
</div>
<div class="logo"></div>
    <div class="container center-card">
        <div class="col-md-4">
            <div class="card custom-card">
                <div class="card-body">
                <img src="images/admin.png" alt="User Logo" class="user-logo">
                <div class="card-title text-center" style="margin-top: -10px; margin-bottom: 20px; font-size: 30px; font-family: Roboto; color: #1E3F66;">Admin/Registrar</div>
                <?php if (isset($_GET['error'])): ?>
                    <?php if ($_GET['error'] == 'invalid_credentials'): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            Incorrect username or password.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php elseif ($_GET['error'] == 'inactive_user'): ?>
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            Your account is inactive.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
                    <form action="login_process.php" method="POST" id="loginForm">
                        <div class="mb-3 form-floating">
                            <input type="text" class="form-control" id="usernameLogin" name="uname" placeholder=" " required>
                            <label for="usernameLogin">Username</label>
                        </div>
                        <div class="mb-3 form-floating">
                            <input type="password" class="form-control" id="passwordLogin" name="password" placeholder=" " required>
                            <label for="passwordLogin">Password</label>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100" name="login">Login</button>
                        <!--<p class="text-center mt-3">
                            Don't have an account? <a href="register.php">Signup</a>
                        </p>-->
                    </form>
                </div>
            </div>
        </div>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
