<?php

session_start();  
 
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>Request to Update Content</title>
<link rel="stylesheet" href="request_update_content.css">

</head>
<body>
<h2>Request to Update Content</h2>
<form action="submit_update_content.php" method="POST" enctype="multipart/form-data">
    <select name="place_id" required>
        <?php
        $conn = new mysqli('localhost','myuser','PSAU2025','mydb');
        if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }
        
         
        $current_user_id = $_SESSION['user_id'];

         
        $sql = "SELECT id, name FROM places WHERE user_id = '$current_user_id'";
        $places = $conn->query($sql);

        if ($places->num_rows > 0) {
            while($row = $places->fetch_assoc()){
                echo "<option value='".$row['id']."'>".$row['name']."</option>";
            }
        } else {
            
            echo "<option value='' disabled>-</option>";
        }
        ?>
    </select><br><br>
    <label>اسم المكان:</label><br>
    <input type="text" name="name" required><br><br>

    <label>التصنيف:</label><br>
    <input type="text" name="category" required><br><br>

    <label>الوصف:</label><br>
    <textarea name="description" required></textarea><br><br>

    <label>الصورة:</label><br>
    <input type="file" name="image" accept="image/*"><br><br>

    <label>Tag:</label><br>
    <input type="text" name="tag"><br><br>

    <label>Rating:</label><br>
    <input type="text" name="rating"><br><br>

    <label>Meta1:</label><br>
    <input type="text" name="meta1"><br><br>

    <label>Meta2:</label><br>
    <input type="text" name="meta2"><br><br>

    <label>Meta3:</label><br>
    <input type="text" name="meta3"><br><br>

     <label>الموقع (رابط Google Maps):</label><br>
     <input type="text" name="location" placeholder="ضع رابط الموقع هنا" required><br><br>


    <button type="submit">إرسال الطلب</button>
</form>
</body>
</html>
