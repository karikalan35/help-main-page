<?php
session_start();

// Connect to DB
$conn = new mysqli("localhost", "root", "", "university");
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = $_POST['name'];
    $faculty  = $_POST['faculty'];
    $questions = $_POST['questions'];

    // Use prepared statement to avoid SQL injection & quote issues
    $stmt = $conn->prepare("INSERT INTO help_requests (name, faculty, questions) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $faculty, $questions);

    if ($stmt->execute()) {
        $_SESSION['message'] = "✅ Your help request has been submitted successfully!";
    } else {
        $_SESSION['message'] = "❌ Error: " . $stmt->error;
    }

    $stmt->close();
    // Redirect back to help.php
    header("Location: help.php");
    exit();
}

$conn->close();
?>
