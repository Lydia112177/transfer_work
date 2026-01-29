<?php
session_start();
require 'db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'school'){
    header("Location: ../login.php"); exit;
}

$school_id = $_SESSION['school_id'];

// Fetch transfer requests where this school is the "from_school"
$requests = $conn->query("
    SELECT t.id, s.first_name, s.last_name, i_from.institution_name as from_school, i_to.institution_name as to_school, t.status
    FROM transfers t
    JOIN students s ON t.student_id = s.id
    JOIN institution i_from ON t.from_school = i_from.id
    JOIN institution i_to ON t.to_school = i_to.id
    WHERE t.from_school = $school_id
");
?>

<h2>Transfer Requests</h2>
<table border="1" cellpadding="5">
    <tr>
        <th>Student</th>
        <th>From School</th>
        <th>To School</th>
        <th>Status</th>
    </tr>
    <?php while($r = $requests->fetch_assoc()): ?>
        <tr>
            <td><?= $r['first_name'] . ' ' . $r['last_name'] ?></td>
            <td><?= $r['from_school'] ?></td>
            <td><?= $r['to_school'] ?></td>
            <td><?= $r['status'] ?></td>
        </tr>
    <?php endwhile; ?>
</table>
