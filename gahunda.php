<!DOCTYPE html>
<html lang="rw">
<head>
  <meta charset="UTF-8">
  <title>Gahunda z'Itorero</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="images/sdalogo.png" type="image/x-icon">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="header.css" rel="stylesheet">
  <link href="footer.css" rel="stylesheet">
</head>
<style>
      /* =================== CSS CUSTOM PROPERTIES =================== */
    :root {
      --primary-blue: #002147;
      --secondary-blue: #005fa3;
      --accent-gold: #ffd700;
      --light-blue: #f0f8ff;
      --gradient-primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      --gradient-card: linear-gradient(135deg, #f7fafc 0%, #edf2f7 100%);
      --shadow-soft: 0 4px 20px rgba(0,0,0,0.1);
      --shadow-hover: 0 8px 30px rgba(0,0,0,0.15);
      --border-radius: 16px;
      --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* =================== RESET & BASE STYLES =================== */

    .container-fluid {
      padding: 0;
      max-width: 100vw;
      overflow-x: hidden;
    }

    /* =================== MAIN WRAPPER =================== */
    

    /* =================== HERO HEADER =================== */
    .hero-header {
      background: var(--gradient-primary);
      color: white;
      text-align: center;
      padding: 4rem 1rem;
      position: relative;
      overflow: hidden;
      min-height: 50vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .hero-header::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: url('images/abizera2.jpg') center/cover;
      opacity: 0.2;
      z-index: 1;
    }

    .hero-header::after {
      content: "";
      position: absolute;
      top: -50%;
      right: -50%;
      width: 100%;
      height: 200%;
      background: linear-gradient(45deg, rgba(255,255,255,0.1) 0%, transparent 50%);
      transform: rotate(15deg);
      pointer-events: none;
      z-index: 2;
    }

    .hero-content {
      position: relative;
      z-index: 3;
      max-width: 800px;
    }

    .hero-header h1 {
      font-size: clamp(1.8rem, 4vw, 3.5rem);
      font-weight: 700;
      margin-bottom: 1rem;
      text-shadow: 2px 2px 8px rgba(0,0,0,0.3);
      line-height: 1.2;
    }

    .hero-header .subtitle {
      font-size: clamp(1rem, 2vw, 1.3rem);
      opacity: 0.9;
      font-weight: 300;
    }

    /* =================== MAIN CONTENT =================== */
    .main-content {
      padding: 2rem 0;
      flex: 1;
    }

    .section {
      margin-bottom: 3rem;
      background: white;
      border-radius: var(--border-radius);
      box-shadow: var(--shadow-soft);
      overflow: hidden;
      transition: var(--transition);
    }

    .section:hover {
      box-shadow: var(--shadow-hover);
      transform: translateY(-2px);
    }

    /* =================== HIERARCHY SECTION =================== */
    .hierarchy-section {
      background: var(--gradient-primary);
      color: white;
      padding: 2rem;
    }

    .hierarchy-section h2 {
      font-size: clamp(1.5rem, 3vw, 2.5rem);
      margin-bottom: 2rem;
      text-align: center;
      font-weight: 600;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
    }

    .hierarchy-grid {
      display: grid;
      grid-template-columns: 1fr;
      gap: 2rem;
      align-items: center;
    }

    .hierarchy-list {
      list-style: none;
      display: grid;
      gap: 1rem;
    }

    .hierarchy-item {
      background: rgba(255,255,255,0.15);
      padding: 1.2rem 1.5rem;
      border-radius: 12px;
      -webkit-backdrop-filter: blur(10px);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255,255,255,0.2);
      transition: var(--transition);
      position: relative;
      overflow: hidden;
    }

    .hierarchy-item::before {
      content: '';
      position: absolute;
      left: 0;
      top: 0;
      height: 100%;
      width: 4px;
      background: var(--accent-gold);
      transform: scaleY(0);
      transition: var(--transition);
    }

    .hierarchy-item:hover {
      transform: translateX(8px);
      background: rgba(255,255,255,0.25);
    }

    .hierarchy-item:hover::before {
      transform: scaleY(1);
    }

    .hierarchy-item strong {
      color: var(--accent-gold);
      font-weight: 600;
    }

    .hierarchy-image {
      width: 100%;
      max-width: 400px;
      height: 350px;
      border-radius: var(--border-radius);
      overflow: hidden;
      box-shadow: 0 20px 40px rgba(0,0,0,0.3);
      margin: 0 auto;
      position: relative;
    }

    .hierarchy-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: var(--transition);
    }

    .hierarchy-image:hover img {
      transform: scale(1.05);
    }

    /* =================== PLANS SECTION =================== */
    .plans-section {
      padding: 2rem;
    }

    .plans-section h2 {
      font-size: clamp(1.5rem, 3vw, 2.5rem);
      color: var(--primary-blue);
      margin-bottom: 2rem;
      text-align: center;
      position: relative;
      font-weight: 600;
    }

    .plans-section h2::after {
      content: '';
      position: absolute;
      bottom: -8px;
      left: 50%;
      transform: translateX(-50%);
      width: 80px;
      height: 4px;
      background: var(--gradient-primary);
      border-radius: 2px;
    }

    .plans-grid {
      display: grid;
      grid-template-columns: 1fr;
      gap: 2rem;
      align-items: start;
    }

    .plans-content {
      display: grid;
      gap: 1.5rem;
      counter-reset: plan-counter;
    }

    .plan-item {
      background: var(--gradient-card);
      padding: 1.5rem;
      border-radius: 12px;
      border-left: 4px solid var(--secondary-blue);
      transition: var(--transition);
      position: relative;
      overflow: hidden;
    }

    .plan-item::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 2px;
      background: var(--gradient-primary);
      transform: scaleX(0);
      transition: var(--transition);
    }

    .plan-item:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 25px rgba(102, 126, 234, 0.2);
    }

    .plan-item:hover::before {
      transform: scaleX(1);
    }

    .plan-item h3 {
      color: var(--primary-blue);
      font-size: 1.25rem;
      margin-bottom: 1rem;
      display: flex;
      align-items: center;
      gap: 0.75rem;
      font-weight: 600;
    }

    .plan-item h3::before {
      content: counter(plan-counter);
      counter-increment: plan-counter;
      background: var(--gradient-primary);
      color: white;
      width: 32px;
      height: 32px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.9rem;
      font-weight: bold;
      flex-shrink: 0;
    }

    .plan-item p {
      color: #4a5568;
      line-height: 1.8;
      margin-left: 2.5rem;
    }

    .plans-images {
      display: grid;
      grid-template-columns: repeat(1, 1fr);
      gap: 1rem;
      max-width: 400px;
      margin: 0 auto;
    }

    .plan-image {
      aspect-ratio: 1;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: var(--shadow-soft);
      transition: var(--transition);
      position: relative;
    }

    .plan-image::after {
      content: '';
      position: absolute;
      inset: 0;
      background: var(--gradient-primary);
      opacity: 0;
      transition: var(--transition);
    }

    .plan-image:hover {
      transform: translateY(-5px) scale(1.02);
      box-shadow: var(--shadow-hover);
    }

    .plan-image:hover::after {
      opacity: 0.7;
    }

    .plan-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: var(--transition);
    }

    .plan-image:hover img {
      transform: scale(1.1);
    }

    /* =================== OBJECTIVES SECTION =================== */
    .objectives-section {
      padding: 2rem;
    }

    .objectives-section h2 {
      font-size: clamp(1.5rem, 3vw, 2.5rem);
      color: var(--primary-blue);
      margin-bottom: 2rem;
      text-align: center;
      font-weight: 600;
      position: relative;
    }

    .objectives-section h2::after {
      content: '';
      position: absolute;
      bottom: -8px;
      left: 50%;
      transform: translateX(-50%);
      width: 120px;
      height: 4px;
      background: var(--gradient-primary);
      border-radius: 2px;
    }

    .objectives-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 1.5rem;
    }

    .objective-card {
      background: var(--gradient-card);
      border-left: 4px solid var(--secondary-blue);
      padding: 1.5rem;
      border-radius: 12px;
      transition: var(--transition);
      position: relative;
      overflow: hidden;
    }

    .objective-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 2px;
      background: var(--gradient-primary);
      transform: scaleX(0);
      transition: var(--transition);
    }

    .objective-card:hover {
      transform: translateY(-5px);
      box-shadow: var(--shadow-hover);
    }

    .objective-card:hover::before {
      transform: scaleX(1);
    }

    .objective-card h3 {
      color: var(--primary-blue);
      font-size: 1.2rem;
      margin-bottom: 0.75rem;
      font-weight: 600;
    }

    .objective-card p {
      color: #4a5568;
      line-height: 1.7;
      font-size: 0.95rem;
    }

    /* =================== RESPONSIVE DESIGN =================== */
    @media (min-width: 576px) {
      .hero-header {
        padding: 5rem 1rem;
      }
    }

    @media (min-width: 768px) {
      .main-content {
        padding: 3rem 1rem;
      }

      .hierarchy-grid {
        grid-template-columns: 1fr 1fr;
        gap: 3rem;
      }

      .plans-grid {
        grid-template-columns: 2fr 1fr;
        gap: 3rem;
      }

      .hierarchy-section,
      .plans-section,
      .objectives-section {
        padding: 3rem;
      }
    }

    @media (min-width: 992px) {
      .main-content {
        padding: 4rem 2rem;
      }

      .objectives-grid {
        grid-template-columns: repeat(2, 1fr);
      }

      .plans-images {
        max-width: 300px;
      }
    }

    @media (min-width: 1200px) {
      .objectives-grid {
        grid-template-columns: repeat(3, 1fr);
      }
    }

    @media (max-width: 767px) {
      .hero-header {
        padding: 3rem 1rem;
        min-height: 40vh;
      }

      .section {
        margin-bottom: 2rem;
      }

      .hierarchy-section,
      .plans-section,
      .objectives-section {
        padding: 1.5rem;
      }

      .plan-item h3 {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
      }

      .plan-item p {
        margin-left: 0;
      }

      .objectives-grid {
        grid-template-columns: 1fr;
      }

      .plans-images {
        grid-template-columns: repeat(2, 1fr);
        max-width: 100%;
      }
    }

    @media (max-width: 480px) {
      .hero-header {
        padding: 2rem 0.75rem;
        min-height: 35vh;
      }

      .hierarchy-section,
      .plans-section,
      .objectives-section {
        padding: 1rem;
      }

      .hierarchy-item {
        padding: 1rem;
      }

      .plan-item {
        padding: 1rem;
      }

      .objective-card {
        padding: 1rem;
      }

      .plans-images {
        gap: 0.75rem;
      }
    }

    /* =================== ANIMATIONS =================== */
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes slideInRight {
      from {
        opacity: 0;
        transform: translateX(30px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    .section {
      animation: fadeInUp 0.6s ease-out;
    }

    .section:nth-child(2) { animation-delay: 0.1s; }
    .section:nth-child(3) { animation-delay: 0.2s; }
    .section:nth-child(4) { animation-delay: 0.3s; }

    .hierarchy-item,
    .plan-item,
    .objective-card {
      animation: slideInRight 0.5s ease-out;
    }

    .hierarchy-item:nth-child(2) { animation-delay: 0.1s; }
    .hierarchy-item:nth-child(3) { animation-delay: 0.2s; }
    .hierarchy-item:nth-child(4) { animation-delay: 0.3s; }
    .hierarchy-item:nth-child(5) { animation-delay: 0.4s; }
    .hierarchy-item:nth-child(6) { animation-delay: 0.5s; }

    .plan-item:nth-child(2) { animation-delay: 0.1s; }
    .plan-item:nth-child(3) { animation-delay: 0.2s; }
    .plan-item:nth-child(4) { animation-delay: 0.3s; }

    .objective-card:nth-child(2) { animation-delay: 0.1s; }
    .objective-card:nth-child(3) { animation-delay: 0.2s; }
    .objective-card:nth-child(4) { animation-delay: 0.3s; }
    .objective-card:nth-child(5) { animation-delay: 0.4s; }
    .objective-card:nth-child(6) { animation-delay: 0.5s; }

    /* =================== SCROLL BEHAVIOR =================== */
    html {
      scroll-behavior: smooth;
    }

    /* =================== ACCESSIBILITY =================== */
    @media (prefers-reduced-motion: reduce) {
      * {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
      }
      
      html {
        scroll-behavior: auto;
      }
    }

    .sr-only {
      position: absolute;
      width: 1px;
      height: 1px;
      padding: 0;
      margin: -1px;
      overflow: hidden;
      clip: rect(0, 0, 0, 0);
      white-space: nowrap;
      border: 0;
    }

    /* =================== FOCUS STYLES =================== */
    .hierarchy-item:focus,
    .plan-item:focus,
    .objective-card:focus,
    .plan-image:focus {
      outline: 2px solid var(--accent-gold);
      outline-offset: 2px;
    }

    /* =================== PRINT STYLES =================== */
    @media print {
      .hero-header {
        background: white !important;
        color: black !important;
        padding: 1rem !important;
      }
      
      .section {
        box-shadow: none !important;
        border: 1px solid #ccc;
        page-break-inside: avoid;
      }
      
      .hierarchy-section {
        background: white !important;
        color: black !important;
      }
      
      .hierarchy-item,
      .plan-item,
      .objective-card {
        background: white !important;
        border: 1px solid #ddd;
      }
    }
</style>
<body>
  <div class="d-flex">
    <div class="main-wrapper">
      <?php include('header.php'); ?>

      <!-- Hero Header -->
      <header class="hero-header">
        <div class="hero-content">
          <h1>ITORERO RY'ABADIVENTISTI B'UMUNSI WA KARINDWI</h1>
          <p class="subtitle">Ni Itorero rigira gahunda ziteguye neza kandi zishingiye ku rwego n'igihe</p>
        </div>
      </header>

      <!-- Main Content -->
      <main class="main-content">
        <div class="container">
          
          <!-- Church Hierarchy Section -->
          <section class="section">
            <div class="hierarchy-section">
              <h2>I. Inzego z'Itorero</h2>
              <div class="hierarchy-grid">
                <ul class="hierarchy-list">
                  <li class="hierarchy-item">
                    <strong>Inteko Nkuru Rusange</strong> (General Conference)</br>
                    <strong>Umuyobozi:</strong> Pr. Erton C. Köhler
                  </li>
                  <li class="hierarchy-item">
                    <strong>Division</strong>: East-Central Africa Division (ECD)</br>
                    <strong>Umuyobozi:</strong> Pr. Dr. Blasious M. Ruguri
                  </li>
                  <li class="hierarchy-item">
                    <strong>Union</strong>: Rwanda Union Mission (RUM)</br>
                    <strong>Umuyobozi:</strong> Pr. Dr. Byiringiro Hesron
                  </li>
                  <li class="hierarchy-item">
                    <strong>Field</strong>: Centre Rwanda Field (CRF)</br>
                    <strong>Umuyobozi:</strong> Pr. Dr. Karangwa Naphtar
                  </li>
                  <li class="hierarchy-item">
                    <strong>Intara</strong>: Mujyejuru</br>
                    <strong>Umuyobozi:</strong> Pr. Mugabe Jean Paul
                  </li>
                  <li class="hierarchy-item">
                    <strong>Itorero</strong>: Elayono </br>
                    <strong>Umukuru w' itorero Mukuru:</strong> Rubibi Louis Pasteur
                  </li>
                </ul>
                <div class="hierarchy-image">
                  <img src="images/elayonchurch.PNG" alt="Itorero rya Elayono" loading="lazy">
                </div>
              </div>
            </div>
          </section>

          <!-- Church Programs Section -->
          <section class="section">
            <div class="plans-section">
              <h2>II. Gahunda z'Itorero</h2>
              <div class="plans-grid">
                <div class="plans-content">
                   <div class="plan-item">
                    <h3>Gahunda z' amasengesho ahoraho</h3>
                    <p>Buri sabato ya mbere mu gihembwe ni iyo kwiyiriza ubusa no Gusenga</p>
                  </div>
                  <div class="plan-item">
                    <h3>Gahunda zo mumibyizi</h3>
                    <p>Kuva kuwa Mbere w' Isabato kugeza kuwa Gatandatu w' Isabato<br>
                       Kuva saa 05:30 AM - 06:30 AM<br>
                       <strong>Gahunda uko zikurikirana</strong><br>
                       Indirimbo ibanza<br>
                      Umurinzi wo muruturuturu<br>
                    Gusenga<br>
                  Igice cya Bibiliya<br>
                Ibyigisho by' ishuri ryo ku Isabato Biyobora abakuze kwiga Bibiliya<br>
              Uwifuzwa ibihe byose</p>
                  </div>

                  <div class="plan-item">
                    <h3>Gahunda yo Gutangira Isabato</h3>
                    <p>Kuva Saa 05:45 PM - 07:00 PM<br>
                       <strong>Gahunda uko zikurikirana</strong><br>
                       Kwakirana<br>
                       Indirimbo ibanza no gusenga<br>
                       Indirimbo ya choral yakira abashyitsi<br>
                       Icyigisho<br>
                       Igitaramo cy choral<br>
                      Indirimbo isoza no gusenga</p>
                  </div>

                  <div class="plan-item">
                    <h3>Gahunda yo ku Isabato</h3>
                    <p>Kuva Saa 08:00 AM - 12:00 AM<br>
                       <strong>Gahunda uko zikurikirana</strong><br>
                       <strong>08:00 AM - 08:30 AM:</strong> Icyigisho cy' amahame y' Itorero<br>
                       <strong>08:30 AM - 08:45 AM:</strong> Kwiga Indirimbo<br>
                       <strong>08:45 AM - 09:20 AM:</strong> Ishuri ryo ku isabato umugabane wa mbere<br>
                       <strong>09:20 AM - 10:20 AM:</strong> Gahunda zo kwiga ibyigisho bya Bibiliya no gutanga imimuriko mu matsinda<br>
                       <strong>10:20 AM - 10:30 AM:</strong> Gusoza ishuri ryo ku Isabato<br>
                       <strong>10:30 AM - 10:50 AM:</strong> Amatangazo y' Itorero<br>
                       
                       <strong>10:50 AM - 12:00 AM:</strong> Gahunda yo Kuramya</p>
                  </div>
                </div>

                <div class="plans-images">
                  <div class="plan-image">
                    <img src="images/abizera1.jpg" alt="Abizera mu masenga" loading="lazy">
                  </div>
                  <div class="plan-image">
                    <img src="images/abizera2.jpg" alt="Amatsinda y'abizera" loading="lazy">
                  </div>
                  <div class="plan-image">
                    <img src="images/inshutinziza.jpg" alt="Inshuti nziza program" loading="lazy">
                  </div>
                </div>
              </div>
            </div>
          </section>

          <!-- Field Objectives Section -->
          <section class="section">
            <div class="objectives-section">
              <h2>III. Ibigamijwe nk'Intego za Filidi - Twitegura Ijuru</h2>
              <div class="objectives-grid">
                <div class="objective-card">
                  <h3>01. IBITURANGA (ID YACU)</h3>
                  <p>- Umuco wo kwitegura Isabato mu ngo zacu no ku mibiri, no ku mitima.
- Gutangira no Gusoza Isabato ku Nsengero cg mu Bihande, no kwirinda kuvuga ibitari ngombwa.
- Urukundo rwa kivandimwe mu Matsinda no mu Bihande, uko dusuhuzanya.
- Akamenyero ko Gusoma no gufata mu mutwe iby’icyumweru.
- Urukundo rwa kivandimwe no gukunda umurimo aho gusabiriza.</p>
<h3>02. ISHURI RYO KU ISABATO NO KWIGA</h3>
                  <p>- Komande nyinshi ku gihe: Itorero ryose rigire Bible Fatwa (ibikenwe).
- Kutaburizamo iminota yo kwiga ku Isabato (ntitwe indaya zo kugera ku isaha).
- Kwiga 7 mu ngo n’abaziera (N.B: Twibuture imitwe itaboneka).</p>
                </div>
                
                <div class="objective-card">
                  <h3>03. IMIRONGO Y’ITORERO KU BUTO DUKESHA UMUGISHA</h3>
                  <p>
                    a) Ubukwe bwo Gikristo: Uko butegurwa mu ntamwe 4 z’ingenzi  
  - Imenyekanisha mu Karorero, Kubonana na Pasitori no mu Nama y’Ababyeyi, Gusaba, Gusaba no Gukwa.  
  - Gutegura gahunda z’ibikorwa (ubukwe bugira gahunda, si ibyo guhura gusa).  
  - Kubatsindagira abayoboye ubukwe: Kwiringira ubukwe bugufi mu joro – ubuto – ubushuti – gukorana abizera bashimiwa – nta bisindisha n’iz’akava – nta biyoma – ahasuku – ubuhiri – umugenzi.  
  - Ubukwe bwacu bushingiye koko ku bwa Yesu…
  b) Umubatizo, kwakirirwa no kubona certificat:  
  - Ababatizwa bagomba kuba bazi: Imana y’Itorero ribagambiriye; bakemezwa n’Itorero, barasengerwa, Pasitori cg Umukuru w’Itorero yabahagurikiye.  
  - Umukirisitu w’Umubatizo ni umunsi mukuru w’Itorero byagabwe, barabiziwe.  
  - Umubatizo ugera ari UMWIGISHWA (Akora); huhite hinjizwa muri ACMS.

c) Gushyigikira gufuye: Twitondere ubutinganyi n’ibihwamo bya Satani (Efe.6:11)  
  - Kwiringira ubuzima bw’abaye impfubyi, kandi kubaba hafi, no kubitaho.  
  - Duhamye yere kana kugira ubupfura by’umukristo wo mu bireke, twubaka izo nkunga by’ingirakamaro.

