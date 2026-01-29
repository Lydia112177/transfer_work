<?php
session_start();
require '../db.php';

$school_id = $_SESSION['school_id'] ?? null;
$message = "";

if (!$school_id) {
    die("❌ School not logged in.");
}

// ------------------ Handle class filter ------------------
$selected_class = $_GET['class'] ?? '';

// ------------------ Fetch distinct classes for dropdown ------------------
$classes = [];
$resClasses = $conn->query("SELECT DISTINCT class FROM student WHERE school_id = $school_id ORDER BY class");
while ($row = $resClasses->fetch_assoc()) {
    $classes[] = $row['class'];
}

// ------------------ Fetch students ------------------
$students = [];
$sql = "SELECT id, reg_no, first_name, last_name FROM student WHERE school_id = $school_id";
if ($selected_class) {
    $sql .= " AND class = '" . $conn->real_escape_string($selected_class) . "'";
}
$sql .= " ORDER BY first_name";

$resStudents = $conn->query($sql);
while ($row = $resStudents->fetch_assoc()) {
    $students[] = $row;
}

// ------------------ Fetch school subjects ------------------
$subjects = [];
$resSubjects = $conn->query("SELECT subject_name, type FROM school_subjects WHERE school_id = $school_id ORDER BY FIELD(type,'Compulsory','Optional'), subject_name");
while ($row = $resSubjects->fetch_assoc()) {
    $subjects[] = $row;
}

// ------------------ Save CBC Grades ------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $term = $_POST['term'];
    $year = $_POST['year'];

    $gradeMap = [
        1 => "Below Expectation",
        2 => "Approaching Expectation",
        3 => "Meeting Expectation",
        4 => "Above Expectation"
    ];

    if (!empty($_POST['grades'])) {
        foreach ($_POST['grades'] as $student_id => $studentGrades) {
            foreach ($studentGrades as $subject => $score) {
                if ($score === "") continue;

                $grade = $gradeMap[$score];

                $stmt = $conn->prepare("
                    INSERT INTO performance
                        (student_id, subject, grade, term, year)
                    VALUES (?, ?, ?, ?, ?)
                    ON DUPLICATE KEY UPDATE
                        grade = VALUES(grade)
                ");
                $stmt->bind_param("isssi", $student_id, $subject, $grade, $term, $year);
                $stmt->execute();
            }
        }
        $message = "✅ CBC grades saved successfully!";
    }
}
?>

<link rel="stylesheet" href="dashboard.css">

<div class="navbar">
    <a href="add_student.php">Add Student</a>
    <a href="add_grade.php">Add Grade</a>
    <a href="track_grade.php">Track Grade</a>
    <a href="active.php">Active Students</a>
    <a href="transfer_requests.php">Transfer Request</a>
    <a href="transfer_followup.php">Transfer Follow-up</a>
    <a href="approve_transfer.php">Approve Request</a>
    <a href="history.php">Transferred Students</a>

    <a href="report_analysis.php">Report Analysis</a>
    <a href="../logout.php">Logout</a>
</div>



<div class="form-wrapper">
    <h2>Bulk CBC Grade Entry</h2>

    <?php if ($message): ?>
        <p class="success"><?php echo $message; ?></p>
    <?php endif; ?>

    <!-- =================== Class Filter =================== -->
    <form method="GET" style="margin-bottom:20px;">
        <label>Filter by Class:</label>
        <select name="class" onchange="this.form.submit()">
            <option value="">All Classes</option>
            <?php foreach ($classes as $class): ?>
                <option value="<?php echo htmlspecialchars($class); ?>" <?php if($selected_class==$class) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($class); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <noscript><button type="submit">Filter</button></noscript>
    </form>

    <!-- =================== Term & Year =================== -->
    <form method="POST">
        <div style="display:flex; gap:20px; margin-bottom:15px;">
            <select name="term" required>
                <option value="">Select Term</option>
                <option>Term 1</option>
                <option>Term 2</option>
                <option>Term 3</option>
            </select>

            <input type="number" name="year" value="<?php echo date('Y'); ?>" required>
        </div>

        <!-- =================== Grades Table =================== -->
        <div style="overflow-x:auto;">
            <table border="1" cellpadding="8" cellspacing="0" width="100%">
                <thead>
                    <tr>
                        <th>Student</th>
                        <?php foreach ($subjects as $sub): ?>
                            <th>
                                <?php echo htmlspecialchars($sub['subject_name']); ?><br>
                                <small>(<?php echo $sub['type']; ?>)</small>
                            </th>
                        <?php endforeach; ?>
                    </tr>
                </thead>

                <tbody>
                    <?php if(empty($students)): ?>
                        <tr><td colspan="<?php echo count($subjects)+1; ?>" style="text-align:center;">No students found in this class.</td></tr>
                    <?php else: ?>
                        <?php foreach ($students as $student): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($student['reg_no'] . " - " . $student['first_name'] . " " . $student['last_name']); ?></td>
                                <?php foreach ($subjects as $sub): ?>
                                    <td style="text-align:center;">
                                        <select name="grades[<?php echo $student['id']; ?>][<?php echo htmlspecialchars($sub['subject_name']); ?>]" style="width:120px;">
                                            <option value="">--</option>
                                            <option value="1">1 - Below Expectation</option>
                                            <option value="2">2 - Approaching Expectation</option>
                                            <option value="3">3 - Meeting Expectation</option>
                                            <option value="4">4 - Above Expectation</option>
                                        </select>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <br>
        <button type="submit">Save All Grades</button>
    </form>
</div>
