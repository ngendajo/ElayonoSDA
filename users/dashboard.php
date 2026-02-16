<?php /* dashboard.php - Kinyarwanda version */ ?>
<!doctype html>
<html lang="rw">
<head>
  <meta charset="utf-8" />
  <title>Dashboard y’Abakoresha</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style>
    :root {
      --bg: #9ca0a9ff;
      --panel: #a8dbc6ff;
      --card: #eaeceeff;
      --muted: #27282aff;
      --text: #202123ff;
      --accent: #22c55e;
      --accent2: #dfe2e8ff;
      --accent3: #f59e0b;
      --ring: #797e85ff;
    }
    *{box-sizing:border-box}
    body{margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Helvetica,Arial,sans-serif;background:linear-gradient(180deg,#0b1220,#0f172a 40%);}
    header{padding:24px 16px;color:var(--text);border-bottom:1px solid var(--ring);background:linear-gradient(180deg,#0b1220,#0f172a);    background: linear-gradient(180deg, #aec2e9, #4a505f);
    border-radius: 20px;}
    .wrap{max-width:1100px;margin:0 auto;border-radius: 20px;}
    h1{margin:0;font-size: clamp(22px, 3vw, 30px)}
    .sub{color:var(--muted);margin-top:6px}

    .grid{display:grid;gap:14px;padding:18px 16px}
    @media (min-width:720px){ .grid{grid-template-columns:repeat(12,1fr)} }

    .card{grid-column: span 12;background:var(--card);border:1px solid var(--ring);border-radius:16px;padding:16px;color:var(--text);box-shadow:0 10px 30px rgba(0,0,0,.2)}
    .kpi{display:flex;align-items:center;justify-content:space-between}
    .kpi h2{margin:0;font-size:14px;color:var(--muted);font-weight:600}
    .kpi .num{font-size:28px;font-weight:800;letter-spacing:.5px}
    .pill{display:inline-block;padding:2px 10px;border:1px solid var(--ring);border-radius:999px;color:var(--muted);font-size:12px}

    .card.k1{grid-column: span 12}
    .card.k2,.card.k3,.card.k4,.card.k5{grid-column: span 12}
    @media (min-width:720px){
      .card.k1{grid-column: span 12}
      .card.k2,.card.k3,.card.k4,.card.k5{grid-column: span 3}
    }

    table{width:100%;border-collapse:collapse;margin-top:8px}
    th,td{padding:10px 12px;border-bottom:1px solid var(--ring);color:var(--text)}
    th{color:var(--muted);text-align:left;font-size:12px;letter-spacing:.4px;text-transform:uppercase}

    .panel{grid-column: span 12}
    @media (min-width:720px){
      .panel.left{grid-column: span 7}
      .panel.right{grid-column: span 5}
    }

    .legend{display:flex;gap:10px;flex-wrap:wrap;margin:8px 0}
    .dot{width:10px;height:10px;border-radius:50%;display:inline-block;margin-right:6px;border:1px solid #0003}
    .muted{color:var(--muted)}
    canvas{width:100%;height:320px;border-radius:12px;background:var(--panel);border:1px solid var(--ring)}
    footer{color:var(--muted);text-align:center;padding:16px 0 30px}
  </style>
</head>
<body>
  <header>
    <div class="wrap">
      <h1>Dashboard y’Abizera</h1>
      <div class="sub">Igaragaza amakuru rusange y’abizara hakurikijwe <b>Babaye abizera</b>.</div>
    </div>
  </header>

  <main class="wrap grid" id="app">
    <section class="card k1">
      <div class="kpi">
        <h2>Umubare Wose w’Abizera</h2>
        <div class="num" id="totalUsers">—</div>
      </div>
      <div class="legend muted" id="quickMeta">Harimo gutegurwa...</div>
    </section>

    <section class="card k2"><div class="kpi"><h2>Imiterere A</h2><div class="num">—</div></div></section>
    <section class="card k3"><div class="kpi"><h2>Imiterere B</h2><div class="num">—</div></div></section>
    <section class="card k4"><div class="kpi"><h2>Imiterere C</h2><div class="num">—</div></div></section>
    <section class="card k5"><div class="kpi"><h2>Izindi</h2><div class="num">—</div></div></section>

    <section class="card panel left">
      <h2 class="muted" style="margin:0 0 8px">Abakoresha hakurikijwe Imiterere (Status)</h2>
      <canvas id="barChart" width="700" height="320"></canvas>
      <table id="statusTable">
        <thead><tr><th>Imiterere</th><th>Umubare</th><th>Igipimo (%)</th></tr></thead>
        <tbody></tbody>
      </table>
    </section>

    <section class="card panel right">
      <h2 class="muted" style="margin:0 0 8px">Igaragaza mu ishusho (Donut)</h2>
      <div class="legend" id="legend"></div>
      <canvas id="donut" width="500" height="500"></canvas>
    </section>
  </main>

<script>
(async function () {
  const res = await fetch('./status_counts.php');
  const data = await res.json();

  const total = data.total || 0;
  document.getElementById('totalUsers').textContent = total.toLocaleString();

  const elders = data.extra?.elders ?? 0;
  const nonElders = data.extra?.non_elders ?? 0;
  const ut = (data.user_types||[]).map(t => `${t.user_type ?? 'Itazwi'}: ${t.cnt}`).join(' • ');
  document.getElementById('quickMeta').textContent =
    `Abakuru B' itorero: ${elders} • Abasigaye: ${nonElders}${ut ? ' • ' + ut : ''}`;

  const palette = ['#22c55e','#3b82f6','#f59e0b','#ef4444','#8b5cf6','#14b8a6','#eab308','#f97316','#06b6d4','#a3e635'];
  const statuses = (data.statuses || []).sort((a,b)=>b.count-a.count);
  const kpiCards = Array.from(document.querySelectorAll('.k2,.k3,.k4,.k5'));
  kpiCards.forEach((card, i) => {
    const row = statuses[i] || {label:'—',count:0};
    card.querySelector('h2').textContent = row.label;
    card.querySelector('.num').textContent = row.count.toLocaleString();
  });

  const tbody = document.querySelector('#statusTable tbody');
  tbody.innerHTML = '';
  statuses.forEach((s, i) => {
    const tr = document.createElement('tr');
    const pct = total ? ((s.count/total)*100) : 0;
    tr.innerHTML = `
      <td><span class="dot" style="background:${palette[i%palette.length]}"></span>${s.label}</td>
      <td>${s.count.toLocaleString()}</td>
      <td>${pct.toFixed(1)}%</td>`;
    tbody.appendChild(tr);
  });

  drawBars('barChart', statuses.map(s=>s.label), statuses.map(s=>s.count), palette);
  drawDonut('donut', statuses, palette, total);

  function drawBars(canvasId, labels, values, colors){
    const c = document.getElementById(canvasId);
    const ctx = c.getContext('2d');
    ctx.clearRect(0,0,c.width,c.height);
    const padding = 40, base = c.height - padding;
    const max = Math.max(...values, 1);
    const barW = (c.width - padding*2) / (values.length || 1) * 0.7;
    const gap = (c.width - padding*2) / (values.length || 1) * 0.3;

    ctx.font = '12px system-ui';
    ctx.fillStyle = '#94a3b8';
    ctx.beginPath();
    ctx.moveTo(padding, padding/2);
    ctx.lineTo(padding, base);
    ctx.lineTo(c.width - padding/2, base);
    ctx.strokeStyle = '#334155';
    ctx.lineWidth = 1;
    ctx.stroke();

    values.forEach((v, i) => {
      const x = padding + i*(barW+gap) + gap/2;
      const h = (v/max) * (base - padding);
      const y = base - h;
      ctx.fillStyle = colors[i % colors.length];
      ctx.fillRect(x, y, barW, h);
      ctx.fillStyle = '#e5e7eb';
      ctx.textAlign = 'center';
      ctx.fillText(v, x + barW/2, y - 6);
      ctx.fillStyle = '#94a3b8';
      ctx.save();
      ctx.translate(x + barW/2, base + 12);
      ctx.rotate(-Math.PI/12);
      ctx.fillText(labels[i], 0, 14);
      ctx.restore();
    });
  }

  function drawDonut(canvasId, rows, colors, totalCount){
    const c = document.getElementById(canvasId);
    const ctx = c.getContext('2d');
    ctx.clearRect(0,0,c.width,c.height);
    const cx = c.width/2, cy = c.height/2, r = Math.min(cx,cy) - 20;
    const inner = r * 0.6;

    let start = -Math.PI/2;
    rows.forEach((rrow, i) => {
      const pct = totalCount ? (rrow.count/totalCount) : 0;
      const angle = pct * Math.PI*2;
      ctx.beginPath();
      ctx.moveTo(cx, cy);
      ctx.arc(cx, cy, r, start, start + angle);
      ctx.closePath();
      ctx.fillStyle = colors[i % colors.length];
      ctx.fill();
      start += angle;
    });

    ctx.globalCompositeOperation = 'destination-out';
    ctx.beginPath();
    ctx.arc(cx, cy, inner, 0, Math.PI*2);
    ctx.fill();
    ctx.globalCompositeOperation = 'source-over';

    ctx.fillStyle = '#e5e7eb';
    ctx.font = 'bold 20px system-ui';
    ctx.textAlign = 'center';
    ctx.fillText('Bose hamwe', cx, cy - 8);
    ctx.font = 'bold 26px system-ui';
    ctx.fillText((totalCount||0).toLocaleString(), cx, cy + 24);

    const legend = document.getElementById('legend');
    legend.innerHTML = '';
    rows.forEach((rrow, i) => {
      const pill = document.createElement('div');
      pill.className = 'pill';
      pill.innerHTML = `<span class="dot" style="background:${colors[i%colors.length]}"></span>${rrow.label} — ${rrow.count}`;
      legend.appendChild(pill);
    });
  }
})();
</script>
</body>
</html>
