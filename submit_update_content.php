<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    die("يرجى تسجيل الدخول أولاً.");
}
$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $place_id   = intval($_POST['place_id']);
    $name       = trim($_POST['name']);
    $category   = trim($_POST['category']);
    $description= trim($_POST['description']);
    $tag        = trim($_POST['tag']);
    $rating     = trim($_POST['rating']);
    $meta1      = trim($_POST['meta1']);
    $meta2      = trim($_POST['meta2']);
    $meta3      = trim($_POST['meta3']);
    $location   = trim($_POST['location']);
    $image_path = '';

     
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        $fileTmp = $_FILES['image']['tmp_name'];
        $fileName = basename($_FILES['image']['name']);
        $image_path = $uploadDir . time() . '_' . $fileName;
        if (!move_uploaded_file($fileTmp, $image_path)) {
            die("فشل رفع الصورة.");
        }
    }

    $conn = new mysqli('localhost','myuser','PSAU2025','mydb');
    if ($conn->connect_error) die("فشل الاتصال: ".$conn->connect_error);

    $stmt = $conn->prepare("
        INSERT INTO update_requests
        (user_id, place_id, name, category, description, image, tag, rating, meta1, meta2, meta3, location, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')
    ");
    if (!$stmt) die("Prepare failed: ".$conn->error);

    $stmt->bind_param("iissssssssss",
        $user_id, $place_id, $name, $category, $description, $image_path, $tag, $rating, $meta1, $meta2, $meta3, $location
    );

    if ($stmt->execute()) {
        echo "<script>alert('تم إرسال طلب التحديث بنجاح'); window.location.href='business_owner_dashboard.php';</script>";
    } else {
        die("Execute failed: ".$stmt->error);
    }

    $stmt->close();
    $conn->close();

} else {
    header("Location: business_owner_dashboard.php");
    exit();
}
?>
