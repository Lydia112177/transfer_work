<?php
session_start();

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Constant credentials
    $MINISTRY_USERNAME = "Ministry_123";
    $MINISTRY_PASSWORD = "ministry@123";

    if ($username === $MINISTRY_USERNAME && $password === $MINISTRY_PASSWORD) {

        // Set session variables
        $_SESSION['username'] = $MINISTRY_USERNAME;
        $_SESSION['role'] = 'ministry';

        // Redirect to ministry dashboard
        header("Location: ministry/dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Ministry Login</title>
</head>
<body>

<h2 style="text-align:center;">Ministry Login</h2>

<form method="POST" style="width:300px; margin:auto;">

    <input type="text" name="username" placeholder="Username" required style="width:100%; padding:8px;"><br><br>

    <input type="password" name="password" placeholder="Password" required style="width:100%; padding:8px;"><br><br>

    <button type="submit" style="width:100%; padding:10px;">
        Login
    </button>
</form>

<?php if ($error): ?>
    <p style="color:red; text-align:center;"><?php echo $error; ?></p>
<?php endif; ?>

</body>
</html>
