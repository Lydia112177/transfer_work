<?php
session_start();
require '../db.php';

// Only ministry can access


// ================= LEVEL FILTER =================
$level = $_GET['level'] ?? '';

// WHERE clause
$where = "";
$param = "";

if (!empty($level)) {
    $where = " WHERE level = ?";
}

// ================= TOTAL INSTITUTIONS =================
if ($where) {
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM institutions $where");
    $stmt->bind_param("s", $level);
    $stmt->execute();
    $totalInstitutions = $stmt->get_result()->fetch_assoc()['total'];
} else {
    $totalInstitutions = $conn->query("SELECT COUNT(*) as total FROM institutions")
                              ->fetch_assoc()['total'];
}

// ================= STUDENTS PER SCHOOL =================
$sqlStudents = "
    SELECT i.name, COUNT(s.id) as student_count
    FROM institutions i
    LEFT JOIN student s ON s.school_id = i.id
";

if ($where) {
    $sqlStudents .= " WHERE i.level = ?";
}

$sqlStudents .= " GROUP BY i.id ORDER BY student_count DESC";

$stmtStudents = $conn->prepare($sqlStudents);

if ($where) {
    $stmtStudents->bind_param("s", $level);
}

$stmtStudents->execute();
$studentsPerSchoolQuery = $stmtStudents->get_result();

// ================= FACILITIES =================




?>

<?php include 'navbar.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Reports & Analytics</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        .main-content {
            padding: 120px 20px 40px;
            max-width: 1000px;
            margin: 0 auto;
        }
        .card {
            background-color: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        select {
            padding: 6px;
        }
    </style>
</head>

<body>
<div class="main-content">

    <h2>Reports & Analytics</h2>

    <!-- ================= LEVEL FILTER ================= -->
    <form method="GET" style="margin-bottom:20px;">
        <label><strong>Select School Level:</strong></label>
        <select name="level" onchange="this.form.submit()">
            <option value="">All Levels</option>
            <option value="Primary" <?php if($level=='Primary') echo 'selected'; ?>>Primary</option>
            <option value="Junior" <?php if($level=='Junior') echo 'selected'; ?>>Junior</option>
            <option value="Senior" <?php if($level=='Senior') echo 'selected'; ?>>Senior</option>
        </select>
    </form>

    <!-- ================= TOTAL ================= -->
    <div class="card">
        <h3>Total Institutions <?php echo $level ? "($level)" : ""; ?></h3>
        <p style="font-size:24px; font-weight:bold;">
            <?php echo $totalInstitutions; ?>
        </p>
    </div>

    <!-- ================= FACILITIES ================= -->
   

    <!-- ================= STUDENTS CHART ================= -->
    <div class="card">
        <h3>Students per Institution <?php echo $level ? "($level)" : ""; ?></h3>
        <canvas id="studentsChart"></canvas>
    </div>

</div>

<script>
const ctx = document.getElementById('studentsChart').getContext('2d');

const studentsChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: [
            <?php
            $studentsPerSchoolQuery->data_seek(0);
            while($row = $studentsPerSchoolQuery->fetch_assoc()){
                echo "'" . addslashes($row['name']) . "',";
            }
            ?>
        ],
        datasets: [{
            label: 'Number of Students',
            data: [
                <?php
                $studentsPerSchoolQuery->data_seek(0);
                while($row = $studentsPerSchoolQuery->fetch_assoc()){
                    echo $row['student_count'] . ",";
                }
                ?>
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>

</body>
</html>
