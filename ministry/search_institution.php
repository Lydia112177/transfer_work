<?php
session_start();
require '../db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'ministry'){
    header("Location: ../login.php");
    exit;
}

$q = $_GET['q'] ?? '';

$stmt = $conn->prepare("SELECT * FROM institutions WHERE name LIKE ?");
$searchTerm = "%$q%";
$stmt->bind_param("s", $searchTerm);
$stmt->execute();
$result = $stmt->get_result();
?>

<?php include 'navbar.php'; ?>
<link rel="stylesheet" href="style.css">
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Ministry Dashboard - School Search</title>
<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background-color: #f0f9f5;
    }

    /* Main content */
    .main {
        max-width: 1200px;
        margin: 20px auto;
        padding: 20px;
    }

    .main h2 {
        color: #2ecc71;
        margin-bottom: 20px;
    }

    /* Search bar */
    .search-bar {
        display: flex;
        gap: 10px;
        margin-bottom: 30px;
    }

    .search-bar input[type="text"] {
        flex: 1;
        padding: 10px;
        border-radius: 8px;
        border: 1px solid #ccc;
        font-size: 16px;
    }

    .search-bar button {
        padding: 10px 20px;
        border: none;
        border-radius: 8px;
        background-color: #27ae60;
        color: white;
        font-weight: bold;
        cursor: pointer;
        font-size: 16px;
    }

    .search-bar button:hover {
        background-color: #1e8449;
    }

    /* School cards */
    .school-card {
        background-color: white;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .school-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 15px rgba(0,0,0,0.15);
    }

    .school-card h3 {
        color: #27ae60;
        margin-top: 0;
    }

    .school-card p {
        margin: 5px 0;
    }

    .school-card p b {
        color: #2c3e50;
    }

    .no-results {
        color: #e74c3c;
        font-weight: bold;
    }
</style>
</head>
<body>

<div class="main">
    <h2>Search Schools</h2>

    <!-- Search form -->
    <form class="search-bar" method="GET">
        <input type="text" name="q" placeholder="Enter school name..." value="<?= htmlspecialchars($q) ?>">
        <button type="submit">Search</button>
    </form>

    <!-- Search results -->
    <?php if($result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
            <div class="school-card">
                <h3><?= htmlspecialchars($row['name']) ?></h3>
                <p><b>Registration Number:</b> <?= htmlspecialchars($row['registration_number']) ?></p>
                <p><b>Number of Classrooms:</b> <?= htmlspecialchars($row['classrooms']) ?></p>
                <p><b>Teacher Count:</b> <?= htmlspecialchars($row['Teachers']) ?></p>
                <p><b>County:</b> <?= htmlspecialchars($row['county']) ?></p>
                <p><b>Level:</b> <?= htmlspecialchars($row['level']) ?></p>
                <p><b>Registered At:</b> <?= htmlspecialchars($row['registered_at']) ?></p>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p class="no-results">No schools found.</p>
    <?php endif; ?>
</div>

</body>
</html>
