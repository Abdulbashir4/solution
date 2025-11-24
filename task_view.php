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
    $stmt = $conn->prepare("SELECT id,created_at,present, org_name, order_by, details FROM tasks WHERE employee_id = ? AND DATE(created_at) = ?");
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

    <div class="tbl">
        <table>
            <tr>
                <th>Date:</th>
                <td><?= htmlspecialchars($result['task']['created_at'] ?? '') ?></td>
            </tr>
            <tr onclick="window.location.href='all_task_view.php?id=<?php echo $id; ?>&date=<?php echo urlencode($date); ?>';">
                <th>Task:</th>
                <td ><?php echo htmlspecialchars($result['count']); ?></td>
            </tr>
            <tr>
                <th>ORG Name:</th>
                <td><?= htmlspecialchars($result['task']['org_name'] ?? '') ?></td>
            </tr>
            <tr>
                <th>Order By:</th>
                <td><?= htmlspecialchars($result['task']['order_by'] ?? '') ?></td>
            </tr>
            <tr>
                <th>Note:</th>
                <td><?= htmlspecialchars($result['task']['details'] ?? '') ?></td>
            </tr>
            <tr>
                <th onclick="changeDate(-1)">Previus:</th>
                <td onclick="changeDate(1)">Next..</td>
            </tr>
        </table>
        <div class="btn">
            <button onclick="changeDate(-1)">Previus</button>
            <button onclick="changeDate(1)">Next..</button>
        </div>
        <button onclick="history.back()">Back</button>
    </div>


<script src="script.js"></script>
</body>
</html>