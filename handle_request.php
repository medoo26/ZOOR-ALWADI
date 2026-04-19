<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer-master/src/Exception.php';
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Invalid request');
}

$email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
if (!$email) {
    exit('Invalid email');
}

 
$mysqli = new mysqli('localhost','myuser','PSAU2025','mydb');
if ($mysqli->connect_error) die('DB connect error');

 
$stmt = $mysqli->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    echo "إذا كان هذا الإيميل موجودًا، تم إرسال رابط إعادة التعيين.";
    exit;
}
$stmt->bind_result($user_id);
$stmt->fetch();
$stmt->close();

 
$token = bin2hex(random_bytes(32));
$token_hash = hash('sha256', $token);
$expires = date('Y-m-d H:i:s', time() + 3600);

$upd = $mysqli->prepare("UPDATE users SET reset_token_hash = ?, reset_expires = ? WHERE id = ?");
$upd->bind_param('ssi', $token_hash, $expires, $user_id);
$upd->execute();
$upd->close();

 
$reset_link = "http://zooralwadi.com/reset.php?email=" . urlencode($email) . "&token=" . $token;

 
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'almwo6060@gmail.com';        
    $mail->Password = 'asqe qrki remp sgnk';           
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('almwo6060@gmail.com', 'ZOOR ALWADI');
    $mail->addAddress($email);
    $mail->isHTML(true);

     
    $mail->CharSet = 'UTF-8';

    $mail->Subject = 'رابط إعادة تعيين كلمة المرور';
    $mail->Body = "
        <p>اضغط الرابط التالي لإعادة تعيين كلمة المرور (صالح لمدة ساعة):</p>
        <p><a href='{$reset_link}'>إعادة تعيين كلمة المرور</a></p>
    ";

    $mail->send();
    echo "تم إرسال رابط إعادة تعيين كلمة المرور إلى بريدك الإلكتروني!";
} catch (Exception $e) {
    error_log("Mail error: " . $mail->ErrorInfo);
    echo "تعذر إرسال الإيميل الآن، حاول لاحقًا.";
}
