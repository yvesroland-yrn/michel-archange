@extends('layouts.public')
@section('titre', 'Demande d\'intention de messe en ligne — Paroisse Saint Vincent de Paul d\'Abobo Doumé')

@section('content')
<style>
  .intention-hero {
    background: var(--grad-ciel);
    color: #fff;
    padding: 3.5rem 1rem 3rem;
    text-align: center;
    position: relative;
  }
  .intention-hero .badge-spiritual {
    background: rgba(212, 169, 55, 0.2);
    border: 1px solid var(--or);
    color: var(--or-clair);
    padding: 0.4rem 1rem;
    border-radius: 999px;
    font-size: 0.85rem;
    letter-spacing: 1px;
    text-transform: uppercase;
    font-weight: 600;
  }
  .intention-hero h1 {
    font-size: clamp(1.8rem, 3.5vw, 2.6rem);
    font-weight: 700;
    margin-top: 1rem;
    margin-bottom: 0.6rem;
    color: #fff;
  }
  .intention-card {
    background: #fff;
    border-radius: 1.25rem;
    border: 1px solid var(--parchemin);
    box-shadow: 0 15px 35px -10px rgba(11, 27, 58, 0.12);
    margin-top: -2rem;
    position: relative;
    z-index: 10;
    overflow: hidden;
  }
  .form-section-title {
    font-family: 'Cinzel', serif;
    font-size: 1.15rem;
    font-weight: 700;
    color: var(--nuit);
    display: flex;
    align-items: center;
    gap: 0.6rem;
    padding-bottom: 0.6rem;
    border-bottom: 2px solid var(--parchemin);
    margin-bottom: 1.25rem;
  }
  .form-section-title i {
    color: var(--or);
    font-size: 1.3rem;
  }
  .type-option-card {
    border: 2px solid var(--parchemin);
    border-radius: 0.85rem;
    padding: 1rem;
    cursor: pointer;
    transition: all 0.25s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
    text-align: center;
    background: #fff;
  }
  .type-option-card:hover {
    border-color: var(--or);
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(212, 169, 55, 0.15);
  }
  .type-option-input:checked + .type-option-card {
    border-color: var(--or);
    background: linear-gradient(135deg, rgba(212, 169, 55, 0.08) 0%, rgba(242, 217, 138, 0.15) 100%);
    box-shadow: 0 0 0 1px var(--or);
  }
  .offrande-btn {
    border: 2px solid var(--parchemin);
    background: #fff;
    color: var(--encre);
    font-weight: 700;
    font-size: 1.05rem;
    border-radius: 0.75rem;
    padding: 0.75rem 1rem;
    cursor: pointer;
    transition: all 0.2s ease;
    text-align: center;
    width: 100%;
  }
  .offrande-btn:hover {
    border-color: var(--or);
    color: var(--archange);
  }
  .offrande-btn.active {
    background: var(--nuit);
    color: var(--or-clair);
    border-color: var(--nuit);
    box-shadow: 0 4px 12px rgba(11, 27, 58, 0.25);
  }
  .payment-partner-badge {
    background: #f8fafc;
    border: 1px dashed #cbd5e1;
    border-radius: 0.85rem;
    padding: 1.25rem;
  }
  .brand-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #fff;
    border: 1px solid #e2e8f0;
    padding: 5px 12px;
    border-radius: 999px;
    font-size: 0.8rem;
    font-weight: 600;
    color: #475569;
  }
</style>

<div class="intention-hero">
  <div class="container" style="max-width: 900px">
    <span class="badge-spiritual"><i class="bi bi-heart-fill text-danger me-1"></i> Paroisse Saint Vincent de Paul d'Abobo Doumé</span>
    <h1>Demande d'Intention de Messe en Ligne</h1>
    <p class="lead text-white-50 mb-0" style="font-size:1.05rem; max-width:640px; margin:0 auto">
      Confiez vos prières, vos actions de grâce et le repos de vos défunts au Seigneur depuis chez vous, en toute simplicité et sécurité.
    </p>
  </div>
</div>

