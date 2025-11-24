<?php
// task_report.php
include 'db.php'; // তোমার DB connection (উদাহরণ: $conn = new mysqli(...))

// GET প্যারামিটার নেয়া
$emp_raw = isset($_GET['id']) ? $_GET['id'] : '';
$selected_date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

// যদি id না আসে তাহলে দেখাবে নির্দেশনা
if (empty($emp_raw)) {
    echo "<p style='text-align:center; font-size:18px; color:#b00;'>কোনো Employee ID পাওয়া যায়নি। URL এ ?id=05&date=2025-10-22 এর মতো পাস করুন।</p>";
    exit;
}

// নিরাপদভাবে প্রক্রিয়া করা
$emp_int = (int)$emp_raw;              // '05' হলে int = 5
$selected_date = $conn->real_escape_string($selected_date);

// Prepared statement - employee_id কে numeric cast করে match করছি (varchars '05'/'5' উভয় ক্ষেত্রে কাজ করবে)
$sql = "SELECT 
            e.em_name AS name,
            DATE_FORMAT(t.created_at, '%d-%m-%Y %h:%i %p') AS task_date,
            t.id AS task_number,
            t.org_name,
            t.details,
            t.created_at
        FROM tasks t
        LEFT JOIN employee e ON CAST(t.employee_id AS UNSIGNED) = e.employee_id
        WHERE CAST(t.employee_id AS UNSIGNED) = ?
          AND DATE(t.created_at) = ?
        ORDER BY t.id ASC";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo "Prepare failed: (" . $conn->errno . ") " . $conn->error;
    exit;
}
$stmt->bind_param("is", $emp_int, $selected_date);
$stmt->execute();
$result = $stmt->get_result();

// HTML আউটপুট শুরু
?>
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<title>Task Report</title>
<link rel="stylesheet" href="style.css">
<style>
    h2{ text-align:center; color:#333; }
   
    
    
    
    .info { text-align:center; margin-bottom:10px; color:#444; }
</style>
</head>
<body>
    <?php include'header_and_sidebar.php'; ?>

<div class="task_report">
        <h2>📋 টাস্ক রিপোর্ট</h2>
        <?php
if ($result && $result->num_rows > 0) {
    $i = 1;
    while ($row = $result->fetch_assoc()) {
        ?>
        <div class="task-card">
            <h3>Task: <?php echo $i++; ?></h3>
            <p><strong>Name:</strong> <?php echo !empty($row['name']) ? htmlspecialchars($row['name']) : '—'; ?></p>
            <p><strong>Date:</strong> <?php echo htmlspecialchars($row['task_date']); ?></p>
            <p><strong>Organization:</strong> <?php echo htmlspecialchars($row['org_name']); ?></p>
            <p><strong>Details:</strong> <?php echo nl2br(htmlspecialchars($row['details'])); ?></p>
        </div>
        <?php
    }
} else {
    echo "<p class='no-data'>⚠️ এই Employee ID ও তারিখ অনুযায়ী কোনো টাস্ক পাওয়া যায়নি।</p>";
}
$stmt->close();
$conn->close();
?>
<button onclick="history.back()">Back</button>
</div>
</body>
</html>
