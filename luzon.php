<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Explore PH — Luzon Attractions</title>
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
        url('https://gttp.images.tshiftcdn.com/266095/x/0/shutterstock-60357712.jpg')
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
      text-decoration: none;
      color: inherit;
      cursor: pointer;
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

    /* Culture & Food Section */
    .culture-section {
      background: white;
      border-radius: 15px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.1);
      padding: 30px;
      margin-top: 50px;
      text-align: center;
    }

    .culture-section h3 {
      color: var(--blue-1);
      font-size: 30px;
      margin-bottom: 15px;
    }

    .culture-section p {
      font-size: 18px;
      margin-bottom: 20px;
    }

    .culture-images {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 20px;
    }

    .culture-images img {
      width: 300px;
      height: 200px;
      object-fit: cover;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      transition: transform 0.3s ease;
    }

    .culture-images img:hover {
      transform: scale(1.05);
    }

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

    th {
      background-color: var(--blue-1);
      color: white;
    }

    tr:nth-child(even) { background-color: #f7fbff; }

    /* Traveler’s Guides & Tips Section */
    .tips-section {
      background: white;
      border-radius: 15px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.1);
      padding: 30px;
      margin-top: 50px;
      text-align: center;
    }

    .tips-section h3 {
      color: var(--blue-1);
      font-size: 30px;
      margin-bottom: 15px;
    }

    .tips-section p {
      font-size: 18px;
      margin-bottom: 15px;
    }

    .tips-list {
      list-style: none;
      padding: 0;
      margin: 0 auto;
      max-width: 700px;
      text-align: left;
    }

    .tips-list li {
      background: #f7fbff;
      border-left: 5px solid var(--blue-1);
      padding: 10px 15px;
      margin-bottom: 10px;
      border-radius: 8px;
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
    <h2>Discover the Wonders of Luzon</h2>
    <p>Experience Luzon's best — from the modern skylines of BGC to the majestic Mayon Volcano and heritage sites of Vigan.</p>
    <a href="#spots">View Destinations</a>
  </section>

  <main class="container" id="spots">
    <h2 class="section-title">Top Attractions in Luzon</h2>

    <div class="cards">
      <div class="card" onclick="openSearch('BGC Taguig City')">
        <img src="BGC.jpg" alt="BGC">
        <h3>BGC</h3>
      </div>

      <div class="card" onclick="openSearch('Fort Santiago Manila')">
        <img src="FortSantiago.jpg" alt="Fort Santiago">
        <h3>Fort Santiago</h3>
      </div>

      <div class="card" onclick="openSearch('Banaue Rice Terraces Ifugao')">
        <img src="BanaueRiceTerraces.jpg" alt="Banaue Rice Terraces">
        <h3>Banaue Rice Terraces</h3>
      </div>

      <div class="card" onclick="openSearch('Mayon Volcano Albay')">
        <img src="MayonVolcano.jpg" alt="Mayon Volcano">
        <h3>Mayon Volcano</h3>
      </div>

      <div class="card" onclick="openSearch('Rizal Park Manila')">
        <img src="RizalPark.jpg" alt="Rizal Park">
        <h3>Rizal Park</h3>
      </div>

      <div class="card" onclick="openSearch('Vigan City Ilocos Sur')">
        <img src="ViganCity.jpg" alt="Vigan City">
        <h3>Vigan City</h3>
      </div>
    </div>

    <section class="culture-section">
      <h3>Culture & Food</h3>
      <p>Luzon is full of rich culture, colorful festivals, and flavorful dishes like <em>Adobo</em>, <em>Sinigang</em>, and <em>Pancit</em>. Discover the traditions and tastes that make this island truly special!</p>
      <div class="culture-images">
        <img src="Adobo.jpg" alt="Adobo">
        <img src="PancitLucban.jpg" alt="Pancit Lucban">
        <img src="PahiyasFestival.jpg" alt="Pahiyas Festival">
      </div>
    </section>

    <table>
      <tr>
        <th>Attraction</th>
        <th>Location</th>
        <th>Description</th>
      </tr>
      <tr>
        <td>BGC</td>
        <td>Taguig City, Metro Manila</td>
        <td>Bonifacio Global City (BGC) is a modern, clean district full of skyscrapers, parks, and colorful murals.</td>
      </tr>
      <tr>
        <td>Fort Santiago</td>
        <td>Intramuros, Manila</td>
        <td>A historic fortress that once served as Manila’s defense, now a national heritage site.</td>
      </tr>
      <tr>
        <td>Banaue Rice Terraces</td>
        <td>Ifugao</td>
        <td>Ancient terraces carved into mountains over 2,000 years ago, a UNESCO World Heritage Site.</td>
      </tr>
      <tr>
        <td>Mayon Volcano</td>
        <td>Albay, Bicol</td>
        <td>Known for its perfect cone shape, Mayon is one of the most beautiful active volcanoes in the world.</td>
      </tr>
      <tr>
        <td>Rizal Park</td>
        <td>Manila</td>
        <td>Also called Luneta Park, a historic urban park that blends culture, nature, and history.</td>
      </tr>
      <tr>
        <td>Vigan City</td>
        <td>Ilocos Sur</td>
        <td>A UNESCO World Heritage city famous for its preserved Spanish colonial architecture and cobblestone streets.</td>
      </tr>
    </table>

    <section class="tips-section">
      <h3>Traveler’s Guides & Tips</h3>
      <p>Here are some useful tips to make the most of your Luzon adventure:</p>
      <ul class="tips-list">
        <li>🗓️ Visit between November and May for the best weather and outdoor activities.</li>
        <li>🎒 Bring comfortable walking shoes and light clothes, but a jacket for cooler highlands like Baguio and Sagada.</li>
        <li>🍴 Don’t miss tasting local dishes like Laing, Longganisa, and Empanada.</li>
        <li>🙏 Respect local customs, especially in traditional and sacred areas.</li>
        <li>📷 Capture the scenic views, but always clean up after yourself to protect the environment.</li>
      </ul>
    </section>
  </main>

  <footer>
    &copy; 2025 Explore PH — Luzon Travel Guide
  </footer>

  <script>
    function openSearch(place) {
      const url = "https://www.google.com/search?q=" + encodeURIComponent(place);
      window.open(url, "_blank");
    }
  </script>
</body>
</html>