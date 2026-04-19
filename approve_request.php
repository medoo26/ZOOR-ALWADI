<?php 
$conn = new mysqli('localhost','myuser','PSAU2025','mydb');

 if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = intval($_POST['id'] ?? $_GET['id']);
$action = $_POST['action'] ?? $_GET['action'];
$type = $_POST['type'] ?? $_GET['type'] ?? 'add';

$reason = isset($_POST['reason']) ? trim($_POST['reason']) : null;

 if($action === 'reject' && !$reason){
    ?>
    <!DOCTYPE html>
    <html lang="ar" dir="rtl">
    <head><meta charset="UTF-8"><title>سبب الرفض </title></head>
    <body>
        <h2>ادخل سبب الرفض</h2>
        <form method="POST" action="approve_request.php">
            <input type="hidden" name="id" value="<?= $id ?>">
            <input type="hidden" name="type" value="<?= $type ?>">
            <input type="hidden" name="action" value="reject">
            <textarea name="reason" rows="4" cols="40" required></textarea><br><br>
            <button type="submit">تاكيد الرفض</button>
        </form>
    </body>
    </html>
    <?php exit();
}

 if($type === 'add'){
    if($action === 'approve'){
 
        $stmt = $conn->prepare("UPDATE pending_places SET status='approved', reason=NULL WHERE id=?");
        $stmt->bind_param("i",$id); 
        if(!$stmt->execute()) die("Error updating status: " . $stmt->error);

        
        $request = $conn->query("SELECT * FROM pending_places WHERE id=$id")->fetch_assoc();
        
         
        $stmt = $conn->prepare("INSERT INTO places (user_id, name, category, description, image, tag, rating, meta1, meta2, meta3, location) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
        
         
        $stmt->bind_param("isssssissss", 
            $request['user_id'],  
            $request['name'],
            $request['category'],
            $request['description'],
            $request['image'],
            $request['tag'],
            $request['rating'],
            $request['meta1'],
            $request['meta2'],
            $request['meta3'],
            $request['location']
        );
        
        if(!$stmt->execute()) {
             
            die("Error inserting place: " . $stmt->error);
        }

    } elseif($action==='reject' && $reason){
        $stmt = $conn->prepare("UPDATE pending_places SET status='rejected', reason=? WHERE id=?");
        $stmt->bind_param("si",$reason,$id); 
        $stmt->execute();
    }
}

 
elseif($type==='update'){
    if($action==='approve'){
         
        $stmt = $conn->prepare("UPDATE update_requests SET status='approved', reason=NULL WHERE id=?");
        $stmt->bind_param("i",$id); 
        $stmt->execute();

         
        $request = $conn->query("SELECT * FROM update_requests WHERE id=$id")->fetch_assoc();
        
         
        $stmt = $conn->prepare("UPDATE places SET name=?, category=?, description=?, image=?, tag=?, rating=?, meta1=?, meta2=?, meta3=?, location=? WHERE id=?");
        
         
        $stmt->bind_param("sssssissssi",
            $request['name'],
            $request['category'],
            $request['description'],
            $request['image'],
            $request['tag'],
            $request['rating'],
            $request['meta1'],
            $request['meta2'],
            $request['meta3'],
            $request['location'],  
            $request['place_id']
        );
        
        if(!$stmt->execute()) {
             die("Error updating place: " . $stmt->error);
        }

    } elseif($action==='reject' && $reason){
        $stmt = $conn->prepare("UPDATE update_requests SET status='rejected', reason=? WHERE id=?");
        $stmt->bind_param("si",$reason,$id); 
        $stmt->execute();
    }
}

header("Location: admin_approve_requests.php"); exit();
?>