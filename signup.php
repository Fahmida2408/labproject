<?php include 'includes/header.php'; include 'includes/db.php'; ?>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {
        $stmt = $db->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->execute([$username, $password]);
        echo "<div class='alert alert-success'>Account created! <a href='login.php'>Login now</a></div>";
    } catch (Exception $e) {
        echo "<div class='alert alert-danger'>Username already exists.</div>";
    }
}
?>

<h2 class="mb-4">Sign Up</h2>
<form method="POST">
  <div class="mb-3">
    <label>Username</label>
    <input type="text" name="username" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Password</label>
    <input type="password" name="password" class="form-control" required>
  </div>
  <button class="btn btn-success">Sign Up</button>
</form>

</div>
</body>
</html>
