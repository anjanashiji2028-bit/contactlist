<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$id = $_GET['id'];

// Fetch existing contact data
$query = $conn->prepare("SELECT * FROM contacts WHERE id=? AND user_id=?");
$query->bind_param("ii", $id, $user_id);
$query->execute();
$result = $query->get_result();

if ($result->num_rows == 0) {
    echo "No contact found!";
    exit();
}

$contact = $result->fetch_assoc();

// Update contact on form submission
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $notes = $_POST['notes'];

    $update = $conn->prepare("UPDATE contacts SET name=?, phone=?, email=?, notes=? WHERE id=? AND user_id=?");
    $update->bind_param("ssssii", $name, $phone, $email, $notes, $id, $user_id);

    if ($update->execute()) {
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Update failed!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Contact</title>
    <style>
        body {
            font-family: Arial;
            background: linear-gradient(135deg, #fc5c7d, #6a82fb);
            color: white;
            text-align: center;
            padding-top: 80px;
        }
        form {
            background: rgba(255,255,255,0.1);
            padding: 30px;
            border-radius: 10px;
            display: inline-block;
        }
        input, textarea {
            padding: 10px;
            margin: 10px;
            border: none;
            border-radius: 5px;
            width: 250px;
        }
        button {
            background: #00c3ff;
            border: none;
            padding: 10px 25px;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }
        a {
            color: yellow;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <h2>Edit Contact Details</h2>
    <form method="POST">
        <input type="text" name="name" value="<?= $contact['name']; ?>" required><br>
        <input type="text" name="phone" value="<?= $contact['phone']; ?>" required><br>
        <input type="email" name="email" value="<?= $contact['email']; ?>"><br>
        <textarea name="notes" placeholder="Notes..."><?= $contact['notes']; ?></textarea><br>
        <button name="update">Update Contact</button>
    </form>
    <p><a href="dashboard.php">Back to Dashboard</a></p>
</body>
</html>