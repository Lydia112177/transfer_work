<?php
session_start();
require '../db.php';

$error = "";

// Handle login
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = trim($_POST['username']); // child's first name
    $password = trim($_POST['password']); // reg_no

    // Fetch student using first name and reg_no
    $stmt = $conn->prepare("SELECT * FROM student WHERE first_name=? AND reg_no=?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $res = $stmt->get_result();
    $student = $res->fetch_assoc();

    if($student){
        $_SESSION['parent_logged_in'] = true;
        $_SESSION['student_id'] = $student['id'];
        $_SESSION['student_name'] = $student['first_name'];
        $_SESSION['reg_no'] = $student['reg_no'];
        $_SESSION['school_id'] = $student['school_id'];
        header("Location: parent_dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Parent Portal Login</title>
<style>
    /* Reset */
    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background: linear-gradient(135deg, #2ecc71, #27ae60);
        overflow: hidden;
    }

    /* Login card */
    .login-card {
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(15px);
        border-radius: 20px;
        width: 380px;
        padding: 40px;
        box-shadow: 0 12px 30px rgba(0,0,0,0.3);
        text-align: center;
        color: white;
        transition: transform 0.3s;
    }

    .login-card:hover {
        transform: translateY(-5px);
    }

    /* Logo placeholder */
    .login-card .logo {
        width: 80px;
        height: 80px;
        margin: 0 auto 20px;
        background-color: rgba(255,255,255,0.3);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        font-weight: bold;
        color: white;
    }

    .login-card h2 {
        margin-bottom: 30px;
        font-weight: 600;
        letter-spacing: 0.5px;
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

    .login-card input::placeholder {
        color: #555;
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

    .login-card p.error {
        background: rgba(255,0,0,0.3);
        padding: 10px;
        border-radius: 8px;
        margin-top: 15px;
        font-weight: bold;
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
    <h2>Parent Portal Login</h2>
    <form method="POST">
        <input type="text" name="username" placeholder="Student's First Name" required>
        <input type="password" name="password" placeholder="Student's Nemis no" required>
        <button type="submit">Login</button>
    </form>
    <?php if($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
</div>
</body>
</html>
