<?php

require_once '../db/config.php';

$name   = trim($_POST['name'] ?? '');
$email  = trim($_POST['email'] ?? '');
$age    = (int) ($_POST['age'] ?? 0);
$gender = trim($_POST['gender'] ?? '');

$errors = [];

if (!preg_match("/^[a-zA-Z\s]{2,100}$/", $name)) {
    $errors[] = "Invalid name. Only letters and spaces allowed (2–100 characters).";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email format.";
}

if ($age < 1 || $age > 120) {
    $errors[] = "Age must be between 1 and 120.";
}

$allowedGenders = ['Male', 'Female', 'Other'];
if (!in_array($gender, $allowedGenders)) {
    $errors[] = "Invalid gender value.";
}

if (!empty($errors)) {
    echo json_encode(['success' => false, 'errors' => $errors]);
    exit;
}

$name   = mysqli_real_escape_string($conn, $name);
$email  = mysqli_real_escape_string($conn, $email);
$gender = mysqli_real_escape_string($conn, $gender);

$checkQuery = "SELECT COUNT(*) as count FROM users WHERE email = '$email'";
$result = mysqli_query($conn, $checkQuery);
$row = mysqli_fetch_assoc($result);

if ($row['count'] > 0) {
    echo json_encode(['success' => false, 'message' => 'Email already exists!']);
    mysqli_close($conn);
    exit;
}

$insertQuery = "INSERT INTO users (name, email, age, gender) VALUES ('$name', '$email', $age, '$gender')";
$success = mysqli_query($conn, $insertQuery);

echo json_encode(['success' => $success]);

mysqli_close($conn);
