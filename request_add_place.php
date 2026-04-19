<?php
session_start();  
 
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>طلب إضافة مكان جديد</title>
<style>
    body {
        font-family: "Tajawal", Arial, sans-serif;
        background: #f7f7f7;
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: flex-start;
        min-height: 100vh;
    }

    h2 {
        text-align: center;
        color: #333;
        margin-bottom: 20px;
    }

    form {
        background: #fff;
        padding: 25px 30px;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        width: 420px;
        margin-top: 40px;
    }

    label {
        display: block;
        font-weight: bold;
        margin-bottom: 6px;
        color: #444;
    }

    input[type="text"],
    input[type="file"],
    textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 14px;
        margin-bottom: 15px;
        transition: all 0.3s ease;
    }

    input[type="text"]:focus,
    input[type="file"]:focus,
    textarea:focus {
        border-color: #007BFF;
        outline: none;
        box-shadow: 0 0 5px rgba(0,123,255,0.3);
    }

    textarea {
        resize: none;
        min-height: 80px;
    }

    button {
        width: 100%;
        background: #007BFF;
        color: white;
        border: none;
        padding: 12px;
        border-radius: 10px;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s;
    }

    button:hover {
        background: #0056b3;
    }
</style>
</head>
<body>
    <form action="submit_add_place.php" method="POST" enctype="multipart/form-data">
        <h2>إرسال طلب إضافة مكان جديد</h2>

        <label>اسم المكان:</label>
        <input type="text" name="name" required>

        <label>التصنيف:</label>
        <input type="text" name="category" required>

        <label>الوصف:</label>
        <textarea name="description" required></textarea>

        <label>الصورة:</label>
        <input type="file" name="image" accept="image/*" required>

        <label>Tag:</label>
        <input type="text" name="tag">

        <label>Rating:</label>
        <input type="text" name="rating">

        <label>Meta1:</label>
        <input type="text" name="meta1">

        <label>Meta2:</label>
        <input type="text" name="meta2">

        <label>Meta3:</label>
        <input type="text" name="meta3">

        <label for="location">الموقع:</label>
        <input type="text" name="location" id="location" required>



        <button type="submit">إرسال الطلب</button>
    </form>
</body>
</html>
