<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) header("Location: index.php");

$user_id = $_SESSION['user_id'];
$result = $conn->query("SELECT * FROM contacts WHERE user_id=$user_id");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard | Contact Saver</title>
    <style>
        body { font-family: Arial; background: linear-gradient(135deg, #667eea, #764ba2); color: white; text-align: center; }
        table { margin: 20px auto; border-collapse: collapse; width: 80%; }
        th, td { border: 1px solid white; padding: 10px; }
        a { color: yellow; text-decoration: none; margin: 5px; }
        button { background: #00c3ff; border: none; padding: 10px 20px; margin: 20px; border-radius: 5px; color: white; cursor: pointer; }
    </style>
</head>
<body>
    <h2>My Contacts</h2>
    <a href="add_contact.php"><button>Add New Contact</button></a>
    <a href="logout.php"><button>Logout</button></a>
    <table>
        <tr><th>Name</th><th>Number</th><th>Email</th><th>Notes</th><th>Action</th></tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['name']; ?></td>
                <td><?= $row['phone']; ?></td>
                <td><?= $row['email']; ?></td>
                <td><?= $row['notes']; ?></td>
                <td>
                    <a href="edit_contact.php?id=<?= $row['id']; ?>">Edit</a> |
                    <a href="delete_contact.php?id=<?= $row['id']; ?>">Delete</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>