<?php
session_start();
require '../db.php';

// ------------------ AUTH CHECK ------------------
if(!isset($_SESSION['school_id']) || $_SESSION['role'] !== 'school'){
    die("❌ Access denied. Please log in as a school.");
}

$school_id = $_SESSION['school_id'];

// ------------------ FETCH ACTIVE STUDENTS ------------------
$sql = "
    SELECT reg_no, first_name, last_name, class
    FROM student
    WHERE school_id = ? AND status = 'active'
    ORDER BY first_name ASC
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $school_id);
$stmt->execute();
$res = $stmt->get_result();
$students = $res->fetch_all(MYSQLI_ASSOC);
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
    <h2>Active Students</h2>

    <?php if(count($students) > 0): ?>
        <table border="1" cellpadding="5" cellspacing="0" style="width:100%; border-collapse:collapse;">
            <thead>
                <tr>
                    <th>Reg No</th>
                    <th>Name</th>
                    <th>Class</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($students as $s): ?>
                    <tr>
                        <td><?= htmlspecialchars($s['reg_no']) ?></td>
                        <td><?= htmlspecialchars($s['first_name'].' '.$s['last_name']) ?></td>
                        <td><?= htmlspecialchars($s['class']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="text-align:center; margin-top:20px;">No active students in this school yet.</p>
    <?php endif; ?>
</div>
