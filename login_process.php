<?php
session_start();
include('db-connect.php'); 

if (isset($_POST['login'])) {
    $uname = $_POST['uname'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE uname = ? AND upass = ? AND isActive = 1");
    $stmt->bind_param("ss", $uname, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['user_name'] = $user['user_name'];
        $_SESSION['user_type'] = $user['type'];

        // current semester and school year
        $stmt2 = $conn->prepare("SELECT * FROM current_sem_tbl LIMIT 1");
        $stmt2->execute();
        $result2 = $stmt2->get_result();
        
        if ($result2->num_rows > 0) {
            $current_sem = $result2->fetch_assoc();
            $_SESSION['school_year'] = $current_sem['school_year'];
            $_SESSION['semester'] = $current_sem['semester'];
        }
        
        $stmt2->close();


        if ($user['type'] == 'Admin') {
            header("Location: index.php");
            exit();
        } elseif ($user['type'] == 'Registrar') {
            header("Location: r_index.php");
            exit();
        }
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE uname = ? AND upass = ?");
        $stmt->bind_param("ss", $uname, $password);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            header("Location: login.php?error=inactive_user");
            exit();
        } else {
            header("Location: login.php?error=invalid_credentials");
            exit();
        }
    }

    $stmt->close();
}

$conn->close();
?>
