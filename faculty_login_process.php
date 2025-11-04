<?php
session_start();
include 'db-connect.php'; // Your database connection file

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['flogin'])) {
    $employee_number = $_POST['employee_number'];
    $faculty_password = $_POST['faculty_password'];

    // Check if the employee number exists in the table
    $sql_check_employee = "SELECT * FROM faculty_tbl WHERE employee_number = ?";
    $stmt_check_employee = $conn->prepare($sql_check_employee);
    $stmt_check_employee->bind_param("s", $employee_number);
    $stmt_check_employee->execute();
    $result_check_employee = $stmt_check_employee->get_result();

    if ($result_check_employee->num_rows == 0) {
        // Employee number does not exist
        header("Location: faculty_login.php?error=faculty_not_found");
        exit();
    }

    // Check for valid credentials and active status
    $sql = "SELECT * FROM faculty_tbl WHERE employee_number = ? AND faculty_password = ? AND isActive = 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $employee_number, $faculty_password);
    $stmt->execute();
    $result = $stmt->get_result();

    // Fetch current semester and school year
    $stmt2 = $conn->prepare("SELECT * FROM current_sem_tbl LIMIT 1");
    $stmt2->execute();
    $result2 = $stmt2->get_result();

    if ($result2->num_rows > 0) {
        $current_sem = $result2->fetch_assoc();
        $_SESSION['school_year'] = $current_sem['school_year'];
        $_SESSION['semester'] = $current_sem['semester'];
    }
    $stmt2->close();

    if ($result->num_rows > 0) {
        // Successful login
        $faculty = $result->fetch_assoc();
        $_SESSION['employee_number'] = $faculty['employee_number'];
        $faculty_name = $faculty['faculty_firstname'] . ' ' . $faculty['faculty_middlename'] . ' ' . $faculty['faculty_lastname'];
        $_SESSION['faculty_name'] = $faculty_name;
        $_SESSION['faculty_phone'] = $faculty['faculty_phone'];
        $_SESSION['faculty_address'] = $faculty['faculty_address'];

        // Redirect to the faculty homepage
        header("Location: f_index.php");
        exit();
    } else {
        // Check if the account is inactive
        $sql_check_inactive = "SELECT * FROM faculty_tbl WHERE employee_number = ? AND faculty_password = ?";
        $stmt_check = $conn->prepare($sql_check_inactive);
        $stmt_check->bind_param("ss", $employee_number, $faculty_password);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();

        if ($result_check->num_rows > 0) {
            // Account is inactive
            header("Location: faculty_login.php?error=inactive_user");
        } else {
            // Invalid credentials
            header("Location: faculty_login.php?error=invalid_credentials");
        }
        exit();
    }

    $stmt_check_employee->close();
    $stmt->close();
}
?>
