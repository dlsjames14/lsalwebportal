<?php
session_start();
include 'db-connect.php'; // Include your database connection

if (!isset($_SESSION['lrn'])) {
    header("Location: student_login.php");
    exit();
}

// Get the LRN from session
$lrn = $_SESSION['lrn'];

// Fetch the current password from the database
$sql = "SELECT enrollment_password FROM enrollment_tbl WHERE lrn = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $lrn);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: student_profile.php?error=no_student_found");
    exit();
}

$row = $result->fetch_assoc();
$current_password = $row['enrollment_password']; // Get the current password from the database

// Retrieve form data
$oldPassword = $_POST['oldPassword'];
$newPassword = $_POST['newPassword'];
$confirmPassword = $_POST['confirmPassword'];

// Verify the old password
if ($oldPassword !== $current_password) {
    header("Location: student_profile.php?error=incorrect_old_password");
    exit();
}

// Check if new password and confirm password match
if ($newPassword !== $confirmPassword) {
    header("Location: student_profile.php?error=failed_confirm_password");
    exit();
}

// Update the new password in the database
$updateSql = "UPDATE enrollment_tbl SET enrollment_password = ? WHERE lrn = ?";
$updateStmt = $conn->prepare($updateSql);
$updateStmt->bind_param("ss", $newPassword, $lrn);

if ($updateStmt->execute()) {
    header("Location: student_profile.php?success=password_changed");
} else {
    header("Location: student_profile.php?error=update_failed");
}

$updateStmt->close();
$stmt->close();
$conn->close();
?>
