<?php include 'includes/header.php'; include 'includes/db.php'; include 'includes/functions.php'; redirectIfNotLoggedIn(); ?>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $content = trim($_POST['content']);
    $imageName = null;

    if (!empty($_FILES['image']['name'])) {
        $imageName = time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $imageName);
    }

    $stmt = $db->prepare("INSERT INTO posts (user_id, content, image) VALUES (?, ?, ?)");
    $stmt->execute([$_SESSION['user']['id'], $content, $imageName]);
    echo "<div class='alert alert-success'>Post added!</div>";
}
?>

<h2 class="mb-4">Create a Post</h2>
<form method="POST" enctype="multipart/form-data">
  <div class="mb-3">
    <label>What's on your mind?</label>
    <textarea name="content" class="form-control" required></textarea>
  </div>
  <div class="mb-3">
    <label>Upload an image (optional)</label>
    <input type="file" name="image" class="form-control">
  </div>
  <button class="btn btn-success">Post</button>
</form>

</div>
</body>
</html>
