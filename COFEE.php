<?php 
$conn = new mysqli('localhost','myuser','PSAU2025','mydb');
if($conn->connect_error){ die("Connection failed: ".$conn->connect_error); }

$result = $conn->query("SELECT * FROM places WHERE category='Coffee'");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>المقاهي</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="coffee.css">
</head>
<body>
<header>
  <div class="brand">
    <div class="logo"><img src="Midea/header&end/header4.PNG" alt="ZW" class="logo-img"></div>
    <div>
      <div class="title">مجموعة المقاهي</div>
      <div class="subtitle">اختر مقهاك المفضل — معلومات سريعة وتفاصيل</div>
    </div>
  </div>
</header>

<main>
  <section class="grid" id="cafes">
    <?php while($row = $result->fetch_assoc()): ?>
    <article class="card" data-name="<?= htmlspecialchars($row['name']) ?>">
      <div class="card-hero" style="background-image:url('<?= htmlspecialchars($row['image']) ?>');">
        <span class="tag"><?= htmlspecialchars($row['tag']) ?></span>
      </div>
      <div class="card-body">
        <div class="cafe-name">
          <h2><?= htmlspecialchars($row['name']) ?></h2>
          <div class="rating"><?= htmlspecialchars($row['rating']) ?> ★</div>
        </div>
        <p class="desc"><?= htmlspecialchars($row['description']) ?></p>
        <div class="meta">
          <div><?= htmlspecialchars($row['meta1']) ?></div>
          <div><?= htmlspecialchars($row['meta2']) ?></div>
          <div><?= htmlspecialchars($row['meta3']) ?></div>
        </div>
        <div class="actions">
         
        

        <button class="btn secondary" onclick="window.open('<?= htmlspecialchars($row['location']) ?>','_blank')">الموقع</button>
        </div>
      </div>
    </article>
    <?php endwhile; ?>
  </section>
</main>

<div id="modalBackdrop" class="modal-backdrop">
  <div class="modal">
    <header>
      <strong id="modalTitle">تفاصيل المكان</strong>
      <button class="close-btn" onclick="closeModal()">✕</button>
    </header>
    <div class="content" id="modalContent"></div>
  </div>
</div>
<div class="back-container">
  <button class="back-btn" onclick="history.back()"> Back</button>
</div>
</body>
</html>
