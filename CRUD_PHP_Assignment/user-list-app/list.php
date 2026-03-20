<?php

require_once 'db/config.php';

$result = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");

while ($user = mysqli_fetch_assoc($result)) {
    $id = (int) $user['id'];
    $name = htmlspecialchars($user['name']);
    $email = htmlspecialchars($user['email']);
    $age = (int) $user['age'];
    $gender = htmlspecialchars($user['gender']);

    echo "<tr>
        <td>{$name}</td>
        <td>{$email}</td>
        <td>{$age}</td>
        <td>{$gender}</td>
        <td>
            <button class='edit-btn' onclick=\"editUser($id, '$name', '$email', $age, '$gender')\">Edit</button>
            <button class='delete-btn' onclick=\"deleteUser($id)\">Delete</button>
        </td>
    </tr>";
}
