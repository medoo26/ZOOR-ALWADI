<?php
$conn = new mysqli('localhost','myuser','PSAU2025','mydb');
if($conn->connect_error){ die("Connection failed: ".$conn->connect_error); }

 
if(isset($_POST['add'])){
    $stmt = $conn->prepare("INSERT INTO places (name, category, description, image, tag, rating, meta1, meta2, meta3, location) VALUES (?,?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param(
        "ssssssssss",
        $_POST['name'], $_POST['category'], $_POST['description'],
        $_POST['image'], $_POST['tag'], $_POST['rating'],
        $_POST['meta1'], $_POST['meta2'], $_POST['meta3'], $_POST['location']
    );
    $stmt->execute();
    $stmt->close();
    header("Location: manage_content.php");
    exit;
}

 
if(isset($_POST['edit'])){
    $stmt = $conn->prepare("UPDATE places SET name=?, category=?, description=?, image=?, tag=?, rating=?, meta1=?, meta2=?, meta3=?, location=? WHERE id=?");
    $stmt->bind_param(
        "ssssssssssi",
        $_POST['name'], $_POST['category'], $_POST['description'],
        $_POST['image'], $_POST['tag'], $_POST['rating'],
        $_POST['meta1'], $_POST['meta2'], $_POST['meta3'], $_POST['location'],
        $_POST['id']
    );
    $stmt->execute();
    $stmt->close();
    header("Location: manage_content.php");
    exit;
}

 
if(isset($_GET['delete'])){
    $stmt = $conn->prepare("DELETE FROM places WHERE id=?");
    $stmt->bind_param("i", $_GET['delete']);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_content.php");
    exit;
}

 
$result = $conn->query("SELECT * FROM places");

 
$edit_place = null;
if(isset($_GET['edit_id'])){
    $stmt = $conn->prepare("SELECT * FROM places WHERE id=?");
    $stmt->bind_param("i", $_GET['edit_id']);
    $stmt->execute();
    $edit_place = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Manage Content</title>
<link rel="stylesheet" href="manage_content.css">
</head>
<body>

<h2>Places Table</h2>
<div class="table-container">
<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Category</th>
<th>Description</th>
<th>Image</th>
<th>Tag</th>
<th>Rating</th>
<th>Meta1</th>
<th>Meta2</th>
<th>Meta3</th>
<th>Location</th>
<th>Actions</th>
</tr>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['name']) ?></td>
<td><?= htmlspecialchars($row['category']) ?></td>
<td><?= htmlspecialchars($row['description']) ?></td>
<td class="image-link"><?= htmlspecialchars($row['image']) ?></td>
<td><?= htmlspecialchars($row['tag']) ?></td>
<td><?= htmlspecialchars($row['rating']) ?></td>
<td><?= htmlspecialchars($row['meta1']) ?></td>
<td><?= htmlspecialchars($row['meta2']) ?></td>
<td><?= htmlspecialchars($row['meta3']) ?></td>
<td><?= htmlspecialchars($row['location']) ?></td>
<td>
 <a class="edit-btn" href="?edit_id=<?= $row['id'] ?>">Edit</a>
 <a class="delete-btn" href="?delete=<?= $row['id'] ?>" onclick="return confirm('Are You Sure?')">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</table></div>

<h2><?= $edit_place ? " Edit Place" : " Add New Place " ?></h2>
<form method="post">
<?php if($edit_place): ?>
<input type="hidden" name="id" value="<?= $edit_place['id'] ?>">
<?php endif; ?>

<label>الاسم:</label>
<input type="text" name="name" value="<?= $edit_place['name'] ?? '' ?>" required>

<label>الفئة:</label>
<select name="category" required>
<option value="Coffee" <?= ($edit_place['category']??'')=='Coffee'?'selected':'' ?>>Coffee</option>
<option value="Hotel" <?= ($edit_place['category']??'')=='Hotel'?'selected':'' ?>>Hotel</option>
<option value="Park" <?= ($edit_place['category']??'')=='Park'?'selected':'' ?>>Park</option>
<option value="Landmark" <?= ($edit_place['category']??'')=='Landmark'?'selected':'' ?>>Landmark</option>
<option value="Restaurant" <?= ($edit_place['category']??'')=='Restaurant'?'selected':'' ?>>Restaurant</option>
</select>

<label>الوصف:</label>
<textarea name="description" required><?= $edit_place['description'] ?? '' ?></textarea>

<label>الصورة (رابط):</label>
<input type="text" name="image" value="<?= $edit_place['image'] ?? '' ?>" required>

<label>Tag:</label>
<input type="text" name="tag" value="<?= $edit_place['tag'] ?? '' ?>">

<label>Rating:</label>
<input type="text" name="rating" value="<?= $edit_place['rating'] ?? '' ?>">

<label>Meta1:</label>
<input type="text" name="meta1" value="<?= $edit_place['meta1'] ?? '' ?>">

<label>Meta2:</label>
<input type="text" name="meta2" value="<?= $edit_place['meta2'] ?? '' ?>">

<label>Meta3:</label>
<input type="text" name="meta3" value="<?= $edit_place['meta3'] ?? '' ?>">

<label>الموقع:</label>
<input type="text" name="location" value="<?= $edit_place['location'] ?? '' ?>">

<button type="submit" name="<?= $edit_place ? 'edit':'add' ?>" class="edit-btn"><?= $edit_place ? 'Save Changes ':'Add The Place ' ?></button>
<button class="back-btn" onclick="window.location.href='Admin.html'">Back</button>
</form>

</body>
</html>
