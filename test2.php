<?php
include 'db.php';

// 🔹 Step 1: সব URL parameter collect করা
$employee_id = isset($_GET['employee_id']) ? (int)$_GET['employee_id'] : 0;
$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d'); 
$id     = isset($_GET['id']) ? (int)$_GET['id'] : 0; // উদাহরণস্বরূপ আরও একটি

// 🔹 Step 2: একটি রেজাল্ট অ্যারে তৈরি করা
$result = [
    'employee' => [],
    'task'     => [],
    'count'    => 0
];

// 🔹 Step 3: Employee টেবিল থেকে ডাটা আনো
if ($employee_id > 0) {
    $stmt = $conn->prepare("SELECT employee_id, em_name, em_phone, em_desig FROM employee WHERE employee_id = ?");
    $stmt->bind_param("i", $employee_id);
    $stmt->execute();
    $data = $stmt->get_result();
    $result['employee'] = $data->fetch_assoc() ?: ['error' => 'Employee not found'];
    $stmt->close();
} else {
    $result['employee'] = ['error' => 'No employee_id provided'];
}

// 🔹 Step 4: Task টেবিল থেকে ডাটা আনো
if ($id > 0) {
    $stmt = $conn->prepare("SELECT id,created_at,task_no, org_name, order_by, details FROM tasks WHERE employee_id = ? AND DATE(created_at) = ?");
    $stmt->bind_param("is", $id,$date);
    $stmt->execute();
    $data = $stmt->get_result();
    $result['task'] = $data->fetch_assoc() ?: ['error' => 'Task not found'];
     $result['count'] = $data->num_rows;
    $stmt->close();
} else {
    $result['task'] = ['error' => 'No task_id provided'];
}

// ✅ Step 6: কানেকশন বন্ধ করো
$conn->close();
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
    <div class="em_det">
        <h1>Date: <?= htmlspecialchars($result['task']['created_at'] ?? '') ?></h1>
        <h1>Task:<?php echo htmlspecialchars($result['count']); ?></h1>
        <h1>ORG Name:<?= htmlspecialchars($result['task']['org_name'] ?? '') ?></h1>
        <h1>Order By: <?= htmlspecialchars($result['task']['order_by'] ?? '') ?> </h1>
        <h1>Note: <?= htmlspecialchars($result['task']['details'] ?? '') ?> </h1>
        <div class="btn">
            <button onclick="changeDate(-1)">Previus</button>
            <button onclick="changeDate(1)">More Task..</button>
        </div>
    </div>
<script src="script.js"></script>
</body>
</html>