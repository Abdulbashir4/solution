<?php
require 'db.php';


// Read POST safely
$cb1 = isset($_POST['cb1']) ? 1 : 0;
$cb2 = isset($_POST['cb2']) ? 1 : 0;
$cb3 = isset($_POST['cb3']) ? 1 : 0;
$title = trim($_POST['title'] ?? '');
$notice = trim($_POST['notice'] ?? '');
$details = trim($_POST['details'] ?? '');
$progress = intval($_POST['progress'] ?? 0);


// generate a task number (you can change formatting)
$taskNo = 1;


$sql = "INSERT INTO tasks (task_no, cb1, cb2, cb3, org_name, notice, details, progress)
VALUES (:task_no, :cb1, :cb2, :cb3, :title, :notice, :details, :progress)";
$stmt = $pdo->prepare($sql);
$stmt->execute([
':task_no' => $taskNo,
':cb1' => $cb1,
':cb2' => $cb2,
':cb3' => $cb3,
':title' => $title,
':notice' => $notice,
':details' => $details,
':progress' => $progress,
]);


$insertId = $pdo->lastInsertId();


// Redirect to view page for this task
header('Location: view.php?id=' . $insertId);
exit;