<?php
session_start();
require '../db.php';

// =================== SCHOOL AUTH CHECK ===================
if(!isset($_SESSION['school_id']) || $_SESSION['role'] !== 'school'){
    // Not logged in as a school → redirect to login
    header("Location: ../login.php");
    exit;
}

// Store the logged-in school ID
$school_id = $_SESSION['school_id'];

// =================== STUDENT REGISTRATION ===================

// Function to generate a unique NEMIS number
function generate_nemis($conn) {
    $nemis = "NEMIS" . rand(100000, 999999); // Example format: NEMIS123456

    // Ensure it is unique
    $stmt = $conn->prepare("SELECT id FROM student WHERE reg_no=?");
    $stmt->bind_param("s", $nemis);
    $stmt->execute();
    $res = $stmt->get_result();
    if($res->num_rows > 0){
        return generate_nemis($conn); // regenerate if exists
    } else {
        return $nemis;
    }
}

$message = "";
$popup_script = "";

// Handle form submission
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $gender = $_POST['gender'];
    $date_of_birth = $_POST['date_of_birth'];
    $student_class = trim($_POST['class']); // ✅ fetch class from form

    $reg_no = generate_nemis($conn); // auto-generate NEMIS number

    $stmt = $conn->prepare("
        INSERT INTO student
        (reg_no, first_name, last_name, gender, date_of_birth, class, school_id)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("ssssssi", $reg_no, $first_name, $last_name, $gender, $date_of_birth, $student_class, $school_id);

    if($stmt->execute()){
        // Popup message with student name and NEMIS number
        $popup_script = "<script>
            alert('✅ Student Added Successfully!\\nName: {$first_name} {$last_name}\\nNEMIS Number: {$reg_no}\\nClass: {$student_class}');
        </script>";
    } else {
        if(strpos($stmt->error, 'Duplicate') !== false){
            $message = "❌ Error: Duplicate NEMIS number!";
        } else {
            $message = "❌ Error: " . $stmt->error;
        }
    }
}

?>

<link rel="stylesheet" href="dashboard.css">
<link rel="stylesheet" href="student_form.css">

<!-- NAVIGATION BAR -->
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
    <h2>Add Student</h2>

    <?php if($message) echo "<p class='feedback'>$message</p>"; ?>

    <form method="POST">
        <label>First Name</label>
        <input type="text" name="first_name" placeholder="First Name" required>

        <label>Last Name</label>
        <input type="text" name="last_name" placeholder="Last Name" required>

        <label>Gender</label>
        <select name="gender" required>
            <option value="">Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select>

        <label>Date of Birth</label>
        <input type="date" name="date_of_birth" required>
         <label>Class</label>
        <input type="Text" name="class" required>


        <button type="submit">Add Student</button>
    </form>
</div>

<?php
// Trigger the popup after successful insert
if($popup_script) echo $popup_script;
?>
