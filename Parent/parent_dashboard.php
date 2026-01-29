<?php
session_start();
require '../db.php';

// ---------------- AUTH CHECK ----------------
if(!isset($_SESSION['parent_logged_in']) || $_SESSION['parent_logged_in'] !== true){
    header("Location: parent_login.php");
    exit;
}

$student_id = $_SESSION['student_id'];
$student_name = $_SESSION['student_name'];
$school_id = $_SESSION['school_id'];

// ----------- FETCH STUDENT PROFILE -----------
$stmt = $conn->prepare("SELECT * FROM student WHERE id=?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$profile = $stmt->get_result()->fetch_assoc();

// ----------- FETCH GRADES -----------
$stmt = $conn->prepare("SELECT subject, grade, term, year FROM performance WHERE student_id=? ORDER BY year DESC, term ASC");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$grades_res = $stmt->get_result();
$grades = $grades_res->fetch_all(MYSQLI_ASSOC);

// ----------- FETCH TRANSFER HISTORY -----------
$stmt = $conn->prepare("
    SELECT sth.to_school_id, inst.name as school_name, sth.approved_at
    FROM student_transfer_history sth
    JOIN institutions inst ON sth.to_school_id = inst.id
    WHERE sth.student_id=?
    ORDER BY sth.approved_at DESC
");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$transfers = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Parent Dashboard</title>
<style>
/* Reset */
* { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }

/* Layout */
body {
    display: flex;
    min-height: 100vh;
    background: linear-gradient(135deg, #a8e063, #56ab2f);
}

/* Sidebar */
.sidebar {
    width: 220px;
    background-color: #3e7d17;
    display: flex;
    flex-direction: column;
    padding: 20px;
    color: #fff;
}
.sidebar h2 {
    margin-bottom: 30px;
    font-size: 22px;
    text-align: center;
}
.sidebar a {
    color: #fff;
    text-decoration: none;
    padding: 12px 15px;
    margin: 5px 0;
    border-radius: 10px;
    transition: all 0.3s ease;
}
.sidebar a:hover, .sidebar a.active {
    background-color: #56ab2f;
}

/* Main content */
.main-content {
    flex: 1;
    padding: 30px;
    background: rgba(255,255,255,0.95);
    overflow-y: auto;
}
.welcome {
    font-size: 28px;
    font-weight: bold;
    color: #3e7d17;
    margin-bottom: 25px;
}

/* Tables */
table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 25px;
}
table th, table td {
    padding: 10px;
    border: 1px solid #3e7d17;
    text-align: left;
}
table th {
    background: #56ab2f;
    color: #fff;
}

/* Section toggling */
.section { display: none; }
.section.active { display: block; }
</style>
<script>
function showSection(id) {
    document.querySelectorAll('.section').forEach(sec => sec.classList.remove('active'));
    document.getElementById(id).classList.add('active');

    document.querySelectorAll('.sidebar a').forEach(link => link.classList.remove('active'));
    document.querySelector('[data-section="'+id+'"]').classList.add('active');
}
window.onload = function() {
    showSection('profile'); // Show profile by default
}
</script>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2><?= htmlspecialchars($student_name) ?>'s Portal</h2>
    <a href="javascript:void(0)" data-section="profile" onclick="showSection('profile')">Profile</a>
    <a href="javascript:void(0)" data-section="grades" onclick="showSection('grades')">Grades</a>
    <a href="javascript:void(0)" data-section="transfers" onclick="showSection('transfers')">Transfer Follow-up</a>
    <a href="parent_login.php">Logout</a>
</div>

<!-- Main content -->
<div class="main-content">
    <div class="welcome">Welcome, <?= htmlspecialchars($student_name) ?>!</div>

    <!-- Profile -->
    <div id="profile" class="section">
        <h2>Profile</h2>
        <p><strong>Full Name:</strong> <?= htmlspecialchars($profile['first_name'].' '.$profile['last_name']) ?></p>
        <p><strong>Reg No:</strong> <?= htmlspecialchars($profile['reg_no']) ?></p>
        <p><strong>Class:</strong> <?= htmlspecialchars($profile['class']) ?></p>
        <p><strong>Gender:</strong> <?= htmlspecialchars($profile['gender']) ?></p>
        <p><strong>Date of Birth:</strong> <?= htmlspecialchars($profile['date_of_birth']) ?></p>
    </div>

    <!-- Grades -->
    <!-- Grades -->
<div id="grades" class="section">
    <h2>Grades</h2>

    <!-- =================== FILTER FORM =================== -->
    <form method="GET" style="margin-bottom:15px; display:flex; gap:10px; flex-wrap:wrap;">
        <input type="hidden" name="section" value="grades">
        
        <label for="term">Term:</label>
        <select name="term" id="term">
            <option value="">-- All Terms --</option>
            <option value="1" <?php if(isset($_GET['term']) && $_GET['term']=='1') echo 'selected'; ?>>Term 1</option>
            <option value="2" <?php if(isset($_GET['term']) && $_GET['term']=='2') echo 'selected'; ?>>Term 2</option>
            <option value="3" <?php if(isset($_GET['term']) && $_GET['term']=='3') echo 'selected'; ?>>Term 3</option>
        </select>

        <label for="school_id">School:</label>
        <select name="school_id" id="school_id">
            <option value="">-- All Schools --</option>
            <?php
            // Fetch all schools student has been in (current + transfers)
            $stmt_sch = $conn->prepare("
                SELECT DISTINCT s.school_id, inst.name
                FROM student s
                LEFT JOIN institutions inst ON s.school_id = inst.id
                WHERE s.id=?
                UNION
                SELECT DISTINCT sth.to_school_id AS school_id, inst2.name
                FROM student_transfer_history sth
                LEFT JOIN institutions inst2 ON sth.to_school_id = inst2.id
                WHERE sth.student_id=?
            ");
            $stmt_sch->bind_param("ii", $student_id, $student_id);
            $stmt_sch->execute();
            $res_sch = $stmt_sch->get_result();
            while($school_opt = $res_sch->fetch_assoc()):
            ?>
                <option value="<?= $school_opt['school_id'] ?>" <?php if(isset($_GET['school_id']) && $_GET['school_id']==$school_opt['school_id']) echo 'selected'; ?>>
                    <?= htmlspecialchars($school_opt['name']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <button type="submit" style="background:#3e7d17;color:white;border:none;padding:5px 15px;border-radius:5px;">Filter</button>
    </form>

    <?php
    // ----------- FETCH FILTERED GRADES -----------
    $filter_term = $_GET['term'] ?? '';
    $filter_school = $_GET['school_id'] ?? '';

    $grades_sql = "
        SELECT p.subject, p.grade, p.term, p.year, s.school_id
        FROM performance p
        JOIN student s ON p.student_id = s.id
        WHERE p.student_id=?
    ";
    $params = [$student_id];
    $types = "i";

    if($filter_term){
        $grades_sql .= " AND p.term=?";
        $params[] = $filter_term;
        $types .= "i";
    }

    if($filter_school){
        $grades_sql .= " AND s.school_id=?";
        $params[] = $filter_school;
        $types .= "i";
    }

    $grades_sql .= " ORDER BY p.year DESC, p.term ASC";

    $stmt_grades = $conn->prepare($grades_sql);
    $stmt_grades->bind_param($types, ...$params);
    $stmt_grades->execute();
    $grades_res = $stmt_grades->get_result();
    $grades_filtered = $grades_res->fetch_all(MYSQLI_ASSOC);
    ?>

    <?php if(count($grades_filtered) > 0): ?>
    <table>
        <thead>
            <tr>
                <th>Subject</th>
                <th>Grade</th>
                <th>Term</th>
                <th>Year</th>
                <th>School</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($grades_filtered as $g): ?>
            <?php
            // Get school name for this grade
            $school_name = "Unknown";
            if($g['school_id']){
                $stmt_s = $conn->prepare("SELECT name FROM institutions WHERE id=?");
                $stmt_s->bind_param("i", $g['school_id']);
                $stmt_s->execute();
                $school_name = $stmt_s->get_result()->fetch_assoc()['name'] ?? "Unknown";
            }
            ?>
            <tr>
                <td><?= htmlspecialchars($g['subject']) ?></td>
                <td><?= htmlspecialchars($g['grade']) ?></td>
                <td><?= htmlspecialchars($g['term']) ?></td>
                <td><?= htmlspecialchars($g['year']) ?></td>
                <td><?= htmlspecialchars($school_name) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>No grades available for the selected filter.</p>
    <?php endif; ?>
</div>

    <!-- Transfer Follow-up -->
    <div id="transfers" class="section">
        <h2>Transfer Follow-up</h2>
        <?php if(count($transfers) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Transferred To</th>
                    <th>Transfer Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($transfers as $t): ?>
                <tr>
                    <td><?= htmlspecialchars($t['school_name']) ?></td>
                    <td><?= htmlspecialchars($t['approved_at']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <p>No transfer records found.</p>
        <?php endif; ?>
    </div>

</div>

</body>
</html>
