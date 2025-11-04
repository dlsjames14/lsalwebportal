<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LSAL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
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
            background: url(images/schoollogo.png); 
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
        .custom-register-btn {
            width: 100%;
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
                <h5 class="card-title text-center" style="font-size: 30px; color: #1E3F66;">Signup</h5>
                <form action="register_process.php" method="POST" id="registerForm">
                    <div class="mb-3 form-floating">
                        <input type="text" class="form-control" id="username" name="username" placeholder=" " required>
                        <label for="username">Name</label>
                    </div>
                    <div class="mb-3 form-floating">
                        <input type="text" class="form-control" id="uname" name="uname" placeholder=" " required>
                        <label for="uname">Username</label>
                    </div>
                    <div class="mb-3 form-floating">
                        <input type="password" class="form-control" id="password" name="password" placeholder=" " required>
                        <label for="password">Password</label>
                    </div>
                    <div class="mb-3 form-floating">
                        <select class="form-select" id="type" name="type" required>
                            <option value="Admin">Admin</option>
                            <option value="Registrar">Registrar</option>
                        </select>
                        <label for="type">Type</label>
                    </div>
                    <div class="mb-3 form-check">
                        <input class="form-check-input" type="checkbox" id="isActive" name="isActive" value="1" checked>
                        <label class="form-check-label" for="isActive">
                            Active Account
                        </label>
                    </div>
                    <button type="submit" class="btn btn-primary custom-register-btn" name="register">Register</button>
                        <p class="text-center mt-3">
                            Already have an account? <a href="login.php">Login</a>
                        </p>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
