<?php
session_start();
include 'connection.php'; // ensure this file exists and has no HTML output

$register_msg = "";
$login_msg = "";

// --- Registration handler ---
if (isset($_POST['register'])) {
    $reg_username = trim($_POST['reg_username'] ?? "");
    $reg_password = $_POST['reg_password'] ?? "";

    if ($reg_username === "" || $reg_password === "") {
        $register_msg = "Please provide username and password.";
    } else {
        // check if username exists
        $stmt = $conn->prepare("SELECT id FROM usersinfo WHERE username = ?");
        $stmt->bind_param("s", $reg_username);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $register_msg = "Username already taken.";
        } else {
            $hashed = password_hash($reg_password, PASSWORD_DEFAULT);
            $stmt2 = $conn->prepare("INSERT INTO usersinfo (username, password) VALUES (?, ?)");
            $stmt2->bind_param("ss", $reg_username, $hashed);
            if ($stmt2->execute()) {
                $register_msg = "✅ Registration successful! You can now login.";
            } else {
                $register_msg = "Error: " . $conn->error;
            }
            $stmt2->close();
        }
        $stmt->close();
    }
}

// --- Login handler ---
if (isset($_POST['login'])) {
    $login_username = trim($_POST['login_username'] ?? "");
    $login_password = $_POST['login_password'] ?? "";

    if ($login_username === "" || $login_password === "") {
        $login_msg = "Please enter username and password.";
    } else {
        $stmt = $conn->prepare("SELECT password FROM usersinfo WHERE username = ?");
        $stmt->bind_param("s", $login_username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($hashed_password);
            $stmt->fetch();
            if (password_verify($login_password, $hashed_password)) {
                $_SESSION['username'] = $login_username;
                header("Location: welcome.php");
                exit();
            } else {
                $login_msg = "❌ Incorrect password!";
            }
        } else {
            $login_msg = "❌ User not found!";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>UNIQUE STUDY CIRCLE</title>
  <link rel="stylesheet" href="style.css"> <!-- head me -->
</head>
<body>
  <header>
    <div class="logo"><img src="images/logo.png" alt="Logo" /></div>
    <h1>UNIQUE STUDY CIRCLE</h1>
    <p>“From Basic to Brilliance”</p>
  </header>

  <nav>
    <a href="#about">About</a>
    <a href="#register">Register</a>
    <a href="#login">Login</a>
    <a href="#contact">Contact</a>
  </nav>

  <section id="register">
    <h2>Register</h2>
    <div class="form-container">
      <?php if ($register_msg) echo '<p>' . htmlspecialchars($register_msg) . '</p>'; ?>
      <form method="POST" action="">
        <label>Username:</label>
        <input type="text" name="reg_username" required>

        <label>Password:</label>
        <input type="password" name="reg_password" required>

        <button type="submit" name="register">Register</button>
      </form>
    </div>
  </section>

  <section id="login">
    <h2>Login</h2>
    <div class="form-container">
      <?php if ($login_msg) echo '<p>' . htmlspecialchars($login_msg) . '</p>'; ?>
      <form method="POST" action="">
        <label>Username:</label>
        <input type="text" name="login_username" required>

        <label>Password:</label>
        <input type="password" name="login_password" required>

        <button type="submit" name="login">Login</button>
      </form>
    </div>
  </section>

  <section id="contact" class="contact">
    <h2>Contact Us</h2>
    <p>Email: info@uniquestudycircle.com | Phone: +91-XXXXXXXXXX</p>
  </section>

  <footer>
    <p>© 2025 UNIQUE STUDY CIRCLE. All Rights Reserved.</p>
  </footer>

  <script src="script.js"></script> <!-- body ke end me -->
</body>
</html>
