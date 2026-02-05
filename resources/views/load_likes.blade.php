<?php
$pdo = new PDO('mysql:host=localhost;dbname=test;charset=utf8', 'root', '');

$id = $_GET['id'] ?? 0;
$id = intval($id);

// DBからいいね数
$stmt = $pdo->prepare("SELECT likes FROM likes WHERE employee_id = ?");
$stmt->execute([$id]);
$likes = $stmt->fetchColumn();

// Cookie
$liked = isset($_COOKIE["liked_$id"]);

echo json_encode([
    "likes" => $likes ?: 0,
    "liked" => $liked
]);
