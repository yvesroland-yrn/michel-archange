@extends('layouts.public')
@section('titre', 'Accueil — Paroisse Saint Vincent de Paul d\'Abobo Doumé')
@section('content')
<style>
  #apropos{background:var(--ivoire)}
  #annonces{background:var(--ivoire)}

  /* ================= HERO CAROUSEL MAJESTUEUX (SANS BLOC NI BISEAU) ================= */
  .hero-carousel-container {
    position: relative;
    width: 100%;
    min-height: 580px;
    max-height: 720px;
    overflow: hidden;
    background: #1A0404;
  }
  .hero-carousel-container .carousel,
  .hero-carousel-container .carousel-inner,
  .hero-carousel-container .carousel-item {
    height: 580px;
    min-height: 580px;
    max-height: 720px;
  }
  .hero-carousel-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center 25%;
    filter: brightness(0.65) contrast(1.08);
    transition: transform 7s ease;
  }
  .carousel-item.active .hero-carousel-img {
    transform: scale(1.06);
  }
  .hero-carousel-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(26,4,4,0.40) 0%, rgba(66,10,10,0.55) 45%, rgba(15,2,2,0.85) 100%);
    pointer-events: none;
  }
  .hero-floating-caption {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 10;
    padding: 3rem 1.5rem 4rem;
    text-align: center;
    color: #fff;
    pointer-events: none;
  }
  .hero-floating-caption * {
    pointer-events: auto;
  }
  .hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 18px;
    border-radius: 50px;
    background: rgba(197,155,39,.22);
    border: 1px solid rgba(232,197,100,.5);
    color: var(--or-clair);
    font-size: .82rem;
    font-weight: 700;
    letter-spacing: 1.8px;
    text-transform: uppercase;
    margin-bottom: 1.1rem;
    backdrop-filter: blur(4px);
  }
  .hero-crest {
    width: 84px;
    height: 84px;
    object-fit: cover;
    border-radius: 50%;
    border: 3px solid var(--or);
    box-shadow: 0 0 0 6px rgba(197,155,39,.3), 0 10px 25px rgba(0,0,0,.7);
    margin-bottom: 0.8rem;
    transition: transform 0.3s ease;
  }
  .hero-crest:hover {
    transform: scale(1.06) rotate(3deg);
  }
  .hero-title {
    font-family: 'Cinzel', Georgia, serif;
    font-weight: 900;
    font-size: clamp(2rem, 5.2vw, 3.4rem);
    line-height: 1.15;
    margin: 0.2rem 0;
    color: #FFFFFF;
    text-shadow: 0 4px 20px rgba(0,0,0,0.7);
    letter-spacing: 0.02em;
  }
  .hero-sub {
    font-weight: 700;
    font-size: clamp(1rem, 2.2vw, 1.25rem);
    letter-spacing: 1.5px;
    color: var(--or-clair);
    text-transform: uppercase;
    margin-bottom: 0.8rem;
    text-shadow: 0 2px 8px rgba(0,0,0,0.5);
  }
  .hero-gold-divider {
    width: 60px;
    height: 3px;
    background: linear-gradient(90deg, transparent, var(--or), transparent);
    margin: 0.6rem auto 1.1rem;
    border-radius: 2px;
  }
  .hero-verse {
    font-size: 1.02rem;
    line-height: 1.6;
    color: rgba(255,255,255,0.95);
    max-width: 680px;
    margin: 0 auto 1.4rem;
    text-shadow: 0 2px 10px rgba(0,0,0,0.7);
  }
  .hero-verse b {
    display: block;
    color: var(--or-clair);
    margin-top: 0.4rem;
    font-weight: 600;
  }
  .hero-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.85rem;
    justify-content: center;
  }
  .hero-nav-btn {
    width: 46px;
    height: 46px;
    border-radius: 50%;
    background: rgba(26, 4, 4, 0.55);
    border: 2px solid rgba(197, 155, 39, 0.6);
    color: var(--or-clair);
    display: grid;
    place-items: center;
    font-size: 1.2rem;
    transition: all 0.3s ease;
    backdrop-filter: blur(4px);
  }
  .hero-nav-btn:hover {
    background: var(--bordeaux);
    border-color: var(--or);
    color: #fff;
    transform: scale(1.1);
  }
  .hero-carousel-container .carousel-indicators [data-bs-target] {
    width: 28px;
    height: 4px;
    border-radius: 2px;
    background-color: rgba(255,255,255,0.5);
    border: none;
    transition: all 0.3s ease;
  }
  .hero-carousel-container .carousel-indicators .active {
    width: 44px;
    background-color: var(--or);
    box-shadow: 0 0 10px rgba(197,155,39,0.8);
  }

  /* ================= VITRINE DES IMAGES DÉFILANTES ================= */
  .parish-gallery-section {
    position: relative;
    z-index: 10;
    margin-top: -30px;
    margin-bottom: 1.5rem;
  }
  .gallery-card {
    background: #FFFFFF;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 8px 24px rgba(66,10,10,0.10);
    border: 1px solid var(--parchemin);
    transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
  }
  .gallery-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 16px 36px rgba(66,10,10,0.18);
    border-color: var(--or);
  }
  .gallery-card-img-wrap {
    position: relative;
    overflow: hidden;
    height: 220px;
    background: #250505;
  }
  .gallery-card-img-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center top;
    transition: transform 0.5s ease;
  }
  .gallery-card:hover .gallery-card-img-wrap img {
    transform: scale(1.06);
  }
  .gallery-card-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 4px 10px;
    border-radius: 50px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.3);
  }
  .gallery-card-caption {
    padding: 14px 16px;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }
  .gallery-card-caption h4 {
    font-family: 'Cinzel', Georgia, serif;
    font-size: 1rem;
    font-weight: 700;
    color: var(--nuit);
    margin: 0 0 6px 0;
  }
  .gallery-card-caption p {
    font-size: 0.83rem;
    color: var(--brume);
    margin: 0;
    line-height: 1.45;
  }
  .gallery-nav-btn {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #FFFFFF;
    border: 1px solid var(--parchemin);
    color: var(--nuit);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    transition: all 0.25s ease;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
  }
  .gallery-nav-btn:hover {
    background: var(--bordeaux);
    border-color: var(--bordeaux);
    color: #FFFFFF;
    transform: scale(1.08);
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
    .hero-carousel-container,
    .hero-carousel-container .carousel,
    .hero-carousel-container .carousel-inner,
    .hero-carousel-container .carousel-item {
      height: 520px;
      min-height: 520px;
    }
    .hero-floating-caption {
      padding: 2rem 1rem 3.5rem;
    }
    .hero-title {
      font-size: 1.85rem;
    }
    .hero-crest {
      width: 68px;
      height: 68px;
    }
    .parish-gallery-section {
      margin-top: 15px;
    }
  }
