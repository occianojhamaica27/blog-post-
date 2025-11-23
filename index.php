<?php
include 'db.php';


$stmt = $conn->prepare("SELECT id, title, author, content, created_at FROM simple_blog ORDER BY created_at DESC");
$stmt->execute();
$result = $stmt->get_result();
$posts = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!doctype html>
<html lang="en">
 <head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Blog Post System</title>

  <style>
    
    body {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Georgia', serif;
      background: linear-gradient(100deg, #baccf0ff, #3c4eedff);
      color: #2c3e50;
      height: 100%;
      overflow-y: auto;
    }

    * {
      box-sizing: border-box;
    }

    .container {
      max-width: 900px;
      margin: 0 auto;
      padding: 40px 20px;
    }

    header {
      text-align: center;
      margin-bottom: 50px;
      padding-bottom: 30px;
      border-bottom: 2px solid #e0e0e0;
    }

    h1 {
      font-size: 48px;
      margin: 0 0 10px 0;
      font-weight: 700;
      color: #ffffffff;
    }

    .subtitle {
      font-size: 18px;
      color: #ffffffff;
      font-style: italic;
    }

    .create-section {
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      margin-bottom: 40px;
    }

    .form-group {
      margin-bottom: 20px;
    }

    label {
      display: block;
      margin-bottom: 8px;
      font-weight: 600;
      color: #2c3e50;
      font-size: 14px;
    }

    input[type="text"],
    textarea {
      width: 100%;
      padding: 12px;
      border: 2px solid #e0e0e0;
      border-radius: 8px;
      font-size: 16px;
      font-family: inherit;
      transition: border-color 0.3s;
    }

    input[type="text"]:focus,
    textarea:focus {
      outline: none;
      border-color: #3498db;
    }

    textarea {
      min-height: 150px;
      resize: vertical;
    }

    .btn {
      padding: 12px 32px;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s;
    }

    .btn-primary {
      background: #3498db;
      color: white;
    }

    .btn-primary:hover:not(:disabled) {
      background: #2980b9;
      transform: translateY(-1px);
    }

    .btn-primary:disabled {
      background: #95a5a6;
      cursor: not-allowed;
    }

    .btn-danger {
      background: #e74c3c;
      color: white;
      padding: 8px 16px;
      font-size: 14px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
    }

    .btn-danger:hover:not(:disabled) {
      background: #c0392b;
    }

    .btn-danger:disabled {
      background: #95a5a6;
      cursor: not-allowed;
    }

    .posts-section {
      margin-top: 40px;
    }

    .section-title {
      font-size: 32px;
      margin-bottom: 30px;
      color: #1a1a1a;
    }

    .post-card {
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      margin-bottom: 25px;
      transition: transform 0.2s;
    }

    .post-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    .post-title {
      font-size: 28px;
      margin: 0 0 10px 0;
      color: #1a1a1a;
    }

    .post-meta {
      font-size: 14px;
      color: #7f8c8d;
      margin-bottom: 15px;
      font-style: italic;
    }

    .post-content {
      font-size: 16px;
      line-height: 1.8;
      color: #34495e;
      white-space: pre-wrap;
      word-wrap: break-word;
    }

    .post-actions {
      margin-top: 20px;
      padding-top: 20px;
      border-top: 1px solid #ecf0f1;
    }

    .empty-state {
      text-align: center;
      padding: 60px 20px;
      color: #95a5a6;
    }

    .empty-state-icon {
      font-size: 64px;
      margin-bottom: 20px;
    }

    .loading {
      opacity: 0.6;
      pointer-events: none;
    }

    .limit-warning {
      background: #fff3cd;
      border: 2px solid #ffc107;
      border-radius: 8px;
      padding: 15px;
      margin-bottom: 20px;
      color: #856404;
      font-weight: 600;
    }

    a.inline-link { text-decoration:none; color:#3498db; }
    .actions-inline { display:flex; gap:12px; align-items:center; margin-top:12px;}
  </style>

 </head>
 <body>
  <div class="container">
   <header>
    <h1 id="blog-title">My Blog</h1>
    <div class="subtitle" id="blog-subtitle">
     Share your thoughts with the world
    </div>
   </header>
   <main>
    <section class="create-section" id="create-section">
     <h2 class="section-title">CREATE NEW POST</h2>
     <div id="limit-warning" class="limit-warning" style="display: none;">
      Maximum limit of 999 posts reached. Please delete some posts first.
     </div>

     
     <form id="post-form" method="POST" action="create.php">
      <div class="form-group"><label for="post-title-input">Post Title</label> <input type="text" id="post-title-input" name="title" placeholder="Enter your post title" required>
      </div>
      <div class="form-group"><label for="author-input">Author Name</label> <input type="text" id="author-input" name="author" placeholder="Your name" required>
      </div>
      <div class="form-group"><label for="content-input">Post Content</label> <textarea id="content-input" name="content" placeholder="Write your post content here..." required></textarea>
      </div><button type="submit" class="btn btn-primary" id="submit-btn">Publish Post</button>
     </form>
    </section>

    <section class="posts-section">
     <h2 class="section-title">Published Posts</h2>
     <div id="posts-container">
      <?php if (count($posts) === 0): ?>
        <div class="empty-state">
          <div class="empty-state-icon">📝</div>
          <p>No posts yet. Create your first post above!</p>
        </div>
      <?php else: ?>
        <?php foreach($posts as $post): ?>
          <article class="post-card" data-post-id="<?= htmlspecialchars($post['id']) ?>">
            <h3 class="post-title"><?= htmlspecialchars($post['title']) ?></h3>
            <div class="post-meta">By <?= htmlspecialchars($post['author']) ?> • <?= htmlspecialchars(date("F j, Y, g:i A", strtotime($post['created_at']))) ?></div>
            <div class="post-content"><?= nl2br(htmlspecialchars($post['content'])) ?></div>

            <div class="post-actions actions-inline">
              <a class="inline-link" href="edit.php?id=<?= $post['id'] ?>">✏️ Edit</a>

              <form method="POST" action="delete.php" onsubmit="return confirm('Delete this post?');" style="display:inline;">
                <input type="hidden" name="id" value="<?= $post['id'] ?>">
                <button type="submit" class="btn-danger btn">🗑 Delete Post</button>
              </form>
            </div>
          </article>
        <?php endforeach; ?>
      <?php endif; ?>
     </div>
    </section>
   </main>
  </div>

  <script>
    
    (function(){
      const limit = 999;
      const postsCount = <?= count($posts) ?>;
      const warn = document.getElementById('limit-warning');
      const submitBtn = document.getElementById('submit-btn');
      if (postsCount >= limit) {
        warn.style.display = 'block';
        submitBtn.disabled = true;
      } else {
        warn.style.display = 'none';
        submitBtn.disabled = false;
      }
    })();
  </script>
 </body>
</html>
