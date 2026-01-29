<?php
session_start();
require '../db.php';

/* ================= AUTH CHECK ================= */
$school_id = $_SESSION['school_id'] ?? null;
if (!$school_id) {
    die("❌ School not logged in.");
}

/* ================= FILTERS ================= */
$selected_class = $_GET['class'] ?? '';
$selected_term  = $_GET['term'] ?? '';
$selected_year  = $_GET['year'] ?? date('Y');

/* ================= FETCH CLASSES ================= */
$classes = [];
$resClasses = $conn->query("
    SELECT DISTINCT class 
    FROM student 
    WHERE school_id = $school_id 
    ORDER BY class
");
while ($row = $resClasses->fetch_assoc()) {
    $classes[] = $row['class'];
}

/* ================= FETCH SUBJECTS ================= */
$subjects = [];
$resSubjects = $conn->query("
    SELECT subject_name 
    FROM school_subjects 
    WHERE school_id = $school_id
    ORDER BY subject_name
");
while ($row = $resSubjects->fetch_assoc()) {
    $subjects[] = $row['subject_name'];
}

/* ================= CBC GRADES ================= */
$gradeLabels = [
    'Exceeding Expectation',
    'Above Expectation',
    'Meeting Expectation',
    'Approaching Expectation',
    'Below Expectation'
];

/* ================= FETCH PERFORMANCE ================= */
$gradesData = [];

foreach ($subjects as $subject) {

    foreach ($gradeLabels as $g) {
        $gradesData[$subject][$g] = 0;
    }

    $sql = "
        SELECT p.grade, COUNT(*) AS total
        FROM performance p
        INNER JOIN student s ON p.student_id = s.id
        WHERE s.school_id = ?
          AND p.subject = ?
          AND p.year = ?
    ";

    if ($selected_class) $sql .= " AND s.class = ?";
    if ($selected_term)  $sql .= " AND p.term = ?";
    $sql .= " GROUP BY p.grade";

    $stmt = $conn->prepare($sql);

    if ($selected_class && $selected_term) {
        $stmt->bind_param("isiss", $school_id, $subject, $selected_year, $selected_class, $selected_term);
    } elseif ($selected_class) {
        $stmt->bind_param("isis", $school_id, $subject, $selected_year, $selected_class);
    } elseif ($selected_term) {
        $stmt->bind_param("isis", $school_id, $subject, $selected_year, $selected_term);
    } else {
        $stmt->bind_param("isi", $school_id, $subject, $selected_year);
    }

    $stmt->execute();
    $res = $stmt->get_result();

    while ($row = $res->fetch_assoc()) {
        $gradesData[$subject][$row['grade']] = $row['total'];
    }
}

/* ================= CALCULATE PERCENTAGES ================= */
$percentData = [];

foreach ($gradesData as $subject => $grades) {
    $total = array_sum($grades);
    foreach ($grades as $grade => $count) {
        $percentData[$subject][$grade] = $total > 0
            ? round(($count / $total) * 100, 1)
            : 0;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Report Analysis</title>
    <link rel="stylesheet" href="dashboard.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<!-- ================= DASHBOARD NAVBAR ================= -->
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
    

    <!-- ================= FILTER SECTION ================= -->
    <form method="GET" style="display:flex; gap:10px; margin-bottom:20px;">
        <select name="class">
            <option value="">All Classes</option>
            <?php foreach ($classes as $c): ?>
                <option value="<?= $c ?>" <?= $selected_class==$c?'selected':'' ?>>
                    <?= htmlspecialchars($c) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select name="term">
            <option value="">All Terms</option>
            <option <?= $selected_term=='Term 1'?'selected':'' ?>>Term 1</option>
            <option <?= $selected_term=='Term 2'?'selected':'' ?>>Term 2</option>
            <option <?= $selected_term=='Term 3'?'selected':'' ?>>Term 3</option>
        </select>

        <input type="number" name="year" value="<?= $selected_year ?>" style="width:90px;">

        <button type="submit">Apply</button>
    </form>

    <!-- ================= SUMMARY TABLE ================= -->
    <table border="1" cellpadding="6" width="100%" style="border-collapse:collapse;">
        <thead>
            <tr>
                <th>Subject</th>
                <?php foreach ($gradeLabels as $g): ?>
                    <th><?= $g ?> (%)</th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($percentData as $subject => $grades): ?>
            <tr>
                <td><?= htmlspecialchars($subject) ?></td>
                <?php foreach ($gradeLabels as $g): ?>
                    <td><?= $grades[$g] ?>%</td>
                <?php endforeach; ?>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- ================= CHART ================= -->
    <canvas id="gradesChart" height="120" style="margin-top:30px;"></canvas>
</div>

<script>
const data = <?php echo json_encode($percentData); ?>;
const subjects = Object.keys(data);

const gradeLabels = [
    'Exceeding Expectation',
    'Above Expectation',
    'Meeting Expectation',
    'Approaching Expectation',
    'Below Expectation'
];

const colors = ['#2e7d32','#1976d2','#fbc02d','#fb8c00','#d32f2f'];

const datasets = gradeLabels.map((g, i) => ({
    label: g,
    data: subjects.map(s => data[s][g]),
    backgroundColor: colors[i]
}));

new Chart(document.getElementById('gradesChart'), {
    type: 'bar',
    data: { labels: subjects, datasets },
    options: {
        responsive: true,
        scales: {
            x: { stacked: true },
            y: { stacked: true, max: 100, beginAtZero: true }
        },
        plugins: {
            title: {
                display: true,
                text: 'CBC Performance Distribution (%)'
            }
        }
    }
});
</script>

</body>
</html>