</style>

{{-- ================= ACCUEIL HERO AVEC CARROUSEL MAJESTUEUX ================= --}}
<header id="accueil" class="hero-carousel-container">
  <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="4500" data-bs-pause="hover">
    <!-- Indicateurs -->
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
      <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
      <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
      <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3" aria-label="Slide 4"></button>
      <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="4" aria-label="Slide 5"></button>
      <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="5" aria-label="Slide 6"></button>
      <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="6" aria-label="Slide 7"></button>
    </div>

    <!-- Images qui défilent en grand arrière-plan -->
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="{{ asset('images/eglise-facade.jpg') }}" class="hero-carousel-img" alt="Façade de la Paroisse Saint Vincent de Paul d'Abobo Doumé">
        <div class="hero-carousel-overlay"></div>
      </div>
      <div class="carousel-item">
        <img src="{{ asset('images/eglise-interieur.jpg') }}" class="hero-carousel-img" alt="Le Sanctuaire et la Nef paroissiale">
        <div class="hero-carousel-overlay"></div>
      </div>
      <div class="carousel-item">
        <img src="{{ asset('images/saint-vincent-enfants.jpg') }}" class="hero-carousel-img" alt="Saint Vincent de Paul avec les orphelins">
        <div class="hero-carousel-overlay"></div>
      </div>
      <div class="carousel-item">
        <img src="{{ asset('images/saint-vincent-croix.jpg') }}" class="hero-carousel-img" alt="Saint Vincent de Paul tenant la Croix">
        <div class="hero-carousel-overlay"></div>
      </div>
      <div class="carousel-item">
        <img src="{{ asset('images/saint-vincent-bebes-charite.jpg') }}" class="hero-carousel-img" alt="Secours aux mères et aux nouveau-nés">
        <div class="hero-carousel-overlay"></div>
      </div>
      <div class="carousel-item">
        <img src="{{ asset('images/saint-vincent-dames-charite.jpg') }}" class="hero-carousel-img" alt="Saint Vincent et les Dames de la Charité">
        <div class="hero-carousel-overlay"></div>
      </div>
      <div class="carousel-item">
        <img src="{{ asset('images/saint-vincent-halo.jpg') }}" class="hero-carousel-img" alt="Saint Vincent de Paul Apôtre de la Charité">
        <div class="hero-carousel-overlay"></div>
      </div>
    </div>

    <!-- Contenu textuel unifié (sans aucun bloc opaque) -->
    <div class="hero-floating-caption">
      <div class="container" style="max-width: 860px;">
        <div class="hero-badge">
          <i class="bi bi-geo-alt-fill text-warning me-1"></i> Diocèse de Yopougon &bull; Abobo-Doumé
        </div>
        <div>
          <img src="{{ asset('images/saint-vincent-logo.jpg') }}" class="hero-crest shadow-lg" alt="Saint Vincent de Paul">
        </div>
        <h1 class="hero-title">Saint Vincent de Paul</h1>
        <p class="hero-sub">D'Abobo Doumé &bull; Apôtre de la Charité</p>
        <div class="hero-gold-divider"></div>
        <p class="hero-verse">
          « Que tout se fasse dans la charité » <small style="display:inline-block; opacity:.88; font-style:italic;">(1 Corinthiens 16, 14)</small>
          <b>Une paroisse fervente, fraternelle et solidaire au service de tous.</b>
        </p>
        <div class="hero-actions mt-3">
          <a href="{{ route('intentions.en-ligne.create') }}" class="btn btn-gold btn-lg fw-bold shadow-lg">
            <i class="bi bi-heart-fill text-danger me-2"></i>Demander une intention de messe
          </a>
          <a href="#galerie-paroissiale" class="btn btn-outline-light btn-lg fw-semibold shadow">
            <i class="bi bi-images me-2"></i>Galerie photos
          </a>
          <a href="#apropos" class="btn btn-outline-light-soft btn-lg fw-semibold">
            <i class="bi bi-church me-2"></i>Découvrir la paroisse
          </a>
        </div>
      </div>
    </div>

    <!-- Flèches de navigation du Carrousel Hero -->
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev" aria-label="Photo précédente">
      <span class="hero-nav-btn"><i class="bi bi-chevron-left"></i></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next" aria-label="Photo suivante">
      <span class="hero-nav-btn"><i class="bi bi-chevron-right"></i></span>
    </button>
  </div>
