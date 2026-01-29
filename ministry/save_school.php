require '../db.php';


$name = $_POST['name'];
$reg = $_POST['registration_number'];
$principal = $_POST['principal_name'];
$curriculum = $_POST['curriculum'];
$category = $_POST['category'];
$level = $_POST['level'];


// Insert institution
$stmt = $conn->prepare("INSERT INTO institutions
(name, registration_number, principal_name, curriculum, category, level)
VALUES (?,?,?,?,?,?)");
$stmt->bind_param("ssssss", $name, $reg, $principal, $curriculum, $category, $level);
$stmt->execute();


$school_id = $stmt->insert_id;
// Generate username
$username = strtolower(str_replace(' ', '', $name)) . rand(100,999);
$password_plain = 'school@123';
$password = password_hash($password_plain, PASSWORD_DEFAULT);


// Insert user
$stmt2 = $conn->prepare("INSERT INTO users (username, password, role, school_id)
VALUES (?,?, 'school', ?)");
$stmt2->bind_param("ssi", $username, $password, $school_id);
$stmt2->execute();


header("Location: institutions.php?success=1");