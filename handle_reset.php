<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Invalid request');
}

// استقبال البيانات من الفورم
$email = $_POST['email'] ?? '';
$token = $_POST['token'] ?? '';
$new_password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

if (!$email || !$token || !$new_password || !$confirm_password) {
    exit('Missing data');
}

if ($new_password !== $confirm_password) {
    exit('Passwords do not match');
}

 
$mysqli = new mysqli('localhost','myuser','PSAU2025','mydb');
if ($mysqli->connect_error) die('DB connect error');

 
$stmt = $mysqli->prepare("SELECT id, reset_token_hash, reset_expires FROM users WHERE email = ?");
$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    exit('Invalid email');
}

$stmt->bind_result($user_id, $token_hash_db, $expires);
$stmt->fetch();
$stmt->close();

 
if (hash('sha256', $token) !== $token_hash_db) {
    exit('Invalid token');
}

if (strtotime($expires) < time()) {
    exit('Token expired');
}

 
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

 
$upd = $mysqli->prepare("UPDATE users SET password = ?, reset_token_hash = NULL, reset_expires = NULL WHERE id = ?");
$upd->bind_param('si', $hashed_password, $user_id);
$upd->execute();
$upd->close();

echo "تم تغيير كلمة المرور بنجاح!";
