<?php
session_start();
require '../db.php';

// ================= AUTH CHECK =================
if(!isset($_SESSION['school_id']) || $_SESSION['role'] !== 'school'){
    die("❌ Access denied. Please log in as a school.");
}

$school_id = $_SESSION['school_id'];
$message = "";

// ================= HANDLE APPROVE / DECLINE =================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $request_id = $_POST['request_id'];
    $action = $_POST['action'];
    $decline_reason = $_POST['decline_reason'] ?? null;

    if ($action === 'Approve') {
        // 1️⃣ Fetch transfer request details
        $stmt = $conn->prepare("SELECT student_id, from_school_id, to_school_id FROM transfer_requests WHERE id=? AND status='Pending'");
        $stmt->bind_param("i", $request_id);
        $stmt->execute();
        $res = $stmt->get_result();
        $request = $res->fetch_assoc();

        if($request){
            $student_id = $request['student_id'];
            $from_school = $request['from_school_id'];
            $to_school = $request['to_school_id'];

            $conn->begin_transaction(); // Start transaction

            try {
                // 2️⃣ Update student record to new school
                $stmt = $conn->prepare("UPDATE student SET school_id=?, status='active' WHERE id=? AND school_id=?");
                $stmt->bind_param("iii", $to_school, $student_id, $from_school);
                $stmt->execute();

                // 3️⃣ Add to transfer history
                $stmt = $conn->prepare("INSERT INTO student_transfer_history (student_id, from_school_id, to_school_id, approved_by, approved_at) VALUES (?, ?, ?, ?, NOW())");
                $approved_by = $school_id;
                $stmt->bind_param("iiii", $student_id, $from_school, $to_school, $approved_by);
                $stmt->execute();

                // 4️⃣ Mark request as approved
                $stmt = $conn->prepare("UPDATE transfer_requests SET status='Approved', processed_at=NOW(), decline_reason=NULL WHERE id=?");
                $stmt->bind_param("i", $request_id);
                $stmt->execute();

                $conn->commit();
                $message = "✅ Student transfer approved successfully!";
            } catch(Exception $e){
                $conn->rollback();
                $message = "❌ Error approving transfer: ".$e->getMessage();
            }

        } else {
            $message = "❌ Transfer request not found or already processed.";
        }

    } else { // Decline
        $stmt = $conn->prepare("UPDATE transfer_requests SET status='Declined', processed_at=NOW(), decline_reason=? WHERE id=?");
        $stmt->bind_param("si", $decline_reason, $request_id);
        if($stmt->execute()){
            $message = "✅ Transfer request declined.";
        } else {
            $message = "❌ Error declining request: ".$stmt->error;
        }
    }
}

// ================= FETCH PENDING TRANSFER REQUESTS =================
$requests = [];
$sql = "
    SELECT tr.id AS request_id, tr.status, tr.reason AS request_reason, tr.decline_reason,
           s.id AS student_id, s.reg_no, s.first_name, s.last_name, s.class
    FROM transfer_requests tr
    INNER JOIN student s ON tr.student_id = s.id
    WHERE tr.to_school_id = ? AND tr.status='Pending'
    ORDER BY tr.requested_at DESC
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $school_id);
$stmt->execute();
$res = $stmt->get_result();
while($row = $res->fetch_assoc()){
    $requests[] = $row;
}

// ================= FUNCTION TO FETCH STUDENT GRADES =================
function getStudentGrades($conn, $student_id){
    $grades = [];
    $stmt = $conn->prepare("SELECT subject, grade, term, year FROM performance WHERE student_id=? ORDER BY year DESC, term ASC");
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $res = $stmt->get_result();
    while($row = $res->fetch_assoc()){
        $grades[] = $row;
    }
    return $grades;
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
    <h2>Approve Transfer Requests</h2>
    <?php if($message) echo "<p class='success'>$message</p>"; ?>

    <?php if(count($requests) === 0): ?>
        <p>No transfer requests at the moment.</p>
    <?php else: ?>
        <?php foreach($requests as $req): ?>
            <div style="border:1px solid #ccc; padding:15px; margin-bottom:20px; border-radius:5px;">
                <h3>Student: <?= htmlspecialchars($req['reg_no'].' - '.$req['first_name'].' '.$req['last_name']) ?> (Class: <?= htmlspecialchars($req['class']) ?>)</h3>
                <p><strong>Request Reason:</strong> <?= htmlspecialchars($req['request_reason']) ?></p>
                <p><strong>Status:</strong> <?= $req['status'] ?> <?php if($req['status']=='Declined') echo ' - Reason: '.$req['decline_reason']; ?></p>

                <!-- ================= STUDENT GRADES ================= -->
                <table border="1" cellpadding="5" cellspacing="0" style="width:100%; margin-top:10px; border-collapse:collapse;">
                    <thead>
                        <tr>
                            <th>Subject</th>
                            <th>Grade</th>
                            <th>Term</th>
                            <th>Year</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $grades = getStudentGrades($conn, $req['student_id']); ?>
                        <?php if(count($grades) > 0): ?>
                            <?php foreach($grades as $g): ?>
                                <tr>
                                    <td><?= htmlspecialchars($g['subject']) ?></td>
                                    <td><?= htmlspecialchars($g['grade']) ?></td>
                                    <td><?= htmlspecialchars($g['term']) ?></td>
                                    <td><?= htmlspecialchars($g['year']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="4" style="text-align:center;">No grades available</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>

                <!-- ================= APPROVE / DECLINE FORM ================= -->
                <?php if($req['status']=='Pending'): ?>
                    <form method="POST" style="margin-top:10px; display:flex; flex-direction:column; gap:5px;">
                        <input type="hidden" name="request_id" value="<?= $req['request_id'] ?>">
                        <div style="display:flex; gap:10px; align-items:center;">
                            <button type="submit" name="action" value="Approve" style="background-color:#4caf50; color:white; padding:5px 15px; border:none; border-radius:3px;">Approve</button>
                            <button type="button" onclick="document.getElementById('decline_<?= $req['request_id'] ?>').style.display='flex'" style="background-color:#f44336; color:white; padding:5px 15px; border:none; border-radius:3px;">Decline</button>
                        </div>
                        <div id="decline_<?= $req['request_id'] ?>" style="display:none; margin-top:5px; gap:5px;">
                            <input type="text" name="decline_reason" placeholder="Reason for declining" style="flex:1; padding:5px;">
                            <button type="submit" name="action" value="Decline" style="background-color:#f44336; color:white; padding:5px 10px; border:none; border-radius:3px;">Submit Decline</button>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
