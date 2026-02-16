<!DOCTYPE html>
<html lang="rw">
<head>
  <meta charset="UTF-8">
  <title>Gahunda z'Itorero</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="gahunda.css">
  <link rel="icon" href="images/sdalogo.png" type="image/x-icon">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="header.css" rel="stylesheet">
  <link href="footer.css" rel="stylesheet">
  <link href="igenabikorwa.css" rel="stylesheet">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      line-height: 1.6;
      background-color: #f4f4f4;
      color: #333;
      padding: 0 1rem;
    }

    .page-header {
      background-image: url('images/itorero-bg.jpg');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      color: white;
      text-align: center;
      padding: 4rem 1rem;
      border-radius: 0 0 10px 10px;
      position: relative;
      overflow: hidden;
    }

    .page-header::before {
      content: "";
      position: absolute;
      top: 0; left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.5);
      z-index: 1;
      border-radius: 0 0 10px 10px;
    }

    .page-header h1,
    .page-header .subtitle {
      position: relative;
      z-index: 2;
    }

    .page-header h1 {
      font-size: 2rem;
      margin-bottom: 0.5rem;
    }

    .page-header .subtitle {
      font-size: 1.1rem;
      font-style: italic;
    }

    .section-with-side-image {
      background: linear-gradient(135deg, #f0f8ff 0%, #e8f4fd 50%, #e0f2e0 100%);
      padding: 2rem 1.5rem;
      margin: 0;
      border-radius: 10px;
      display: flex;
      align-items: flex-start;
      gap: 0; /* Removed spacing */
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .section-content {
      flex: 1;
      min-width: 0;
      padding: 0;
      margin: 0;
    }

    .section-image {
      flex: 0 0 320px;
      height: 240px;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
      margin: 0;
      padding: 0;
    }

    .section-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      margin: 0;
      padding: 0;
      display: block;
    }

    .section-content ul,
    .section-content p {
      margin: 0;
      padding: 0;
    }

    .section-with-side-image h2 {
      font-size: 1.5rem;
      color: #002147;
      margin-bottom: 1rem;
    }

    .section-with-side-image ul {
      list-style: none;
      padding-left: 1rem;
    }

    .section-with-side-image ul li {
      padding-left: 1rem;
      position: relative;
      margin-bottom: 0.5rem;
      color: #333;
    }

    .section-with-side-image ul li::before {
      content: "•";
      color: #005fa3;
      font-weight: bold;
      position: absolute;
      left: 0;
    }

    .plans h2 {
      font-size: 1.5rem;
      color: #002147;
      margin-bottom: 1rem;
    }

    .time-plan h3 {
      color: #005fa3;
      font-size: 1.2rem;
      margin-top: 1rem;
    }

    .time-plan p {
      margin-left: 1rem;
      margin-top: 0.5rem;
      line-height: 1.6;
      color: #333;
    }

    .section-images-grid {
      flex: 0 0 200px;
      display: flex;
      flex-direction: column;
      gap: 0; /* Removed spacing */
      margin: 0;
      padding: 0;
    }

    .grid-image {
      height: 140px;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 3px 6px rgba(0,0,0,0.2);
      transition: transform 0.3s ease;
    }

    .grid-image:hover {
      transform: scale(1.02);
    }

    .grid-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    .field-objectives {
      background-color: white;
      padding: 1.5rem;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.05);
      margin-top: 1rem;
    }

    .field-objectives h2 {
      font-size: 1.5rem;
      color: #002147;
      margin-bottom: 1rem;
    }

    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 1rem;
    }

    .card {
      background-color: #eaf3f9;
      border-left: 5px solid #002147;
      padding: 1rem;
      border-radius: 8px;
      transition: transform 0.3s ease;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card h3 {
      margin-bottom: 0.5rem;
      color: #002147;
    }

    .card p {
      font-size: 0.95rem;
    }

    footer {
      text-align: center;
      padding: 1rem;
      font-size: 0.9rem;
      color: #777;
      margin-top: 2rem;
    }
  </style>
</head>
<body>
  <div class="d-flex">
    <div class="main-wrapper">
      <?php include('header.php'); ?>

      <header class="page-header">
        <h1>Igenabikorwa ry'Itorero</h1>
        <p class="subtitle">Ibikorwa biteganyijwe n’uburyo bwo kubishyira mu bikorwa</p>
      </header>

      <section class="plans-section">
    <div class="plan-card">
      <img src="images/elayonchurch.PNG" alt="Inyubako y'itorero">
      <h2>Kubaka Inyubako</h2>
      <p>Turateganya gusana igisenge cy' urusengero, kunoza amasuku y' ubwiherero. Bizatwara miliyoni 10 Frw.</p>
      <div class="financing">
        <strong>Uburyo bwo kubishyigikira:</strong>
        <ul>
          <li>Gutanga amaturo yihariye</li>
          <li>Kohereza kuri konti ya banki: <strong>Goshen Bank - 000112233444 - Elayono SDA Church</strong></li>
          <li>CFMS code: <strong>*517*2*1*62489*078...#</strong></li>
        </ul>
      </div>
    </div>

    <div class="plan-card">
      <img src="images/sdalogo.png" alt="Gutanga Dîme">
      <h2>Gutanga kimwe mwicumi</h2>
      <p>Kimwe mu icumi igifasha mu murimo wo kwamamaza ubutumwa. Ushobora kuyitanga ukoresheje uburyo bw’ikoranabuhanga.</p>
      <div class="financing">
        <strong>Uburyo bwo gutanga:</strong>
        <ul>
          <li>Kohereza kuri konti ya banki: <strong>Goshen Bank - 000112233444 - Elayono SDA Church</strong></li>
          <li>CFMS code: <strong>*517*2*1*62489*078...#</strong></li>
        </ul>
      </div>
    </div>

    <div class="plan-card">
      <img src="images/Kwakira abana.jpeg" alt="Ibikorwa by'abana">
      <h2>Ibikorwa by’Abana</h2>
      <p>Gutegura amahugurwa n’ibikoresho by’abana mu gihe cy’ibiruhuko, DVD y' abana, gutgura aho bateranira kuko baba bari kuzuba. Bizatwara 3,500,000 Frw.</p>
      <div class="financing">
        <strong>Uburyo bwo kubashyigikira:</strong>
        <ul>
          <li>Gutanga inkunga yihariye</li>
          <li>Kohereza kuri konti ya banki: <strong>Goshen Bank - 000112233444 - Elayono SDA Church</strong></li>
          <li>CFMS code: <strong>*517*2*1*62489*078...#</strong></li>
        </ul>
      </div>
    </div>
  </section>

      <?php include('footer.php'); ?>
    </div>
    <?php include('aside.php'); ?>
  </div>
</body>
<script src="igenabikorwa.js"></script>
</html>