d) Gutorera no Kwezwa Abakozi batowe:  
  - Gusoma Ibidongori n’izindi nzira.

e) Ibirango by’Abazera: Gukurikirana Ibidongori n’izina rya Yesu  
  - Ni gahunda ikwiye kuko sumvira Ibidongori neza, si gusa yo gushubira.  
  - Bibe ibyawe: wo kwemera kugira uruhare, tubigaragaze imbere y’Itorero.  
  - Buri Torero/ Ndako, Itorero hagire Litre y’ababa bafite.

f) Ihumure Ryerets: Pasika y’Abo Kristo (Yoh.13:1-15)  
  - Buri gihande, abasenzi bagizwe kandi be kuganira nyuma kabo n’ese ak’abanyabyaha.  
  - Komeza igice cya Mwuka w’Urupfu rwo kuzuyoboka.
  Korari yitabire ibihe by’ihumuro ryawe (nta misemburo, ibihe bidasanzwe, ibihe bikomeye, icyumweru cyose nko mu mirimo zivugwaho.)
                  </p>
                </div>
                <div class="objective-card">
                  <h3>04. KWIRINDA MURI IY’ISI</h3>
                  <p>- Kwakira Abana: Indongori yitabweho: Gahunda ngufi, izwi, inogeje…
- Temperance: Twirinde ku mayobera y’isi yo kwirinda. By’umwihariko ibinyuranye:
  - Ibiyobyabwenge, Kwemera mu myenda ngo ukine, ibiruhisha byinshi, ubusinzi…

