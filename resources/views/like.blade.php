<?php
$pdo = new PDO('mysql:host=localhost;dbname=test;charset=utf8', 'root', '');

$id = $_POST['id'] ?? 0;
$id = intval($id);

// === もし既に Cookie があるなら何もしない（取り消し不可）===
if (isset($_COOKIE["liked_$id"])) {
    $stmt = $pdo->prepare("SELECT likes FROM likes WHERE employee_id = ?");
    $stmt->execute([$id]);
    echo json_encode(["likes" => $stmt->fetchColumn()]);
    exit;
}

// === 初めて押したとき ===
$stmt = $pdo->prepare("UPDATE likes SET likes = likes + 1 WHERE employee_id = ?");
$stmt->execute([$id]);

// Cookie 保存（1年間）
setcookie("liked_$id", "1", time() + 60*60*24*365);

// 最新いいね数取得
$stmt = $pdo->prepare("SELECT likes FROM likes WHERE employee_id = ?");
$stmt->execute([$id]);

echo json_encode(["likes" => $stmt->fetchColumn()]);
