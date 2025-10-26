<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) header("Location: index.php");
$user_id = $_SESSION['user_id'];

if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $notes = $_POST['notes'];
    $conn->query("INSERT INTO contacts(user_id,name,phone,email,notes) VALUES('$user_id','$name','$phone','$email','$notes')");
    header("Location: dashboard.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Contact</title>
    <style>
        body { font-family: Arial; background: linear-gradient(135deg, #1f4037, #99f2c8); color: white; text-align: center; padding-top: 100px; }
        form { background: rgba(255,255,255,0.1); display: inline-block; padding: 30px; border-radius: 10px; }
        input, textarea { padding: 10px; margin: 10px; border: none; border-radius: 5px; width: 250px; }
        button { background: #00c3ff; border: none; padding: 10px 25px; color: white; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
    <h2>Add Contact</h2>
    <form method="POST">
        <input type="text" name="name" placeholder="Name" required><br>
        <input type="text" name="phone" placeholder="Phone" required><br>
        <input type="email" name="email" placeholder="Email"><br>
        <textarea name="notes" placeholder="Notes..."></textarea><br>
        <button name="add">Save Contact</button>
    </form>
</body>
</html>