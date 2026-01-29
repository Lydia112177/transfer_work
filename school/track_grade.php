<?php
session_start();
require '../db.php';

$school_id = $_SESSION['school_id'] ?? null;
if (!$school_id) {
    die("❌ School not logged in.");
}

$message = "";

// ------------------ Class Filter ------------------
$selected_class = $_GET['class'] ?? '';

// Fetch distinct classes for dropdown
$classes = [];
$resClasses = $conn->query("SELECT DISTINCT class FROM student WHERE school_id = $school_id AND class <> '' ORDER BY class");
while ($row = $resClasses->fetch_assoc()) {
    $classes[] = $row['class']; // just the string
}

// ------------------ Fetch students (filtered by class if selected) ------------------
$students = [];
$sql = "SELECT id, reg_no, first_name, last_name, class FROM student WHERE school_id = $school_id";
if ($selected_class) {
    $sql .= " AND class = '" . $conn->real_escape_string($selected_class) . "'";
}
$sql .= " ORDER BY first_name";

$resStudents = $conn->query($sql);
while ($row = $resStudents->fetch_assoc()) {
    $students[] = $row;
}

// ------------------ Fetch grades if student is selected ------------------
$grades = [];
$selectedStudent = null;
$student_id = $_GET['student_id'] ?? '';
if ($student_id != '') {
    $student_id = (int)$student_id;

    // Get selected student info
    foreach ($students as $s) {
        if ($s['id'] == $student_id) {
            $selectedStudent = $s;
            break;
        }
    }

    // Fetch grades
    $stmt = $conn->prepare("SELECT * FROM performance WHERE student_id=? ORDER BY year DESC, term ASC");
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $grades = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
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
    <h2>Track Student Grades</h2>

    <!-- =================== Class Filter =================== -->
    <form method="GET" style="margin-bottom:20px;">
        <label>Filter by Class:</label>
        <select name="class" onchange="this.form.submit()">
            <option value="">All Classes</option>
            <?php foreach ($classes as $className): ?>
                <option value="<?php echo htmlspecialchars($className); ?>" 
                    <?php if($selected_class == $className) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($className); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <noscript><button type="submit">Filter</button></noscript>
    </form>

    <!-- =================== Student Selection =================== -->
    <form method="GET" style="margin-bottom:20px;">
        <input type="hidden" name="class" value="<?php echo htmlspecialchars($selected_class); ?>">
        <label for="student_id">Select Student:</label>
        <select name="student_id" id="student_id" onchange="this.form.submit()">
            <option value="">-- Select Student --</option>
            <?php foreach ($students as $s): ?>
                <option value="<?php echo $s['id']; ?>" 
                    <?php if($student_id == $s['id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($s['reg_no'].' - '.$s['first_name'].' '.$s['last_name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>

    <!-- =================== Grades Table =================== -->
    <?php if ($selectedStudent): ?>
        <h3>Grades for <?php echo htmlspecialchars($selectedStudent['first_name'].' '.$selectedStudent['last_name']); ?></h3>
        <table border="1" cellpadding="5" cellspacing="0" style="width:100%; border-collapse:collapse;">
            <thead>
                <tr>
                    <th>Subject</th>
                    <th>Grade</th>
                    <th>Term</th>
                    <th>Year</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($grades) > 0): ?>
                    <?php foreach ($grades as $g): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($g['subject']); ?></td>
                            <td><?php echo htmlspecialchars($g['grade']); ?></td>
                            <td><?php echo htmlspecialchars($g['term']); ?></td>
                            <td><?php echo htmlspecialchars($g['year']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align:center;">No grades found for this student</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Select a class and a student from above to view grades.</p>
    <?php endif; ?>
</div>
