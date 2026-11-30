@extends('layouts.public')
@section('titre', 'Reçu de demande de messe N° ' . $intention->recu_numero . ' — Paroisse Saint Vincent de Paul')

@section('content')
<style>
  .receipt-wrapper {
    max-width: 780px;
    margin: 2.5rem auto 4rem;
  }
  .receipt-card {
    background: #fff;
    border: 2px solid var(--or);
    border-radius: 1.25rem;
    box-shadow: 0 15px 40px -10px rgba(11, 27, 58, 0.15);
    overflow: hidden;
    position: relative;
  }
  .receipt-header {
    background: linear-gradient(135deg, var(--nuit-deep) 0%, var(--nuit) 60%, var(--archange) 100%);
    color: #fff;
    padding: 2.2rem 2rem 1.8rem;
    text-align: center;
    position: relative;
  }
  .receipt-logo {
    width: 76px;
    height: 76px;
    border-radius: 50%;
    border: 3px solid var(--or);
    object-fit: cover;
    box-shadow: 0 0 0 4px rgba(212, 169, 55, 0.25);
    margin-bottom: 0.75rem;
  }
  .receipt-parish-name {
    font-family: 'Cinzel', serif;
    font-size: 1.35rem;
    font-weight: 700;
    letter-spacing: 1px;
    margin-bottom: 0.2rem;
    color: #fff;
  }
  .receipt-title-badge {
    display: inline-block;
    background: var(--grad-or);
    color: var(--nuit);
    font-family: 'Cinzel', serif;
    font-weight: 800;
    font-size: 1rem;
    padding: 0.4rem 1.4rem;
    border-radius: 999px;
    margin-top: 0.8rem;
    letter-spacing: 1px;
  }
  .watermark {
    position: absolute;
    top: 55%;
    left: 50%;
    transform: translate(-50%, -50%) rotate(-25deg);
    font-size: 5rem;
    font-weight: 900;
    color: rgba(31, 138, 112, 0.05);
    text-transform: uppercase;
    letter-spacing: 10px;
    pointer-events: none;
    z-index: 1;
    white-space: nowrap;
  }
  .receipt-body {
    padding: 2.5rem;
    position: relative;
    z-index: 2;
  }
  .receipt-table th {
    color: var(--brume);
    font-weight: 600;
    font-size: 0.9rem;
    padding: 0.65rem 0.5rem;
    width: 38%;
  }
  .receipt-table td {
    color: var(--encre);
    font-weight: 600;
    font-size: 0.95rem;
    padding: 0.65rem 0.5rem;
  }
  .amount-box {
    background: linear-gradient(135deg, rgba(212, 169, 55, 0.1) 0%, rgba(242, 217, 138, 0.18) 100%);
    border: 1.5px solid var(--or);
    border-radius: 1rem;
    padding: 1.25rem;
    text-align: center;
    margin: 1.5rem 0;
  }
  .amount-val {
    font-size: 2.2rem;
    font-weight: 900;
    color: var(--nuit);
    font-family: 'Cinzel', serif;
  }
  .success-banner {
    background: #e9f6ee;
    border: 1px solid #b8dfc6;
    color: #1d5b34;
    border-radius: 1rem;
    padding: 1.25rem 1.5rem;
    margin-bottom: 1.75rem;
  }
  @media print {
    .site-nav, .mobile-nav-dock, footer.site-foot, .no-print {
      display: none !important;
    }
    body {
      background: #fff !important;
      padding: 0 !important;
    }
    .receipt-wrapper {
      margin: 0 !important;
      max-width: 100% !important;
    }
    .receipt-card {
      border: 1px solid #000 !important;
      box-shadow: none !important;
    }
  }
</style>

