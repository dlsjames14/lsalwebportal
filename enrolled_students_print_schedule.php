<?php
session_start();

if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit();
}

include("db-connect.php");

$lrn = isset($_GET['lrn']) ? $_GET['lrn'] : '';
$school_year = isset($_SESSION['school_year']) ? $_SESSION['school_year'] : "";
$semester = isset($_SESSION['semester']) ? $_SESSION['semester'] : "";

$schedules = [];
if ($lrn) {
    $sql = "
        SELECT 
            sct.subject_name,
            CONCAT(ft.faculty_firstname, ' ', ft.faculty_middlename, ' ', ft.faculty_lastname) AS faculty_name,
            rt.room_name,
            ss.schedule_days,
            ss.schedule_time
        FROM enrolled_student_tbl es
        JOIN schedules_tbl sch ON es.schedules_id = sch.schedules_id
        JOIN schedules_subject_tbl ss ON sch.schedules_id = ss.schedules_id
        JOIN curriculum_subjects cs ON ss.curriculum_subject_id = cs.curriculum_subject_id
        JOIN subject_tbl sct ON cs.subject_id = sct.subject_id
        JOIN faculty_tbl ft ON ss.faculty_id = ft.faculty_id
        JOIN room_tbl rt ON ss.room_id = rt.room_id
        WHERE es.lrn = '$lrn' AND ss.school_year = '$school_year' AND ss.semester = '$semester'
        ORDER BY es.lrn;
    ";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $schedules = $result->fetch_all(MYSQLI_ASSOC);
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Schedule</title>
    <style>
        :root {
            --primary-color: #4CAF50;
            --text-color: #333;
            --background-color: #f4f4f9;
            --table-header-bg: var(--primary-color);
            --table-header-color: #fff;
            --table-row-hover: #f1f1f1;
            --table-border: #ddd;
        }

        body {
            font-family: 'Arial', sans-serif;
            margin: 20px;
            background-color: var(--background-color);
            color: var(--text-color);
            line-height: 1.6;
        }

        header {
            text-align: center;
            margin-bottom: 20px;
        }

        header h1 {
            font-size: 2rem;
            color: var(--text-color);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            background-color: #fff;
        }

        th, td {
            border: 1px solid var(--table-border);
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: var(--table-header-bg);
            color: var(--table-header-color);
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: var(--table-row-hover);
        }

        .message {
            text-align: center;
            margin: 20px;
            font-size: 1.2rem;
            color: #555;
        }

        .button-container {
            text-align: center;
            margin-top: 20px;
        }

        .button {
            background-color: transparent;
            border: none;
            cursor: pointer;
            margin: 5px;
        }
        .button-container {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 100px;
            gap: 20px;
        }

        .button {
            padding: 10px 20px;
            font-size: 16px;
            text-align: center;
            border: none;
            cursor: pointer;
            border-radius: 8px;
            transition: background-color 0.3s, transform 0.3s;
        }

        .button:hover {
            transform: scale(1.1);
        }

        .button:focus {
            outline: none;
        }

        .button:first-of-type {
            background-color: #4CAF50;
            color: white;
        }

        .button:first-of-type:hover {
            background-color: #45a049;
        }

        .button:last-of-type {
            background-color: #f44336;
            color: white;
        }

        .button:last-of-type:hover {
            background-color: #e53935;
        }

        .button-container a {
            text-decoration: none;
        }
        @media print {
            body {
                background-color: #fff;
                margin: 0;
                padding: 0;
            }

            header {
                margin-bottom: 20px;
            }

            .button-container, .button {
                display: none;
            }

            table {
                width: 100%;
                border: 1px solid black;
            }

            th, td {
                border: 1px solid black;
            }

            @page {
                size: A4 landscape;
                margin: 20mm;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>Student Schedule</h1>
    </header>

    <main>
        <?php if (!empty($schedules)): ?>
            <table>
                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>Faculty</th>
                        <th>Room</th>
                        <th>Schedule Days</th>
                        <th>Schedule Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($schedules as $schedule): ?>
                        <tr>
                            <td><?= htmlspecialchars($schedule['subject_name']) ?></td>
                            <td><?= htmlspecialchars($schedule['faculty_name']) ?></td>
                            <td><?= htmlspecialchars($schedule['room_name']) ?></td>
                            <td><?= htmlspecialchars($schedule['schedule_days']) ?></td>
                            <td><?= htmlspecialchars($schedule['schedule_time']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="message">No schedules found for the provided LRN.</p>
        <?php endif; ?>
    </main>

    <div class="button-container">
        <button class="button" onclick="window.print()">Print</button>
        <a href="enrolled_students.php" class="button">Back</a>
    </div>
</body>
</html>
