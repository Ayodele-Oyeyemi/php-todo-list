<?php
// --------------------------------------------------
// Simple To-Do List Application
// File purpose: Handles core functionality for this feature
// --------------------------------------------------

include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $task = $_POST['task'];

    if (!empty($task)) {
        $stmt = $conn->prepare("INSERT INTO tasks (task) VALUES (?)");
        $stmt->bind_param("s", $task);
        $stmt->execute();
        $stmt->close();
    }
}
?>