<div class="container receipt-wrapper">

  {{-- Bannière de confirmation --}}
  <div class="success-banner d-flex align-items-center gap-3 no-print">
    <div class="fs-1 text-success lh-1">
      <i class="bi bi-check-circle-fill"></i>
    </div>
    <div>
      <h4 class="h5 fw-bold mb-1">Votre demande d'intention de messe a été validée avec succès !</h4>
      <p class="small mb-0">
        Votre offrande a été confirmée par GeniusPay. Votre reçu officiel est prêt ci-dessous et votre intention sera confiée à la prière de la paroisse.
      </p>
    </div>
  </div>

  {{-- Carte du Reçu Officiel --}}
  <div class="receipt-card" id="printableReceipt">
    <div class="watermark">PAYÉ & VALIDÉ</div>

    <div class="receipt-header">
      <img src="{{ asset('images/saint-vincent-logo.jpg') }}" alt="Saint Vincent de Paul" class="receipt-logo">
      <div class="receipt-parish-name">PAROISSE SAINT VINCENT DE PAUL</div>
      <div class="small text-white-50 text-uppercase tracking-wider">Archidiocèse d'Abidjan • Abobo-Doumé</div>
      <div>
        <span class="receipt-title-badge">REÇU D'INTENTION DE MESSE EN LIGNE</span>
      </div>
    </div>

    <div class="receipt-body">
      <div class="d-flex justify-content-between align-items-center flex-wrap pb-3 mb-3 border-bottom">
        <div>
          <span class="text-muted small d-block">Numéro de reçu officiel :</span>
          <span class="h4 fw-bold text-primary mb-0 font-monospace">{{ $intention->recu_numero }}</span>
        </div>
        <div class="text-md-end mt-2 mt-md-0">
          <span class="badge bg-success px-3 py-2 fs-6">
            <i class="bi bi-check2-all me-1"></i> Offrande réglée (En ligne)
          </span>
          <div class="small text-muted mt-1">Date d'émission : {{ $intention->created_at->format('d/m/Y à H:i') }}</div>
        </div>
      </div>

      <table class="table table-borderless receipt-table mb-0">
        <tbody>
          <tr>
            <th><i class="bi bi-person me-2 text-warning"></i> Demandeur :</th>
            <td><strong class="fs-5">{{ $intention->demandeur }}</strong></td>
          </tr>
          @if($intention->telephone)
          <tr>
            <th><i class="bi bi-phone me-2 text-warning"></i> Téléphone :</th>
            <td>{{ $intention->telephone }}</td>
          </tr>
          @endif
          @if($intention->email)
          <tr>
            <th><i class="bi bi-envelope me-2 text-warning"></i> Email :</th>
            <td>{{ $intention->email }}</td>
          </tr>
          @endif
          <tr>
            <th><i class="bi bi-tag me-2 text-warning"></i> Type d'intention :</th>
            <td><span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">{{ $intention->type_libelle }}</span></td>
          </tr>
          <tr>
            <th class="align-top"><i class="bi bi-chat-heart me-2 text-warning"></i> Intention de prière :</th>
            <td class="text-wrap bg-light p-3 rounded-3" style="font-style: italic;">
              « {{ $intention->intention }} »
            </td>
          </tr>
          <tr>
            <th><i class="bi bi-calendar-event me-2 text-warning"></i> Date souhaitée :</th>
            <td><strong>{{ $intention->date_messe ? $intention->date_messe->format('d/m/Y') : '-' }}</strong></td>
          </tr>
          @if($intention->jour_messe_detaille)
          <tr>
            <th><i class="bi bi-clock me-2 text-warning"></i> Messe / Créneau :</th>
            <td>{{ $intention->jour_messe_detaille_libelle }}</td>
          </tr>
          @endif
          <tr>
            <th><i class="bi bi-credit-card me-2 text-warning"></i> Transaction GeniusPay :</th>
            <td>
              <span class="font-monospace text-muted">{{ $intention->paiement_reference ?? 'Paiement sécurisé GeniusPay' }}</span>
              @if($intention->paiement_methode)
                <span class="badge bg-secondary ms-1">{{ strtoupper($intention->paiement_methode) }}</span>
              @endif
            </td>
          </tr>
        </tbody>
      </table>

      {{-- Montant de l'offrande --}}
      <div class="amount-box">
        <div class="small text-muted text-uppercase fw-bold letter-spacing-1 mb-1">Montant total de l'offrande reçue</div>
        <div class="amount-val">{{ number_format($intention->offrande, 0, ',', ' ') }} <span class="fs-4 text-muted">FCFA</span></div>
        <div class="small text-success mt-1 fw-semibold"><i class="bi bi-shield-check"></i> Transaction enregistrée au registre des intentions paroissiales</div>
      </div>

      {{-- Pied du reçu --}}
      <div class="pt-3 border-top d-flex justify-content-between align-items-end flex-wrap gap-3">
        <div class="small text-muted" style="max-width: 400px">
          <em>« Que le Seigneur accueille favorablement cette intention par l'intercession de Saint Vincent de Paul, apôtre de la charité. »</em><br>
          <span style="font-size:0.75rem;">Ce reçu électronique certifie l'enregistrement officiel de votre intention pour la messe.</span>
        </div>
        <div class="text-end">
          <div class="small text-muted mb-2">Le Secrétariat Paroissial</div>
          <div class="d-inline-block border border-warning rounded p-2 text-center" style="background:#fffcf0; min-width: 130px;">
            <i class="bi bi-award-fill text-warning fs-3"></i>
            <div style="font-size:0.65rem; font-weight:700; color:var(--nuit)">SCEAU PAROISSIAL</div>
            <div style="font-size:0.6rem; color:#666">St Vincent Abobo Doumé</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Actions post-validation --}}
  <div class="d-flex flex-wrap justify-content-center gap-2 mt-4 no-print">
    <a href="{{ route('intentions.en-ligne.pdf', $intention->recu_token) }}" class="btn btn-primary btn-lg shadow-sm">
      <i class="bi bi-file-earmark-pdf-fill me-1"></i> Télécharger le reçu officiel (PDF)
    </a>
    <button type="button" onclick="window.print()" class="btn btn-outline-dark btn-lg">
      <i class="bi bi-printer-fill me-1"></i> Imprimer ce reçu
    </button>
    <a href="{{ route('intentions.en-ligne.create') }}" class="btn btn-outline-secondary btn-lg">
      <i class="bi bi-plus-circle me-1"></i> Nouvelle intention
    </a>
    <a href="{{ route('home') }}" class="btn btn-link text-decoration-none btn-lg">
      <i class="bi bi-house me-1"></i> Retour à l'accueil
    </a>
  </div>

</div>
@endsection
