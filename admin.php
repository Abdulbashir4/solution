<?php include'db.php'; 

$stmt = $pdo->query("SELECT * FROM tasks ORDER BY id DESC LIMIT 1");
$users = $stmt->fetchAll(PDO:: FETCH_ASSOC);










?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="refresh" content="2000">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>4D Solution</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include'header_and_sidebar.php'; ?>
    <div class="body">
    <div class="user">
        <div class="user_pic">
            <img src="images/basir.jpg" alt="">
        </div>
        <div class="work_img">
            <img src="images/img1.jpg" alt="">
            <!-- <img src="images/img2.jpg" alt="">
            <img src="images/img3.jpg" alt=""> -->
            
        </div>
        <div class="details">
            <?php foreach ($users as $user): ?>
            <span>Task No:<?= htmlspecialchars($user['task_no']);?></span>
            <span>ORG:<?= htmlspecialchars($user['org_name']);?></span>
            <span>Order By: <?= htmlspecialchars($user['order_by']);?></span>
            <span>Details: <?= htmlspecialchars($user['details']);?></span>
            <span>More Details:</span>
            <?php endforeach; ?>
        </div>
    </div>










    </div>








<script src="script.js"></script>
</body>
</html>