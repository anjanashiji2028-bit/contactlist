<?php
session_start();
include 'db.php';

$msg = '';
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        header("Location: dashboard.php");
    } else {
        $msg = "Invalid credentials!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login | Contact Saver</title>
    <style>
        body { font-family: Arial; background: linear-gradient(45deg, #3a6186, #89253e); color: white; text-align: center; padding-top: 100px; }
        form { background: rgba(255,255,255,0.1); padding: 30px; border-radius: 8px; display: inline-block; }
        input { padding: 10px; margin: 10px; border: none; border-radius: 5px; width: 200px; }
        button { background: #00c3ff; border: none; padding: 10px 25px; color: white; border-radius: 5px; cursor: pointer; }
        a { color: #fff; }
    </style>
</head>
<body>
    <h2>Login to Contact Saver</h2>
    <form method="POST">
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button name="login">Login</button>
        <p><?php echo $msg; ?></p>
        <p>Don’t have an account? <a href="register.php">Register</a></p>
    </form>
</body>
</html>