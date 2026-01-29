<?php
session_start();
require '../db.php';

// ------------------ AUTH CHECK ------------------
if(!isset($_SESSION['school_id']) || $_SESSION['role'] !== 'school'){
    die("❌ Access denied. Please log in as a school.");
}

$school_id = $_SESSION['school_id'];

// ------------------ FETCH TRANSFERRED-OUT STUDENTS ------------------
$sql = "
    SELECT s.reg_no, s.first_name, s.last_name, s.class, inst.name AS to_school, sth.approved_at
    FROM student_transfer_history sth
    JOIN student s ON s.id = sth.student_id
    JOIN institutions inst ON sth.to_school_id = inst.id
    WHERE sth.from_school_id = ?
    ORDER BY sth.approved_at DESC
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $school_id);
$stmt->execute();
$res = $stmt->get_result();
$transfers = $res->fetch_all(MYSQLI_ASSOC);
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
    <h2>Transferred-Out Students (History)</h2>

    <?php if(count($transfers) > 0): ?>
        <table border="1" cellpadding="5" cellspacing="0" style="width:100%; border-collapse:collapse;">
            <thead>
                <tr>
                    <th>Reg No</th>
                    <th>Name</th>
                    <th>Class</th>
                    <th>Transferred To</th>
                    <th>Transfer Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($transfers as $t): ?>
                    <tr>
                        <td><?= htmlspecialchars($t['reg_no']) ?></td>
                        <td><?= htmlspecialchars($t['first_name'].' '.$t['last_name']) ?></td>
                        <td><?= htmlspecialchars($t['class']) ?></td>
                        <td><?= htmlspecialchars($t['to_school']) ?></td>
                        <td><?= htmlspecialchars($t['approved_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="text-align:center; margin-top:20px;">No students have been transferred out yet.</p>
    <?php endif; ?>
</div>
