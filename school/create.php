<?php
session_start();
require "../db.php";


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pass = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if ($pass !== $confirm) {
        $error = "Passwords do not match!";
    } else {
        $hashed = password_hash($pass, PASSWORD_DEFAULT);
        $school_id = $_SESSION['temp_school_id'];

        $stmt = $conn->prepare("UPDATE institutions SET password=?, first_login=0 WHERE id=?");
        $stmt->bind_param("si", $hashed, $school_id);
        $stmt->execute();

        unset($_SESSION['temp_school_id']);

        echo "<script>alert('Password created successfully! Please log in.'); window.location='../login.php';</script>";
        exit;
    }
}
?>

<form method="POST">
    <h2>Create Your Password</h2>

    <label>Password:</label>
    <input type="password" name="password" required><br><br>

    <label>Confirm Password:</label>
    <input type="password" name="confirm_password" required><br><br>

    <button type="submit">Save Password</button>

    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
</form>
