<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'db-connection.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] != 'Admin') {
    header('location:index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['course_name']);
    $description = trim($_POST['course_description']);

    if (empty($name) || empty($description)) {
        header('Location: index.php?course_created=0&error=missing_fields');
        exit();
    }
    $check_stmt = $conn->prepare('SELECT subject_id FROM subject WHERE name = ?');
    $check_stmt->bind_param('s', $name);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        header('Location: index.php?course_created=0&error=name_exists');
        exit();
    }

    $stmt = $conn->prepare('INSERT INTO subject (name, description) VALUES (?, ?)');
    $stmt->bind_param('ss', $name, $description);
    
    if ($stmt->execute()) {
        header('Location: index.php?course_created=1');
        exit();
    } else {
        header('Location: index.php?course_created=0&error=database_error');
        exit();
    }
} else {
    header('Location: index.php');
    exit();
}