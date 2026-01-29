<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'ministry'){
    header("Location: ministry_login.php");
    exit;
}
?>
<?php include 'navbar.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Ministry Dashboard</title>
      <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Top navbar -->
<div class="navbar">
    <a href="add_institution.php">Add Institution</a>
    <a href="list_institution.php">List Institutions</a>
    
    <a href="report.php">Reports & Analytics</a>
    <a href="search_institution.php">Search</a>
    <a href="../logout.php">Logout</a>
</div>

<!-- Main content -->
<div class="main-content">
    
    <div class="cards">
        <div class="card">
            <h3>Add Institution</h3>
            <p>Add a new school to the system and assign a username/password for login.</p>
            <a href="add_institution.php">Go</a>
        </div>
        <div class="card">
            <h3>List Institutions</h3>
            <p>View all registered schools and their details in one place.</p>
            <a href="list_institution.php">Go</a>
        </div>
        <div class="card">
            <h3>Manage School Users</h3>
            <p>Manage all school accounts, reset passwords, or deactivate users.</p>
            <a href="manage_users.php">Go</a>
        </div>
        <div class="card">
            <h3>Reports & Analytics</h3>
            <p>Generate reports and view statistics about schools and students.</p>
            <a href="reports.php">Go</a>
        </div>
    </div>
</div>

</body>
</html>
