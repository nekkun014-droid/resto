<?php
session_start();
require '../config/database.php';


$username = $_POST['username'];
$password = $_POST['password'];


$stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();


if ($result->num_rows === 1) {
$user = $result->fetch_assoc();


if (password_verify($password, $user['password'])) {
$_SESSION['login'] = true;
$_SESSION['user_id'] = $user['id'];
$_SESSION['username'] = $user['username'];
$_SESSION['role'] = $user['role'];


switch ($user['role']) {
case 'admin':
header("Location: ../admin/index.php");
break;
case 'kasir':
header("Location: ../kasir/index.php");
break;
case 'manajer':
header("Location: ../manajer/index.php");
break;
default:
header("Location: login.php");
}
exit;
}
}


echo "Username atau password salah";