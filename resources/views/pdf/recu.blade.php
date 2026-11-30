<!doctype html>
<html lang=fr>
<head>
<meta charset=utf-8>
<style>
  body {
    font-family: DejaVu Sans, sans-serif;
    font-size: 12px;
    color: #222;
  }
  .c {
    text-align: center;
  }
  h1 {
    color: #7A1515;
    letter-spacing: 2px;
    font-size: 20px;
    margin: 8px 0;
  }
  .logo {
    max-width: 80px;
    height: auto;
    display: block;
    margin: 0 auto 10px;
    border-radius: 50%;
    border: 3px solid #C59B27;
  }
  .info {
    margin: 20px 0;
    padding: 15px;
    background: #FAF7F0;
    border-left: 4px solid #7A1515;
    border-radius: 4px;
  }
  .info p {
    margin: 6px 0;
  }
  .total {
    font-size: 18px;
    font-weight: bold;
    color: #7A1515;
    margin-top: 25px;
  }
  .footer {
    margin-top: 45px;
    font-size: 10px;
    color: #666;
    border-top: 1px solid #E6E1D3;
    padding-top: 10px;
  }
</style>
</head>
<body>
<div class=c>
  <img src={{ public_path('images/saint-vincent-logo.jpg') }} class=logo alt=Saint Vincent de Paul>
  <div style=font-size: 11px; font-weight: bold; color: #7A1515; letter-spacing: 1.5px; text-transform: uppercase;>DIOCÈSE DE YOPOUGON</div>
  <strong style=font-size: 14px; color: #1a1a1a;>PAROISSE SAINT VINCENT DE PAUL D'ABOBO DOUMÉ</strong>
  <h1>REÇU {{  }}</h1>
</div>

<div class=info>
  <p><strong>Numéro de reçu :</strong> {{  }}</p>
  <p><strong>Date :</strong> {{ \Carbon\Carbon::parse()->format('d/m/Y') }}</p>
  <p><strong>Reçu de :</strong> {{  }}</p>
  <p><strong>Motif :</strong> {{  }}</p>
</div>

<div class=c total>
  Montant : {{ number_format(, 0, ',', ' ') }} FCFA
</div>

<div class=c footer>
  « Tout ce que vous faites, faites-le avec charité » &bull; Reçu édité le {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}
</div>
</body>
</html>
