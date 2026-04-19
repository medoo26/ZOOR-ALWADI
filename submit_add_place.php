<?php
session_start();  

 
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('يرجى تسجيل الدخول أولاً'); window.location.href='login.html';</script>";
    exit();
}

 
$conn = new mysqli('localhost','myuser','PSAU2025','mydb');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

 
$user_id    = $_SESSION['user_id'];  
$name       = trim($_POST['name'] ?? '');
$category   = trim($_POST['category'] ?? '');
$description= trim($_POST['description'] ?? '');
$tag        = trim($_POST['tag'] ?? '');
$meta1      = trim($_POST['meta1'] ?? '');
$meta2      = trim($_POST['meta2'] ?? '');
$meta3      = trim($_POST['meta3'] ?? '');
$location   = trim($_POST['location'] ?? '');  
$rating     = trim($_POST['rating'] ?? '0');

 
$image_path = '';
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $upload_dir = __DIR__ . '/uploads/';
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

     
    $filename = time() . "_" . preg_replace("/[^A-Za-z0-9\._-]/", "_", basename($_FILES['image']['name']));
    $target_file = $upload_dir . $filename;

    if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
        $image_path = 'uploads/' . $filename;
    } else {
        die("<script>alert('⚠️ فشل رفع الصورة، تحقق من صلاحيات مجلد uploads'); window.history.back();</script>");
    }
} else {
    die("<script>alert('⚠️ لم يتم رفع أي صورة أو الملف غير صالح'); window.history.back();</script>");
}


 
$stmt = $conn->prepare("INSERT INTO pending_places 
(user_id, name, category, description, tag, meta1, meta2, meta3, location, rating, image) 
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param(
    "issssssssss",
    $user_id, $name, $category, $description,
    $tag, $meta1, $meta2, $meta3, $location,
    $rating, $image_path
);

if ($stmt->execute()) {
    echo "<script>alert('تم إرسال الطلب بنجاح إلى المسؤول للموافقة'); window.location.href='business_owner_dashboard.php';</script>";
} else {
    echo "<script>alert('حدث خطأ أثناء إرسال البيانات: " . $stmt->error . "'); window.history.back();</script>";
}

$stmt->close();
$conn->close();
?>
