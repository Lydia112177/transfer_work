<?php
session_start();
require '../db.php';

$error = "";
$first_time = false; // Flag for first-time login
$success_msg = "";

// Default password used by ministry for new schools
$DEFAULT_PASSWORD = 'school@123';

// Handle login
if($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $password = trim($_POST['password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');

    // Check if the school exists
    $stmt = $conn->prepare("SELECT * FROM users WHERE username=? AND role='school'");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $res = $stmt->get_result();
    $school_user = $res->fetch_assoc();

    if(!$school_user){
        $error = "School not found. Please contact the ministry.";
    } else {
        // Check if first-time login (password still default)
        if(password_verify($DEFAULT_PASSWORD, $school_user['password'])){
            $first_time = true;

            // User submitting new password
            if($password && $confirm_password){
                if($password !== $confirm_password){
                    $error = "Passwords do not match!";
                } else {
                    $hashed = password_hash($password, PASSWORD_DEFAULT);
                    $stmt2 = $conn->prepare("UPDATE users SET password=?, first_login=0 WHERE id=?");
                    $stmt2->bind_param("si", $hashed, $school_user['id']);
                    if($stmt2->execute()){
                        $success_msg = "✅ Password set successfully! You can now log in.";
                        $first_time = false; // switch to normal login
                    } else {
                        $error = "Error updating password: " . $stmt2->error;
                    }
                }
            }
        } else {
            // Normal login
            if(password_verify($password, $school_user['password'])){
                // Fetch school info
                $stmt3 = $conn->prepare("SELECT * FROM institutions WHERE id=?");
                $stmt3->bind_param("i", $school_user['school_id']);
                $stmt3->execute();
                $school_info = $stmt3->get_result()->fetch_assoc();

                // Fetch subjects
                $stmt4 = $conn->prepare("SELECT subject_name, type FROM school_subjects WHERE school_id=? ORDER BY type, subject_name");
                $stmt4->bind_param("i", $school_user['school_id']);
                $stmt4->execute();
                $subjects_res = $stmt4->get_result();
                $subjects = [];
                while($row = $subjects_res->fetch_assoc()){
                    $subjects[] = $row;
                }

                // Set session
                $_SESSION['school_id'] = $school_user['school_id'];
                $_SESSION['username'] = $school_user['username'];
                $_SESSION['role'] = 'school';
                $_SESSION['school_info'] = $school_info;
                $_SESSION['subjects'] = $subjects;

                header("Location: school_dashboard.php");
                exit;
            } else {
                $error = "Invalid username or password.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>School Login Portal</title>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background: linear-gradient(135deg, #2ecc71, #27ae60);
        overflow: hidden;
    }

    .login-card {
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(15px);
        border-radius: 20px;
        width: 380px;
        padding: 40px;
        box-shadow: 0 12px 30px rgba(0,0,0,0.3);
        text-align: center;
        color: white;
    }

    .login-card input {
        width: 100%;
        padding: 14px;
        margin-bottom: 20px;
        border-radius: 10px;
        border: none;
        outline: none;
        font-size: 16px;
    }

    .login-card button {
        width: 100%;
        padding: 14px;
        border-radius: 10px;
        border: none;
        font-weight: bold;
        font-size: 16px;
        color: #27ae60;
        background: white;
        cursor: pointer;
        transition: 0.3s;
    }

    .login-card button:hover {
        background: #27ae60;
        color: white;
    }
    .topbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 60px;
            background-color: #2ecc71; /* green */
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
            z-index: 1000;
        }

        .topbar .left {
            font-size: 20px;
            font-weight: bold;
        }

        .topbar .right {
            display: flex;
            gap: 15px;
        }

        .topbar .right a {
            color: white;
            text-decoration: none;
            font-size: 16px;
            font-weight: bold;
            padding: 8px 12px;
            border-radius: 5px;
            transition: background 0.3s;
        }

        .topbar .right a:hover {
            background: rgba(255,255,255,0.2);
        }

    p.error { background: rgba(255,0,0,0.3); padding: 10px; border-radius: 8px; margin-top: 15px; font-weight: bold; }
    p.success { background: rgba(0,255,0,0.3); padding: 10px; border-radius: 8px; margin-top: 15px; font-weight: bold; color: white; }
</style>
</head>
<body>
<div class="topbar">
        <div class="left">Transfer Management System</div>
        <div class="right">
            <a href="ministry/ministry_login.php">Ministry</a>
            <a href="../school/login_school.php?role=school">School</a>
             <a href="../Parent/parent_login.php?role=parent">Parent/Guardian</a>
        </div>
    </div>
<div class="login-card">
    <h2>School Portal Login</h2>

    <?php if(!empty($error)) echo "<p class='error'>$error</p>"; ?>
    <?php if(!empty($success_msg)) echo "<p class='success'>$success_msg</p>"; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>

        <?php if($first_time): ?>
            <p style="color:lightblue;">First-time login – set your password</p>
            <input type="password" name="password" placeholder="Enter New Password" required>
            <input type="password" name="confirm_password" placeholder="Confirm New Password" required>
            <button type="submit">Set Password</button>
        <?php else: ?>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        <?php endif; ?>
    </form>
</div>

</body>
</html>
