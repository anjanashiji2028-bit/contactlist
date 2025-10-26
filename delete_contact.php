<?php
session_start();
include 'db.php';

// Verify user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Check if contact ID is passed
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Prepare delete query securely to avoid SQL injection
    $stmt = $conn->prepare("DELETE FROM contacts WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $id, $user_id);

    if ($stmt->execute()) {
        // Redirect back to dashboard after deletion
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Error deleting contact!";
    }
} else {
    echo "No contact specified.";
}
?>