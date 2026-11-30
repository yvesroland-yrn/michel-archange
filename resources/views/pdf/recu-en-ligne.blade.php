<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<style>
  body {
    font-family: DejaVu Sans, sans-serif;
    font-size: 11px;
    color: #1e293b;
    margin: 0;
    padding: 20px;
  }
  .border-box {
    border: 2px solid #D4A937;
    padding: 25px;
    border-radius: 8px;
  }
  .header {
    text-align: center;
    border-bottom: 2px solid #D4A937;
    padding-bottom: 15px;
    margin-bottom: 20px;
  }
  .logo {
    max-width: 70px;
    height: auto;
    margin-bottom: 8px;
    border-radius: 50%;
  }
  .parish-title {
    font-size: 14px;
    font-weight: bold;
    color: #0B1B3A;
    letter-spacing: 1px;
  }
  .sub-title {
    font-size: 9px;
    color: #64748b;
    text-transform: uppercase;
    margin-top: 3px;
  }
  .doc-title {
    font-size: 16px;
    font-weight: bold;
    color: #0B1B3A;
    margin-top: 12px;
    letter-spacing: 1.5px;
  }
  .doc-number {
    font-size: 13px;
    font-weight: bold;
    color: #2748B8;
    margin-top: 5px;
  }
  .info-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
  }
  .info-table th {
    text-align: left;
    width: 32%;
    padding: 8px 10px;
    color: #475569;
    font-weight: bold;
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
  }
  .info-table td {
    padding: 8px 10px;
    color: #0f172a;
    border-bottom: 1px solid #e2e8f0;
  }
  .intention-text {
    background: #f1f5f9;
    padding: 10px;
    border-left: 3px solid #D4A937;
    font-style: italic;
    margin-top: 5px;
  }
  .amount-card {
    margin-top: 25px;
    background: #fefce8;
    border: 1px solid #fef08a;
    padding: 15px;
    text-align: center;
    border-radius: 6px;
  }
  .amount-title {
    font-size: 10px;
    color: #854d0e;
    text-transform: uppercase;
    font-weight: bold;
  }
  .amount-value {
    font-size: 20px;
    font-weight: bold;
    color: #0B1B3A;
    margin-top: 4px;
  }
  .footer {
    margin-top: 35px;
    padding-top: 15px;
    border-top: 1px dashed #cbd5e1;
    font-size: 9px;
    color: #64748b;
  }
  .stamp-box {
    float: right;
    width: 140px;
    border: 1px solid #D4A937;
    padding: 8px;
    text-align: center;
    border-radius: 4px;
    background: #fffcf0;
    color: #0B1B3A;
  }
  .stamp-title {
    font-weight: bold;
    font-size: 9px;
  }
</style>
</head>
<body>
<div class="border-box">

  <div class="header">
    @if($logoSrc)
      <img src="{{ $logoSrc }}" class="logo" alt="Saint Vincent de Paul"><br>
    @endif
    <div class="parish-title">PAROISSE SAINT VINCENT DE PAUL D'ABOBO DOUMÉ</div>
    <div class="sub-title">Archidiocèse d'Abidjan • Abobo-Doumé</div>
    <div class="doc-title">REÇU D'INTENTION DE MESSE EN LIGNE</div>
    <div class="doc-number">N° {{ $intention->recu_numero }}</div>
  </div>

  <table class="info-table">
    <tr>
      <th>Date d'émission :</th>
      <td>{{ $intention->created_at->format('d/m/Y à H:i') }}</td>
    </tr>
    <tr>
      <th>Reçu de (Demandeur) :</th>
      <td><strong>{{ $intention->demandeur }}</strong></td>
    </tr>
    @if($intention->telephone)
    <tr>
      <th>Téléphone :</th>
      <td>{{ $intention->telephone }}</td>
    </tr>
    @endif
    @if($intention->email)
    <tr>
      <th>Email :</th>
      <td>{{ $intention->email }}</td>
    </tr>
    @endif
    <tr>
      <th>Type d'intention :</th>
      <td><strong>{{ $intention->type_libelle }}</strong></td>
    </tr>
    <tr>
      <th>Intention de prière :</th>
      <td>
        <div class="intention-text">« {{ $intention->intention }} »</div>
      </td>
    </tr>
    <tr>
      <th>Date souhaitée :</th>
      <td><strong>{{ $intention->date_messe ? $intention->date_messe->format('d/m/Y') : '-' }}</strong></td>
    </tr>
    @if($intention->jour_messe_detaille)
    <tr>
      <th>Créneau / Messe :</th>
      <td>{{ $intention->jour_messe_detaille_libelle }}</td>
    </tr>
    @endif
    <tr>
      <th>Statut du règlement :</th>
      <td>
        <strong>PAYÉ EN LIGNE (GeniusPay)</strong>
        @if($intention->paiement_reference)
          <br><small style="color:#64748b">Réf transaction : {{ $intention->paiement_reference }}</small>
        @endif
        @if($intention->paiement_methode)
          • <small style="color:#64748b">Mode : {{ strtoupper($intention->paiement_methode) }}</small>
        @endif
      </td>
    </tr>
  </table>

  <div class="amount-card">
    <div class="amount-title">Montant de l'offrande reçue</div>
    <div class="amount-value">{{ number_format($intention->offrande, 0, ',', ' ') }} FCFA</div>
  </div>

  <div class="footer">
    <div class="stamp-box">
      <div class="stamp-title">SCEAU PAROISSIAL</div>
      <div style="font-size:8px; margin-top:2px;">Paroisse St Vincent Abobo Doumé</div>
      <div style="font-size:7px; color:#16a34a; margin-top:4px; font-weight:bold;">PAYÉ EN LIGNE</div>
    </div>
    <div style="width: 60%; float: left;">
      <p style="margin: 0 0 4px 0;"><em>« Que le Seigneur accueille cette intention et comble son serviteur de Ses grâces. »</em></p>
      <p style="margin: 0; font-size: 8px;">Document officiel généré électroniquement le {{ now()->format('d/m/Y H:i') }}.</p>
    </div>
    <div style="clear: both;"></div>
  </div>

</div>
</body>
</html>
