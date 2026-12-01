<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('titre', 'Paroisse Saint Vincent de Paul d\'Abobo Doumé')</title>
<meta name="description" content="Site officiel de la paroisse Saint Vincent de Paul d'Abobo Doumé (Diocèse de Yopougon) : horaires des messes, offrandes de messe en ligne, annonces et vie communautaire.">
<link rel="icon" href="{{ asset('images/saint-vincent-logo.jpg') }}" type="image/jpeg">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">

<style>
  :root{
    --bordeaux:    #7A1515;
    --bordeaux-deep:#420A0A;
    --bordeaux-clair:#9E2424;
    --nuit:        #420A0A;
    --nuit-deep:   #250505;
    --archange:    #7A1515;
    --or:          #C59B27;
    --or-clair:    #E8C564;
    --ivoire:      #FBF9F4;
    --carte:       #FFFFFF;
    --encre:       #1D1714;
    --brume:       #6B6158;
    --parchemin:   #EAE2D2;
    --bois:        #523626;
    --flamme:      #9E2424;
    --emeraude:    #1F8A55;

    --grad-ciel: linear-gradient(135deg, #250505 0%, #4D0C0C 45%, #7A1515 100%);
    --grad-or:   linear-gradient(135deg, #9C7516 0%, #E8C564 50%, #C59B27 100%);
    --grad-vincent: linear-gradient(135deg, #420A0A 0%, #7A1515 50%, #9E2424 100%);
    --ombre:     0 10px 30px -12px rgba(66, 10, 10, .28);
  }
  html{scroll-behavior:smooth;scroll-padding-top:76px;margin:0;padding:0}
  body{font-family:'Inter',system-ui,sans-serif;color:var(--encre);background:var(--ivoire);line-height:1.65;margin:0;padding:0;min-height:100vh;display:flex;flex-direction:column}
  h1,h2,h3,.brand-name{font-family:'Cinzel',Georgia,serif;letter-spacing:.02em}
  a{color:inherit}
  :focus-visible{outline:3px solid var(--or);outline-offset:3px}

  /* ---------- Barre de navigation ---------- */
  .site-nav {
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(250, 247, 240, 0.95) 100%);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    padding: .7rem 0;
    box-shadow: 0 4px 20px rgba(11, 27, 58, 0.08), 0 0 0 1px rgba(212, 169, 55, 0.1);
    border-bottom: 2px solid transparent;
    transition: all 0.3s ease;
  }
  .site-nav:hover {
    border-bottom-color: var(--or);
    box-shadow: 0 6px 30px rgba(11, 27, 58, 0.12), 0 0 0 1px rgba(212, 169, 55, 0.2);
  }

  /* Logo + nom */
  .site-nav .brand-logo {
    height: 50px;
    width: auto;
    border-radius: 12px;
    object-fit: cover;
    box-shadow: 0 4px 12px rgba(212, 169, 55, 0.2);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }
  .site-nav .brand-logo:hover {
    transform: scale(1.05) rotate(2deg);
    box-shadow: 0 6px 20px rgba(212, 169, 55, 0.4);
  }
  .site-nav .brand-name {
    display: flex;
    flex-direction: column;
    font-weight: 800;
    font-size: 1.1rem;
    letter-spacing: .12em;
    color: var(--nuit);
    line-height: 1.1;
    transition: color 0.3s ease;
  }
  .site-nav .brand-name:hover {
    color: var(--archange);
  }
  .site-nav .brand-name small {
    font-size: .58rem;
    font-weight: 600;
    letter-spacing: .08em;
    text-transform: uppercase;
    color: var(--nuit);
    opacity: .85;
    transition: opacity 0.3s ease;
  }
  .site-nav .brand-name:hover small {
    opacity: 1;
  }

  /* Liens */
  .site-nav .nav-link {
    color: var(--encre);
    font-weight: 600;
    font-size: .93rem;
    padding: .6rem 1rem;
    border-radius: 8px;
    position: relative;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    overflow: hidden;
  }
  .site-nav .nav-link::before {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    width: 0;
    height: 2px;
    background: var(--or);
    transition: all 0.3s ease;
    transform: translateX(-50%);
  }
  .site-nav .nav-link:hover {
    background: linear-gradient(135deg, rgba(212, 169, 55, 0.1) 0%, rgba(242, 217, 138, 0.15) 100%);
    color: var(--archange);
    transform: translateY(-2px);
  }
  .site-nav .nav-link:hover::before {
    width: 80%;
  }
  .site-nav .nav-link.active {
    background: linear-gradient(135deg, var(--or) 0%, var(--or-clair) 100%);
    color: var(--nuit);
    box-shadow: 0 4px 15px rgba(212, 169, 55, 0.4);
    transform: translateY(-2px);
  }
  .site-nav .nav-link.active::before {
    width: 0;
  }

  /* Boutons pilule */
  .btn-nav {
    border: 0;
    border-radius: 999px;
    padding: .6rem 1.3rem;
    font-weight: 700;
    font-size: .9rem;
    color: #fff;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
  }
  .btn-nav::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    transform: translate(-50%, -50%);
    transition: width 0.6s ease, height 0.6s ease;
  }
  .btn-nav:hover::before {
    width: 300px;
    height: 300px;
  }
  .btn-nav:hover { color: #fff; transform: translateY(-3px) scale(1.02); box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2); }
  .btn-nav:active { transform: translateY(-1px) scale(0.98); }
  .btn-nav-gold {
    background: linear-gradient(135deg, var(--or) 0%, var(--or-clair) 100%);
    box-shadow: 0 4px 15px rgba(212, 169, 55, 0.3);
  }
  .btn-nav-gold:hover {
    background: linear-gradient(135deg, var(--nuit) 0%, var(--nuit-deep) 100%);
    box-shadow: 0 6px 20px rgba(11, 27, 58, 0.4);
  }
  .btn-nav-archange {
    background: linear-gradient(135deg, var(--archange) 0%, #3a5bc8 100%);
    box-shadow: 0 4px 15px rgba(39, 72, 184, 0.3);
  }
  .btn-nav-archange:hover {
    background: linear-gradient(135deg, var(--nuit-deep) 0%, var(--nuit) 100%);
    box-shadow: 0 6px 20px rgba(11, 27, 58, 0.4);
  }
  .btn-nav-flamme {
    background: linear-gradient(135deg, var(--flamme) 0%, #e0453d 100%);
    box-shadow: 0 4px 15px rgba(200, 50, 43, 0.3);
  }
  .btn-nav-flamme:hover {
    background: linear-gradient(135deg, #a82820 0%, #8f221a 100%);
    box-shadow: 0 6px 20px rgba(168, 40, 32, 0.4);
  }
  .btn-gold{background:linear-gradient(135deg,var(--or) 0%,var(--or-clair) 100%);color:var(--nuit);font-weight:600;border:0;box-shadow:0 4px 15px rgba(212,169,55,0.3);transition:all 0.3s ease}
  .btn-gold:hover,.btn-gold:focus{background:linear-gradient(135deg,var(--nuit) 0%,var(--nuit-deep) 100%);color:var(--or-clair);transform:translateY(-2px);box-shadow:0 6px 20px rgba(11,27,58,0.4)}

  /* Navbar toggler button */
  .navbar-toggler {
    border: 2px solid var(--or);
    border-radius: 8px;
    padding: 0.5rem 0.75rem;
    transition: all 0.3s ease;
  }
  .navbar-toggler:hover {
    background: var(--or);
    transform: rotate(180deg);
  }
  .navbar-toggler:hover .navbar-toggler-icon {
    filter: brightness(0);
  }
  .navbar-toggler-icon {
    width: 1.25rem;
    height: 1.25rem;
    transition: filter 0.3s ease;
  }

  /* Mobile */
  @media (max-width: 991.98px) {
    .site-nav .nav-link { padding: .65rem .85rem; }

    /* Barre de navigation mobile fixe en bas - Dock arrondi moderne */
    .mobile-nav-dock {
      position: fixed;
      bottom: 0.75rem;
      left: 50%;
      transform: translateX(-50%);
      background: linear-gradient(135deg, rgba(255, 255, 255, 0.98) 0%, rgba(250, 247, 240, 0.98) 100%);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border: 1.5px solid rgba(197, 155, 39, 0.35);
      padding: 0.4rem 0.5rem;
      z-index: 1040;
      display: flex;
      justify-content: space-around;
      align-items: center;
      box-shadow: 0 8px 30px rgba(66, 10, 10, 0.18), 0 0 0 1px rgba(197, 155, 39, 0.15);
      border-radius: 20px;
      gap: 0.25rem;
      width: calc(100% - 20px);
      max-width: 440px;
      animation: slideUp 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }

    @keyframes slideUp {
      from {
        transform: translateX(-50%) translateY(100%);
        opacity: 0;
      }
      to {
        transform: translateX(-50%) translateY(0);
        opacity: 1;
      }
    }

    .mobile-nav-item {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      color: var(--encre);
      padding: 5px 4px 4px;
      border-radius: 12px;
      transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
      flex: 1;
      min-width: 0;
      position: relative;
    }

    .mobile-nav-item i {
      font-size: 1.25rem;
      line-height: 1.1;
      color: var(--brume);
      transition: all 0.25s ease;
    }

    .mobile-nav-item > div {
      position: relative;
      display: inline-block;
      line-height: 1;
    }

    .mobile-nav-item > div + span {
      margin-top: 0.15rem;
    }

    .mobile-nav-item > i + span {
      margin-top: 0.15rem;
    }

    .mobile-nav-item span {
      font-size: 0.68rem;
      font-weight: 700;
      color: var(--brume);
      margin-top: 2px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      max-width: 100%;
      letter-spacing: 0.2px;
      transition: all 0.25s ease;
    }

    .mobile-nav-item.active {
      background: linear-gradient(135deg, var(--bordeaux) 0%, var(--bordeaux-deep) 100%);
      box-shadow: 0 3px 12px rgba(122, 21, 21, 0.35);
      border: 1px solid var(--or);
    }

    .mobile-nav-item.active i,
    .mobile-nav-item.active span {
      color: #FFFFFF;
    }

    .mobile-nav-item:hover {
      background: rgba(197, 155, 39, 0.12);
      transform: translateY(-1px);
    }

    .mobile-nav-item:hover i {
      color: var(--bordeaux);
    }

    .mobile-nav-item:hover span {
      color: var(--bordeaux);
    }

    /* Badge de notification */
    .mobile-nav-badge {
      position: absolute;
      top: -0.35rem;
      right: -0.45rem;
      background: var(--flamme);
      color: #fff;
      font-size: 0.6rem;
      font-weight: 700;
      padding: 0.1rem 0.35rem;
      border-radius: 10px;
      min-width: 16px;
      text-align: center;
      line-height: 1.1;
      border: 1.5px solid #fff;
      box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }
      display: flex;
      align-items: center;
      justify-content: center;
      border: 2px solid #fff;
      box-shadow: 0 2px 6px rgba(200, 50, 43, 0.4);
      animation: pulse 2s infinite;
      z-index: 1;
    }

    @keyframes pulse {
      0%, 100% {
        transform: scale(1);
      }
      50% {
        transform: scale(1.1);
      }
    }

    /* Espace intégré dans le footer mobile pour le dock (évite tout vide blanc après le footer) */
    body {
      padding-bottom: 0 !important;
    }
    footer.site-foot {
      padding-bottom: 6rem !important;
    }
  }

  /* ---------- Sections ---------- */
  section.block{padding:5rem 0;background:var(--ivoire)}
  .section-title{font-size:clamp(1.6rem,3.2vw,2.2rem);font-weight:700;color:var(--nuit);margin-bottom:.4rem}
  .section-title::after{content:"";display:block;width:56px;height:3px;background:var(--or);margin-top:.7rem;border-radius:2px}
  .section-intro{color:var(--brume);max-width:40rem;margin-bottom:2.2rem}

  /* ---------- Accueil ---------- */
  .hero{
    position:relative;color:#fff;text-align:center;padding:7rem 1rem 6rem;
    background: var(--grad-ciel);
  }
  .hero .crest{width:116px;height:116px;border-radius:50%;border:4px solid var(--or);object-fit:cover;box-shadow:0 0 0 8px rgba(212,169,55,.15)}
  .hero h1{font-size:clamp(2rem,5.5vw,3.6rem);font-weight:700;margin:1.4rem 0 .3rem}
  .hero .sub{font-size:1.15rem;color:var(--or-clair);margin-bottom:1.2rem}
  .hero .verse{max-width:36rem;margin:0 auto 2rem;color:var(--or-clair);font-style:italic}
  .hero .verse b{font-style:normal;color:var(--or);font-weight:600}
  .hero-actions{display:flex;gap:.8rem;justify-content:center;flex-wrap:wrap}

  /* Bandeau horaires */
  .times{margin-top:-2.6rem;position:relative;z-index:2}
  .times-card{background:var(--carte);border:1px solid var(--parchemin);border-radius:1rem;box-shadow:var(--ombre)}
  .time-item{display:flex;gap:.9rem;align-items:flex-start;padding:1.3rem 1.4rem}
  .time-item + .time-item{border-left:1px solid var(--parchemin)}
  .time-item i{font-size:1.5rem;color:var(--or)}
  .time-item b{display:block;font-family:'Cinzel',serif}
  .time-item span{color:var(--brume);font-size:.93rem}
  @media (max-width:767px){.time-item + .time-item{border-left:0;border-top:1px solid var(--parchemin)}}

  /* Annonces */
  #annonces{background:var(--ivoire);border-top:1px solid var(--parchemin);border-bottom:1px solid var(--parchemin)}
  .an-title { font-family: 'Cinzel', serif; color: var(--nuit); font-size: 1.35rem; margin-bottom: 1.25rem; }
  .an-title i { color: var(--or); margin-right: .5rem; }

  /* Affiches : colonnes "maçonnerie", les affiches gardent leur format d'origine */
  .an-affiches { column-count: 2; column-gap: 1rem; }
  @media (max-width: 575.98px) { .an-affiches { column-count: 1; } }
  .an-affiche { break-inside: avoid; margin-bottom: 1rem; background: var(--carte); border-radius: .9rem; overflow: hidden;
                box-shadow: 0 .125rem .5rem rgba(0,0,0,.08); }
  .an-affiche img { display: block; width: 100%; height: auto; }
  .an-affiche .corps { padding: .9rem 1rem 1rem; }
  .an-affiche h4 { font-size: 1rem; margin-bottom: .35rem; }

  /* Informations : fil chronologique, date à gauche */
  .an-item { display: grid; grid-template-columns: 96px 1fr; gap: 1.25rem; padding: 1.25rem 0; border-bottom: 1px solid rgba(0,0,0,.08); }
  .an-item:first-child { padding-top: 0; }
  .an-item:last-child { border-bottom: 0; }
  .an-item time { color: var(--or); font-family: 'Cinzel', serif; font-weight: 600; font-size: .9rem; line-height: 1.3; }
  .an-item h4 { font-size: 1.1rem; margin-bottom: .4rem; }
  .an-item p { margin-bottom: 0; max-width: 70ch; }
  @media (max-width: 575.98px) { .an-item { grid-template-columns: 1fr; gap: .25rem; } }

  /* Agenda : colonne latérale qui reste visible au défilement */
  .an-agenda { background: var(--nuit); color: #fff; border-radius: 1rem; padding: 1.5rem; }
  @media (min-width: 992px) { .an-agenda { position: sticky; top: 90px; } }
  .an-agenda h3 { font-family: 'Cinzel', serif; font-size: 1.15rem; margin-bottom: 1.25rem; }
  .an-agenda h3 i { color: var(--or); margin-right: .5rem; }
  .an-agenda ul { list-style: none; padding: 0; margin: 0; }
  .an-agenda li { display: flex; gap: 1rem; align-items: center; padding: .85rem 0; border-top: 1px solid rgba(255,255,255,.15); }
  .an-agenda li:first-child { border-top: 0; padding-top: 0; }
  .an-agenda .an-intro { color: rgba(255,255,255,.8); margin-bottom: 1rem; }
  .an-date { width: 54px; flex-shrink: 0; text-align: center; background: var(--or); color: var(--nuit); border-radius: .6rem; padding: .6rem 0; line-height: 1; font-weight: 700; }
  .an-agenda small { color: rgba(255,255,255,.75); }

  .an-vide { color: #6c757d; padding: 1.5rem; border: 1px dashed rgba(0,0,0,.2); border-radius: .9rem; margin: 0; }
  .empty{color:var(--brume);padding:1rem 0}
  .agenda .empty{color:var(--or-clair);padding:1.4rem;text-align-center}

  /* Annonces avec images */
  .annonce-card-img{transition:transform .3s}
  .annonce-card-img:hover{transform:scale(1.05)}

  /* Contact */
  .contact-card{background:var(--carte);border:1px solid var(--parchemin);border-radius:1rem;padding:1.8rem}
  .contact-line{display:flex;gap:.9rem;margin-bottom:1.2rem}
  .contact-line i{width:42px;height:42px;flex:none;display:grid;place-items:center;border-radius:50%;background:var(--or-clair);color:var(--nuit);font-size:1.1rem}
  .contact-line b{display:block}
  .contact-line span,.contact-line a{color:var(--brume);text-decoration:none}
  .contact-line a:hover{color:var(--archange);text-decoration:underline}
  .form-control,.form-select{border-color:var(--parchemin);padding:.7rem .9rem;border-radius:.6rem}
  .form-control:focus{border-color:var(--or);box-shadow:0 0 0 .2rem rgba(212,169,55,.25)}
  .form-label{font-weight:500;font-size:.92rem}
  .alert-ok{background:#e9f6ee;border:1px solid #b8dfc6;color:#1d5b34;border-radius:.6rem;padding:.8rem 1rem;margin-bottom:1rem}

  /* Pied de page */
  footer.site-foot{background:var(--nuit);color:var(--ivoire);font-size:.92rem;position:relative;overflow:hidden;margin-top:auto;margin-bottom:0;padding-bottom:2rem}
  footer.site-foot::before{
    content:"";
    position:absolute;
    top:0;
    left:0;
    right:0;
    height:80px;
    background:linear-gradient(180deg,rgba(212,169,55,.15) 0%,transparent 100%);
    clip-path:polygon(0 100%,5% 60%,15% 80%,25% 50%,35% 70%,45% 40%,55% 60%,65% 30%,75% 50%,85% 20%,95% 40%,100% 100%);
  }
  footer.site-foot a{color:var(--ivoire);text-decoration:none;margin:0 .6rem}
  footer.site-foot a:hover{color:var(--or)}
  .footer-section{margin-bottom:2rem}
  .footer-section h4{color:#fff;font-family:'Cinzel',serif;margin-bottom:1rem;font-size:1.1rem}
  .footer-section ul{list-style:none;padding:0;margin:0}
  .footer-section ul li{margin-bottom:.5rem}
  .footer-section ul li a{display:block;padding:.2rem 0}
  .footer-section .social-icons a{
    display:inline-flex;
    width:36px;
    height:36px;
    border-radius:50%;
    background:rgba(255,255,255,.1);
    align-items:center;
    justify-content:center;
    margin-right:.5rem;
    transition:background .2s
  }
  .footer-section .social-icons a:hover{background:var(--or);color:var(--nuit)}
  .footer-newsletter input{
    background:rgba(255,255,255,.1);
    border:1px solid rgba(255,255,255,.2);
    color:#fff;
    padding:.6rem 1rem;
    border-radius:.4rem;
    width:100%;
    margin-bottom:.5rem
  }
  .footer-newsletter input::placeholder{color:rgba(255,255,255,.6)}
  .footer-newsletter input:focus{
    outline:none;
    border-color:var(--or);
    background:rgba(255,255,255,.15)
  }
  .footer-newsletter button{
    background:var(--or);
    color:var(--nuit);
    border:none;
    padding:.6rem 1.2rem;
    border-radius:.4rem;
    font-weight:600;
    cursor:pointer;
    transition:background .2s
  }
  .footer-newsletter button:hover{background:var(--nuit);color:var(--or-clair)}
  .footer-bottom{
    border-top:1px solid rgba(255,255,255,.1);
    padding-top:1.5rem;
    margin-top:2rem;
    font-size:.85rem
  }
  .payment-icons{display:flex;gap:.5rem;align-items:center}
  .payment-icons span{font-size:1.5rem}
  
  /* Logo du développeur (Codyng) — bandeau bas de page */
  .developer-credit{
    display:flex;
    align-items:center;
    gap: 10px;
    margin: 0;
  }
  .author-logo-wrap{
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #ffffff;
    border: 1px solid var(--or);
    border-radius: 999px;
    padding: 6px 20px;
    transition: transform .25s ease, box-shadow .25s ease;
  }
  .author-logo-wrap:hover{
    transform: scale(1.06);
    box-shadow: 0 0 0 2px rgba(212,169,55,0.35);
  }
  .author-logo{
    height: 40px;
    width: auto;
    display: block;
  }

  @media (max-width: 900px){
    .footer-main{ grid-template-columns: 1fr 1fr; }
    .newsletter-inner{ flex-direction: column; align-items:flex-start; }
  }
  @media (max-width: 560px){
    .footer-main{ grid-template-columns: 1fr; gap: 34px; }
    .footer-bottom-inner{ flex-direction: column; align-items:flex-start; }
  }

  .whatsapp-cta{
    margin-top: 24px;
    display:inline-flex;
    align-items:center;
    gap: 10px;
    padding: 11px 18px;
    border: 1px solid var(--or);
    border-radius: 999px;
    color: var(--encre);
    text-decoration:none;
    font-size: 12px;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    transition: all .3s ease;
  }
  .whatsapp-cta:hover{ background: var(--or); color: var(--nuit); }
  .whatsapp-cta i{ font-size: 16px; }

  /* Bouton retour en haut */
  .to-top{position:fixed;left:1.5rem;bottom:1.5rem;width:44px;height:44px;border-radius:50%;background:var(--or);color:var(--nuit);display:grid;place-items:center;text-decoration:none;box-shadow:var(--ombre);opacity:0;pointer-events:none;transition:opacity .2s;z-index:999}
  .to-top.show{opacity:1;pointer-events:auto}

  /* ---------- Bouton Flottant Intention de Messe (FAB) ---------- */
  .fab-intention-container {
    position: fixed;
    bottom: 28px;
    right: 28px;
    z-index: 1040;
    display: flex;
    align-items: center;
    gap: 12px;
  }
  .fab-intention-trigger {
    border: none;
    background: transparent;
    padding: 0;
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    text-decoration: none;
    position: relative;
    transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
  }
  .fab-btn-circle {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--bordeaux) 0%, var(--bordeaux-deep) 100%);
    border: 3px solid var(--or);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    box-shadow: 0 10px 25px rgba(66, 10, 10, 0.4), 0 0 0 2px rgba(197, 155, 39, 0.35);
    position: relative;
    z-index: 2;
    transition: all 0.3s ease;
  }
  .fab-intention-trigger:hover .fab-btn-circle {
    transform: scale(1.08) rotate(5deg);
    background: linear-gradient(135deg, var(--or) 0%, var(--or-clair) 100%);
    color: var(--nuit-deep);
    box-shadow: 0 14px 35px rgba(197, 155, 39, 0.6), 0 0 0 4px rgba(197, 155, 39, 0.4);
  }
  .fab-icon {
    width: 32px;
    height: 32px;
    filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));
    transition: transform 0.3s ease;
  }
  .fab-intention-trigger:hover .fab-icon {
    transform: scale(1.12);
  }

  /* Ondes de pulsation circulaire */
  .fab-pulse-ring, .fab-pulse-ring-2 {
    position: absolute;
    top: 50%;
    right: 0;
    transform: translate(0, -50%);
    width: 64px;
    height: 64px;
    border-radius: 50%;
    border: 2px solid var(--or);
    pointer-events: none;
    animation: fab-ripple 2.4s infinite cubic-bezier(0.2, 0.6, 0.35, 1);
  }
  .fab-pulse-ring-2 {
    animation-delay: 1.2s;
  }
  @keyframes fab-ripple {
    0% { transform: scale(1); opacity: 0.9; }
    100% { transform: scale(1.75); opacity: 0; }
  }

  /* Étiquette latérale */
  .fab-pill-label {
    background: linear-gradient(135deg, var(--bordeaux-deep) 0%, #250505 100%);
    color: var(--ivoire);
    border: 1.5px solid var(--or);
    padding: 8px 16px 8px 18px;
    border-radius: 999px;
    box-shadow: 0 8px 24px rgba(66, 10, 10, 0.35);
    display: inline-flex;
    align-items: center;
    gap: 8px;
    order: -1;
    transition: all 0.3s ease;
  }
  .fab-pill-title {
    font-family: 'Cinzel', serif;
    font-weight: 700;
    font-size: 0.92rem;
    letter-spacing: 0.5px;
    color: #fff;
  }
  .fab-pill-badge {
    background: linear-gradient(135deg, var(--or) 0%, var(--or-clair) 100%);
    color: #250505;
    font-size: 0.72rem;
    font-weight: 800;
    padding: 2px 8px;
    border-radius: 999px;
    text-transform: uppercase;
  }
  .fab-intention-trigger:hover .fab-pill-label {
    transform: translateX(-4px);
    border-color: var(--or-clair);
    box-shadow: 0 10px 28px rgba(197, 155, 39, 0.4);
  }

  /* Responsive Mobile / Tablette */
  @media (max-width: 991.98px) {
    .to-top {
      bottom: 80px;
      left: 12px;
      width: 40px;
      height: 40px;
    }
    .fab-intention-container {
      bottom: 76px;
      right: 12px;
      z-index: 1045;
    }
    .fab-intention-trigger {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 5px 14px 5px 6px;
      border-radius: 999px;
      background: linear-gradient(135deg, var(--bordeaux) 0%, var(--bordeaux-deep) 100%);
      border: 1.5px solid var(--or);
      box-shadow: 0 6px 20px rgba(66, 10, 10, 0.45), 0 0 0 1px rgba(197, 155, 39, 0.3);
    }
    .fab-btn-circle {
      width: 38px;
      height: 38px;
      min-width: 38px;
      box-shadow: none;
      border: 1.5px solid var(--or-clair);
      background: linear-gradient(135deg, var(--or) 0%, var(--or-clair) 100%);
      color: var(--nuit-deep);
    }
    .fab-icon {
      width: 20px;
      height: 20px;
    }
    .fab-pulse-ring, .fab-pulse-ring-2 {
      display: none;
    }
    .fab-pill-label {
      display: inline-flex !important;
      align-items: center;
      gap: 6px;
      background: transparent;
      border: none;
      padding: 0;
      box-shadow: none;
      order: 1;
    }
    .fab-pill-title {
      font-size: 0.82rem;
      font-weight: 700;
      color: #FFFFFF;
      white-space: nowrap;
      letter-spacing: 0.3px;
    }
    .fab-pill-badge {
      font-size: 0.62rem;
      font-weight: 800;
      padding: 2px 7px;
      border-radius: 999px;
      background: linear-gradient(135deg, var(--or) 0%, var(--or-clair) 100%);
      color: #250505;
      white-space: nowrap;
    }
  }

  @media (max-width: 480px) {
    .to-top {
      bottom: 74px;
      left: 8px;
      width: 36px;
      height: 36px;
    }
    .fab-intention-container {
      bottom: 72px;
      right: 8px;
    }
    .fab-intention-trigger {
      padding: 4px 10px 4px 5px;
      gap: 6px;
    }
    .fab-btn-circle {
      width: 32px;
      height: 32px;
      min-width: 32px;
    }
    .fab-icon {
      width: 17px;
      height: 17px;
    }
    .fab-pill-title {
      font-size: 0.74rem;
    }
    .fab-pill-badge {
      font-size: 0.58rem;
      padding: 1px 5px;
    }
  }

  @media (prefers-reduced-motion:reduce){html{scroll-behavior:auto}.to-top{transition:none}}
</style>
</head>
<body>

{{-- ================= NAVIGATION ================= --}}
<nav class="navbar navbar-expand-lg navbar-light site-nav sticky-top">
  <div class="container" style="max-width:1100px">
    <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
      <img src="{{ asset('images/saint-vincent-logo.jpg') }}" alt="Saint Vincent de Paul" class="brand-logo">
      <span class="brand-name">
        SAINT VINCENT DE PAUL
        <small>D'ABOBO DOUMÉ</small>
      </span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Ouvrir le menu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav mx-lg-auto align-items-lg-center gap-lg-1">
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}"><i class="bi bi-house-door-fill me-1"></i>Accueil</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('apropos') ? 'active' : '' }}" href="{{ route('apropos') }}"><i class="bi bi-info-circle-fill me-1"></i>À propos</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('annonces') ? 'active' : '' }}" href="{{ route('annonces') }}"><i class="bi bi-megaphone-fill me-1"></i>Annonces</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}"><i class="bi bi-envelope-fill me-1"></i>Contact</a></li>
      </ul>

      <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
        <a href="{{ route('login') }}" class="btn btn-nav btn-nav-gold">
          <i class="bi bi-person-fill me-1"></i>Espace de gestion
        </a>
      </div>
    </div>
  </div>
</nav>

{{-- ================= NAVIGATION MOBILE (DOCK) ================= --}}
<nav class="mobile-nav-dock d-lg-none">
  <a href="{{ route('home') }}" class="mobile-nav-item {{ request()->routeIs('home') ? 'active' : '' }}" aria-label="Accueil">
    <i class="bi bi-house-door-fill"></i>
    <span>Accueil</span>
  </a>
  <a href="{{ route('apropos') }}" class="mobile-nav-item {{ request()->routeIs('apropos') ? 'active' : '' }}" aria-label="À propos">
    <i class="bi bi-info-circle-fill"></i>
    <span>À propos</span>
  </a>
  <a href="{{ route('annonces') }}" class="mobile-nav-item {{ request()->routeIs('annonces') ? 'active' : '' }}" aria-label="Annonces">
    <div style="position: relative;">
      <i class="bi bi-megaphone-fill"></i>
      <span class="mobile-nav-badge">3</span>
    </div>
    <span>Annonces</span>
  </a>
  <a href="{{ route('contact') }}" class="mobile-nav-item {{ request()->routeIs('contact') ? 'active' : '' }}" aria-label="Contact">
    <i class="bi bi-envelope-fill"></i>
    <span>Contact</span>
  </a>
  <a href="{{ route('login') }}" class="mobile-nav-item {{ request()->routeIs('login') ? 'active' : '' }}" aria-label="Espace de gestion">
    <i class="bi bi-person-fill"></i>
    <span>Connexion</span>
  </a>
</nav>


@yield('content')


{{-- ================= PIED DE PAGE ================= --}}
<footer class="site-foot">
  <div class="container" style="max-width:1100px;padding-top:3rem">
    <div class="row g-4">
      <!-- Newsletter -->
      <div class="col-lg-3 footer-section">
        <h4>Restez informé</h4>
        <div class="footer-newsletter">
          <input type="email" placeholder="Votre email">
          <button type="button">S'ABONNER</button>
        </div>
        <div class="mt-3">
          <small class="text-muted">Diocèse de Yopougon • Abobo-Doumé</small>
        </div>
      </div>

      <!-- Liens rapides -->
      <div class="col-lg-3 footer-section">
        <h4>Liens utiles</h4>
        <ul>
          <li><a href="{{ route('home') }}">Accueil</a></li>
          <li><a href="{{ route('intentions.en-ligne.create') }}"><i class="bi bi-heart-fill text-warning me-1"></i>Intention de messe en ligne</a></li>
          <li><a href="{{ route('apropos') }}">À propos</a></li>
          <li><a href="{{ route('annonces') }}">Annonces</a></li>
          <li><a href="{{ route('contact') }}">Contact</a></li>
          <li><a href="{{ route('login') }}">Espace de gestion</a></li>
        </ul>
      </div>

      <!-- Informations -->
      <div class="col-lg-3 footer-section">
        <h4>Informations</h4>
        <ul>
          <li><a href="{{ route('home') }}#accueil">Horaires des messes</a></li>
          <li><a href="{{ route('apropos') }}#clerge">Notre clergé</a></li>
          <li><a href="{{ route('apropos') }}#mouvements">Mouvements & Chorales</a></li>
          <li><a href="{{ route('contact') }}">Accueil paroissial</a></li>
          <li><a href="{{ route('intentions.en-ligne.create') }}">Offrandes en ligne</a></li>
        </ul>
      </div>

      <!-- Contact -->
      <div class="col-lg-3 footer-section">
        <h4>Contact</h4>
        <ul>
          <li><i class="bi bi-geo-alt me-2"></i>Paroisse Saint Vincent de Paul</li>
          <li><i class="bi bi-geo-alt me-2"></i>Abobo-Doumé, Abidjan (Côte d'Ivoire)</li>
          <li><i class="bi bi-telephone me-2"></i>+225 25 20 00 00 00</li>
          <li><i class="bi bi-envelope me-2"></i>contact@saintvincent-abobodoume.ci</li>
          <li><i class="bi bi-clock me-2"></i>Mar-Ven: 08h30-18h00 | Sam: 08h30-12h00</li>
        </ul>
      </div>
    </div>

    <!-- Footer bottom -->
    <div class="footer-bottom">
      <div class="row align-items-center">
        <div class="col-md-6">
          <p class="mb-2">© {{ now()->year }} Paroisse Saint Vincent de Paul d'Abobo Doumé. Tous droits réservés.</p>
          <div class="developer-credit">
            <span>Développé par</span>
            <a href="https://wa.me/2250715085142" target="_blank" rel="noopener noreferrer" aria-label="Contacter le développeur sur WhatsApp" class="author-logo-wrap">
              <img src="{{ asset('images/codyng.png') }}" alt="Codyng - Yves Roland N." class="author-logo">
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</footer>

<a href="#accueil" class="to-top" id="toTop" aria-label="Retour en haut"><i class="bi bi-chevron-up"></i></a>

{{-- ================= BOUTON FLOTTANT INTENTION DE MESSE ================= --}}
<div class="fab-intention-container" id="fabIntentionContainer">
  <button type="button" class="fab-intention-trigger" data-bs-toggle="modal" data-bs-target="#modalIntentionFlottante" title="Faire une intention de messe en ligne">
    <span class="fab-pulse-ring"></span>
    <span class="fab-pulse-ring-2"></span>
    <span class="fab-btn-circle" aria-label="Faire une intention de messe">
      <svg class="fab-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M12 2C12.5 3.5 13.5 4.5 13.5 6C13.5 7.1 12.6 8 11.5 8C10.4 8 9.5 7.1 9.5 6C9.5 4.5 10.5 3.5 11 2" fill="#F59E0B" stroke="#D97706" stroke-width="1.2"/>
        <rect x="7" y="8" width="10" height="13" rx="2.5" fill="#FAF7F0" stroke="#0B1B3A" stroke-width="1.8"/>
        <line x1="12" y1="8" x2="12" y2="21" stroke="#D4A937" stroke-width="1.6"/>
        <line x1="9.5" y1="12" x2="14.5" y2="12" stroke="#D4A937" stroke-width="1.6"/>
      </svg>
    </span>
    <span class="fab-pill-label">
      <span class="fab-pill-title">Intention de messe</span>
      <span class="fab-pill-badge">En ligne</span>
    </span>
  </button>
</div>

{{-- ================= MODAL FORMULAIRE INTENTION DE MESSE ================= --}}
<div class="modal fade" id="modalIntentionFlottante" tabindex="-1" aria-labelledby="modalIntentionLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
    <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
      <div class="modal-header text-white" style="background: var(--grad-ciel); border-bottom: 2px solid var(--or);">
        <div class="d-flex align-items-center gap-2">
          <img src="{{ asset('images/saint-vincent-logo.jpg') }}" alt="Saint Vincent de Paul" style="width: 42px; height: 42px; border-radius: 50%; border: 2px solid var(--or); object-fit: cover;">
          <div>
            <h5 class="modal-title fw-bold mb-0" id="modalIntentionLabel" style="font-family:'Cinzel',serif">Demande d'Intention de Messe</h5>
            <small class="text-white-50">Paroisse Saint Vincent de Paul d'Abobo Doumé</small>
          </div>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
      </div>

      <div class="modal-body p-4 bg-light">
        @if(session('error'))
          <div class="alert alert-danger d-flex align-items-center mb-3 py-2 px-3">
            <i class="bi bi-exclamation-triangle-fill fs-5 me-2"></i>
            <div>{{ session('error') }}</div>
          </div>
        @endif

        @if($errors->any())
          <div class="alert alert-danger py-2 px-3 mb-3">
            <ul class="mb-0 ps-3 small">
              @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form method="POST" action="{{ route('intentions.en-ligne.store') }}" id="formModalIntention">
          @csrf

          <div class="bg-white p-3 rounded-3 shadow-sm mb-3 border">
            <h6 class="fw-bold text-dark mb-3 border-bottom pb-2">
              <i class="bi bi-person-fill text-warning me-1"></i> 1. Vos Coordonnées
            </h6>
            <div class="row g-2">
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Nom et prénom(s) du demandeur <span class="text-danger">*</span></label>
                <input type="text" name="demandeur" class="form-control" value="{{ old('demandeur') }}" placeholder="Votre nom complet" required>
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Numéro de téléphone <span class="text-danger">*</span></label>
                <input type="tel" name="telephone" class="form-control" value="{{ old('telephone') }}" placeholder="Ex: 07 00 00 00 00" required>
              </div>
              <div class="col-12">
                <label class="form-label small fw-semibold">Adresse email (pour le reçu)</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="nom@exemple.ci">
              </div>
            </div>
          </div>

          <div class="bg-white p-3 rounded-3 shadow-sm mb-3 border">
            <h6 class="fw-bold text-dark mb-3 border-bottom pb-2">
              <i class="bi bi-heart-pulse-fill text-danger me-1"></i> 2. Intention de prière
            </h6>
            <div class="mb-3">
              <label class="form-label small fw-semibold d-block">Type d'intention <span class="text-danger">*</span></label>
              <div class="row g-2">
                <div class="col-4">
                  <input type="radio" class="btn-check" name="type" id="m_type_grace" value="action_grace" {{ old('type', 'action_grace') === 'action_grace' ? 'checked' : '' }} required>
                  <label class="btn btn-outline-warning w-100 text-dark fw-bold btn-sm py-2 text-nowrap" for="m_type_grace">
                    <i class="fa-solid fa-hands-praying text-primary me-1"></i> Action de grâce
                  </label>
                </div>
                <div class="col-4">
                  <input type="radio" class="btn-check" name="type" id="m_type_repos" value="repos_eternel" {{ old('type') === 'repos_eternel' ? 'checked' : '' }}>
                  <label class="btn btn-outline-warning w-100 text-dark fw-bold btn-sm py-2 text-nowrap" for="m_type_repos">
                    <i class="fa-solid fa-cross text-secondary me-1"></i> Repos éternel
                  </label>
                </div>
                <div class="col-4">
                  <input type="radio" class="btn-check" name="type" id="m_type_autre" value="autre" {{ old('type') === 'autre' ? 'checked' : '' }}>
                  <label class="btn btn-outline-warning w-100 text-dark fw-bold btn-sm py-2 text-nowrap" for="m_type_autre">
                    <i class="fa-solid fa-dove text-info me-1"></i> Autre
                  </label>
                </div>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label small fw-semibold">Texte de l'intention <span class="text-danger">*</span></label>
              <textarea name="intention" rows="2" class="form-control" placeholder="Précisez votre intention confiée à la messe..." required>{{ old('intention') }}</textarea>
            </div>

            <div class="row g-2">
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Date souhaitée <span class="text-danger">*</span></label>
                <input type="date" name="date_messe" class="form-control" value="{{ old('date_messe', date('Y-m-d', strtotime('+1 day'))) }}" min="{{ date('Y-m-d') }}" required>
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Créneau de messe</label>
                <select name="jour_messe_detaille" class="form-select">
                  <option value="">Sélection automatique par tirage</option>
                  @foreach(\App\Models\Intention::JOURS_MESSE_DETAILLES as $k => $lbl)
                    <option value="{{ $k }}" {{ old('jour_messe_detaille') === $k ? 'selected' : '' }}>{{ $lbl }}</option>
                  @endforeach
                </select>
              </div>
            </div>
          </div>

          <div class="bg-white p-3 rounded-3 shadow-sm mb-3 border">
            <h6 class="fw-bold text-dark mb-2 border-bottom pb-2">
              <i class="bi bi-cash-coin text-success me-1"></i> 3. Offrande de messe
            </h6>
            <div class="d-flex flex-wrap gap-2 mb-2">
              <button type="button" class="btn btn-outline-secondary btn-sm modal-offrande-btn active" data-amount="3000">3 000 FCFA</button>
              <button type="button" class="btn btn-outline-secondary btn-sm modal-offrande-btn" data-amount="6000">6 000 FCFA</button>
              <button type="button" class="btn btn-outline-secondary btn-sm modal-offrande-btn" data-amount="9000">9 000 FCFA</button>
              <button type="button" class="btn btn-outline-secondary btn-sm modal-offrande-btn" data-amount="12000">12 000 FCFA</button>
              <button type="button" class="btn btn-outline-secondary btn-sm modal-offrande-btn" data-amount="15000">15 000 FCFA</button>
            </div>
            <div class="input-group">
              <input type="number" name="offrande" id="modalOffrandeInput" class="form-control fw-bold text-primary" value="3000" min="3000" step="500" required>
              <span class="input-group-text fw-bold">FCFA</span>
            </div>
          </div>

          <div class="alert alert-info py-2 px-3 small d-flex align-items-center gap-2 mb-3">
            <i class="bi bi-shield-lock-fill fs-5 text-primary"></i>
            <div>Paiement 100% sécurisé via <strong>GeniusPay</strong> (Wave, Orange, MTN, Moov, Carte). Reçu officiel délivré dès validation.</div>
          </div>

          <div class="d-grid gap-2">
            <button type="submit" class="btn btn-gold btn-lg fw-bold py-2 shadow" id="btnSubmitModal">
              <i class="bi bi-lock-fill me-1"></i> Valider et Payer avec GeniusPay (<span id="modalMontantTxt">3 000</span> FCFA)
            </button>
          </div>
        </form>
      </div>

      <div class="modal-footer bg-white d-flex justify-content-between py-2">
        <a href="{{ route('intentions.en-ligne.create') }}" class="small text-muted text-decoration-none">
          <i class="bi bi-arrows-fullscreen me-1"></i> Ouvrir en page complète
        </a>
        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Fermer</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Lien actif dans le menu selon la section visible
  (function(){
    var links = document.querySelectorAll('.site-nav .nav-link');
    var ids = ['accueil','apropos','annonces','contact'];
    var toTop = document.getElementById('toTop');
    function onScroll(){
      var y = window.scrollY + 120, current = 'accueil';
      ids.forEach(function(id){
        var el = document.getElementById(id);
        if (el && el.offsetTop <= y) current = id;
      });
      toTop.classList.toggle('show', window.scrollY > 500);
    }
    window.addEventListener('scroll', onScroll, {passive:true});
    onScroll();
    // Referme le menu mobile après un clic
    links.forEach(function(a){
      a.addEventListener('click', function(){
        var m = document.getElementById('menu');
        if (m.classList.contains('show')) bootstrap.Collapse.getOrCreateInstance(m).hide();
      });
    });

    // Gestion du bouton flottant et du modal intention de messe
    var fabTrigger = document.querySelector('.fab-intention-trigger');
    if (fabTrigger && window.location.pathname.indexOf('intentions-en-ligne') !== -1) {
      fabTrigger.removeAttribute('data-bs-toggle');
      fabTrigger.removeAttribute('data-bs-target');
      fabTrigger.addEventListener('click', function(e){
        e.preventDefault();
        var targetForm = document.getElementById('formIntention');
        if (targetForm) {
          targetForm.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      });
    }

    // Gestion des boutons de montant de l'offrande dans le modal
    var modalOffrandeInput = document.getElementById('modalOffrandeInput');
    var modalOffrandeBtns = document.querySelectorAll('.modal-offrande-btn');
    var modalMontantTxt = document.getElementById('modalMontantTxt');

    function updateModalMontant(val) {
      var n = parseInt(val, 10);
      if (modalMontantTxt) {
        modalMontantTxt.textContent = isNaN(n) ? '0' : n.toLocaleString('fr-FR');
      }
    }

    if (modalOffrandeInput && modalOffrandeBtns.length) {
      modalOffrandeBtns.forEach(function(btn){
        btn.addEventListener('click', function(){
          modalOffrandeBtns.forEach(function(b){ b.classList.remove('active', 'btn-secondary'); b.classList.add('btn-outline-secondary'); });
          this.classList.remove('btn-outline-secondary');
          this.classList.add('active', 'btn-secondary');
          var amt = this.getAttribute('data-amount');
          modalOffrandeInput.value = amt;
          updateModalMontant(amt);
        });
      });

      modalOffrandeInput.addEventListener('input', function(){
        var current = this.value;
        updateModalMontant(current);
        modalOffrandeBtns.forEach(function(b){
          if (b.getAttribute('data-amount') === current) {
            b.classList.remove('btn-outline-secondary');
            b.classList.add('active', 'btn-secondary');
          } else {
            b.classList.remove('active', 'btn-secondary');
            b.classList.add('btn-outline-secondary');
          }
        });
      });

      updateModalMontant(modalOffrandeInput.value);
    }

    var formModal = document.getElementById('formModalIntention');
    var btnSubmitModal = document.getElementById('btnSubmitModal');
    if (formModal && btnSubmitModal) {
      formModal.addEventListener('submit', function(){
        btnSubmitModal.disabled = true;
        btnSubmitModal.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span> Redirection vers GeniusPay...';
      });
    }

    @if(session('error') || $errors->any())
      var modalEl = document.getElementById('modalIntentionFlottante');
      if (modalEl && window.location.pathname.indexOf('intentions-en-ligne') === -1) {
        var myModal = new bootstrap.Modal(modalEl);
        myModal.show();
      }
    @endif
  })();
</script>
</body>
</html>