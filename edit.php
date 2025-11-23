<?php
include 'db.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $title = isset($_POST['title']) ? trim($_POST['title']) : '';
    $author = isset($_POST['author']) ? trim($_POST['author']) : '';
    $content = isset($_POST['content']) ? trim($_POST['content']) : '';

    if ($id > 0 && $title !== '' && $author !== '' && $content !== '') {
        $stmt = $conn->prepare("UPDATE simple_blog SET title = ?, author = ?, content = ?, updated_at = NOW() WHERE id = ?");
        $stmt->bind_param("sssi", $title, $author, $content, $id);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: index.php");
    exit;
}


$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare("SELECT id, title, author, content FROM simple_blog WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$post = $res->fetch_assoc();
$stmt->close();

if (!$post) {
    header("Location: index.php");
    exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Edit Post</title>
  <style>
    
    body{font-family:Georgia,serif;background:#f8f9fa;color:#2c3e50;margin:0;padding:30px}
    .card{max-width:800px;margin:20px auto;background:#fff;padding:24px;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,0.08)}
    input,textarea{width:100%;padding:12px;border:2px solid #e0e0e0;border-radius:8px;margin-bottom:12px}
    .btn{background:#3498db;color:#fff;padding:12px 20px;border-radius:8px;border:none;cursor:pointer}
    a {color:#3498db;text-decoration:none}
  </style>
</head>
<body>
  <div class="card">
    <h2>Edit Post</h2>
    <form method="POST" action="edit.php">
      <input type="hidden" name="id" value="<?= htmlspecialchars($post['id']) ?>">
      <label>Title</label>
      <input type="text" name="title" value="<?= htmlspecialchars($post['title']) ?>" required>
      <label>Author</label>
      <input type="text" name="author" value="<?= htmlspecialchars($post['author']) ?>" required>
      <label>Content</label>
      <textarea name="content" required><?= htmlspecialchars($post['content']) ?></textarea>
      <button class="btn" type="submit">Update Post</button>
      &nbsp;<a href="index.php">Cancel</a>
    </form>
  </div>
</body>
</html>
