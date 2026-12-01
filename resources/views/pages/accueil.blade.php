@extends('layouts.public')
@section('titre', 'Accueil — Paroisse Saint Vincent de Paul d\'Abobo Doumé')
@section('content')
<style>
  #apropos{background:var(--ivoire)}
  #annonces{background:var(--ivoire)}

  .hero-split{
    position:relative;
    display:flex;
    min-height:600px;
    max-height:720px;
    background:var(--nuit-deep);
    overflow:hidden;
  }

  /* Volet gauche : bordeaux profond */
  .hero-left{
    position:relative;
    z-index:2;
    flex:0 0 52%;
    display:flex;
    align-items:center;
    justify-content: center;
    background:var(--grad-ciel);
    padding:3.5rem 2.5rem 3.5rem clamp(1.5rem,5vw,4.5rem);
    border-right: 3px solid rgba(197, 155, 39, 0.45);
    box-shadow: 10px 0 30px rgba(0,0,0,0.3);
  }
  .hero-content{ max-width:480px; color:#fff; text-align: center; }

  .hero-split .crest{
    width:76px; height:76px; object-fit:cover;
    border-radius:50%;
    border:3px solid var(--or);
    box-shadow:0 0 0 5px rgba(197,155,39,.25), 0 8px 20px rgba(0,0,0,.5);
    margin-bottom:1.1rem;
    transition: transform 0.3s ease;
  }
  .hero-split .crest:hover{
    transform: scale(1.05) rotate(2deg);
  }

  .hero-badge{
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding:6px 16px;
    border-radius:50px;
    background:rgba(197,155,39,.18);
    border:1px solid rgba(232,197,100,.4);
    color:var(--or-clair);
    font-size:.78rem;
    font-weight:700;
    letter-spacing:1.8px;
    text-transform:uppercase;
    margin-bottom:1rem;
  }

  .hero-split h1{
    font-family:'Cinzel',serif;
    font-weight:900;
    font-size:clamp(1.9rem,3.4vw,2.8rem);
    line-height:1.15;
    margin:0;
    color:#fff;
    text-shadow:0 4px 16px rgba(0,0,0,.4);
  }

  .hero-split .sub{
    margin:.5rem 0 0;
    font-weight:700;
    font-size:1rem;
    letter-spacing:1px;
    color:var(--or-clair);
    text-transform:uppercase;
  }

  .hero-line{
    display:block;
    width:50px; height:3px;
    background:linear-gradient(90deg,transparent,var(--or),transparent);
    margin:1rem auto 1.2rem;
    border-radius:2px;
  }

  .hero-split .verse{
    font-size:.95rem;
    line-height:1.75;
    color:rgba(255,255,255,.92);
    margin-bottom:1.5rem;
  }
  .hero-split .verse b{ display:block; color:var(--or-clair); margin-top:.4rem; font-weight:600; }

  .hero-actions{ display:flex; flex-wrap:wrap; gap:.8rem; justify-content:center; }

  /* Volet droit : Carrousel d'images défilantes */
  .hero-right{
    position:absolute;
    inset:0 0 0 52%;
    z-index:1;
    overflow:hidden;
    background:#150202;
  }
  .hero-right .carousel,
  .hero-right .carousel-inner,
  .hero-right .carousel-item {
    height: 100%;
    width: 100%;
  }
  .hero-carousel-slide {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center 20%;
    transition: transform 6s ease;
  }
  .hero-right .carousel-item.active .hero-carousel-slide {
    transform: scale(1.05);
  }
  .hero-carousel-caption {
    position: absolute;
    bottom: 24px;
    right: 24px;
    left: 24px;
    background: rgba(15, 2, 2, 0.78);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(197, 155, 39, 0.45);
    border-radius: 12px;
    padding: 10px 16px;
    color: #fff;
    display: flex;
    justify-content: space-between;
    align-items: center;
    z-index: 5;
    box-shadow: 0 4px 16px rgba(0,0,0,0.5);
  }
  .hero-carousel-caption h6 {
    font-family: 'Cinzel', serif;
    margin: 0;
    color: var(--or-clair);
    font-size: 0.88rem;
    font-weight: 700;
  }
  .hero-carousel-caption p {
    margin: 0;
    font-size: 0.75rem;
    color: rgba(255,255,255,0.85);
  }
  .hero-right .carousel-indicators {
    z-index: 10;
    margin-bottom: 12px;
  }
  .hero-right .carousel-indicators [data-bs-target] {
    width: 26px;
    height: 4px;
    border-radius: 2px;
    background-color: rgba(255,255,255,0.7);
    border: none;
    margin: 0 4px;
    opacity: 0.7;
    transition: all 0.3s ease;
  }
  .hero-right .carousel-indicators .active {
    width: 38px;
    background-color: var(--or);
    opacity: 1;
  }
  .hero-right .carousel-control-prev,
  .hero-right .carousel-control-next {
    width: 48px;
    height: 48px;
    top: 50% !important;
    bottom: auto !important;
    transform: translateY(-50%);
    border-radius: 50%;
    background: rgba(30, 5, 5, 0.82) !important;
    border: 2px solid var(--or) !important;
    color: var(--or-clair) !important;
    display: flex !important;
    align-items: center;
    justify-content: center;
    margin: 0 12px;
    opacity: 0.95 !important;
    z-index: 10;
    transition: all 0.3s ease;
    box-shadow: 0 6px 20px rgba(0,0,0,0.5);
  }
  .hero-right .carousel-control-prev i,
  .hero-right .carousel-control-next i {
    font-size: 1.5rem;
    color: var(--or-clair);
    line-height: 1;
  }
  .hero-right .carousel-control-prev:hover,
  .hero-right .carousel-control-next:hover {
    background: var(--bordeaux) !important;
    border-color: var(--or-clair) !important;
    transform: translateY(-50%) scale(1.08);
    opacity: 1 !important;
  }

  /* Boutons Hero */
  .btn-hero-primary {
    background: linear-gradient(135deg, #E8C564 0%, #C59B27 100%);
    color: #250505 !important;
    font-weight: 700;
    font-size: 1.02rem;
    border: 1.5px solid #F2D98A;
    border-radius: 10px;
    padding: 10px 22px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.35);
    text-decoration: none;
    transition: all 0.3s ease;
  }
  .btn-hero-primary:hover {
    background: #FFFFFF;
    color: #7A1515 !important;
    border-color: #FFFFFF;
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(197, 155, 39, 0.45);
  }
  .btn-hero-secondary {
    background: rgba(255, 255, 255, 0.12);
    color: #FFFFFF !important;
    font-weight: 600;
    font-size: 1.02rem;
    border: 1.5px solid rgba(255, 255, 255, 0.55);
    border-radius: 10px;
    padding: 10px 20px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    backdrop-filter: blur(6px);
    transition: all 0.3s ease;
  }
  .btn-hero-secondary:hover {
    background: rgba(255, 255, 255, 0.28);
    border-color: #FFFFFF;
    color: #FFFFFF !important;
    transform: translateY(-2px);
  }

  /* Mobile */
  @media (max-width:991px){
    .hero-split{ flex-direction:column; min-height:auto; max-height:none; }
    .hero-left{ flex:none; padding:2.5rem 1.5rem; border-right:none; border-bottom:3px solid var(--or); }
    .hero-right{ position:relative; inset:auto; height:360px; }
    .hero-content{ max-width:100%; }
    .hero-actions{ width:100%; }
    .hero-actions .btn{ width:100%; justify-content:center; }
  }

  /* Section Mot du curé */
  .ap-section{ padding: 4rem 0; }
  .ap-cure-photo{ text-align: center; }
  .ap-cure-photo img{
    width: 250px;
    height: 300px;
    object-fit: cover;
    border-radius: 1rem;
    border: 3px solid var(--or);
    box-shadow: 0 10px 30px rgba(197,155,39,.35);
  }
  .ap-title{
    font-family: 'Cinzel', serif;
    font-size: 2rem;
    color: var(--nuit);
  }
  .ap-quote{
    font-style: italic;
    border-left: 3px solid var(--or);
    padding-left: 1.5rem;
    margin: 1.5rem 0;
    background: rgba(212,169,55,.05);
    padding: 1.5rem;
    border-radius: .5rem;
  }
  @media (max-width: 767px){
    .ap-cure-photo img{ width: 150px; height: 150px; }
    .ap-title{ font-size: 1.5rem; }
    .ap-quote{ font-size: 1rem; }
  }
</style>

{{-- ================= ACCUEIL HERO (DESIGN D'ORIGINE AVEC CARROUSEL DANS LE VOLET IMAGE) ================= --}}
<header id="accueil" class="hero-split">
  <div class="hero-left">
    <div class="hero-content">
      <div class="hero-badge">
        <i class="bi bi-geo-alt-fill"></i> Diocèse de Yopougon &bull; Abobo-Doumé
      </div>
      <img src="{{ asset('images/saint-vincent-logo.jpg') }}" class="crest d-block mx-auto" alt="Saint Vincent de Paul">
      <h1>Saint Vincent de Paul</h1>
      <p class="sub">D'Abobo Doumé — Apôtre de la Charité</p>
      <span class="hero-line"></span>
      <p class="verse">
        « Que tout se fasse dans la charité » <small style="display:block; opacity:.85; font-style:italic;">(1 Corinthiens 16, 14)</small>
        <b>Une paroisse fervente, fraternelle et solidaire au service de tous.</b>
      </p>
      <div class="hero-actions mt-3">
        <a href="{{ route('intentions.en-ligne.create') }}" class="btn-hero-primary shadow">
          <i class="bi bi-heart-fill text-danger me-2"></i>Demander une intention de messe
        </a>
        <a href="#apropos" class="btn-hero-secondary">
          <i class="bi bi-church me-2"></i>Découvrir la paroisse
        </a>
      </div>
    </div>
  </div>

  {{-- Volet droit : LE CARROUSEL D'IMAGES DÉFILANTES DANS LE HEADER --}}
  <div class="hero-right">
    <div id="headerImageCarousel" class="carousel slide carousel-fade h-100" data-bs-ride="carousel" data-bs-interval="4000" data-bs-pause="hover">
      <!-- Indicateurs -->
      <div class="carousel-indicators mb-2">
        <button type="button" data-bs-target="#headerImageCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Photo 1"></button>
        <button type="button" data-bs-target="#headerImageCarousel" data-bs-slide-to="1" aria-label="Photo 2"></button>
        <button type="button" data-bs-target="#headerImageCarousel" data-bs-slide-to="2" aria-label="Photo 3"></button>
        <button type="button" data-bs-target="#headerImageCarousel" data-bs-slide-to="3" aria-label="Photo 4"></button>
        <button type="button" data-bs-target="#headerImageCarousel" data-bs-slide-to="4" aria-label="Photo 5"></button>
        <button type="button" data-bs-target="#headerImageCarousel" data-bs-slide-to="5" aria-label="Photo 6"></button>
        <button type="button" data-bs-target="#headerImageCarousel" data-bs-slide-to="6" aria-label="Photo 7"></button>
      </div>

      <!-- Slides du carrousel -->
      <div class="carousel-inner h-100">
        <div class="carousel-item active h-100">
          <img src="{{ asset('images/eglise-facade.jpg') }}" class="hero-carousel-slide" alt="Façade de la paroisse Saint Vincent de Paul d'Abobo Doumé">
          <div class="hero-carousel-caption">
            <div>
              <h6>La Façade & Le Clocher</h6>
              <p>Paroisse Saint Vincent de Paul d'Abobo Doumé</p>
            </div>
            <span class="badge bg-warning text-dark">Église</span>
          </div>
        </div>
        <div class="carousel-item h-100">
          <img src="{{ asset('images/eglise-interieur.jpg') }}" class="hero-carousel-slide" alt="Le Sanctuaire et la Nef paroissiale">
          <div class="hero-carousel-caption">
            <div>
              <h6>Le Sanctuaire & La Nef</h6>
              <p>Voûte en bois noble et lieu de prière eucharistique</p>
            </div>
            <span class="badge bg-warning text-dark">Sanctuaire</span>
          </div>
        </div>
        <div class="carousel-item h-100">
          <img src="{{ asset('images/saint-vincent-enfants.jpg') }}" class="hero-carousel-slide" alt="Saint Vincent de Paul avec les orphelins">
          <div class="hero-carousel-caption">
            <div>
              <h6>Père des Pauvres & des Orphelins</h6>
              <p>Saint Vincent au service des enfants délaissés</p>
            </div>
            <span class="badge bg-danger text-white">Charité</span>
          </div>
        </div>
        <div class="carousel-item h-100">
          <img src="{{ asset('images/saint-vincent-croix.jpg') }}" class="hero-carousel-slide" alt="Saint Vincent tenant le crucifix">
          <div class="hero-carousel-caption">
            <div>
              <h6>Le Cœur uni au Crucifix</h6>
              <p>Ferveur sacerdotale et prière au Christ Sauveur</p>
            </div>
            <span class="badge bg-warning text-dark">Prière</span>
          </div>
        </div>
        <div class="carousel-item h-100">
          <img src="{{ asset('images/saint-vincent-bebes-charite.jpg') }}" class="hero-carousel-slide" alt="Secours aux mères et aux nouveau-nés">
          <div class="hero-carousel-caption">
            <div>
              <h6>Secours aux Nouveau-nés</h6>
              <p>Accueil des tout-petits et soutien aux familles démunies</p>
            </div>
            <span class="badge bg-danger text-white">Secours</span>
          </div>
        </div>
        <div class="carousel-item h-100">
          <img src="{{ asset('images/saint-vincent-dames-charite.jpg') }}" class="hero-carousel-slide" alt="Saint Vincent et les Dames de la Charité">
          <div class="hero-carousel-caption">
            <div>
              <h6>Dames & Sœurs de la Charité</h6>
              <p>Visite et soins des pauvres et des malades à domicile</p>
            </div>
            <span class="badge bg-danger text-white">Fraternité</span>
          </div>
        </div>
        <div class="carousel-item h-100">
          <img src="{{ asset('images/saint-vincent-halo.jpg') }}" class="hero-carousel-slide" alt="Saint Vincent de Paul Apôtre de la Charité">
          <div class="hero-carousel-caption">
            <div>
              <h6>« Tout faire avec Charité »</h6>
              <p>Notre saint patron veille sur notre communauté</p>
            </div>
            <span class="badge bg-warning text-dark">Patron</span>
          </div>
        </div>
      </div>

      <!-- Contrôles fléchés -->
      <button class="carousel-control-prev" type="button" data-bs-target="#headerImageCarousel" data-bs-slide="prev" aria-label="Précédent">
        <i class="bi bi-chevron-left"></i>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#headerImageCarousel" data-bs-slide="next" aria-label="Suivant">
        <i class="bi bi-chevron-right"></i>
      </button>
    </div>
  </div>
</header>

{{-- ================= HORAIRES DES MESSES ET OFFICES ================= --}}
<div class="times mt-4">
  <div class="container" style="max-width:1100px">
    <div class="times-card">
      <div class="row g-0">
        <div class="col-md-4 time-item">
          <i class="bi bi-brightness-high"></i>
          <div>
            <b>Messes dominicales</b>
            <span>Dimanche 07h00, 09h00 (Familles), 11h00 & 18h30</span>
          </div>
        </div>
        <div class="col-md-4 time-item">
          <i class="bi bi-book"></i>
          <div>
            <b>Messes en semaine</b>
            <span>Mar au Ven: 06h30 & 19h00 | Sam: 06h30 & 18h30</span>
          </div>
        </div>
        <div class="col-md-4 time-item">
          <i class="bi bi-person-heart"></i>
          <div>
            <b>Sacrements & Adoration</b>
            <span>Confessions: Sam 16h00 | Adoration: Jeu 18h30</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


{{-- ================= SECTION COMMENT FONCTIONNE LA DEMANDE D'INTENTION DE MESSE ================= --}}
<section class="py-5" style="background: linear-gradient(135deg, rgba(122, 21, 21, 0.04) 0%, rgba(197, 155, 39, 0.08) 100%); border-bottom: 1px solid var(--parchemin); border-top: 1px solid var(--parchemin);">
  <div class="container" style="max-width:1150px">
    
    <!-- En-tête de section -->
    <div class="text-center mb-4">
      <span class="badge px-3 py-2 rounded-pill fw-bold text-uppercase" style="background: linear-gradient(135deg, var(--bordeaux) 0%, var(--bordeaux-deep) 100%); color: var(--or-clair); font-size: 0.78rem; letter-spacing: 1px; border: 1px solid var(--or);">
        <i class="bi bi-info-circle-fill me-1"></i> Guide pratique
      </span>
      <h2 class="h2 fw-bold text-dark mt-2 mb-2" style="font-family:'Cinzel',serif">
        Comment faire une demande d'intention de messe en ligne ?
      </h2>
      <p class="text-muted mx-auto" style="max-width: 680px; font-size: 1rem;">
        Un processus simple, transparent et sécurisé en <strong>5 étapes</strong> pour confier vos prières à la paroisse sans vous déplacer :
      </p>
    </div>

    <!-- Les 5 Étapes -->
    <div class="row row-cols-1 row-cols-md-3 row-cols-lg-5 g-3">
      
      <!-- Étape 1 -->
      <div class="col">
        <div class="card h-100 border-0 shadow-sm text-center p-3 rounded-4" style="background: #FFFFFF; border-top: 4px solid var(--or) !important;">
          <div class="d-inline-flex align-items-center justify-content-center mx-auto mb-2 rounded-circle shadow-sm" style="width: 52px; height: 52px; background: linear-gradient(135deg, var(--or) 0%, var(--or-clair) 100%); color: #420A0A;">
            <i class="bi bi-cursor-fill fs-4"></i>
          </div>
          <span class="badge mx-auto px-2 py-1 mb-2 rounded-pill fw-bold text-uppercase" style="background: rgba(122, 21, 21, 0.1); color: var(--bordeaux); font-size: 0.7rem;">
            Étape 1
          </span>
          <h3 class="h6 fw-bold mb-2 text-dark" style="font-family: 'Cinzel', serif;">
            Cliquer sur « Demander »
          </h3>
          <p class="small text-muted mb-0" style="line-height: 1.45;">
            Cliquez sur le bouton <strong>« Demander une intention de messe »</strong> ou sur le bouton flottant toujours disponible sur votre écran.
          </p>
        </div>
      </div>

      <!-- Étape 2 -->
      <div class="col">
        <div class="card h-100 border-0 shadow-sm text-center p-3 rounded-4" style="background: #FFFFFF; border-top: 4px solid var(--or) !important;">
          <div class="d-inline-flex align-items-center justify-content-center mx-auto mb-2 rounded-circle shadow-sm" style="width: 52px; height: 52px; background: linear-gradient(135deg, var(--bordeaux) 0%, var(--bordeaux-deep) 100%); color: var(--or-clair);">
            <i class="bi bi-wallet2 fs-4"></i>
          </div>
          <span class="badge mx-auto px-2 py-1 mb-2 rounded-pill fw-bold text-uppercase" style="background: rgba(122, 21, 21, 0.1); color: var(--bordeaux); font-size: 0.7rem;">
            Étape 2
          </span>
          <h3 class="h6 fw-bold mb-2 text-dark" style="font-family: 'Cinzel', serif;">
            Vérifier vos fonds
          </h3>
          <p class="small text-muted mb-0" style="line-height: 1.45;">
            Assurez-vous d'avoir le montant de l'offrande (ex. 3 000 FCFA) disponible sur votre compte <strong>Wave, Orange, MTN, Moov</strong> ou Carte.
          </p>
        </div>
      </div>

      <!-- Étape 3 -->
      <div class="col">
        <div class="card h-100 border-0 shadow-sm text-center p-3 rounded-4" style="background: #FFFFFF; border-top: 4px solid var(--or) !important;">
          <div class="d-inline-flex align-items-center justify-content-center mx-auto mb-2 rounded-circle shadow-sm" style="width: 52px; height: 52px; background: linear-gradient(135deg, var(--or) 0%, var(--or-clair) 100%); color: #420A0A;">
            <i class="bi bi-pencil-square fs-4"></i>
          </div>
          <span class="badge mx-auto px-2 py-1 mb-2 rounded-pill fw-bold text-uppercase" style="background: rgba(122, 21, 21, 0.1); color: var(--bordeaux); font-size: 0.7rem;">
            Étape 3
          </span>
          <h3 class="h6 fw-bold mb-2 text-dark" style="font-family: 'Cinzel', serif;">
            Remplir le formulaire
          </h3>
          <p class="small text-muted mb-0" style="line-height: 1.45;">
            Indiquez votre nom, votre numéro, votre intention (Action de grâce, Défunt, Santé...) et choisissez le jour et l'heure de messe voulus.
          </p>
        </div>
      </div>

      <!-- Étape 4 -->
      <div class="col">
        <div class="card h-100 border-0 shadow-sm text-center p-3 rounded-4" style="background: #FFFFFF; border-top: 4px solid var(--or) !important;">
          <div class="d-inline-flex align-items-center justify-content-center mx-auto mb-2 rounded-circle shadow-sm" style="width: 52px; height: 52px; background: linear-gradient(135deg, var(--bordeaux) 0%, var(--bordeaux-deep) 100%); color: var(--or-clair);">
            <i class="bi bi-shield-lock-fill fs-4"></i>
          </div>
          <span class="badge mx-auto px-2 py-1 mb-2 rounded-pill fw-bold text-uppercase" style="background: rgba(122, 21, 21, 0.1); color: var(--bordeaux); font-size: 0.7rem;">
            Étape 4
          </span>
          <h3 class="h6 fw-bold mb-2 text-dark" style="font-family: 'Cinzel', serif;">
            Valider le paiement
          </h3>
          <p class="small text-muted mb-0" style="line-height: 1.45;">
            Confirmez la transaction en toute sécurité via <strong>GeniusPay</strong> en validant le paiement sur votre téléphone.
          </p>
        </div>
      </div>

      <!-- Étape 5 -->
      <div class="col">
        <div class="card h-100 border-0 shadow-sm text-center p-3 rounded-4" style="background: #FFFFFF; border-top: 4px solid var(--or) !important;">
          <div class="d-inline-flex align-items-center justify-content-center mx-auto mb-2 rounded-circle shadow-sm" style="width: 52px; height: 52px; background: linear-gradient(135deg, #1F8A55 0%, #2ecc71 100%); color: #FFFFFF;">
            <i class="bi bi-file-earmark-check-fill fs-4"></i>
          </div>
          <span class="badge mx-auto px-2 py-1 mb-2 rounded-pill fw-bold text-uppercase" style="background: rgba(31, 138, 85, 0.1); color: #1F8A55; font-size: 0.7rem;">
            Étape 5
          </span>
          <h3 class="h6 fw-bold mb-2 text-dark" style="font-family: 'Cinzel', serif;">
            Obtenir votre reçu officiel
          </h3>
          <p class="small text-muted mb-0" style="line-height: 1.45;">
            Téléchargez immédiatement votre <strong>reçu officiel en PDF</strong> avec QR Code confirmant la prise en compte pour la célébration.
          </p>
        </div>
      </div>

    </div>

    <!-- Boutons d'Action Bien Visibles -->
    <div class="mt-4 pt-2 text-center d-flex flex-wrap gap-3 justify-content-center align-items-center">
      <a href="{{ route('intentions.en-ligne.create') }}" class="btn btn-gold btn-lg py-3 px-4 fw-bold shadow-lg" style="font-size: 1.05rem;">
        <i class="bi bi-heart-fill text-danger me-2"></i>Demander une intention de messe maintenant
      </a>
      <button type="button" class="btn btn-outline-dark btn-lg py-3 px-4 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalIntentionFlottante" style="font-size: 1.05rem; border: 2px solid var(--bordeaux); color: var(--bordeaux);">
        <i class="bi bi-lightning-charge-fill text-warning me-2"></i>Formulaire rapide
      </button>
    </div>

  </div>
</section>


{{-- ================= À PROPOS ================= --}}
<section id="apropos" class="block">
  <div class="container" style="max-width:1100px">
    <h2 class="section-title">Paroisse Saint Vincent de Paul d'Abobo Doumé</h2>
    <p class="section-intro">Découvrez notre communauté à travers le mot de notre curé, notre clergé dévoué et les mouvements paroissiaux.</p>

    <!-- Mot du curé -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 1rem; overflow: hidden;">
      <div class="row g-0 align-items-center">
        <div class="col-lg-5" style="background: #250505;">
          <img src="{{ asset('images/cure.jpeg') }}" class="w-100" style="aspect-ratio: 4/3; object-fit: cover; object-position: center 15%; display: block;" alt="Père Curé Tite LATH">
        </div>
        <div class="col-lg-7">
          <div class="card-body p-4 p-lg-5">
            <span class="badge rounded-pill px-3 py-2 mb-2 fw-semibold" style="background: rgba(197, 155, 39, 0.16); color: var(--bordeaux); border: 1px solid var(--or);">
              <i class="bi bi-quote me-1"></i> Mot du Curé
            </span>
            <h3 class="h4 mb-3" style="font-family: 'Cinzel', serif; color: var(--bordeaux);">
              Père Curé Tite LATH
            </h3>
            <p class="fst-italic text-muted mb-3" style="border-left: 3px solid var(--or); padding-left: 1rem; line-height: 1.75;">
              « Chers paroissiens et amis de Saint Vincent de Paul d'Abobo Doumé, que la paix et la joie du Christ vivant inondent vos cœurs ! À la suite de notre grand patron, faisons rayonner l'amour et la charité au cœur de notre cité. »
            </p>
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-2 border-top">
              <small class="text-muted fw-semibold">Curé de la Paroisse Saint Vincent de Paul d'Abobo Doumé</small>
              <a href="{{ route('apropos') }}#cure" class="btn btn-sm btn-outline-dark rounded-pill px-3" style="border-color: var(--or); color: var(--bordeaux); font-weight: 600;">
                Lire le message complet <i class="bi bi-arrow-right ms-1"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Présentation du clergé -->
    <div class="card border-0 shadow-sm" style="border-radius: 1rem;">
      <div class="card-body p-4 p-lg-5">
        <h3 class="h4 mb-4" style="font-family: 'Cinzel', serif; color: var(--or);">
          <i class="bi bi-people-fill me-2"></i>Notre clergé
        </h3>
        <p class="text-muted mb-4">
          Notre clergé se dévoue au service spirituel et pastoral de notre communauté.
          Chaque membre apporte sa contribution à la vie de notre paroisse.
        </p>

        <div class="row g-4">
          @forelse($clerge as $membre)
          <div class="col-md-6 col-lg-4">
            <div class="text-center">
              <div class="mb-3">
                <img src="{{ $membre->portrait_url }}" class="rounded-circle shadow-sm" style="width: 132px; height: 132px; object-fit: cover; object-position: center 15%; border: 3px solid var(--or);" alt="{{ $membre->titre_nom }}">
              </div>
              <h5 class="mb-1" style="font-family: 'Cinzel', serif; color: var(--bordeaux);">{{ $membre->titre_nom }}</h5>
              <p class="text-muted small mb-2 fw-semibold">{{ \App\Models\Clerge::ROLES[$membre->role] ?? $membre->role }}</p>
              <p class="small text-muted">{{ $membre->biographie ?? 'Membre du clergé de la paroisse.' }}</p>
            </div>
          </div>
          @empty
          <div class="col-12">
            <p class="text-muted text-center">Aucun membre du clergé enregistré pour le moment.</p>
          </div>
          @endforelse
        </div>
      </div>
    </div>

    <!-- Conseil de la paroisse -->
    <div class="card border-0 shadow-sm mt-4" style="border-radius: 1rem;">
      <div class="card-body p-4 p-lg-5">
        <h3 class="h4 mb-4" style="font-family: 'Cinzel', serif; color: var(--or);">
          <i class="bi bi-person-workspace me-2"></i>Conseil de la paroisse
        </h3>
        <p class="text-muted mb-4">
          Le conseil de la paroisse assiste le curé dans la gestion administrative et pastorale de la communauté.
        </p>

        <div class="row g-4">
          @forelse($conseil as $membre)
          <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm" style="border-radius: .8rem;">
              <div class="card-body text-center p-3">
                <div class="mb-3">
                  @if($membre->photo)
                  <img src="{{ asset('storage/' . $membre->photo) }}" class="rounded-circle" style="width: 80px; height: 80px; object-fit: cover; border: 2px solid var(--or);" alt="{{ $membre->nom_complet }}">
                  @else
                  <img src="{{ asset('images/saint-vincent-logo.jpg') }}" class="rounded-circle" style="width: 80px; height: 80px; object-fit: cover; border: 2px solid var(--or);" alt="{{ $membre->nom_complet }}">
                  @endif
                </div>
                <h6 class="mb-1" style="font-family: 'Cinzel', serif;">{{ $membre->nom_complet }}</h6>
                <p class="text-muted small mb-2">{{ $membre->role }}</p>
                @if($membre->telephone)
                <a href="tel:{{ preg_replace('/\s+/', '', $membre->telephone) }}" class="btn btn-sm btn-outline-dark" style="border-color: var(--or); color: var(--encre);">
                  <i class="bi bi-telephone me-1"></i>{{ $membre->telephone }}
                </a>
                @endif
              </div>
            </div>
          </div>
          @empty
          <div class="col-12">
            <p class="text-muted text-center">Aucun membre du conseil enregistré.</p>
          </div>
          @endforelse
        </div>
      </div>
    </div>

    <!-- Responsables de mouvements -->
    <div class="card border-0 shadow-sm mt-4" style="border-radius: 1rem;">
      <div class="card-body p-4 p-lg-5">
        <h3 class="h4 mb-4" style="font-family: 'Cinzel', serif; color: var(--or);">
          <i class="bi bi-music-note-beamed me-2"></i>Responsables de mouvements
        </h3>
        <p class="text-muted mb-4">
          Nos mouvements paroissiaux sont animés par des responsables dévoués qui organisent les activités spirituelles et sociales.
        </p>

        <div class="row g-4">
          @forelse($mouvements as $mouvement)
          <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm" style="border-radius: .8rem;">
              <div class="card-body p-3">
                <div class="d-flex align-items-start gap-3">
                  <div>
                    @if($mouvement->photo)
                    <img src="{{ asset('storage/' . $mouvement->photo) }}" class="rounded-circle" style="width: 60px; height: 60px; object-fit: cover; border: 2px solid var(--or);" alt="{{ $mouvement->nom }}">
                    @else
                    <img src="{{ asset('images/saint-vincent-logo.jpg') }}" class="rounded-circle" style="width: 60px; height: 60px; object-fit: cover; border: 2px solid var(--or);" alt="{{ $mouvement->nom }}">
                    @endif
                  </div>
                  <div class="flex-grow-1">
                    <span class="badge mb-1" style="background: var(--or); color: var(--nuit); font-size: 0.75rem;">{{ $mouvement->nom }}</span>
                    <h6 class="mb-1" style="font-family: 'Cinzel', serif;">{{ $mouvement->responsable }}</h6>
                    @if($mouvement->telephone_responsable)
                    <a href="tel:{{ preg_replace('/\s+/', '', $mouvement->telephone_responsable) }}" class="btn btn-sm btn-link p-0" style="color: var(--encre);">
                      <i class="bi bi-telephone me-1"></i>{{ $mouvement->telephone_responsable }}
                    </a>
                    @endif
                  </div>
                </div>
              </div>
            </div>
          </div>
          @empty
          <div class="col-12">
            <p class="text-muted text-center">Aucun mouvement paroissial enregistré.</p>
          </div>
          @endforelse
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ================= ANNONCES ================= --}}
<section id="annonces" class="block">
  <div class="container" style="max-width:1100px">
    <h2 class="section-title">Annonces et rendez-vous</h2>
    <p class="section-intro">Les dernières nouvelles de la paroisse et les prochaines dates à retenir.</p>

    <div class="row g-5">

      {{-- Prochains rendez-vous --}}
      <aside class="col-lg-4 order-first order-lg-last" aria-label="Prochains rendez-vous">
        <div class="an-agenda">
          <h3><i class="bi bi-calendar-event-fill"></i>Prochains rendez-vous</h3>
          <p class="an-intro">Les événements à venir :</p>
          <ul>
            @if(isset($evenements))
              @forelse($evenements as $e)
                <li>
                  <div class="an-date" aria-hidden="true">{{ $e->date_heure->format('d') }}</div>
                  <div>
                    <div class="fw-semibold">{{ $e->titre }}</div>
                    <small>{{ $e->date_heure->format('H:i') }}@if($e->lieu) · {{ $e->lieu }}@endif</small>
                  </div>
                </li>
              @empty
                <li class="an-vide">Rien de programmé.</li>
              @endforelse
            @else
              <li class="an-vide">Rien de programmé.</li>
            @endif
          </ul>
        </div>
      </aside>

      {{-- Colonne principale --}}
      <div class="col-lg-8">

        @if(isset($annonces_avec_images) && $annonces_avec_images->count() > 0)
          <div class="mb-5">
            <h2 class="an-title"><i class="bi bi-image-fill"></i>Affiches</h2>
            <div class="an-affiches">
              @foreach($annonces_avec_images as $a)
                <article class="an-affiche">
                  @if($a->image)
                    <a href="{{ asset('storage/' . $a->image) }}" target="_blank" rel="noopener">
                      <img src="{{ asset('storage/' . $a->image) }}" alt="Affiche : {{ $a->titre }}" loading="lazy">
                    </a>
                  @endif
                  <div class="corps">
                    <h4>{{ $a->titre }}</h4>
                    <p class="small text-muted mb-2">{{ \Illuminate\Support\Str::limit(strip_tags($a->contenu), 100) }}</p>
                    <small class="text-muted">
                      <i class="bi bi-calendar3"></i>
                      <time datetime="{{ $a->publie_le->toDateString() }}">{{ $a->publie_le->translatedFormat('j F Y') }}</time>
                    </small>
                  </div>
                </article>
              @endforeach
            </div>
          </div>
        @endif

        <h2 class="an-title"><i class="bi bi-megaphone-fill"></i>Informations paroissiales</h2>
        @if(isset($annonces_sans_images))
          @forelse($annonces_sans_images as $a)
            <article class="an-item">
              <time datetime="{{ $a->publie_le->toDateString() }}">{{ $a->publie_le->translatedFormat('j F Y') }}</time>
              <div>
                <h4>{{ $a->titre }}</h4>
                <p>{!! nl2br(e($a->contenu)) !!}</p>
              </div>
            </article>
          @empty
            <p class="an-vide">Aucune information pour le moment. Revenez bientôt.</p>
          @endforelse
        @else
          <p class="an-vide">Aucune information pour le moment. Revenez bientôt.</p>
        @endif

      </div>
    </div>
  </div>
</section>


@endsection

