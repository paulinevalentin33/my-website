<?php session_start(); ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Explore PH — Your Travel Guide to Paradise</title>
  <style>
    :root {
      --blue-1: #0077ff;
      --blue-2: #00bfff;
      --accent: #ffd700;
      --bg: #f0f8ff;
      --text: #042a4f;
      font-family: 'Poppins', sans-serif;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }
    body { background: var(--bg); color: var(--text); line-height: 1.5; }

    /* HEADER */
    header {
      background: linear-gradient(90deg, var(--blue-1), var(--blue-2));
      color: white;
      padding: 25px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    h1 { margin: 0; font-size: 30px; letter-spacing: 1px; }

    nav a {
      color: white;
      margin-left: 20px;
      text-decoration: none;
      font-weight: bold;
      transition: 0.3s;
    }

    nav a:hover { color: var(--accent); }

    /* HERO SECTION */
    .hero {
      text-align: center;
      background: linear-gradient(rgba(0,119,255,0.6), rgba(0,191,255,0.6)),
        url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1500&q=80')
        no-repeat center/cover;
      color: white;
      padding: 120px 20px;
      border-radius: 0 0 40px 40px;
      animation: fadeIn 1s ease-in;
    }

    .hero h2 {
      font-size: 48px;
      margin-bottom: 10px;
      text-shadow: 2px 2px 6px rgba(0,0,0,0.3);
      animation: fadeInUp 1s ease forwards;
    }

    .hero p {
      font-size: 20px;
      max-width: 700px;
      margin: 0 auto;
      animation: fadeInUp 1.2s ease forwards;
    }

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* CONTAINER & CARDS */
    .container {
      max-width: 1100px;
      margin: 60px auto;
      padding: 0 20px;
      animation: fadeIn 1s ease-in;
    }

    h2.section-title {
      text-align: center;
      color: var(--blue-1);
      font-size: 36px;
      margin-bottom: 30px;
    }

    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 24px;
    }

    .card {
      background: white;
      border-radius: 15px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.1);
      overflow: hidden;
      transition: transform 0.3s, box-shadow 0.3s;
      cursor: pointer;
      text-decoration: none;
      color: inherit;
      animation: fadeInUp 0.8s ease forwards;
    }

    .card:hover {
      transform: translateY(-10px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }

    .card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      transition: transform 0.4s ease;
    }

    .card:hover img {
      transform: scale(1.05);
    }

    .card h3 {
      margin: 15px;
      color: var(--blue-1);
    }

    .card p {
      margin: 0 15px 20px;
      color: #444;
      text-align: justify;
    }

    /* FOOTER */
    footer {
      text-align: center;
      padding: 25px;
      color: #555;
      background: #e9f4ff;
      border-top: 2px solid var(--blue-1);
      margin-top: 50px;
    }
.user-links {
    position: absolute;
    top: 15px;
    right: 20px;
    font-weight: bold;
}
.user-links a {
    color: white;
    margin-left: 10px;
    text-decoration: none;
}
.user-links a:hover {
    color: var(--accent);
}

  </style>
</head>

<body>
 <header>
  <div class="user-links">
    <?php
      if (isset($_SESSION['user'])) {
          echo "Welcome, " . $_SESSION['user'] . "! <a href='logout.php'>Logout</a>";
      } else {
          echo "<a href='login.php'>Login</a> | <a href='signup.php'>Sign Up</a>";
      }
    ?>
  </div>

  <h1>Explore PH</h1>
  <nav>
      <a href="websitehome.php">Home</a>
      <a href="luzon.php">Luzon</a>
      <a href="visayas.php">Visayas</a>
      <a href="mindanao.php">Mindanao</a>
      <a href="developers.php">Developer’s Channel</a>
  </nav>
</header>


  <section class="hero">
    <h2>Welcome to Explore PH</h2>
    <p>Embark on an adventure across the islands of the Philippines! From the breathtaking mountains of Luzon to the pristine beaches of Visayas and Mindanao — your journey starts here.</p>
  </section>

  <main class="container">
    <h2 class="section-title">Top Attractions</h2>
    <div class="cards">

      <!-- Luzon -->
      <a href="luzon.html" class="card">
        <img src="LuzonCover.jpg" alt="Luzon">
        <h3>Luzon</h3>
      </a>

      <!-- Visayas -->
      <a href="visayas.html" class="card">
        <img src="VisayasCover.jpg" alt="Visayas">
        <h3>Visayas</h3>
      </a>

      <!-- Mindanao -->
      <a href="mindanao.html" class="card">
        <img src="MindanaoCover.jpg" alt="Mindanao">
        <h3>Mindanao</h3>
      </a>

    </div>
  </main>

  <footer>
    &copy; 2025 Explore PH — Your Travel Guide to Paradise
  </footer>
</body>
</html>