<?php


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

     
    $conn = new mysqli('localhost','myuser','PSAU2025','mydb');
    if ($conn->connect_error) {
        die('Connection Failed: ' . $conn->connect_error);
    }

     
    $check = $conn->prepare("SELECT id FROM users WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo "<script>alert('This email is already registered!'); window.location.href='login.html';</script>";
        exit();
    }
    $check->close();

     
    if (!preg_match('/^(?=.*[A-Z])(?=.*\d).{8,}$/', $password)) {
        echo "<script>alert('Password must be at least 8 characters, include at least one uppercase letter and one number.'); window.location.href='registraion.html';</script>";
        exit();
    }

     
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $role = isset($_POST['business_o']) && $_POST['business_o'] == '1' ? 'business_o' : 'tourist';
     

     
    $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $hashed_password, $role);

    if ($stmt->execute()) {
        echo "<script>alert('Account registered successfully!'); window.location.href='login.html';</script>";
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}



?>