<?php
include("db-connect.php");

$lrn = isset($_GET['lrn']) ? $_GET['lrn'] : '';
$id = isset($_GET['id']) ? $_GET['id'] : '';
$sql = "SELECT * FROM enrollment_tbl WHERE lrn = $lrn;";
$result = $conn->query($sql);

$sql1 = "SELECT * FROM enrolled_student_tbl WHERE enrollment_id = $id;";
$result1 = $conn->query($sql1);

if ($result1->num_rows == 1) {
    $row = $result1->fetch_assoc();
    $semester = $row['semester'];
    $school_year = $row['school_year'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Registration Form</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<style>
    body {
        font-family: Arial, sans-serif;
        margin: 20px;
        font-size: 12px;
        background-color: rgb(195, 198, 236);
    }

    header {
        position: relative;
        text-align: center;
        margin-bottom: 10px;
    }

    header img.logo {
        width: 100px;
        height: auto;
        position: absolute;
        top: 0px; /* Adjust to fine-tune */
        left: 80px; /* Adjust to fine-tune */
    }

    h2 {
        text-align: center;
        text-decoration: underline;
        margin-bottom: 10px;
    }

    form {
        max-width: 800px;
        height: 950px;
        margin: auto;
        border: 1px solid #000;
        padding: 20px;
        background-color: #fff;
    }

    .footer {
        margin-top: 30px;
    }

    .footer p {
        text-align: center;
    }


</style>
<body>

<form method="post" action="<?php echo $_SERVER['PHP_SELF'] . '?lrn=' . $_GET['lrn']; ?>">
    <header>
        <img src="images/schoollogo.png" alt="School Logo" class="logo">
        <h2 style="font-family: 'Bodoni MT Black', 'Bodoni MT', serif; font-weight: bold; position: relative; left: 50px; top: 30px; text-decoration: none; border-bottom: none; margin: 0;">
            LINCOLN SCHOOL OF ARTS AND LANGUAGES
        </h2>
        <h2 style="font-family: 'Arial Black', 'Bodoni MT', serif; font-weight: bold; position: relative; left: -82px; top: 30px; text-decoration: none; border-bottom: none; margin: 0;">
            School ID: 409734
        </h2>
    </header>
    <?php if ($result->num_rows > 0): ?>
        <?php while ($student_row = $result->fetch_assoc()): ?>
    <div style="height: 1px; width: 450px; background-color: black; position: relative; left: 228px; top: 30px;"></div>
    <br><br><br><br><br><br>
    <h2 id="date" style="position: relative; left: 250px; text-decoration: none; border-bottom: none; margin: 0;">
    <?php echo date("F j, Y"); ?>
    </h2>
    <img src="images/schoollogo.png" alt="School Logo" style="position: absolute; top: 50%; left: 50%; width: 600px; height: 600px; z-index: 1; opacity: 0.1; transform: translate(-50%, -50%);">
    <br><br><br>
    <h2 style="font-family: Arial, sans-serif; text-align: center; border-bottom: none; text-decoration: none;">
    This is to certify that
</h2>
<br><br>
<h1 style="font-family: Arial, sans-serif; text-align: center; ">
    <?php echo $student_row['first_name'] . ' ' . $student_row['middle_name'] . ' ' . $student_row['last_name']; ?>
</h1>
<h1 style="font-family: Arial, sans-serif; text-align: center; font-weight: normal;">
    of <?php echo $student_row['current_address_barangay'] . ' ' . $student_row['current_address_municipality'] . ' ' . $student_row['current_address_province']; ?>
</h1>
<h1 style="font-family: Arial, sans-serif; text-align: center; font-weight: normal;">is enrolled at the Lincoln School of Arts and Languages</h1>
<h1 style="font-family: Arial, sans-serif; text-align: center; font-weight: normal;">Senior High School Program</h1>
<h1 style="font-family: Arial, sans-serif; text-align: center;">
<span style="margin-right: 50px;"><?php echo $student_row['track']; ?></span>
<span><?php echo $student_row['strand']; ?></span>
</h1>
<h1 style="font-family: Arial, sans-serif; text-align: center; font-weight: normal;">
<span style="margin-right: 200px;">Track</span>
<span>Strand</span>
</h1>
<h1 style="font-family: Arial, sans-serif; text-align: center; font-weight: normal;">
    On the School Year <?php echo $school_year; ?>(
    <?php echo ($semester == '1st semester') ? 'First Semester' : 'Second Semester'; ?>)
</h1>
<br><br><br><br><br>
<h1 style="font-family: Arial, sans-serif; text-align: center;">REGINA LEA DS. MAGUDDAYAO</h1>
<h1 style="font-family: Arial, sans-serif; text-align: center;">Principal</h1>
<br><br><br>
    <div class="footer">
        <p>Lot 2 & 4, Blk 229, Mindanao Ave. Extn., Neopolitan Subd., Brgy. Pasong Putik, Fairview, Quezon City 1118, Philippines<br>
        Email: lincolnschoolphils@gmail.com<br>
        Contact No.: 09664128166, (02) 664-4764, (02) 939-7155</p>
    </div>
    <?php endwhile; ?>
    <?php endif; ?>
</form>
</body>
</html>