</header>

{{-- ================= VITRINE DES IMAGES DÉFILANTES (PHOTOS & SAINT VINCENT) ================= --}}
<section id="galerie-paroissiale" class="parish-gallery-section">
  <div class="container" style="max-width: 1140px;">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 px-1">
      <div>
        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-1 rounded-pill fw-bold text-uppercase" style="letter-spacing:1px; font-size:0.75rem;">
          <i class="bi bi-collection-play-fill me-1"></i> Galerie Défilante
        </span>
        <h2 class="h3 fw-bold mb-0 mt-1" style="font-family:'Cinzel',serif; color:var(--nuit)">
          Notre Paroisse & Saint Vincent de Paul
        </h2>
      </div>
      <div class="d-flex gap-2">
        <button class="gallery-nav-btn" type="button" data-bs-target="#galerieCarousel" data-bs-slide="prev" title="Photos précédentes">
          <i class="bi bi-chevron-left"></i>
        </button>
        <button class="gallery-nav-btn" type="button" data-bs-target="#galerieCarousel" data-bs-slide="next" title="Photos suivantes">
          <i class="bi bi-chevron-right"></i>
        </button>
      </div>
    </div>

    <div id="galerieCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4500" data-bs-pause="hover">
      <div class="carousel-inner">

        <!-- Slide 1 : 3 cartes (Façade, Sanctuaire, Enfants orphelins) -->
        <div class="carousel-item active">
          <div class="row g-3">
            <div class="col-md-4">
              <div class="gallery-card">
                <div class="gallery-card-img-wrap">
                  <img src="{{ asset('images/eglise-facade.jpg') }}" alt="Façade de la paroisse">
                  <span class="gallery-card-badge bg-warning text-dark">Lieu de Culte</span>
                </div>
                <div class="gallery-card-caption">
                  <h4>La Façade & Le Clocher</h4>
                  <p>« Saint Vincent de Paul, Apôtre de la Charité » surmonté de la Croix victorieuse.</p>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="gallery-card">
                <div class="gallery-card-img-wrap">
                  <img src="{{ asset('images/eglise-interieur.jpg') }}" alt="Sanctuaire et nef">
                  <span class="gallery-card-badge bg-warning text-dark">Sanctuaire</span>
                </div>
                <div class="gallery-card-caption">
                  <h4>Le Sanctuaire & La Nef</h4>
                  <p>Charpente voûtée en bois noble et bancs où notre communauté s'assemble dans la prière.</p>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="gallery-card">
                <div class="gallery-card-img-wrap">
                  <img src="{{ asset('images/saint-vincent-enfants.jpg') }}" alt="Saint Vincent et les orphelins">
                  <span class="gallery-card-badge bg-danger text-white">Père des Pauvres</span>
                </div>
                <div class="gallery-card-caption">
                  <h4>Auprès des Orphelins</h4>
                  <p>Protecteur et père attentif des enfants délaissés au cœur des quartiers populaires.</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Slide 2 : 3 cartes (Bébés de la Charité, Croix, Dames de la Charité) -->
        <div class="carousel-item">
          <div class="row g-3">
            <div class="col-md-4">
              <div class="gallery-card">
                <div class="gallery-card-img-wrap">
                  <img src="{{ asset('images/saint-vincent-bebes-charite.jpg') }}" alt="Secours aux nouveau-nés">
                  <span class="gallery-card-badge bg-danger text-white">Œuvre des Bébés</span>
                </div>
                <div class="gallery-card-caption">
                  <h4>Secours aux Nouveau-nés</h4>
                  <p>Secours fraternel aux mères vulnérables et accueil des tout-petits abandonnés.</p>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="gallery-card">
                <div class="gallery-card-img-wrap">
                  <img src="{{ asset('images/saint-vincent-croix.jpg') }}" alt="Le Christ en Croix">
                  <span class="gallery-card-badge bg-warning text-dark">Prière Sacerdotale</span>
                </div>
                <div class="gallery-card-caption">
                  <h4>Le Cœur uni à la Croix</h4>
                  <p>Ferveur sacerdotale, humilité et abandon confiant à la Sainte Providence divine.</p>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="gallery-card">
                <div class="gallery-card-img-wrap">
                  <img src="{{ asset('images/saint-vincent-dames-charite.jpg') }}" alt="Dames de la Charité">
                  <span class="gallery-card-badge bg-danger text-white">Fraternité Active</span>
                </div>
                <div class="gallery-card-caption">
                  <h4>Dames & Filles de la Charité</h4>
                  <p>Mobilisation de la communauté paroissiale pour soigner et visiter les personnes malades.</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Slide 3 : 3 cartes (Halo de gloire, Logo de dévotion, Église) -->
        <div class="carousel-item">
          <div class="row g-3">
            <div class="col-md-4">
              <div class="gallery-card">
                <div class="gallery-card-img-wrap">
                  <img src="{{ asset('images/saint-vincent-halo.jpg') }}" alt="Saint Vincent de Paul halo">
                  <span class="gallery-card-badge bg-warning text-dark">Sainte Devise</span>
                </div>
                <div class="gallery-card-caption">
                  <h4>« Tout avec Charité »</h4>
                  <p>Le rouleau sacré de saint Vincent : modèle de vie chrétienne et d'amour du prochain.</p>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="gallery-card">
                <div class="gallery-card-img-wrap">
                  <img src="{{ asset('images/saint-vincent-logo.jpg') }}" alt="Icône officielle">
                  <span class="gallery-card-badge bg-danger text-white">Saint Patron</span>
                </div>
                <div class="gallery-card-caption">
                  <h4>Saint Vincent de Paul</h4>
                  <p>« Caritas Christi Urget Nos » : l'amour du Christ nous presse au cœur d'Abobo Doumé.</p>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="gallery-card">
                <div class="gallery-card-img-wrap">
                  <img src="{{ asset('images/eglise-facade.jpg') }}" alt="Façade Paroissiale">
                  <span class="gallery-card-badge bg-warning text-dark">Diocèse de Yopougon</span>
                </div>
                <div class="gallery-card-caption">
                  <h4>Une Maison de Prière</h4>
                  <p>Une communauté vivante unie dans la louange, l'Eucharistie et le partage solidaire.</p>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

      <!-- Indicateurs de la galerie -->
      <div class="carousel-indicators position-relative mt-3 mb-0">
        <button type="button" data-bs-target="#galerieCarousel" data-bs-slide-to="0" class="active" aria-current="true" style="width:28px; height:4px; border-radius:2px; background-color:var(--bordeaux); border:none;"></button>
        <button type="button" data-bs-target="#galerieCarousel" data-bs-slide-to="1" style="width:28px; height:4px; border-radius:2px; background-color:var(--bordeaux); border:none;"></button>
        <button type="button" data-bs-target="#galerieCarousel" data-bs-slide-to="2" style="width:28px; height:4px; border-radius:2px; background-color:var(--bordeaux); border:none;"></button>
      </div>
    </div>
  </div>
