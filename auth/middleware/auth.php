<?php
session_start();


function auth(array $roles = [])
{
if (!isset($_SESSION['login'])) {
header("Location: ../auth/login.php");
exit;
}


if (!empty($roles) && !in_array($_SESSION['role'], $roles)) {
echo "Akses ditolak!";
exit;
}
}