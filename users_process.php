<?php
include('db-connect.php');

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $uname = $_POST['uname'];
    $password = $_POST['password'];
    $type = $_POST['type'];
    $isActive = isset($_POST['isActive']) ? 1 : 0; 

    $stmt = $conn->prepare("INSERT INTO users (user_name, uname, upass, type, isActive) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssi", $username, $uname, $password, $type, $isActive);

    if ($stmt->execute()) {
        header("Location: users.php?success=account_created");
        exit();
    } else {
        header("Location: users.php?error=registration_failed");
        exit();
    }

    $stmt->close();
}

$conn->close();
?>
