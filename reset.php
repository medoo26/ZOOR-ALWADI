<?php
 
$email = $_GET['email'] ?? '';
$token = $_GET['token'] ?? '';

if (!$email || !$token) {
    exit('الرابط غير صالح');
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>إعادة تعيين كلمة المرور</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 30px; }
        form { max-width: 400px; margin: auto; }
        input { width: 100%; padding: 10px; margin: 10px 0; }
        button { padding: 10px 20px; }
    </style>
</head>
<body>

<h2>إعادة تعيين كلمة المرور</h2>

<form action="handle_reset.php" method="post">
     
    <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>">
    <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">

    <label>كلمة المرور الجديدة:</label>
    <input type="password" name="password" required>

    <label>تأكيد كلمة المرور:</label>
    <input type="password" name="confirm_password" required>

    <button type="submit">تأكيد</button>
</form>

</body>
</html>
