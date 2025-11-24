<?php
include'db.php';

if (isset($_POST['submit_btn'])) {
    // ইনপুটগুলো স্যানিটাইজ করা (basic)
    $em_name  = isset($_POST['em_name']) ? trim($_POST['em_name']) : '';
    $org_name = isset($_POST['org_name']) ? trim($_POST['org_name']) : '';
    $order_by = isset($_POST['order_by']) ? trim($_POST['order_by']) : '';
    $details = isset($_POST['details']) ? trim($_POST['details']) : '';

    // কিছু সহজ ভ্যালিডেশন (আপনার প্রয়োজন মতো বাড়াতে পারেন)
    if ($em_name === '' || $org_name === '') {
        $message = '<p style="color:darkred;">নাম এবং ORG Name অবশ্যই দিতে হবে।</p>';
    } else {
        // Prepare statement
        $sql = "INSERT INTO tasks (employee_id, org_name, order_by, details) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            // prepare ব্যর্থ হলে DB এর এরর দেখান (ডিবাগিংয়ের জন্য)
            $message = '<p style="color:darkred;">Prepare failed: ' . htmlspecialchars($conn->error) . '</p>';
        } else {
            // bind ও execute
            if (!$stmt->bind_param("ssss", $em_name, $org_name, $order_by, $details)) {
                $message = '<p style="color:darkred;">bind_param failed: ' . htmlspecialchars($stmt->error) . '</p>';
            } else {
                if ($stmt->execute()) {
                    // ✅ Redirect করে দাও যেন Reload দিলে আবার Submit না হয়
                    header("Location: " . $_SERVER['PHP_SELF'] . "?success=1");
                    exit();
                } else {
                    $message = '<p style="color:darkred;">Execute failed: ' . htmlspecialchars($stmt->error) . '</p>';
                }
            }
            $stmt->close();
        }
    }
}

$conn->close();
// ✅ Redirect হয়ে এলে success message দেখাও
if (isset($_GET['success']) && $_GET['success'] == 1) {
    $message = '<p style="color:green;">✅ ডেটা সফলভাবে যুক্ত হয়েছেn।</p>';
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="refresh" content="2000">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>4D Solution</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
    // আপনার হেডার/সাইডবার ফাইল আছে ধরে নিচ্ছি
    if (file_exists('header_and_sidebar.php')) {
        include 'header_and_sidebar.php';
    }
    ?>

    <div class="em_form">
        <form action="" method="post">
            <div class="em_name">
                <label for="em_name">Name:</label>
                <select name="em_name" id="em_name" required>
                    <option value="">--Select--</option>
                    <option value="05">basir</option>
                    <option value="10">nahid</option>
                    <option value="15">asik</option>
                </select>
                <button class="task_btn" type="button">Task: 01</button>
            </div>

            <div class="em_input">
                <label for="org_name">ORG Name:</label>
                <input  class="input_form" type="text" name="org_name" id="org_name" required>
            </div>

            <div class="em_input">
                <label for="order_by">Order By:</label>
                <input class="input_form" type="text" name="order_by" id="order_by">
            </div>

            <div class="em_input">
                <label for="details">Details:</label>
                <textarea name="details" id="details" rows="4" cols="40"></textarea>
            </div>

            <button class="form_btn" type="submit" name="submit_btn">Submit</button>
        </form>
    </div>

    <script src="script.js"></script>
</body>
</html>
