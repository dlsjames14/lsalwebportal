<?php
include 'db-connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $lrn = $_POST['lrn'];
    $student_name = $_POST['student_name'];
    $remarks = $_POST['remarks'];
    $core_value_id = $_POST['core_value_id'];
    $section_id = $_POST['section_id'];
    $quarter = $_POST['quarter'];

    $enrollment_query = $conn->query("SELECT enrollment_id FROM enrolled_student_tbl WHERE lrn = '$lrn'");
    $enrollment = $enrollment_query->fetch_assoc();

    if ($enrollment) {
        $enrollment_id = $enrollment['enrollment_id'];

        // Prepare column based on the selected quarter
        $quarter_column = ($quarter == 1) ? 'quarter1_remarks' :
                  (($quarter == 2) ? 'quarter2_remarks' : 
                  (($quarter == 3) ? 'quarter3_remarks' : 'quarter4_remarks'));

        // Check if the record already exists in the student_core_values_tbl
        $check_query = $conn->query("SELECT * FROM student_core_values_tbl WHERE enrollment_id = $enrollment_id AND core_value_id = $core_value_id");

        if ($check_query->num_rows > 0) {
            // Record exists, so just update the remarks
            $update_query = "UPDATE student_core_values_tbl SET $quarter_column = '$remarks' 
                             WHERE enrollment_id = $enrollment_id AND core_value_id = $core_value_id";
            if ($conn->query($update_query) === TRUE) {
                // Redirect back to upload_corevalues.php after updating
                header("Location: f_upload_corevalues.php?section_id=$section_id&core_value_id=$core_value_id&quarter=$quarter");
                exit();
            } else {
                echo "Error updating record: " . $conn->error;
            }
        } else {
            // If no record exists, insert a new one (this is an edge case you might not need, but for safety)
            $insert_query = "INSERT INTO student_core_values_tbl (enrollment_id, core_value_id, $quarter_column) 
                             VALUES ($enrollment_id, $core_value_id, '$remarks')";
            if ($conn->query($insert_query) === TRUE) {
                // Redirect back to upload_corevalues.php after inserting
                header("Location: f_upload_corevalues.php?section_id=$section_id&core_value_id=$core_value_id&quarter=$quarter");
                exit();
            } else {
                echo "Error inserting record: " . $conn->error;
            }
        }
    }
}
?>
