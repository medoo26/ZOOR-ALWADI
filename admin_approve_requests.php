<?php  



$conn = new mysqli('localhost','myuser','PSAU2025','mydb');

 $add_requests = $conn->query("
    SELECT r.*, u.email, 'add' AS type 
    FROM pending_places r 
    JOIN users u ON r.user_id = u.id 
    WHERE r.status='pending'
");

 $update_requests = $conn->query("
    SELECT r.*, u.email, 'update' AS type 
    FROM update_requests r 
    JOIN users u ON r.user_id = u.id 
    WHERE r.status='pending'
");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>Owners Requests </title>
<link rel="stylesheet" href="admin_approve_requests.css">
</head>
<body>

<h2> Owners Requests</h2>
<table>
<tr>
    <th>Type</th>
    <th>Name</th>
    <th>Classification</th>
    <th>Discription</th>
    <th>Applicant </th>
    <th>Image</th>
    <th>Procedure</th>
</tr>

<?php while($row = $add_requests->fetch_assoc()): ?>
<tr>
    <td><?= $row['type'] ?></td>
    <td><?= htmlspecialchars($row['name']) ?></td>
    <td><?= htmlspecialchars($row['category']) ?></td>
    <td><?= htmlspecialchars($row['description']) ?></td>
    <td><?= htmlspecialchars($row['email']) ?></td>
    <td><img src="<?= htmlspecialchars($row['image']) ?>" width="50"></td>
    <td>
        <a href="approve_request.php?id=<?= $row['id'] ?>&action=approve&type=add">Approve</a> 
        <form action="approve_request.php" method="post" style="display:inline;">
            <input type="hidden" name="id" value="<?= $row['id'] ?>">
            <input type="hidden" name="type" value="add">
            <input type="hidden" name="action" value="reject">
            <input type="text" name="reason" placeholder="Reason For Rejection " required>
            <button type="submit" class="reject-btn">Reject</button>
        </form>
    </td>
</tr>
<?php endwhile; ?>

<?php while($row = $update_requests->fetch_assoc()): ?>
<tr>
    <td><?= $row['type'] ?></td>
    <td><?= htmlspecialchars($row['name']) ?></td>
    <td><?= htmlspecialchars($row['category']) ?></td>
    <td><?= htmlspecialchars($row['description']) ?></td>
    <td><?= htmlspecialchars($row['email']) ?></td>
    <td><img src="<?= htmlspecialchars($row['image']) ?>" width="50"></td>
    <td>
        <a href="approve_request.php?id=<?= $row['id'] ?>&action=approve&type=update">Approve</a> 
        <form action="approve_request.php" method="post" style="display:inline;">
            <input type="hidden" name="id" value="<?= $row['id'] ?>">
            <input type="hidden" name="type" value="update">
            <input type="hidden" name="action" value="reject">
            <input type="text" name="reason" placeholder="Reason For Rejection " required>
            <button type="submit">Reject</button>
        </form>
    </td>
</tr>
<?php endwhile; ?>
</table> 

<br><br>
<div style="text-align: center;">
    <button class="back-btn" onclick="window.location.href='Admin.html'">Back</button>
</div>

</body>
</html>