<div class="container mb-5" style="max-width: 860px">
  <div class="intention-card p-4 p-md-5">

    @if(session('error'))
      <div class="alert alert-danger d-flex align-items-center mb-4" role="alert">
        <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
        <div>{{ session('error') }}</div>
      </div>
    @endif

    @if($errors->any())
      <div class="alert alert-danger mb-4">
        <h6 class="fw-bold mb-2"><i class="bi bi-x-circle me-1"></i> Veuillez corriger les erreurs suivantes :</h6>
        <ul class="mb-0 ps-3">
          @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="{{ route('intentions.en-ligne.store') }}" id="formIntention">
      @csrf

      {{-- Section 1 : Demandeur --}}
      <div class="mb-4">
        <div class="form-section-title">
          <i class="bi bi-person-lines-fill"></i>
          <span>1. Vos coordonnées</span>
        </div>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label fw-semibold" for="demandeur">Nom et prénom(s) du demandeur <span class="text-danger">*</span></label>
            <input type="text" name="demandeur" id="demandeur" class="form-control @error('demandeur') is-invalid @enderror" value="{{ old('demandeur') }}" placeholder="Ex: Marie-Chantal Kouassi" required>
            <div class="form-text">Nom de la personne qui offre la messe.</div>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold" for="telephone">Numéro de téléphone (Mobile Money) <span class="text-danger">*</span></label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-phone"></i></span>
              <input type="tel" name="telephone" id="telephone" class="form-control @error('telephone') is-invalid @enderror" value="{{ old('telephone') }}" placeholder="Ex: 07 00 00 00 00" required>
            </div>
            <div class="form-text">Ce numéro sera utilisé pour le paiement et le suivi de votre intention.</div>
          </div>
          <div class="col-12">
            <label class="form-label fw-semibold" for="email">Adresse email (recommandée)</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-envelope"></i></span>
              <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="Ex: marie@exemple.ci">
            </div>
            <div class="form-text">Pour recevoir une copie de votre reçu officiel directement par courriel.</div>
          </div>
        </div>
      </div>

      {{-- Section 2 : Intention de messe --}}
      <div class="mb-4">
        <div class="form-section-title">
          <i class="bi bi-heart-pulse-fill"></i>
          <span>2. Votre intention de prière</span>
        </div>

        <label class="form-label fw-semibold d-block mb-2">Type d'intention <span class="text-danger">*</span></label>
        <div class="row g-3 mb-3">
          <div class="col-md-4">
            <input type="radio" class="btn-check type-option-input" name="type" id="type_action_grace" value="action_grace" {{ old('type', 'action_grace') === 'action_grace' ? 'checked' : '' }} required>
            <label class="type-option-card text-center" for="type_action_grace">
              <div class="fs-1 mb-2 text-primary"><i class="fa-solid fa-hands-praying"></i></div>
              <strong class="text-dark">Action de grâce</strong>
              <small class="text-muted mt-1">Remerciements, anniversaire, santé, réussite, bénédictions</small>
            </label>
          </div>
          <div class="col-md-4">
            <input type="radio" class="btn-check type-option-input" name="type" id="type_repos_eternel" value="repos_eternel" {{ old('type') === 'repos_eternel' ? 'checked' : '' }}>
            <label class="type-option-card text-center" for="type_repos_eternel">
              <div class="fs-1 mb-2 text-dark"><i class="fa-solid fa-cross"></i></div>
              <strong class="text-dark">Repos éternel</strong>
              <small class="text-muted mt-1">Pour le repos de l'âme d'un défunt, suffrage des âmes</small>
            </label>
          </div>
          <div class="col-md-4">
            <input type="radio" class="btn-check type-option-input" name="type" id="type_autre" value="autre" {{ old('type') === 'autre' ? 'checked' : '' }}>
            <label class="type-option-card text-center" for="type_autre">
              <div class="fs-1 mb-2 text-info"><i class="fa-solid fa-dove"></i></div>
              <strong class="text-dark">Autre demande</strong>
              <small class="text-muted mt-1">Guérison, réconciliation, paix, intention particulière</small>
            </label>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold" for="intention">Contenu de l'intention de messe <span class="text-danger">*</span></label>
          <textarea name="intention" id="intention" rows="3" class="form-control @error('intention') is-invalid @enderror" placeholder="Ex: En action de grâce pour une bénédiction reçue, pour la santé et la paix dans la famille, ou pour le repos de l'âme de..." required>{{ old('intention') }}</textarea>
          <div class="form-text">Ce texte sera confié au célébrant et à la communauté chrétienne.</div>
        </div>

        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label fw-semibold" for="date_messe">Date souhaitée pour la messe <span class="text-danger">*</span></label>
            <input type="date" name="date_messe" id="date_messe" class="form-control @error('date_messe') is-invalid @enderror" value="{{ old('date_messe', date('Y-m-d', strtotime('+1 day'))) }}" min="{{ date('Y-m-d') }}" required>
            <div class="form-text">Indiquez la date à laquelle vous aimeriez que la messe soit célébrée.</div>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold" for="jour_messe_detaille">Messe / Créneau préféré</label>
            <select name="jour_messe_detaille" id="jour_messe_detaille" class="form-select @error('jour_messe_detaille') is-invalid @enderror">
              <option value="">Sélection automatique lors du tirage paroissial</option>
              @foreach($creneaux as $cle => $libelle)
                <option value="{{ $cle }}" {{ old('jour_messe_detaille') === $cle ? 'selected' : '' }}>{{ $libelle }}</option>
              @endforeach
            </select>
            <div class="form-text">La paroisse organise un tirage hebdomadaire pour répartir les intentions.</div>
          </div>
        </div>
      </div>

      {{-- Section 3 : Offrande de messe --}}
      <div class="mb-4">
        <div class="form-section-title">
          <i class="bi bi-cash-coin"></i>
          <span>3. Offrande de messe</span>
        </div>

        <p class="text-muted small mb-3">
          L'offrande de messe est un geste de partage et de communion avec les prêtres et la vie de la paroisse. L'offrande minimale recommandée est de <strong>3 000 FCFA</strong>.
        </p>

        <label class="form-label fw-semibold">Choisissez le montant de votre offrande</label>
        <div class="row g-2 mb-3">
          <div class="col-6 col-md-4 col-lg">
            <button type="button" class="offrande-btn active" data-amount="3000">3 000 FCFA</button>
          </div>
          <div class="col-6 col-md-4 col-lg">
            <button type="button" class="offrande-btn" data-amount="6000">6 000 FCFA</button>
          </div>
          <div class="col-6 col-md-4 col-lg">
            <button type="button" class="offrande-btn" data-amount="9000">9 000 FCFA</button>
          </div>
          <div class="col-6 col-md-6 col-lg">
            <button type="button" class="offrande-btn" data-amount="12000">12 000 FCFA</button>
          </div>
          <div class="col-6 col-md-6 col-lg">
            <button type="button" class="offrande-btn" data-amount="15000">15 000 FCFA</button>
          </div>
        </div>

        <div class="mb-2">
          <label class="form-label small fw-semibold text-muted" for="offrande">Montant personnalisé (FCFA) :</label>
          <div class="input-group">
            <input type="number" name="offrande" id="offrande" class="form-control form-control-lg fw-bold text-primary @error('offrande') is-invalid @enderror" value="{{ old('offrande', 3000) }}" min="3000" step="500" required>
            <span class="input-group-text fw-bold">FCFA (XOF)</span>
          </div>
          <div class="form-text">Montant minimum : 3 000 FCFA.</div>
        </div>
      </div>

      {{-- Section 4 : GeniusPay & Validation --}}
      <div class="mb-4">
        <div class="payment-partner-badge">
          <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
            <div class="d-flex align-items-center gap-2">
              <i class="bi bi-shield-fill-check text-success fs-4"></i>
              <strong>Paiement en ligne sécurisé via GeniusPay</strong>
            </div>
            <span class="badge bg-success-subtle text-success border border-success-subtle">Certifié & Sécurisé</span>
          </div>
          <p class="text-muted small mb-2">
            Réglez instantanément avec votre compte mobile ou votre carte bancaire :
          </p>
          <div class="d-flex flex-wrap gap-2">
            <span class="brand-chip"><i class="bi bi-phone text-primary"></i> Wave</span>
            <span class="brand-chip"><i class="bi bi-phone text-warning"></i> Orange Money</span>
            <span class="brand-chip"><i class="bi bi-phone text-warning"></i> MTN MoMo</span>
            <span class="brand-chip"><i class="bi bi-phone text-primary"></i> Moov Money</span>
            <span class="brand-chip"><i class="bi bi-credit-card-2-front text-dark"></i> Carte bancaire (Visa, Mastercard)</span>
          </div>
        </div>
      </div>

      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-gold btn-lg py-3 fw-bold fs-5 shadow" id="btnSubmit">
          <i class="bi bi-lock-fill me-2"></i> Valider et Payer l'offrande (<span id="btnMontantDisplay">3 000</span> FCFA)
        </button>
        <p class="text-center text-muted small mt-2">
          <i class="bi bi-file-earmark-check me-1"></i> Vous serez redirigé vers la page sécurisée GeniusPay pour effectuer le paiement. Votre reçu officiel vous sera affiché immédiatement dès la validation.
        </p>
      </div>

    </form>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const offrandeInput = document.getElementById('offrande');
    const offrandeBtns = document.querySelectorAll('.offrande-btn');
    const btnMontantDisplay = document.getElementById('btnMontantDisplay');

    function updateDisplay(val) {
      const num = parseInt(val, 10);
      btnMontantDisplay.textContent = isNaN(num) ? '0' : num.toLocaleString('fr-FR');
    }

    offrandeBtns.forEach(btn => {
      btn.addEventListener('click', function () {
        offrandeBtns.forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        const amount = this.getAttribute('data-amount');
        offrandeInput.value = amount;
        updateDisplay(amount);
      });
    });

    offrandeInput.addEventListener('input', function () {
      const currentVal = this.value;
      updateDisplay(currentVal);
      offrandeBtns.forEach(btn => {
        if (btn.getAttribute('data-amount') === currentVal) {
          btn.classList.add('active');
        } else {
          btn.classList.remove('active');
        }
      });
    });

    updateDisplay(offrandeInput.value);

    // Protection double-clic
    const form = document.getElementById('formIntention');
    const submitBtn = document.getElementById('btnSubmit');
    form.addEventListener('submit', function () {
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span> Redirection vers GeniusPay...';
    });
  });
</script>
@endsection
