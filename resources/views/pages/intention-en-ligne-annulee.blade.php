@extends('layouts.public')
@section('titre', 'Paiement non finalisé — Paroisse Saint Vincent de Paul d\'Abobo Doumé')

@section('content')
<div class="container py-5 my-4" style="max-width: 680px">
  <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 text-center">
    <div class="mb-3">
      <span class="d-inline-flex p-3 rounded-circle bg-warning-subtle text-warning fs-1">
        <i class="bi bi-exclamation-triangle"></i>
      </span>
    </div>

    <h2 class="h3 fw-bold text-dark mb-2">Paiement non finalisé</h2>
    <p class="text-muted mb-4">
      Votre demande d'intention de messe pour <strong>{{ $intention->demandeur }}</strong> n'a pas encore été validée car le règlement n'a pas été complété sur GeniusPay.
    </p>

    <div class="bg-light p-3 rounded-3 text-start mb-4">
      <div class="d-flex justify-content-between py-1 border-bottom">
        <span class="text-muted">Référence de demande :</span>
        <strong class="font-monospace">{{ $intention->recu_numero }}</strong>
      </div>
      <div class="d-flex justify-content-between py-1 border-bottom">
        <span class="text-muted">Type :</span>
        <strong>{{ $intention->type_libelle }}</strong>
      </div>
      <div class="d-flex justify-content-between py-1">
        <span class="text-muted">Montant de l'offrande :</span>
        <strong>{{ number_format($intention->offrande, 0, ',', ' ') }} FCFA</strong>
      </div>
    </div>

    <div class="d-flex flex-column flex-sm-row gap-2 justify-content-center">
      <a href="{{ route('intentions.en-ligne.create') }}" class="btn btn-gold btn-lg fw-semibold px-4">
        <i class="bi bi-arrow-repeat me-1"></i> Réessayer la demande
      </a>
      <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-lg px-4">
        <i class="bi bi-house me-1"></i> Retour à l'accueil
      </a>
    </div>
  </div>
</div>
@endsection
