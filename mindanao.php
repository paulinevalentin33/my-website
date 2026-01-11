<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Explore PH — Mindanao</title>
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

    .hero {
      text-align: center;
      background: linear-gradient(rgba(0,119,255,0.6), rgba(0,191,255,0.6)),
        url('https://images.contentstack.io/v3/assets/blt1306150c2c4003bc/bltaea186e694746d88/664ea8ee80eaca6b5a8160b1/00-hinatuan-enchanted-river-a-hidden-gem-of-mindanao-cc-by-nc-nd-2.0-deed-Lawrence-Craft-cropped.jpg?auto=webp&width=784')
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
      margin-bottom: 50px;
    }

    .card {
      background: white;
      border-radius: 15px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.1);
      overflow: hidden;
      transition: transform 0.3s, box-shadow 0.3s;
      text-decoration: none;
      color: inherit;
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
    }

    .card p {
      margin: 0 15px 20px;
      color: #444;
      text-align: justify;
    }

    /* Culture & Food Section */
    .image-section {
      margin: 60px 0;
      text-align: center;
    }

    .image-section h2 {
      font-size: 36px;
      color: var(--blue-1);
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

    th, td {
      padding: 12px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }

    th { background-color: var(--blue-1); color: white; }
    tr:nth-child(even) { background-color: #f7fbff; }

    /* Traveler Tips Section */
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
    <h2>Adventure Awaits in Mindanao</h2>
    <p>Discover waterfalls, beaches, and mountains that make Mindanao truly magical.</p>
    <a href="#attractions">Explore Now</a>
  </section>

  <main id="attractions" class="container">
    <h2 class="section-title">Top Attractions in Mindanao</h2>

    <div class="cards">
      <a href="https://www.google.com/search?q=Tinuy-an+Falls" target="_blank" class="card">
        <img src="TinuyAnFalls.jpg" alt="Tinuy-an Falls">
        <h3>Tinuy-an Falls</h3>
        
      </a>
      <a href="https://www.google.com/search?q=Enchanted+River+Hinatuan" target="_blank" class="card">
        <img src="EnchantedRiver.jpg" alt="Enchanted River">
        <h3>Enchanted River</h3>
        
      </a>
      <a href="https://www.google.com/search?q=Philippine+Eagle+Center+Davao" target="_blank" class="card">
        <img src="PhilippineEagleCenter.jpg" alt="Philippine Eagle Center">
        <h3>Philippine Eagle Center</h3>
       
      </a>
      <a href="https://www.google.com/search?q=Dahican+Beach" target="_blank" class="card">
        <img src="DahicanBeach.jpg" alt="Dahican Beach">
        <h3>Dahican Beach</h3>
       
      </a>
      <a href="https://www.google.com/search?q=Siargao+Island" target="_blank" class="card">
        <img src="SiargaoIsland.jpg" alt="Siargao Island">
        <h3>Siargao Island</h3>
        
      </a>
      <a href="https://www.google.com/search?q=Mount+Apo" target="_blank" class="card">
        <img src="MountApo.jpg" alt="Mount Apo">
        <h3>Mount Apo</h3>
        
        
      </a>
    </div>

    <!-- Culture & Food Section -->
<section class="image-section">
  <h2>Culture and Food of Mindanao</h2>
  <div class="image-grid">
    <div class="image-box">
      <img src="KadayawanFestival.jpg" alt="Kadayawan Festival Davao">
      <p>Kadayawan Festival Davao</p>
    </div>
    <div class="image-box">
      <img src="SinugBaBalay.jpg" alt="Sinugba Sa Balay">
      <p>Sinugba Sa Balay</p>
    </div>
    <div class="image-box">
      <img src="Durian.jpg" alt="Durian Fruit">
      <p>Durian Fruit</p>
    </div>
    <div class="image-box">
      <img src="MaranaoArt.jpg" alt="Maranao Art">
      <p>Maranao Art</p>
    </div>
    <div class="image-box">
      <img src="Sutukil.jpg" alt="Sutukil Davao">
      <p>Sutukil Davao</p>
    </div>
    <div class="image-box">
      <img src="T'nalakWeaving.jpg" alt="T’nalak Weaving">
      <p>T’nalak Weaving</p>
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
        <td>Tinuy-an Falls</td>
        <td>Bislig City, Surigao del Sur</td>
        <td>Known as the “Niagara Falls of the Philippines.”</td>
      </tr>
      <tr>
        <td>Enchanted River</td>
        <td>Hinatuan, Surigao del Sur</td>
        <td>A mysterious deep-blue river with clear waters.</td>
      </tr>
      <tr>
        <td>Philippine Eagle Center</td>
        <td>Davao City</td>
        <td>A sanctuary that protects the endangered Philippine Eagle.</td>
      </tr>
      <tr>
        <td>Dahican Beach</td>
        <td>Mati City, Davao Oriental</td>
        <td>Perfect for surfing and enjoying the natural scenery.</td>
      </tr>
      <tr>
        <td>Siargao Island</td>
        <td>Surigao del Norte</td>
        <td>World-famous for surfing, lagoons, and beach life.</td>
      </tr>
      <tr>
        <td>Mount Apo</td>
        <td>Davao Region</td>
        <td>The tallest mountain in the country — ideal for hiking.</td>
      </tr>
    </table>

    <!-- Traveler’s Guide and Tips -->
    <section class="tips-section">
      <h2 class="section-title">Traveler’s Guide and Tips</h2>
      <div class="tips-grid">
        <div class="tip-card">
          <h3>Best Time to Visit</h3>
          <p>Visit between December and May for sunny weather and festivals like Kadayawan.</p>
        </div>
        <div class="tip-card">
          <h3>Getting Around</h3>
          <p>Use jeepneys, buses, and ferries for inter-city travel. Domestic flights are faster for distant locations.</p>
        </div>
        <div class="tip-card">
          <h3>Local Etiquette</h3>
          <p>Respect cultural traditions, religious sites, and indigenous communities.</p>
        </div>
      </div>
    </section>

  </main>

  <footer>
    &copy; 2025 Explore PH — Mindanao Travel Guide
  </footer>
</body>
</html>