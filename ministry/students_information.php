<?php
require '../db.php';
include 'navbar.php';

/* Default values */
$county = '';
$school_id = '';
$result = null;

/* 🔹 Fetch counties from institutions */
$counties = $conn->query(
    "SELECT DISTINCT county FROM institutions ORDER BY county ASC"
);

/* 🔹 Fetch schools from institutions */
$schools = $conn->query(
    "SELECT id, name FROM institutions ORDER BY name ASC"
);

/* 🔍 Handle search */
if (isset($_GET['search'])) {

    $county = $_GET['county'] ?? '';
    $school_id = $_GET['school_id'] ?? '';

    $query = "
        SELECT 
            s.reg_no,
            s.first_name,
            s.last_name,
            i.name AS school_name
        FROM student s
        JOIN institutions i ON s.school_id = i.id
        WHERE 1=1
    ";

    $params = [];
    $types  = "";

    if (!empty($county)) {
        $query .= " AND i.county = ?";
        $params[] = $county;
        $types .= "s";
    }

    if (!empty($school_id)) {
        $query .= " AND i.id = ?";
        $params[] = $school_id;
        $types .= "i";
    }

    $stmt = $conn->prepare($query);

    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    $result = $stmt->get_result();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Information – Ministry</title>

</head>
<body>

<h2>Registered Students (From Schools)</h2>

<!-- 🔍 SEARCH FORM -->
<form method="GET" style="margin-bottom:20px;">

    <!-- COUNTY DROPDOWN -->
    <label>County:</label>
    <select name="county">
        <option value="">-- Select County --</option>
        <?php while ($c = $counties->fetch_assoc()) { ?>
            <option value="<?= $c['county']; ?>"
                <?= ($county == $c['county']) ? 'selected' : ''; ?>>
                <?= htmlspecialchars($c['county']); ?>
            </option>
        <?php } ?>
    </select>

    &nbsp;&nbsp;

    <!-- SCHOOL DROPDOWN -->
    <label>School:</label>
    <select name="school_id">
        <option value="">-- Select School --</option>
        <?php while ($s = $schools->fetch_assoc()) { ?>
            <option value="<?= $s['id']; ?>"
                <?= ($school_id == $s['id']) ? 'selected' : ''; ?>>
                <?= htmlspecialchars($s['name']); ?>
            </option>
        <?php } ?>
    </select>

    &nbsp;&nbsp;

    <button type="submit" name="search">Search</button>
</form>

<!-- 📋 RESULTS TABLE -->
<?php if ($result) { ?>


<table border="1" cellpadding="8">
    <tr>
        <th>NEMIS Number</th>
        <th>First Name</th>
        <th>Last Name</th>
        <th>School Name</th>
    </tr>

    <?php if ($result->num_rows > 0) { ?>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= htmlspecialchars($row['reg_no']); ?></td>
                <td><?= htmlspecialchars($row['first_name']); ?></td>
                <td><?= htmlspecialchars($row['last_name']); ?></td>
                <td><?= htmlspecialchars($row['school_name']); ?></td>
            </tr>
        <?php } ?>
    <?php } else { ?>
        <tr>
            <td colspan="4">No records found</td>
        </tr>
    <?php } ?>

</table>

<?php } ?>

</body>
</html>
