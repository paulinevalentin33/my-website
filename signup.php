<?php
session_start();
include "db.php";

$message = "";

if (isset($_POST['signup'])) {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $message = "Email already exists.";
    } else {
        mysqli_query($conn, "INSERT INTO users (fullname, email, password)
        VALUES ('$fullname', '$email', '$password')");
        $message = "Account created successfully! You may now <a href='login.php'>log in</a>.";
    }
}
?>

<!doctype html>
<html>
<head>
<title>Sign Up | Explore PH</title>
<style>
:root {
  --blue-1: #0077ff;
  --blue-2: #00bfff;
  --accent: #ffd700;
  --bg: #f0f8ff;
  --text: #042a4f;
  font-family: 'Poppins', sans-serif;
}

/* HEADER */
header {
  background: linear-gradient(90deg, var(--blue-1), var(--blue-2));
  color: white;
  padding: 20px 30px;
  display: flex;
  align-items: center;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.user-links {
  width: 33%;
  font-size: 14px;
}

.user-links a {
  color: white;
  text-decoration: none;
  font-weight: bold;
}

.user-links a:hover {
  color: var(--accent);
}

.header-center {
  width: 34%;
  text-align: center;
}

.header-right {
  width: 33%;
  text-align: right;
}

.header-right a {
  color: white;
  margin-left: 20px;
  text-decoration: none;
  font-weight: bold;
}

.header-right a:hover {
  color: var(--accent);
}

/* FORM DESIGN */
body {
  margin: 0;
  background: var(--bg);
}

.form-container {
  min-height: calc(100vh - 90px);
  display: flex;
  justify-content: center;
  align-items: center;
}

.form-box {
  background: white;
  padding: 40px 35px;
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

.form-box .link a {
  color: var(--blue-1);
  text-decoration: none;
}

.form-box .link a:hover {
  color: var(--accent);
}

.message {
  text-align: center;
  margin-bottom: 10px;
  color: red;
}
</style>
</head>

<body>
<header>
  <div class="user-links">
    <a href="login.php">Login</a> | <a href="signup.php">Sign Up</a>
  </div>

  <div class="header-center">
    <h1>Explore PH</h1>
  </div>

  <nav class="header-right">
    <a href="index.php">Home</a>
  </nav>
</header>

<div class="form-container">
  <div class="form-box">
    <h2>Create Account</h2>

    <?php if ($message) echo "<p class='message'>$message</p>"; ?>

    <form method="POST">
      <input type="text" name="fullname" placeholder="Full Name" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button name="signup">Sign Up</button>
    </form>

    <div class="link">
      Already have an account? <a href="login.php">Login</a>
    </div>
  </div>
</div>

</body>
</html>


