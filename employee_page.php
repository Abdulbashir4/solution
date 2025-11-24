<?php
 include'db.php';

 
// ধরো
$bashir = "05"; 
$nahid_id = "10";
$start_date = date('Y-m-01');
$end_date   = date('Y-m-t');

$basir = $conn->prepare("
    SELECT id, created_at, present, org_name, order_by, details 
    FROM tasks 
    WHERE employee_id = ? 
    AND DATE(created_at) BETWEEN ? AND ?
");

$basir->bind_param("sss", $bashir, $start_date, $end_date);
$basir->execute();

$data = $basir->get_result();
$result['basir_task'] = $data->num_rows;

$basir->close();




$nahid = $conn->prepare("
    SELECT id, created_at, present, org_name, order_by, details 
    FROM tasks 
    WHERE employee_id = ? 
    AND DATE(created_at) BETWEEN ? AND ?
");

$nahid->bind_param("sss", $nahid_id, $start_date, $end_date);
$nahid->execute();

$data = $nahid->get_result();
$result['nahid_task'] = $data->num_rows;

$nahid->close();

 
 
 
 
 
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
    <div class="em_page">
        <div class="em1" onclick="basir()">
            <img class="em_img" src="images/basir.jpg" alt="">
            <table>
                <tr>
                    <th class="th">Name:</th>
                    <td>Abdul Basir</td>
                </tr>
                <tr>
                    <th>Status:</th>
                    <td>Present</td>
                </tr>
                <tr>
                    <th>Total Task:</th>
                    <td><?php echo htmlspecialchars($result['basir_task']); ?></td>
                </tr>
                <tr>
                    <th>Total Present:</th>
                    <td>26</td>
                </tr>
                <tr>
                    <th>Total Absent:</th>
                    <td>04</td>
                </tr>
                <tr>
                    <th>Next Task:</th>
                    <td>02</td>
                </tr>
            </table>
        </div>
        <div class="em1" onclick="nahid()">
            <img class="em_img" src="images/nahid.jpeg" alt="">
            <table>
                <tr>
                    <th class="th">Name:</th>
                    <td>Abdul Basir</td>
                </tr>
                <tr>
                    <th>Status:</th>
                    <td>Present</td>
                </tr>
                <tr>
                    <th>Total Task:</th>
                    <td><?php echo htmlspecialchars($result['nahid_task']); ?></td>
                </tr>
                <tr>
                    <th>Total Present:</th>
                    <td>26</td>
                </tr>
                <tr>
                    <th>Total Absent:</th>
                    <td>04</td>
                </tr>
                <tr>
                    <th>Next Task:</th>
                    <td>02</td>
                </tr>
            </table>
        </div>
    </div>
    








<script src="script.js"></script>
</body>
</html>