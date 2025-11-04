<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LSAL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="bootstrap-icons-1.11.1/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url(images/background.jpg);
            background-size: cover;
            font-family: 'Roboto', sans-serif;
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
            font-size: 30px;
            position: absolute;
            left: 105px;
        }
        .navbar-brand span {
            display: block;
            font-size: 30px;
            font-weight: bold;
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
            padding-top: 100px;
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
    </style>
</head>
<body>
<div class="navbar navbar-expand-lg navbar-dark navbar-custom">
    <div class="navbar-brand">
        Lincoln School of Arts and Languages
        <span>Employee Portal</span>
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
            <div class="card-title text-center" style="margin-top: -10px; margin-bottom: 20px; font-size: 30px; color: #1E3F66;">Employee</div>
                <?php if (isset($_GET['error'])): ?>
                    <?php if ($_GET['error'] == 'invalid_credentials'): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            Incorrect Username or Password.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php elseif ($_GET['error'] == 'inactive_user'): ?>
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            Your account is inactive.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php elseif ($_GET['error'] == 'faculty_not_found'): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            No faculty found with this Employee Number.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
                <form action="faculty_login_process.php" method="post">
                    <div class="mb-3 form-floating">
                        <input type="text" class="form-control" id="employee_number" name="employee_number" placeholder="Employee Number" required>
                        <label for="employee_number">Username</label>
                    </div>
                    <div class="mb-3 form-floating">
                        <input type="password" class="form-control" id="faculty_password" name="faculty_password" placeholder="Password" required>
                        <label for="faculty_password">Password</label>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg w-100" name="flogin">Login</button>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
