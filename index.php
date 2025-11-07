<?php include 'includes/header.php'; include 'includes/db.php'; ?>

<h2 class="mb-4 text-center">All Posts</h2>

<?php
$posts = $db->query("SELECT posts.*, users.username FROM posts 
                     JOIN users ON posts.user_id = users.id 
                     ORDER BY posts.created_at DESC")->fetchAll(PDO::FETCH_ASSOC);

if (!$posts): ?>
  <div class="alert alert-info text-center">No posts yet. Be the first to post!</div>
<?php else:
  foreach($posts as $post): ?>
    <div class="card mb-3 shadow-sm">
      <div class="card-body">
        <h5 class="card-title">@<?= htmlspecialchars($post['username']) ?></h5>
        <p class="card-text"><?= nl2br(htmlspecialchars($post['content'])) ?></p>
        <?php if($post['image']): ?>
          <img src="uploads/<?= htmlspecialchars($post['image']) ?>" class="img-fluid rounded" alt="Post image">
        <?php endif; ?>
        <p class="text-muted mt-2 small"><?= $post['created_at'] ?></p>
      </div>
    </div>
<?php endforeach; endif; ?>

</div>
</body>
</html>
