<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Welcome</title></head>
<body>
  <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> 🎉</h1>
  <p>You have successfully logged in.</p>
  <a href="logout.php">Logout</a>
</body>
</html>
