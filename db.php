<?php
// db.php - PDO connection
// দ্রুত ডিবাগ দেখতে চাইলে নিচের লাইন আনকমেন্ট করতে পারেন (development only)
// ini_set('display_errors', 1); ini_set('display_startup_errors', 1); error_reporting(E_ALL);

$host = 'localhost';
$db = 'employee_tracker';
$user = 'root';
$pass = '';

// ডেটাবেস সংযোগ তৈরি এবং ক্যারেক্টার সেট
$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset('utf8mb4');

// সংযোগ চেক
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}