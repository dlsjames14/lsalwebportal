<?php
include('db-connect.php');

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $lrn = $_POST['lrn'];
    $school_days = $_POST['school_days'];
    $present_days = $_POST['present_days'];
    $month = $_POST['month'];
    $rowId = $_POST['rowId'];

    // Find the enrollment ID based on the LRN
    $enrollmentQuery = "SELECT enrollment_id FROM enrolled_student_tbl WHERE lrn = '$lrn'";
    $enrollmentResult = mysqli_query($conn, $enrollmentQuery);
    
    if (mysqli_num_rows($enrollmentResult) > 0) {
        $enrollment = mysqli_fetch_assoc($enrollmentResult);
        $enrollment_id = $enrollment['enrollment_id'];

        // Check if an attendance record exists for the given month and enrollment_id
        $attendanceCheckQuery = "SELECT * FROM attendance_tbl WHERE enrollment_id = '$enrollment_id' AND month = '$month'";
        $attendanceCheckResult = mysqli_query($conn, $attendanceCheckQuery);
        
        // Update or insert the attendance record
        if (mysqli_num_rows($attendanceCheckResult) > 0) {
            $attendanceQuery = "UPDATE attendance_tbl SET school_days = '$school_days', present_days = '$present_days' WHERE enrollment_id = '$enrollment_id' AND month = '$month'";
        } else {
            $attendanceQuery = "INSERT INTO attendance_tbl (enrollment_id, month, school_days, present_days) VALUES ('$enrollment_id', '$month', '$school_days', '$present_days')";
        }

        if (mysqli_query($conn, $attendanceQuery)) {
            // Fetch the updated data to confirm the changes
            $updatedAttendanceQuery = "SELECT school_days, present_days FROM attendance_tbl WHERE enrollment_id = '$enrollment_id' AND month = '$month'";
            $updatedAttendanceResult = mysqli_query($conn, $updatedAttendanceQuery);
            $updatedAttendanceData = mysqli_fetch_assoc($updatedAttendanceResult);
        
            echo json_encode([
                "success" => true,
                "school_days" => $updatedAttendanceData['school_days'],
                "present_days" => $updatedAttendanceData['present_days'],
                "rowId" => $rowId
            ]);
        } else {
            echo json_encode([
                "success" => false,
                "error" => mysqli_error($conn)
            ]);
        }        
    } else {
        echo json_encode([
            "success" => false,
            "error" => "LRN not found."
        ]);
    }
} else {
    echo json_encode([
        "success" => false,
        "error" => "Invalid request."
    ]);
}
?>
