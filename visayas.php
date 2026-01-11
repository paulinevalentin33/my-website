<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Explore PH — Visayas</title>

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

    /* Header */
    header {
      background: linear-gradient(90deg, var(--blue-1), var(--blue-2));
      color: white;
      padding: 25px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    header h1 { margin: 0; font-size: 30px; letter-spacing: 1px; }

    nav a {
      color: white;
      margin-left: 20px;
      text-decoration: none;
      font-weight: bold;
      transition: 0.3s;
    }
    nav a:hover { color: var(--accent); }

    /* Hero Section */
    .hero {
      text-align: center;
      background: linear-gradient(rgba(0,119,255,0.6), rgba(0,191,255,0.6)),
        url('https://vistalandinternational.com/wp-content/uploads/2023/03/Chocolate-Hills.jpg') 
        no-repeat center/cover;
      color: white;
      padding: 100px 20px;
      border-radius: 0 0 40px 40px;
    }

    .hero h2 {
      font-size: 48px;
      margin-bottom: 10px;
      text-shadow: 2px 2px 6px rgba(0,0,0,0.3);
    }

    .hero p {
      font-size: 20px;
      max-width: 700px;
      margin: 0 auto 20px;
    }

    .hero a {
      background: var(--accent);
      color: var(--text);
      padding: 12px 28px;
      border-radius: 30px;
      text-decoration: none;
      font-weight: bold;
      box-shadow: 0 0 10px rgba(255,215,0,0.7);
      transition: all 0.3s ease;
    }

    .hero a:hover {
      background: white;
      color: var(--blue-1);
      box-shadow: 0 0 20px rgba(255,255,255,0.8);
      transform: scale(1.05);
    }

    /* Main Container */
    .container {
      max-width: 1100px;
      margin: 60px auto;
      padding: 0 20px;
      animation: fadeIn 1s ease-in;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    h2.section-title {
      text-align: center;
      color: var(--blue-1);
      font-size: 36px;
      margin-bottom: 30px;
    }

    /* Tourist Spot Cards */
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
      text-align: center;
      cursor: pointer;
      transition: transform 0.3s, box-shadow 0.3s;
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

    .card:hover img { transform: scale(1.05); }

    .card h3 {
      margin: 15px;
      color: var(--blue-1);
      font-size: 20px;
    }

    /* Culture and Food Section */
    .image-section {
      margin-top: 60px;
      text-align: center;
    }

    .image-section h2 {
      color: var(--blue-1);
      font-size: 36px;
      margin-bottom: 20px;
    }

    .image-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      padding: 0 20px;
    }

    .image-grid img {
      width: 100%;
      height: 220px;
      object-fit: cover;
      border-radius: 12px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.15);
      transition: transform 0.3s ease;
    }

    .image-grid img:hover { transform: scale(1.05); }

    /* Table */
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 40px;
      background: white;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    }

    th, td { padding: 12px; text-align: left; }
    th { background-color: var(--blue-1); color: white; }
    tr:nth-child(even) { background-color: #f7fbff; }

    /* Traveler Tips */
    .tips-section { margin-top: 60px; text-align: center; }

    .tips-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 20px;
      padding: 0 20px;
    }

    .tip-card {
      background: white;
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.1);
      text-align: left;
      transition: transform 0.3s ease;
    }

    .tip-card:hover { transform: translateY(-8px); }

    .tip-card h3 {
      color: var(--blue-1);
      margin-bottom: 10px;
      font-size: 20px;
    }

    /* Footer */
    footer {
      text-align: center;
      padding: 25px;
      color: #555;
      background: linear-gradient(to right, #e9f4ff, #d0eaff);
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

  <section class="hero">
    <h2>Discover Visayas</h2>
    <p>Home to white-sand beaches, waterfalls, and historic landmarks — the heart of the Philippine islands.</p>
    <a href="#spots" class="btn">View Destinations</a>
  </section>

  <main class="container" id="spots">
    <h2 class="section-title">Top Tourist Spots in Visayas</h2>

    <div class="cards">
      <div class="card" onclick="openSearch('White Beach Boracay')">
        <img src="WhiteBeach.jpg" alt="White Beach Boracay">
        <h3>White Beach</h3>
      </div>
      <div class="card" onclick="openSearch('Chocolate Hills Bohol')">
        <img src="ChocolateHills.jpg" alt="Chocolate Hills Bohol">
        <h3>Chocolate Hills</h3>
      </div>
      <div class="card" onclick="openSearch('Kawasan Falls Cebu')">
        <img src="KawasanFalls.jpg" alt="Kawasan Falls Cebu">
        <h3>Kawasan Falls</h3>
      </div>
      <div class="card" onclick="openSearch('The Ruins Negros Occidental')">
        <img src="TheRuins.jpg" alt="The Ruins Negros Occidental">
        <h3>The Ruins</h3>
      </div>
      <div class="card" onclick="openSearch('Simala Shrine Cebu')">
        <img src="SimalaShrine.jpg" alt="Simala Shrine Cebu">
        <h3>Simala Shrine</h3>
      </div>
      <div class="card" onclick="openSearch('Magellan’s Cross Cebu City')">
        <img src="Magellan'sCross.jpg" alt="Magellan's Cross Cebu City">
        <h3>Magellan’s Cross</h3>
      </div>
    </div>

    <section class="image-section">
  <h2>Culture and Food of Visayas</h2>
  <div class="image-grid">
    <div class="image-box">
      <img src="SinulogFestival.jpg" alt="Sinulog Festival Cebu">
      <p>Sinulog Festival Cebu</p>
    </div>
    <div class="image-box">
      <img src="DinagyangFestival.jpg" alt="Dinagyang Festival Iloilo">
      <p>Dinagyang Festival Iloilo</p>
    </div>
    <div class="image-box">
      <img src="LechonCebu.jpg" alt="Lechon Cebu">
      <p>Lechon Cebu</p>
    </div>
    <div class="image-box">
      <img src="BudbudKabog.jpg" alt="Budbud Kabog">
      <p>Budbud Kabog</p>
    </div>
    <div class="image-box">
      <img src="MasskaraFestival.jpg" alt="Masskara Festival Bacolod">
      <p>Masskara Festival Bacolod</p>
    </div>
    <div class="image-box">
      <img src="Piaya.jpg" alt="Piaya from Negros Occidental">
      <p>Piaya from Negros Occidental</p>
    </div>
  </div>
</section>


    <table>
      <tr>
        <th>Attraction</th>
        <th>Location</th>
        <th>Description</th>
      </tr>
      <tr>
        <td>White Beach</td>
        <td>Boracay Island, Aklan</td>
        <td>Known for its powdery white sand and turquoise waters, ideal for swimming, sailing, and relaxing.</td>
      </tr>
      <tr>
        <td>Chocolate Hills</td>
        <td>Bohol</td>
        <td>Over 1,000 symmetrical hills that turn chocolate-brown in summer, forming a unique geological landscape.</td>
      </tr>
      <tr>
        <td>Kawasan Falls</td>
        <td>Badian, Cebu</td>
        <td>A famous multi-tiered waterfall with turquoise waters, perfect for swimming and canyoneering.</td>
      </tr>
      <tr>
        <td>The Ruins</td>
        <td>Talisay City, Negros Occidental</td>
        <td>The skeletal remains of a grand mansion built in the 1900s, known as the “Taj Mahal of Negros.”</td>
      </tr>
      <tr>
        <td>Simala Shrine</td>
        <td>Sibonga, Cebu</td>
        <td>A castle-like monastery and popular pilgrimage site known for its stunning architecture.</td>
      </tr>
      <tr>
        <td>Magellan’s Cross</td>
        <td>Cebu City</td>
        <td>A historical Christian cross planted in 1521 by explorers led by Ferdinand Magellan.</td>
      </tr>
    </table>

    <section class="tips-section">
      <h2 class="section-title">Traveler’s Guide and Tips</h2>
      <div class="tips-grid">
        <div class="tip-card">
          <h3>Best Time to Visit</h3>
          <p>Dry season (December to May) offers the best weather for beaches, island hopping, and festivals.</p>
        </div>
        <div class="tip-card">
          <h3>Getting Around</h3>
          <p>Jeepneys, tricycles, and ferries are common. Book inter-island flights early during peak months.</p>
        </div>
        <div class="tip-card">
          <h3>Local Etiquette</h3>
          <p>Be respectful in religious sites, greet locals warmly, and try learning basic Visayan phrases.</p>
        </div>
      </div>
    </section>
  </main>

  <footer>
    &copy; 2025 Explore PH — Visayas Travel Guide
  </footer>

  <script>
    function openSearch(place) {
      const url = "https://www.google.com/search?q=" + encodeURIComponent(place);
      window.open(url, "_blank");
    }
  </script>
</body>
</html>