<?php
session_start();
$conn = new mysqli('localhost','myuser','PSAU2025','mydb');
if($conn->connect_error){ die("Connection failed: ".$conn->connect_error); }

 $user_id = $_SESSION['user_id'] ?? 0;

 
$result = $conn->query("SELECT * FROM users WHERE role='business_o'");
$isOwner = ($result->num_rows > 0);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>صفحة Business Owner</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
<style>
body { font-family:'Cairo',sans-serif; background:#f6f7fb; margin:0; padding:0; }
.container { max-width:800px; margin:50px auto; padding:20px; background:#fff; border-radius:12px; box-shadow:0 6px 20px rgba(0,0,0,0.08);}
h1 { text-align:center; margin-bottom:30px; }
button { display:block; width:100%; padding:15px; margin:10px 0; font-size:16px; border:none; border-radius:8px; cursor:pointer; }
button.add { background:#0ea5a6; color:#fff; }
button.update { background:#f59e0b; color:#fff; }
button.view { background: #012634ff;; color:#fff; }
button.back { background:#1; color:#; }

.notice { text-align:center; color:red; }
</style>
</head>
<body>

<div class="container">
    <h1>Business Owner Dashboard</h1>

    <?php if($isOwner): ?>
        <button class="add" onclick="location.href='request_add_place.php'">Request to Add New Place</button>
        <button class="update" onclick="location.href='request_update_content.php'">Request to Update Content</button>
         <button class="view" onclick="location.href='view_requests.php'">My Requests</button>
    <?php else: ?>
        <div class="notice">هذه الصفحة مخصصة فقط لملاك الأعمال.</div>
    <?php endif; ?>
<button class="back" onclick="window.location.href='login.html'">Back</button>

</div>

</body>
</html>