</section>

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


{{-- ================= SECTION INTENTION DE MESSE EN LIGNE ================= --}}
<section class="py-5" style="background: linear-gradient(135deg, rgba(212, 169, 55, 0.08) 0%, rgba(39, 72, 184, 0.06) 100%); border-bottom: 1px solid var(--parchemin);">
  <div class="container" style="max-width:1100px">
    <div class="row align-items-center g-4">
      <div class="col-lg-8">
        <span class="badge bg-warning-subtle text-dark border border-warning px-3 py-2 rounded-pill fw-semibold mb-2">
          <i class="bi bi-candle-fill text-danger me-1"></i> Nouveau service paroissial
        </span>
        <h2 class="h3 fw-bold text-dark mt-2 mb-2" style="font-family:'Cinzel',serif">
          Faites cÃ©lÃ©brer une messe sans vous dÃ©placer
        </h2>
        <p class="text-muted mb-3" style="font-size:1.05rem">
          Vous pouvez dÃ©sormais confier vos intentions de priÃ¨re (Action de grÃ¢ce, Repos d'un dÃ©funt, GuÃ©rison, Examen...) directement depuis chez vous. RÃ©glez votre offrande en toute sÃ©curitÃ© via <strong>GeniusPay</strong> (Wave, Orange Money, MTN, Moov ou Carte bancaire) et recevez immÃ©diatement votre reÃ§u officiel de messe.
        </p>
        <div class="d-flex flex-wrap gap-3 small text-muted">
          <span><i class="bi bi-check-circle-fill text-success me-1"></i> Offrande sÃ©curisÃ©e</span>
          <span><i class="bi bi-check-circle-fill text-success me-1"></i> Tirage hebdomadaire garanti</span>
          <span><i class="bi bi-check-circle-fill text-success me-1"></i> ReÃ§u officiel PDF instantanÃ©</span>
        </div>
      </div>
      <div class="col-lg-4 text-lg-end">
        <a href="{{ route('intentions.en-ligne.create') }}" class="btn btn-gold btn-lg py-3 px-4 fw-bold shadow-lg text-nowrap">
          <i class="bi bi-heart-fill text-danger me-2"></i>Faire une intention de messe
        </a>
      </div>
    </div>
  </div>
</section>


{{-- ================= Ã€ PROPOS ================= --}}
<section id="apropos" class="block">
  <div class="container" style="max-width:1100px">
    <h2 class="section-title">Paroisse Saint Vincent de Paul d'Abobo DoumÃ©</h2>
    <p class="section-intro">DÃ©couvrez notre communautÃ© Ã  travers le mot de notre curÃ©, notre clergÃ© dÃ©vouÃ© et les mouvements paroissiaux.</p>


    <!-- PrÃ©sentation du clergÃ© -->
    <div class="card border-0 shadow-sm" style="border-radius: 1rem;">
      <div class="card-body p-4 p-lg-5">
        <h3 class="h4 mb-4" style="font-family: 'Cinzel', serif; color: var(--or);">
          <i class="bi bi-people-fill me-2"></i>Notre clergÃ©
        </h3>
        <p class="text-muted mb-4">
          Notre clergÃ© se dÃ©voue au service spirituel et pastoral de notre communautÃ©.
          Chaque membre apporte sa contribution Ã  la vie de notre paroisse.
        </p>

        <div class="row g-4">
          @forelse($clerge as $membre)
          <div class="col-md-6 col-lg-4">
            <div class="text-center">
              <div class="mb-3">
                @if($membre->photo)
                <img src="{{ asset('storage/' . $membre->photo) }}" class="rounded-circle" style="width: 120px; height: 120px; object-fit: cover; border: 3px solid var(--or);" alt="{{ $membre->nom_complet }}">
                @else
                <img src="{{ asset('images/saint-vincent-logo.jpg') }}" class="rounded-circle" style="width: 120px; height: 120px; object-fit: cover; border: 3px solid var(--or);" alt="{{ $membre->nom_complet }}">
                @endif
              </div>
              <h5 class="mb-1" style="font-family: 'Cinzel', serif;">PÃ¨re {{ $membre->nom_complet }}</h5>
              <p class="text-muted small mb-2">{{ \App\Models\Clerge::ROLES[$membre->role] ?? $membre->role }}</p>
              <p class="small text-muted">{{ $membre->biographie ?? 'Membre du clergÃ© de la paroisse.' }}</p>
            </div>
          </div>
          @empty
          <div class="col-12">
            <p class="text-muted text-center">Aucun membre du clergÃ© enregistrÃ© pour le moment.</p>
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
          Le conseil de la paroisse assiste le curÃ© dans la gestion administrative et pastorale de la communautÃ©.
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
            <p class="text-muted text-center">Aucun membre du conseil enregistrÃ©.</p>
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
          Nos mouvements paroissiaux sont animÃ©s par des responsables dÃ©vouÃ©s qui organisent les activitÃ©s spirituelles et sociales.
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
            <p class="text-muted text-center">Aucun mouvement paroissial enregistrÃ©.</p>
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
    <p class="section-intro">Les derniÃ¨res nouvelles de la paroisse et les prochaines dates Ã  retenir.</p>

    <div class="row g-5">

      {{-- Prochains rendez-vous --}}
      <aside class="col-lg-4 order-first order-lg-last" aria-label="Prochains rendez-vous">
        <div class="an-agenda">
          <h3><i class="bi bi-calendar-event-fill"></i>Prochains rendez-vous</h3>
          <p class="an-intro">Les Ã©vÃ©nements Ã  venir :</p>
          <ul>
            @if(isset($evenements))
              @forelse($evenements as $e)
                <li>
                  <div class="an-date" aria-hidden="true">{{ $e->date_heure->format('d') }}</div>
                  <div>
                    <div class="fw-semibold">{{ $e->titre }}</div>
                    <small>{{ $e->date_heure->format('H:i') }}@if($e->lieu) Â· {{ $e->lieu }}@endif</small>
                  </div>
                </li>
              @empty
                <li class="an-vide">Rien de programmÃ©.</li>
              @endforelse
            @else
              <li class="an-vide">Rien de programmÃ©.</li>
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
            <p class="an-vide">Aucune information pour le moment. Revenez bientÃ´t.</p>
          @endforelse
        @else
          <p class="an-vide">Aucune information pour le moment. Revenez bientÃ´t.</p>
        @endif

      </div>
    </div>
  </div>
</section>


@endsection
