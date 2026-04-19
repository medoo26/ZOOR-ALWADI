<?php

session_start(); 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!$email || !$password) {
        echo "<script>alert('يرجى إدخال البريد الإلكتروني وكلمة المرور'); window.location.href='login.html';</script>";
        exit();
    }

     
    $conn = new mysqli('localhost','myuser','PSAU2025','mydb');
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

     
   $stmt = $conn->prepare("SELECT id, password, role FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->bind_result($user_id, $hashed_password, $role);
    $stmt->fetch();

    $_SESSION['user_id'] = $user_id;  

    if (password_verify($password, $hashed_password)) {
        if ($role === 'admin') {
            header("Location: Admin.html");
            exit();
        } elseif ($role === 'business_o') {
            header("Location: business_owner_dashboard.php");
            exit();
        } else {
            header("Location: tor.html");
            exit();
        }
    } else {
        echo "<script>alert('كلمة المرور غير صحيحة'); window.location.href='login.html';</script>";
    }
} else {
    echo "<script>alert('لا يوجد مستخدم بهذا البريد الإلكتروني'); window.location.href='login.html';</script>";
}

    $stmt->close();
    $conn->close();
} else {
     
    header("Location: login.html");
    exit();
}
?>




