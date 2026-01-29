<?php
session_start();
require '../db.php';

// Only allow school users


$school_id = $_SESSION['school_id'];
?>

<link rel="stylesheet" href="dashboard.css">

<!-- ✅ NAVBAR -->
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


<div class="main-content">
    <h2>School Dashboard</h2>
    <p>Welcome! Use the menu above to navigate through the school system features.</p>
</div>
