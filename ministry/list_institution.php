<?php
session_start();
require '../db.php';

// ================= SAVE SCHOOL =================
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name       = $_POST['school_name'] ?? '';
    $reg        = $_POST['registration_number'] ?? '';
    $county     = $_POST['county'] ?? '';
    $address    = $_POST['address'] ?? '';
    $classroom  = $_POST['classroom'] ?? '';
    $teachers   = $_POST['teachers'] ?? '';

    // Fixed values
    // Safe handling of category
$category = $_POST['category'] ?? 'Normal'; // default to Normal

    // Safe level handling
    $allowedLevels = ['Primary','Junior','Senior'];
    $level = isset($_POST['level']) && in_array($_POST['level'], $allowedLevels) ? $_POST['level'] : 'Primary';

    $curriculum = 'CBC';

    // Insert institution
    $stmt = $conn->prepare("
        INSERT INTO institutions 
        (name, registration_number, county, address, classrooms, teachers, category, level, curriculum)
        VALUES (?,?,?,?,?,?,?,?,?)
    ");
    $stmt->bind_param(
        "sssssssss",
        $name, $reg, $county, $address, $classroom, $teachers,
        $category, $level, $curriculum
    );
    $stmt->execute();

    $school_id = $stmt->insert_id;

    // ------------------ Create login credentials ------------------
    $username = strtolower(str_replace(' ', '', $name)) . rand(100,999);
    $password_plain = 'school@123';
    $password = password_hash($password_plain, PASSWORD_DEFAULT);

    $stmt2 = $conn->prepare("
        INSERT INTO users (username, password, role, school_id)
        VALUES (?, ?, 'school', ?)
    ");
    $stmt2->bind_param("ssi", $username, $password, $school_id);
    $stmt2->execute();

    // ------------------ Store subjects ------------------

    // 1️⃣ Compulsory subjects (hardcoded)
    $compulsory = [
        'English','Kiswahili','Mathematics',
        'Science & Technology','Social Studies',
        'Creative Arts','Religious Education'
    ];

    foreach($compulsory as $subject){
        $stmt3 = $conn->prepare("
            INSERT INTO school_subjects (school_id, subject_name, type)
            VALUES (?, ?, 'Compulsory')
        ");
        $stmt3->bind_param("is", $school_id, $subject);
        $stmt3->execute();
    }

    // 2️⃣ Optional subjects (from form)
    if(!empty($_POST['optional'])){
        foreach($_POST['optional'] as $subject){
            $stmt4 = $conn->prepare("
                INSERT INTO school_subjects (school_id, subject_name, type)
                VALUES (?, ?, 'Optional')
            ");
            $stmt4->bind_param("is", $school_id, $subject);
            $stmt4->execute();
        }
    }

    $_SESSION['success'] = "School added successfully. Username: $username";
}

// ================= FETCH SCHOOLS WITH FILTER =================
$where  = [];
$params = [];
$types  = "";

if (!empty($_GET['search'])) {
    $where[]  = "i.name LIKE ?";
    $params[] = "%" . $_GET['search'] . "%";
    $types   .= "s";
}

if (!empty($_GET['school_type'])) {
    $where[]  = "i.school_type= ?";
    $params[] = $_GET['school_type'];
    $types   .= "s";
}

$sql = "
    SELECT i.*, u.username
    FROM institutions i
    LEFT JOIN users u ON i.id = u.school_id
";

if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$sql .= " ORDER BY i.registered_at DESC";

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<?php include 'navbar.php'; ?>
<link rel="stylesheet" href="style.css">

<div class="main-content">

    <h2>Registered Institutions</h2>

    <?php
    if(isset($_SESSION['success'])){
        echo "<p style='color:green; font-weight:bold;'>".htmlspecialchars($_SESSION['success'])."</p>";
        unset($_SESSION['success']);
    }
    ?>

    <!-- ================= FILTER FORM ================= -->
    <form method="GET" style="margin-bottom:15px; display:flex; gap:10px;">
        <input 
            type="text" 
            name="search" 
            placeholder="Search school name..."
            value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>"
        >

        <select name="level">
            <option value="">All Levels</option>
            <option value="Primary" <?php if(isset($_GET['level']) && $_GET['level']=='Primary') echo 'selected'; ?>>Primary</option>
            <option value="Junior" <?php if(isset($_GET['level']) && $_GET['level']=='Junior') echo 'selected'; ?>>Junior</option>
            <option value="Senior" <?php if(isset($_GET['level']) && $_GET['level']=='Senior') echo 'selected'; ?>>Senior</option>
        </select>

        <button type="submit">Filter</button>
    </form>

    <!-- ================= TABLE ================= -->
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table th, table td {
            border: 1px solid #ccc;
            padding: 8px;
        }
        table th {
            background-color: #f2f2f2;
        }
    </style>

    <table>
        <tr>
            <th>#</th>
            <th>School Name</th>
            <th>Reg No</th>
            <th>County</th>
            <th>Category</th>
            <th>Level</th>
            <th>Curriculum</th>
            <th>Username</th>
            <th>Date Added</th>
        </tr>

        <?php
        $count = 1;
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()){
                echo "<tr>
                    <td>{$count}</td>
                    <td>".htmlspecialchars($row['name'])."</td>
                    <td>".htmlspecialchars($row['registration_number'])."</td>
                    <td>".htmlspecialchars($row['county'])."</td>
                    <td>".htmlspecialchars($row['category'])."</td>
                    <td>".htmlspecialchars($row['level'])."</td>
                    <td>".htmlspecialchars($row['curriculum'])."</td>
                    <td>".htmlspecialchars($row['username'])."</td>
                    <td>".htmlspecialchars($row['registered_at'])."</td>
                </tr>";
                $count++;
            }
        } else {
            echo "<tr><td colspan='9' style='text-align:center;'>No institutions found</td></tr>";
        }
        ?>
    </table>

</div>
