<?php
session_start();
require 'connect.php';

/* DEV ONLY: show errors so blank pages don't happen */
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  exit('Invalid request method.');
}

$email    = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';

if ($email === '' || $password === '') {
  exit('Email and password are required.');
}

/* Use $con from connect.php (not $conn) */
$stmt = $con->prepare("
  SELECT user_id, password, user_level, fullname, email
  FROM ms_user
  WHERE email = ?
  LIMIT 1
");
if (!$stmt) {
  exit('DB error: ' . $con->error);
}
$stmt->bind_param('s', $email);
$stmt->execute();
$res = $stmt->get_result();

if (!$res || $res->num_rows === 0) {
  $stmt->close();
  exit('User not found.');
}

$user = $res->fetch_assoc();
$stmt->close();

/* Password check: support both hashed and plain-text */
$dbPass = $user['password'];
$isHashed = (strlen($dbPass) >= 50 || str_starts_with($dbPass, '$2y$') || str_starts_with($dbPass, '$argon2')); // rough heuristic

$validPassword = $isHashed ? password_verify($password, $dbPass) : ($password === $dbPass);

if (!$validPassword) {
  exit('Invalid password.');
}

/* Set session */
$_SESSION['user_id']    = $user['user_id'];
$_SESSION['fullname']   = $user['fullname'];
$_SESSION['email']      = $user['email'];
$_SESSION['user_level'] = $user['user_level'];

/* Update last login */
$upd = $con->prepare("UPDATE ms_user SET login_date = NOW() WHERE user_id = ?");
if ($upd) {
  $upd->bind_param('s', $user['user_id']);
  $upd->execute();
  $upd->close();
}

/* Normalize role and redirect */
$role = strtolower(trim($user['user_level'])); // e.g., 'administrator' or 'vendor'

if ($role === 'administrator') {
  header('Location: dashboard.php');
  exit;
} elseif ($role === 'vendor') {
  header('Location: invoices.php');
  exit;
} else {
  exit('User level not recognized.');
}