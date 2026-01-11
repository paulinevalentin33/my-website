<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include "db.php";

$message = "";

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user['fullname'];
        header("Location: websitehome.php");
        exit();
    } else {
        $message = "Invalid email or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login | Explore PH</title>
<style>
:root {
  --blue-1: #0077ff;
  --blue-2: #00bfff;
  --accent: #ffd700;
  --bg: #f0f8ff;
  --text: #042a4f;
  font-family: 'Poppins', sans-serif;
}

/* BODY */
body {
  margin: 0;
  background: var(--bg);
  font-family: 'Poppins', sans-serif;
}

/* HEADER */
header {
  background: linear-gradient(90deg, var(--blue-1), var(--blue-2));
  color: white;
  padding: 20px 30px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.user-links a {
  color: white;
  text-decoration: none;
  font-weight: bold;
  margin-right: 15px;
}

.user-links a:hover {
  color: var(--accent);
}

.header-center h1 {
  margin: 0;
  font-size: 24px;
}

/* FORM */
.form-container {
  min-height: calc(100vh - 80px);
  display: flex;
  justify-content: center;
  align-items: center;
}

.form-box {
  background: white;
  padding: 40px;
  width: 380px;
  border-radius: 16px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}

.form-box h2 {
  text-align: center;
  color: var(--blue-1);
  margin-bottom: 20px;
}

.form-box input {
  width: 100%;
  padding: 12px;
  margin: 10px 0;
  border-radius: 10px;
  border: 1px solid #ccc;
}

.form-box button {
  width: 100%;
  padding: 12px;
  background: var(--blue-1);
  color: white;
  border: none;
  border-radius: 10px;
  font-weight: bold;
  cursor: pointer;
  margin-top: 10px;
}

.form-box button:hover {
  background: #005fcc;
}

.form-box .link {
  text-align: center;
  margin-top: 15px;
  font-size: 14px;
}

.form-box .message {
  text-align: center;
  color: red;
  margin-bottom: 10px;
}
</style>
</head>

<body>

<header>
  <div class="user-links">
    <a href="login.php">Login</a>
    <a href="signup.php">Sign Up</a>
  </div>
  <div class="header-center">
    <h1>Explore PH</h1>
  </div>
</header>

<div class="form-container">
  <div class="form-box">
    <h2>Login</h2>
    <?php if ($message) echo "<p class='message'>$message</p>"; ?>
    <form method="POST">
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button name="login">Login</button>
    </form>
    <div class="link">
      No account yet? <a href="signup.php">Sign Up</a>
    </div>
  </div>
</div>

</body>
</html>

