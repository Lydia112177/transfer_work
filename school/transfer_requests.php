<?php
session_start();
require '../db.php';

// Only allow logged-in school users
if(!isset($_SESSION['school_id']) || $_SESSION['role'] !== 'school'){
    die("❌ Access denied.");
}

$school_id = $_SESSION['school_id'];
$message = "";

// Fetch students registered in this school
$students = [];
$resStudents = $conn->query("SELECT id, reg_no, first_name, last_name FROM student WHERE school_id=$school_id ORDER BY first_name");
while($row = $resStudents->fetch_assoc()){
    $students[] = $row;
}

// Fetch other schools registered by the ministry (exclude current school)
$schools = [];
$resSchools = $conn->query("SELECT id, name FROM institutions WHERE approved=1 AND id<>$school_id ORDER BY name");
while($row = $resSchools->fetch_assoc()){
    $schools[] = $row;
}

// Handle form submission
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $student_id = $_POST['student_id'];
    $to_school_id = $_POST['to_school_id'];
    $reason = $_POST['reason'];

    $stmt = $conn->prepare("INSERT INTO transfer_requests (student_id, from_school_id, to_school_id, reason) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiis", $student_id, $school_id, $to_school_id, $reason);

    if($stmt->execute()){
        $message = "✅ Transfer request submitted successfully! Status: Pending.";
    } else {
        $message = "❌ Error: " . $stmt->error;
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
    <h2>Request Student Transfer</h2>

    <?php if($message) echo "<p class='success'>$message</p>"; ?>

    <form method="POST">
        <label>Select Student</label>
        <select name="student_id" required>
            <option value="">-- Select Student --</option>
            <?php foreach($students as $s): ?>
                <option value="<?php echo $s['id']; ?>">
                    <?php echo htmlspecialchars($s['reg_no'] . ' - ' . $s['first_name'] . ' ' . $s['last_name']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Select Target School</label>
        <select name="to_school_id" required>
            <option value="">-- Select School --</option>
            <?php foreach($schools as $sch): ?>
                <option value="<?php echo $sch['id']; ?>">
                    <?php echo htmlspecialchars($sch['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Reason for Transfer</label>
        <textarea name="reason" placeholder="Optional reason..." rows="4"></textarea>

        <button type="submit">Submit Transfer Request</button>
    </form>
</div>
