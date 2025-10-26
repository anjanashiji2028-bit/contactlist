<?php
include 'db.php';
$msg = '';

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users(username,email,password) VALUES(?,?,?)");
    $stmt->bind_param("sss", $username, $email, $password);

    if ($stmt->execute())
        $msg = "Account created! <a href='index.php'>Login</a>";
    else
        $msg = "Email already exists!";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register | Contact Saver</title>
    <style>
        body { font-family: Arial; background: linear-gradient(90deg, #36d1dc, #5b86e5); color: white; text-align: center; padding-top: 100px; }
        form { background: rgba(255,255,255,0.1); padding: 30px; border-radius: 8px; display: inline-block; }
        input { padding: 10px; margin: 10px; border: none; border-radius: 5px; width: 200px; }
        button { background: #ff416c; border: none; padding: 10px 25px; color: white; border-radius: 5px; cursor: pointer; }
        a { color: #fff; }
    </style>
</head>
<body>
    <h2>Create Account</h2>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button name="register">Register</button>
        <p><?php echo $msg; ?></p>
    </form>
</body>
</html>