<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Developer's Channel – Explore PH</title>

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
    body { background: var(--bg); color: var(--text); line-height: 1.6; }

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

    h1 { margin: 0; font-size: 28px; letter-spacing: 1px; }
    nav a { color: white; margin-left: 20px; text-decoration: none; font-weight: bold; transition: 0.3s; }
    nav a:hover { color: var(--accent); }

    /* HERO/BANNER */
    .banner {
      text-align: center;
      color: white;
      background: linear-gradient(rgba(0,119,255,0.6), rgba(0,191,255,0.6)),
        url('https://images.unsplash.com/photo-1549880338-65ddcdfd017b?auto=format&fit=crop&w=1500&q=80')
        no-repeat center/cover;
      padding: 100px 20px;
      border-radius: 0 0 40px 40px;
      animation: fadeIn 1s ease-in;
    }

    .banner h2 {
      font-size: 40px;
      margin-bottom: 10px;
      text-shadow: 2px 2px 6px rgba(0,0,0,0.4);
      animation: fadeInUp 1s ease forwards;
    }

    .banner p {
      font-size: 18px;
      max-width: 700px;
      margin: 0 auto;
      animation: fadeInUp 1.2s ease forwards;
    }

    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

    /* MAIN CONTAINER */
    .container {
      max-width: 1100px;
      margin: 60px auto;
      padding: 0 20px;
      animation: fadeIn 1s ease-in;
    }

    /* DEVELOPER CARDS */
    .devs {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 24px;
    }

    .dev-card {
      background: white;
      border-radius: 15px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.1);
      text-align: center;
      overflow: hidden;
      transition: transform 0.3s, box-shadow 0.3s;
      animation: fadeInUp 0.8s ease forwards;
    }

    .dev-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }

    .dev-header {
      background: linear-gradient(90deg, var(--blue-1), var(--blue-2));
      color: white;
      padding: 15px;
    }

    .dev-body { padding: 20px; }

    /* DOCUMENTATION SECTION */
    .documentation {
      background: white;
      padding: 30px;
      margin-top: 50px;
      border-radius: 15px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.1);
      text-align: center;
      animation: fadeInUp 0.8s ease forwards;
    }

    .documentation h3 { color: var(--blue-1); margin-bottom: 20px; }
    .doc-images {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      justify-items: center;
    }

    .doc-box {
      width: 100%;
      max-width: 250px;
      height: 200px;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 6px 20px rgba(0,0,0,0.1);
      transition: transform 0.3s, box-shadow 0.3s;
    }

    .doc-box img { width: 100%; height: 100%; object-fit: cover; }
    .doc-box:hover { transform: translateY(-10px); box-shadow: 0 10px 25px rgba(0,0,0,0.15); }

    /* ABOUT SECTION */
    .about {
      background: white;
      padding: 30px;
      margin-top: 40px;
      border-radius: 15px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.1);
      text-align: center;
      animation: fadeInUp 0.8s ease forwards;
    }

    .about h3 { color: var(--blue-1); margin-bottom: 15px; }

    /* FOOTER */
    footer {
      text-align: center;
      background: #e9f4ff;
      padding: 25px;
      color: #555;
      border-top: 2px solid var(--blue-1);
      margin-top: 50px;
    }
  </style>
</head>
<body>

  <header>
    <h1>Explore PH</h1>
    <nav>
      <a href="websitehome.php">Home</a>
      <a href="luzon.php">Luzon</a>
      <a href="visayas.php">Visayas</a>
      <a href="mindanao.php">Mindanao</a>
      <a href="developers.php">Developer’s Channel</a>
    </nav>
  </header>

  <section class="banner">
    <h2>Meet the Developers</h2>
    <p>Behind every great website are creative minds who make it possible. Get to know the Explore PH team!</p>
  </section>

  <main class="container">
    <!-- Developer Cards -->
    <div class="devs">
      <div class="dev-card">
        <div class="dev-header">
          <strong>Pauline R. Valentin</strong><br>
          <small>Front-end Developer – Home Page</small>
        </div>
        <div class="dev-body">
          <p>Designed and coded the homepage and developer’s channel with a focus on user experience and clean design.</p>
        </div>
      </div>

      <div class="dev-card">
        <div class="dev-header">
          <strong>Markus Kenshin S. D. Shibata</strong><br>
          <small>Back-end Developer – Tourist Spots</small>
        </div>
        <div class="dev-body">
          <p>Handled data and backend logic for the tourist spots section, ensuring smooth integration and functionality.</p>
        </div>
      </div>

      <div class="dev-card">
        <div class="dev-header">
          <strong>Christine Joy Ramiro</strong><br>
          <small>Front-end Developer – About Section</small>
        </div>
        <div class="dev-body">
          <p>Worked on the developer and attractions descriptions, improving content clarity and consistency.</p>
        </div>
      </div>
    </div>

    

    <!-- ABOUT SECTION -->
    <section class="about">
      <h3>About the Developers</h3>
      <p>We created Explore PH to share the beauty of the Philippines and inspire others to travel. As students who love both technology and adventure, we combined our skills and passion to build this website.</p>
    </section>
  </main>

  <footer>
    &copy; 2025 Explore PH — Developed by the Explore PH Team
  </footer>

</body>
</html>