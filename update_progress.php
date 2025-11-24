<?php
require 'db.php';


// expects POST { id: task id }
$id = intval($_POST['id'] ?? 0);
if ($id <= 0) {
echo json_encode(['ok' => false, 'msg' => 'Invalid id']);
exit;
}


// get current
$stmt = $pdo->prepare('SELECT progress FROM tasks WHERE id = :id');
$stmt->execute([':id' => $id]);
$task = $stmt->fetch();
if (!$task) {
echo json_encode(['ok' => false, 'msg' => 'Not found']);
exit;
}


$new = min(100, intval($task['progress']) + 10);
$u = $pdo->prepare('UPDATE tasks SET progress = :p WHERE id = :id');
$u->execute([':p' => $new, ':id' => $id]);


echo json_encode(['ok' => true, 'progress' => $new]);