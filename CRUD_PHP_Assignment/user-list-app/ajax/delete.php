<?php
require_once '../db/config.php';

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($id > 0) {
    $query = "DELETE FROM users WHERE id = $id";
    $success = mysqli_query($conn, $query);
    echo json_encode(['success' => $success]);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid ID']);
}
