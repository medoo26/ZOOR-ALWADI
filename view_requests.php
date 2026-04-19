<?php
session_start();
$conn = new mysqli('localhost','myuser','PSAU2025','mydb');
if($conn->connect_error){ die("Connection failed: ".$conn->connect_error); }

$user_id = $_SESSION['user_id'] ?? 0;
if ($user_id == 0) {
    die("الرجاء تسجيل الدخول أولاً.");
}

 
$sql = "
    
    SELECT 
        id AS request_id, 
        'إضافة' AS request_type,
        name, 
        category, 
        status, 
        reason, 
        created_at AS request_date
    FROM pending_places 
    WHERE user_id = '$user_id'

    UNION ALL

    
    SELECT 
        id AS request_id, 
        'تحديث' AS request_type,
        name, 
        category, 
        status, 
        reason, 
        created_at AS request_date
    FROM update_requests 
    WHERE user_id = '$user_id'

    
    ORDER BY request_date DESC
";
 

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>عرض طلباتي</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
<style>
body { font-family:'Cairo',sans-serif; background:#f6f7fb; margin:0; padding:0; }
.container { max-width:1200px; margin:50px auto; padding:20px; background:#fff; border-radius:12px; box-shadow:0 6px 20px rgba(0,0,0,0.08);}
h1 { text-align:center; margin-bottom:30px; }
table { width:100%; border-collapse:collapse; margin-top:20px; }
table th, table td { padding:12px; border-bottom:1px solid #ddd; text-align:center; }
table th { background:#0ea5a6; color:#fff; }
.status-pending { color:#f59e0b; font-weight:bold; }
.status-approved { color:#16a34a; font-weight:bold; }
.status-rejected { color:#dc2626; font-weight:bold; }
 
.type-إضافة { background-color: #e0f2f1; }
.type-تحديث { background-color: #fce7f3; }

.back-btn { margin-top:20px; display:block; width:100%; padding:12px; background:#6b7280; color:#fff; border:none; border-radius:8px; cursor:pointer; }
</style>
</head>
<body>

<div class="container">
    <h1>قائمة طلباتي</h1>

    <?php if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <th>رقم الطلب</th>
                <th>نوع الطلب</th> <th>اسم المكان</th>
                <th>التصنيف</th>
                <th>الحالة</th>
                <th>السبب</th>
                <th>تاريخ الإنشاء</th>
            </tr>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr class="type-<?= $row['request_type'] ?>">
                    <td><?= $row['request_id'] ?></td>
                    <td><?= $row['request_type'] ?></td> <td><?= $row['name'] ?></td>
                    <td><?= $row['category'] ?></td>
                    <td class="status-<?= $row['status'] ?>">
                        <?= $row['status'] == 'pending' ? 'قيد المراجعة' : ($row['status'] == 'approved' ? 'مقبول' : 'مرفوض') ?>
                    </td>
                    <td><?= $row['reason'] ?? '-' ?></td>
                    <td><?= $row['request_date'] ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p style="text-align:center; color:#555;">لا يوجد لديك طلبات حتى الآن.</p>
    <?php endif; ?>

    <button class="back-btn" onclick="window.location.href='business_owner_dashboard.php'">رجوع</button>
</div>

</body>
</html>