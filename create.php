<?php
include 'db.php';


$title = isset($_POST['title']) ? trim($_POST['title']) : '';
$author = isset($_POST['author']) ? trim($_POST['author']) : '';
$content = isset($_POST['content']) ? trim($_POST['content']) : '';


if ($title === '' || $author === '' || $content === '') {
    header("Location: index.php");
    exit;
}


$countRes = $conn->query("SELECT COUNT(*) AS cnt FROM simple_blog");
$countRow = $countRes->fetch_assoc();
if ($countRow && intval($countRow['cnt']) >= 999) {
    header("Location: index.php");
    exit;
}


$stmt = $conn->prepare("INSERT INTO simple_blog (title, author, content) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $title, $author, $content);
$stmt->execute();
$stmt->close();

header("Location: index.php");
exit;
?>