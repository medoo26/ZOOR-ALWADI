<?php
$conn = new mysqli('localhost','myuser','PSAU2025','mydb');
if ($conn->connect_error) { 
    die("Connection failed: " . $conn->connect_error); 
}

 
if (isset($_POST['add'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role = $_POST['role'];

    $check = $conn->prepare("SELECT id FROM users WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();
    if($check->num_rows > 0){
        echo "<script>alert('❌ هذا البريد موجود مسبقاً'); window.location.href='manage_accounts.php';</script>";
        exit;
    }
    $check->close();

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $hashed_password, $role);
    $stmt->execute();
    $stmt->close();

    echo "<script>alert('✅ Account added successfully!'); window.location.href='manage_accounts.php';</script>";
}

 
if (isset($_POST['delete'])) {
    $email = trim($_POST['email']);

    $check = $conn->prepare("SELECT id FROM users WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();
    if($check->num_rows == 0){
        echo "<script>alert('❌ هذا البريد غير موجود'); window.location.href='manage_accounts.php';</script>";
        exit;
    }
    $check->close();

    $stmt = $conn->prepare("DELETE FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->close();

    echo "<script>alert('✅ Account deleted successfully!'); window.location.href='manage_accounts.php';</script>";
}

 
$users = [];
$result = $conn->query("SELECT name, email, role FROM users");
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>ZW-Manage Accounts</title>
<link rel="stylesheet" href="manage_accounts.css">
</head>
<body>


<h1 class="page-title">Accounts Management </h1>

<div class="form-container">
   
  <h2>Add New User  </h2>
  <form method="post" action="manage_accounts.php">
      <input type="text" name="name" placeholder="Name" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="text" name="password" placeholder="Password " required>
      <label for="role">Choose The Role:</label>
      <select name="role" id="role" required>
          <option value="tourist">Tourist</option>
          <option value="admin">Admin</option>
          <option value="business_o">Business Owner</option>
      </select>
      <button type="submit" name="add">Add User</button>
  </form>

   
  <h2>Delete Account </h2>
  <form method="POST" action="manage_accounts.php">
      <input type="email" name="email" placeholder="Enter User's Email" required>
      <button type="submit" name="delete">Delete User </button>
  </form>
</div>

 
<div class="table-container">
  <h2>All Users</h2>
  <?php if(!empty($users)): ?>
    <table>
      <tr>
        <th>Name</th>
        <th>Email </th>
        <th>Role</th>
      </tr>
      <?php foreach($users as $user): ?>
      <tr>
        <td><?= htmlspecialchars($user['name']) ?></td>
        <td><?= htmlspecialchars($user['email']) ?></td>
        <td><?= htmlspecialchars($user['role']) ?></td>
      </tr>
      <?php endforeach; ?>
    </table>
  <?php else: ?>
    <p style="text-align:center;"> No Users Found  </p>
  <?php endif; ?>
  
  <button class="back-btn" onclick="window.location.href='Admin.html'">Back </button>
</div>

</body>
</html>
