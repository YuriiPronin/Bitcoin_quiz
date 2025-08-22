<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  header('Content-Type: application/json; charset=utf-8');
  echo json_encode(['ok' => true]);
  exit;
}

setcookie('quiz_passed', 'true', time() + 60*60*24*30, '/', '', false, true);
?>
<!doctype html>
<html lang="uk">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Дякуємо — Bitcoin Canada</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Gothic+A1:wght@400;500;700&display=swap" rel="stylesheet">

  <style>
    :root{
      --bg0:#000;
      --bg1:#0D0D0D;
      --bg2:#4C4C4C;
      --gold1:#DEBF6C;
      --gold2:#4E3A00;
      --text:#fff;
      --muted:#C9C9C9;
      --ok:#19C37D;
      --card-w: min(720px, 92vw);
      --radius: 18px;
      --shadow: 0 20px 70px rgba(0,0,0,.45);
    }

    * { box-sizing: border-box; }
    html, body { height: 100%; }
    body{
      margin:0;
      font-family: "Gothic A1", system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
      color: var(--text);
      background:
        linear-gradient(135deg, var(--bg0) 0%, var(--bg1) 52%, var(--bg2) 100%);
      display:flex;
      align-items:center;
      justify-content:center;
      padding: 32px 16px;
    }

    .wrap{
      width: var(--card-w);
      border-radius: var(--radius);
      position: relative;
      overflow: hidden;
      box-shadow: var(--shadow);
      border: 1px solid rgba(222,191,108,.25);
      background:
        radial-gradient(1200px 500px at 110% -20%, rgba(222,191,108,.08), transparent 60%),
        linear-gradient(180deg, rgba(255,255,255,.05), rgba(255,255,255,0));
      backdrop-filter: blur(3px);
    }

    .wrap::after{
      content:"";
      position:absolute; inset:0;
      background: linear-gradient(135deg, rgba(78,58,0,.25) 0%, rgba(222,191,108,.12) 100%);
      mix-blend-mode: screen;
      pointer-events:none;
    }

    .card{
      position: relative; z-index: 1;
      padding: clamp(20px, 4vw, 36px);
      display:grid;
      gap: 18px;
      text-align:center;
    }

    .logo{
      height: 28px;
      width: auto;
      margin: 0 auto 4px;
      opacity:.95;
    }

    .badge{
      display:inline-flex; align-items:center; gap:10px;
      margin: 8px auto 0;
      padding: 8px 12px;
      border-radius: 999px;
      background: rgba(25,195,125,.12);
      color: var(--ok);
      font-weight: 600;
      font-size: 13px;
      border: 1px solid rgba(25,195,125,.3);
    }
    .check{
      width:16px; height:16px; display:inline-block;
      border-radius:50%;
      background: var(--ok);
      box-shadow: 0 0 0 4px rgba(25,195,125,.2);
      position:relative;
    }
    .check::after{
      content:"";
      position:absolute; left:4px; top:2px;
      width:7px; height:10px;
      border:2px solid #0a2;
      border-top:0; border-left:0;
      transform: rotate(45deg);
      border-color:#fff;
    }

    h1{
      margin: 6px 0 0;
      font-size: clamp(22px, 3.2vw, 34px);
      line-height: 1.15;
      letter-spacing: .2px;
      font-weight: 700;
      text-shadow: 0 2px 18px rgba(0,0,0,.35);
    }

    p.lead{
      color: var(--muted);
      margin: 4px auto 0;
      max-width: 56ch;
      line-height: 1.5;
      font-size: clamp(14px, 1.8vw, 16px);
    }

    .cookie{
      margin-top: 4px;
      font-size: 12px;
      color: #BDBDBD;
      opacity:.9;
    }

    .cta{
      margin-top: 10px;
      display:inline-flex;
      align-items:center;
      gap:10px;
      padding: 12px 18px;
      border-radius: 12px;
      border: 1px solid rgba(222,191,108,.35);
      background: linear-gradient(135deg, var(--gold2) 0%, var(--gold1) 100%);
      color:#1b1b1b;
      font-weight: 700;
      letter-spacing:.2px;
      text-decoration:none;
      transition: transform .12s ease, box-shadow .12s ease, filter .12s ease;
      box-shadow: 0 8px 28px rgba(222,191,108,.18);
    }
    .cta:hover{ transform: translateY(-1px); filter: brightness(1.02); }
    .cta:active{ transform: translateY(0); filter: brightness(.97); }

    .row{
      display:grid;
      grid-template-columns: 1fr;
      gap: 16px;
      align-items:center;
    }
    @media (min-width: 720px){
      .row{
        grid-template-columns: 72px 1fr;
        text-align: left;
      }
      .logo{ margin: 0; }
      .badge{ margin-left: 0; }
    }

    .foot{
      margin-top: 8px;
      font-size: 11px;
      color: #a9a9a9;
      text-align: center;
      opacity:.8;
    }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="card">
      <div class="row">
        <img src="images/Logo.svg" alt="Bitcoin Canada logo" class="logo">

        <div>
          <div class="badge"><span class="check"></span> Request received</div>
          <h1>Дякуємо! Заявку отримано</h1>
          <p class="lead">
            Наш фахівець зв’яжеться з вами найближчим часом, щоб допомогти з першим входом і відповісти на питання.
          </p>
          <p class="cookie">Cookie <code>quiz_passed=true</code> встановлено на 30 днів.</p>

          <a class="cta" href="./">
            ← Повернутися на головну
          </a>
        </div>
      </div>

      <div class="foot">© <?php echo date('Y'); ?> Bitcoin Canada. All rights reserved.</div>
    </div>
  </div>
</body>
</html>