--- 

Niba ushaka ko ndibutsa igice runaka cyangwa nsobanura ibirimo, umbwira.</p>
<h3>05. Umutungo</h3>
                  <p>Kurema imishinga iciriritse y'iterambere. Kubaka inzu y'itima muri buri torero. Kwigisha iby'imitungo n'uburyo bwo kuyicunga.</p>
                <h3>06. Kubahira Imana Ahera Hayo</h3>
                  <p>Gusenga, gutanga Isabato, kwiyegurira Imana, kurushaho gutanga igihe n'impano byuzuye.</p>
                <h3>07. Amajambere y'Abizera</h3>
                  <p>Gufasha abashakanye, urubyiruko, abasheshe akanguhe n'abanyeshuri. Kwitoza gusenga no kwiga Bibiliya.</p>
                <h3>08. Abizera ku Murimo</h3>
                  <p>Kwigisha abandi, kwitabira ibikorwa by'itorero, gutanga Isabato, n'ivugabutumwa.</p>
                <h3>09. Ibisonga Byiza</h3>
                  <p>Kwigisha abayobozi gukorera Imana neza, kunoza ubuyobozi, gukomeza ubushishozi bushingiye kuri Bibiliya.</p>
                <h3>10. Itorero Risoma, Risenga</h3>
                  <p>Kwiga Bibiliya, amasengesho rusange, icyumweru cy'ububyutse, gahunda z'isengesho mu matsinda na GGG.</p>
               </div>
                  
              </div>
            </div>
          </section>

        </div>
      </main>

      <?php include('footer.php'); ?>
    </div>
    <?php include('aside.php'); ?>
  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>