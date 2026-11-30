@extends('layouts.public')
@section('titre', 'Accueil â€” Paroisse Saint Vincent de Paul d\'Abobo DoumÃ©')
@section('content')
<style>
  #apropos{background:var(--ivoire)}
  #annonces{background:var(--ivoire)}

  .hero-split{
    position:relative;
    display:flex;
    min-height:620px;
    max-height:760px;
    background:var(--nuit-deep);
    overflow:hidden;
  }

  /* Volet gauche : dÃ©gradÃ© bordeaux profond */
  .hero-left{
    position:relative;
    z-index:2;
    flex:0 0 54%;
    display:flex;
    align-items:center;
    justify-content: center;
    background:var(--grad-ciel);
    padding:3.5rem 2.5rem 3.5rem clamp(1.5rem,6vw,5.5rem);
  }
  .hero-content{ max-width:500px; color:#fff; text-align: center; }

  .hero-split .crest{
    width:72px; height:72px; object-fit:cover;
    border-radius:50%;
    border:3px solid var(--or);
    box-shadow:0 0 0 5px rgba(197,155,39,.25), 0 8px 20px rgba(0,0,0,.5);
    margin-bottom:1.2rem;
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
    font-size:clamp(1.9rem,3.6vw,2.9rem);
    line-height:1.15;
    margin:0;
    color:#fff;
    text-shadow:0 4px 16px rgba(0,0,0,.4);
  }

  .hero-split .sub{
    margin:.5rem 0 0;
    font-weight:700;
    font-size:1.02rem;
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

  /* Volet droit : image */
  .hero-right{
    position:absolute;
    inset:0 0 0 46%;
    z-index:1;
    background-size:cover;
    background-position:center center;
  }

  /* Coupe biseautÃ©e */
  .hero-left::after{
    content:"";
    position:absolute;
    top:0; right:-1px; bottom:0;
    width:80px;
    background:var(--bordeaux);
    clip-path:polygon(0 0,100% 0,100% 100%,40% 100%);
    opacity:.92;
  }

  /* Showcase des 3 images */
  .parish-gallery-strip{
    margin-top:-35px;
    position:relative;
    z-index:10;
  }
  .photo-card{
    background:#fff;
    border-radius:16px;
    overflow:hidden;
    box-shadow:0 12px 32px rgba(66,10,10,.14);
    border:2px solid rgba(197,155,39,.25);
    transition:transform .3s ease, box-shadow .3s ease;
  }
  .photo-card:hover{
    transform:translateY(-6px);
    box-shadow:0 18px 40px rgba(66,10,10,.22);
    border-color:var(--or);
  }
  .photo-card img{
    width:100%;
    height:210px;
    object-fit:cover;
    transition:transform .5s ease;
  }
  .photo-card:hover img{
    transform:scale(1.05);
  }
  .photo-card .card-caption{
    padding:14px 18px;
    background:#fff;
  }
  .photo-card .card-caption h4{
    font-family:'Cinzel',serif;
    font-size:1rem;
    font-weight:700;
    color:var(--nuit);
    margin:0 0 4px;
  }
  .photo-card .card-caption p{
    font-size:.8rem;
    color:var(--brume);
    margin:0;
  }

  /* Mobile */
  @media (max-width:991px){
    .hero-split{ flex-direction:column-reverse; min-height:auto; max-height:none; }
    .hero-left{ flex:none; padding:2.5rem 1.5rem; }
    .hero-left::after{ display:none; }
    .hero-right{ position:relative; inset:auto; height:240px; }
    .hero-content{ max-width:100%; }
    .parish-gallery-strip{ margin-top:20px; }
  }

  /* Section Mot du curÃ© */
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
    margin-bottom: 1.5rem;
  }
  .ap-title i{ color: var(--or); margin-right: .5rem; }
  .ap-quote{
    font-size: 1.1rem;
      line-height: 1.8;
      color: var(--brume);
      font-style: italic;
      border-left: 4px solid var(--or);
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


{{-- ================= ACCUEIL HERO ================= --}}
<header id="accueil" class="hero-split">
  <div class="hero-left">
    <div class="hero-content">
      <div class="hero-badge">
        <i class="bi bi-geo-alt-fill"></i> DiocÃ¨se de Yopougon â€¢ Abobo-DoumÃ©
      </div>
      <img src="{{ asset('images/saint-vincent-logo.jpg') }}" class="crest d-block mx-auto" alt="Saint Vincent de Paul">
      <h1>Saint Vincent de Paul</h1>
      <p class="sub">D'Abobo DoumÃ© â€” ApÃ´tre de la CharitÃ©</p>
      <span class="hero-line"></span>
      <p class="verse">
        Â« Que tout se fasse dans la charitÃ© Â» <small style="display:block; opacity:.85; font-style:italic;">(1 Corinthiens 16, 14)</small>
        <b>Une paroisse fervente, fraternelle et solidaire au service de tous.</b>
      </p>
      <div class="hero-actions mt-3">
        <a href="{{ route('intentions.en-ligne.create') }}" class="btn btn-gold btn-lg fw-bold shadow">
          <i class="bi bi-heart-fill text-danger me-2"></i>Demander une intention de messe
        </a>
        <a href="#apropos" class="btn btn-outline-light btn-lg fw-semibold">
          <i class="bi bi-church me-2"></i>DÃ©couvrir la paroisse
        </a>
      </div>
    </div>
  </div>

  <div class="hero-right" style="background-image:url('{{ asset('images/eglise-facade.jpg') }}')"></div> 
</header>

{{-- ================= VITRINE DES LIEUX ET PATRON ================= --}}
<div class="container parish-gallery-strip" style="max-width:1100px">
  <div class="row g-3">
    <div class="col-md-4">
      <div class="photo-card">
        <img src="{{ asset('images/eglise-facade.jpg') }}" alt="FaÃ§ade de la paroisse Saint Vincent de Paul d'Abobo DoumÃ©">
        <div class="card-caption">
          <h4>La FaÃ§ade & Le Clocher</h4>
          <p>Â« Saint Vincent de Paul, ApÃ´tre de la CharitÃ© Â» surmontÃ© de la Croix victorieuse.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="photo-card">
        <img src="{{ asset('images/eglise-interieur.jpg') }}" alt="IntÃ©rieur de l'Ã©glise Saint Vincent de Paul">
        <div class="card-caption">
          <h4>Le Sanctuaire & La Nef</h4>
          <p>Charpente voÃ»tÃ©e en bois noble et bancs oÃ¹ notre communautÃ© s'assemble dans la priÃ¨re.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="photo-card">
        <img src="{{ asset('images/saint-vincent-logo.jpg') }}" alt="IcÃ´ne de Saint Vincent de Paul">
        <div class="card-caption">
          <h4>Saint Vincent de Paul</h4>
          <p>Notre saint patron : Â« Que tout se fasse dans la charitÃ© Â» au cÅ“ur de notre vie pastorale.</p>
        </div>
      </div>
    </div>
  </div>
</div>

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
