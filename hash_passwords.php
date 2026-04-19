<?php
$conn = new mysqli('localhost','myuser','PSAU2025','mydb');
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$result = $conn->query("SELECT id, password FROM users");
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $clean_pass = preg_replace('/\s+/', '', $row['password']); // إزالة المسافات
        $hashed = password_hash($clean_pass, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
        $stmt->bind_param("si", $hashed, $row['id']);
        $stmt->execute();
    }
    echo "✅ All passwords hashed successfully!";
} else {
    echo "No users found.";
}
$conn->close();
?>
