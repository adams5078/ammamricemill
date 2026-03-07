<?php
include __DIR__ . '/../includes/db.php';

$username = "adam";
$plainPassword = "adam5078";
$hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);

/* check if username already exists */
$check = $conn->prepare("SELECT id FROM admins WHERE username = ?");
$check->bind_param("s", $username);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    $update = $conn->prepare("UPDATE admins SET password = ? WHERE username = ?");
    $update->bind_param("ss", $hashedPassword, $username);

    if ($update->execute()) {
        echo "Admin updated successfully.<br>";
        echo "Username: adam<br>Password: adam5078";
    } else {
        echo "Update failed: " . $update->error;
    }
} else {
    $insert = $conn->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
    $insert->bind_param("ss", $username, $hashedPassword);

    if ($insert->execute()) {
        echo "Admin created successfully.<br>";
        echo "Username: adam<br>Password: adam5078";
    } else {
        echo "Insert failed: " . $insert->error;
    }
}
?>