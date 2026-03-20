<?php
require_once '../db/config.php';

$id     = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$name   = trim($_POST['name'] ?? '');
$email  = trim($_POST['email'] ?? '');
$age    = (int) ($_POST['age'] ?? 0);
$gender = trim($_POST['gender'] ?? '');

$errors = [];

if (!preg_match("/^[a-zA-Z\s]{2,100}$/", $name)) {
    $errors[] = "Invalid name. Only letters and spaces allowed (2-100 characters).";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email format.";
}

if ($age < 1 || $age > 120) {
    $errors[] = "Age must be between 1 and 120.";
}

if (!in_array($gender, ['Male', 'Female', 'Other'])) {
    $errors[] = "Invalid gender value.";
}

if (!empty($errors)) {
    echo json_encode(['success' => false, 'errors' => $errors]);
    exit;
}

$name   = mysqli_real_escape_string($conn, $name);
$email  = mysqli_real_escape_string($conn, $email);
$gender = mysqli_real_escape_string($conn, $gender);

$checkQuery = "SELECT COUNT(*) as count FROM users WHERE email = '$email' AND id != $id";
$result = mysqli_query($conn, $checkQuery);
$row = mysqli_fetch_assoc($result);

if ($row['count'] > 0) {
    echo json_encode(['success' => false, 'message' => 'Email already exists for another user.']);
    mysqli_close($conn);
    exit;
}

$updateQuery = "UPDATE users 
                SET name = '$name', email = '$email', age = $age, gender = '$gender' 
                WHERE id = $id";

$success = mysqli_query($conn, $updateQuery);

echo json_encode(['success' => $success]);

mysqli_close($conn);
