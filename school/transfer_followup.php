<?php
session_start();
require '../db.php';

// ------------------ AUTH CHECK ------------------
if(!isset($_SESSION['school_id']) || $_SESSION['role'] !== 'school'){
    die("❌ Access denied. Please log in as a school.");
}

$school_id = $_SESSION['school_id'];

// ------------------ FILTER BY STUDENT ------------------
$filter_student = $_GET['student_id'] ?? '';

// ------------------ FETCH STUDENTS FOR SEARCH ------------------
$students = [];
$resStudents = $conn->query("SELECT id, reg_no, first_name, last_name, class FROM student WHERE school_id=$school_id ORDER BY first_name");
while($row = $resStudents->fetch_assoc()){
    $students[] = $row;
}

// ------------------ FETCH TRANSFER REQUESTS ------------------
$sql = "
    SELECT tr.id, s.reg_no, s.first_name, s.last_name, s.class, 
           inst.name AS target_school, tr.reason, tr.status, tr.requested_at
    FROM transfer_requests tr
    INNER JOIN student s ON tr.student_id = s.id
    INNER JOIN institutions inst ON tr.to_school_id = inst.id
    WHERE tr.from_school_id = ?
";

if($filter_student){
    $sql .= " AND tr.student_id = ?";
}

$sql .= " ORDER BY tr.requested_at DESC";

if($stmt = $conn->prepare($sql)){
    if($filter_student){
        $stmt->bind_param("ii", $school_id, $filter_student);
    } else {
        $stmt->bind_param("i", $school_id);
    }
    $stmt->execute();
    $requests = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
} else {
    die("❌ Error fetching requests: ".$conn->error);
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
    <h2>Transfer Requests Follow-up</h2>

    <!-- =================== STUDENT FILTER =================== -->
    <form method="GET" style="margin-bottom:20px;">
        <label>Search by Student:</label>
        <select name="student_id" onchange="this.form.submit()">
            <option value="">-- All Students --</option>
            <?php foreach($students as $s): ?>
                <option value="<?php echo $s['id']; ?>" <?php if($filter_student == $s['id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($s['reg_no'].' - '.$s['first_name'].' '.$s['last_name'].' ('.$s['class'].')'); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <noscript><button type="submit">Filter</button></noscript>
    </form>

    <!-- =================== TRANSFER REQUESTS TABLE =================== -->
    <table border="1" cellpadding="5" cellspacing="0" style="width:100%; border-collapse:collapse;">
        <thead>
            <tr>
                <th>Student</th>
                <th>Class</th>
                <th>Target School</th>
                <th>Reason</th>
                <th>Status</th>
                <th>Requested At</th>
            </tr>
        </thead>
        <tbody>
            <?php if(count($requests) > 0): ?>
                <?php foreach($requests as $r): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($r['reg_no'].' - '.$r['first_name'].' '.$r['last_name']); ?></td>
                        <td><?php echo htmlspecialchars($r['class']); ?></td>
                        <td><?php echo htmlspecialchars($r['target_school']); ?></td>
                        <td><?php echo htmlspecialchars($r['reason']); ?></td>
                        <td><?php echo htmlspecialchars($r['status']); ?></td>
                        <td><?php echo htmlspecialchars($r['requested_at']); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align:center;">No transfer requests found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
