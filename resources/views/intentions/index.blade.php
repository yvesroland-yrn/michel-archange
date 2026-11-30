@extends('layouts.paroisse')
@section('contenu')

<style>
  .filter-card {
    background: #FFFFFF;
    border: 1px solid #E6E1D3;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
  }
  .filter-card-header {
    background: #FAF7F0;
    border-bottom: 1px solid #E6E1D3;
    padding: 10px 16px;
    font-weight: 600;
    color: #7A1515;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  .summary-banner {
    background: #7A1515;
    color: #FFFFFF;
    border-radius: 8px;
    padding: 12px 18px;
    margin-bottom: 16px;
  }
  .btn-tirer-pdf {
    background: #7A1515;
    color: #FFFFFF;
    border: 1px solid #7A1515;
    font-weight: 600;
  }
  .btn-tirer-pdf:hover {
    background: #5e0f0f;
    color: #FFFFFF;
  }
  .btn-tirer-word {
    background: #C59B27;
    color: #1a1a1a;
    border: 1px solid #B8860B;
    font-weight: 600;
  }
  .btn-tirer-word:hover {
    background: #b38b20;
    color: #000000;
  }
</style>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div>
        <h1 class="h3 mb-1 text-dark">{{ $titre }}</h1>
        <p class="text-muted small mb-0">Gestion et tirage des intentions de messe paroissiales &bull; Diocèse de Yopougon</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('intentions.tirer-messe-pdf', request()->all()) }}" target="_blank" class="btn btn-tirer-pdf shadow-sm">
            <i class="bi bi-printer-fill me-1"></i> Tirer la liste (PDF)
        </a>
        <a href="{{ route('intentions.tirer-messe-word', request()->all()) }}" class="btn btn-tirer-word shadow-sm">
            <i class="bi bi-file-earmark-word-fill me-1"></i> Tirer la liste (Word)
        </a>
        <a href="{{ route('intentions.en-ligne.create') }}" target="_blank" class="btn btn-outline-info">
            <i class="bi bi-box-arrow-up-right me-1"></i> Guichet en ligne
        </a>
        <a href="{{ route($route.'.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Enregistrer (Guichet)
        </a>

        <div class="dropdown">
            <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-download me-1"></i> Autres exports
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow">
                <li><h6 class="dropdown-header">Format CSV (Excel)</h6></li>
                <li><a class="dropdown-item" href="{{ route('intentions.export', ['type' => 'tous']) }}"><i class="bi bi-filetype-csv me-2"></i>Toutes les intentions (CSV)</a></li>
                <li><a class="dropdown-item" href="{{ route('intentions.export', ['type' => 'action_grace']) }}"><i class="bi bi-filetype-csv me-2"></i>Actions de grâce (CSV)</a></li>
                <li><a class="dropdown-item" href="{{ route('intentions.export', ['type' => 'repos_eternel']) }}"><i class="bi bi-filetype-csv me-2"></i>Repos éternel (CSV)</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><h6 class="dropdown-header">Tirage Hebdomadaire</h6></li>
                <li><a class="dropdown-item" href="{{ route('intentions.tirage') }}"><i class="bi bi-shuffle me-2"></i>Module de tirage hebdomadaire</a></li>
            </ul>
        </div>
    </div>
</div>

{{-- Panneau de filtrage liturgique par Jour et Heure de messe --}}
<div class="card filter-card mb-3">
    <div class="filter-card-header">
        <span><i class="bi bi-funnel-fill me-1"></i> Filtre de célébration liturgique (Jour & Heure de Messe)</span>
        <span class="badge bg-secondary">{{ $totalFiltreCount }} résultat(s)</span>
    </div>
    <div class="card-body p-3">
        <form method="GET" action="{{ route('intentions.index') }}" class="row g-2 align-items-end">
            {{-- Conserver le filtre d'origine si actif --}}
            @if(request('filtre'))
                <input type="hidden" name="filtre" value="{{ request('filtre') }}">
            @endif

            {{-- 1. Date exacte de la messe --}}
            <div class="col-md-3 col-sm-6">
                <label class="form-label small fw-bold mb-1 text-secondary">Date de la messe</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
                    <input type="date" name="date" class="form-control form-control-sm" value="{{ request('date', $date) }}">
                </div>
            </div>

            {{-- 2. Jour de messe --}}
            <div class="col-md-2 col-sm-6">
                <label class="form-label small fw-bold mb-1 text-secondary">Jour de célébration</label>
                <select name="jour" class="form-select form-select-sm">
                    <option value="tous" {{ request('jour', $jour) === 'tous' ? 'selected' : '' }}>-- Tous les jours --</option>
                    @foreach(\App\Models\Intention::JOURS_MESSE as $codeJour => $libelleJour)
                        <option value="{{ $codeJour }}" {{ request('jour', $jour) === $codeJour ? 'selected' : '' }}>
                            {{ $libelleJour }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- 3. Heure de messe --}}
            <div class="col-md-2 col-sm-6">
                <label class="form-label small fw-bold mb-1 text-secondary">Heure de la messe</label>
                <select name="heure" class="form-select form-select-sm">
                    <option value="tous" {{ request('heure', $heure) === 'tous' ? 'selected' : '' }}>-- Toutes heures --</option>
                    @foreach(\App\Models\Intention::HEURES_MESSE as $codeHeure => $libelleHeure)
                        <option value="{{ $codeHeure }}" {{ request('heure', $heure) === $codeHeure ? 'selected' : '' }}>
                            {{ $libelleHeure }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- 4. Type d'intention --}}
            <div class="col-md-2 col-sm-6">
                <label class="form-label small fw-bold mb-1 text-secondary">Type d'intention</label>
                <select name="type" class="form-select form-select-sm">
                    <option value="tous" {{ request('type', $type) === 'tous' ? 'selected' : '' }}>-- Tous types --</option>
                    @foreach(\App\Models\Intention::TYPES as $codeType => $libelleType)
                        <option value="{{ $codeType }}" {{ request('type', $type) === $codeType ? 'selected' : '' }}>
                            {{ $libelleType }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- 5. Statut de paiement --}}
            <div class="col-md-1 col-sm-6">
                <label class="form-label small fw-bold mb-1 text-secondary">Statut</label>
                <select name="statut_filtre" class="form-select form-select-sm">
                    <option value="tous" {{ request('statut_filtre', $statutFiltre) === 'tous' ? 'selected' : '' }}>Tous</option>
                    <option value="paye" {{ request('statut_filtre', $statutFiltre) === 'paye' ? 'selected' : '' }}>Payé</option>
                    <option value="en_attente" {{ request('statut_filtre', $statutFiltre) === 'en_attente' ? 'selected' : '' }}>En attente</option>
                </select>
            </div>

            {{-- 6. Boutons d'action --}}
            <div class="col-md-2 col-sm-12 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-dark flex-grow-1">
                    <i class="bi bi-filter"></i> Filtrer
                </button>
                @if(request('date') || (request('jour') && request('jour') !== 'tous') || (request('heure') && request('heure') !== 'tous') || (request('type') && request('type') !== 'tous') || (request('statut_filtre') && request('statut_filtre') !== 'tous') || request('q'))
                    <a href="{{ route('intentions.index', array_filter(['filtre' => request('filtre')])) }}" class="btn btn-sm btn-outline-danger" title="Effacer tous les filtres">
                        <i class="bi bi-x-circle"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Bannière récapitulative pour le célébrant et l'ambon --}}
@if(request('date') || (request('jour') && request('jour') !== 'tous') || (request('heure') && request('heure') !== 'tous'))
<div class="summary-banner d-flex flex-wrap justify-content-between align-items-center gap-3 shadow-sm">
    <div class="d-flex align-items-center gap-3">
        <div style="font-size: 2rem;"><i class="bi bi-book-half"></i></div>
        <div>
            <div class="fw-bold fs-6 text-uppercase" style="letter-spacing: 0.5px; color: #F8E7B2;">
                Liste de messe ciblée pour la célébration
            </div>
            <div>
                <strong>
                    @if(request('date'))
                        {{ \Carbon\Carbon::parse(request('date'))->locale('fr')->isoFormat('dddd D MMMM YYYY') }}
                    @elseif(request('jour') && request('jour') !== 'tous')
                        {{ ucfirst(request('jour')) }}
                    @endif
                </strong>
                @if(request('heure') && request('heure') !== 'tous')
                    &bull; Messe de <strong>{{ request('heure') }}</strong>
                @endif
                &bull; <span class="badge bg-light text-dark">{{ $totalFiltreCount }} intention(s)</span>
                &bull; Offrandes : <strong>{{ number_format($totalFiltreOffrandes, 0, ',', ' ') }} FCFA</strong>
            </div>
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('intentions.tirer-messe-pdf', request()->all()) }}" target="_blank" class="btn btn-sm btn-light text-dark fw-bold shadow-sm">
            <i class="bi bi-printer-fill text-danger me-1"></i> Imprimer feuille d'ambon (PDF)
        </a>
        <a href="{{ route('intentions.tirer-messe-word', request()->all()) }}" class="btn btn-sm btn-outline-light fw-bold">
            <i class="bi bi-file-earmark-word me-1"></i> Télécharger Word (.docx)
        </a>
    </div>
</div>
@endif

{{-- Onglets de filtrage par origine (Guichet / En ligne GeniusPay) --}}
<div class="card mb-3 border-0 shadow-sm">
    <div class="card-body p-2 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <ul class="nav nav-pills">
            <li class="nav-item">
                <a class="nav-link {{ ($filtre ?? 'tous') === 'tous' ? 'active' : '' }}" href="{{ route('intentions.index', array_filter(['date' => request('date'), 'jour' => request('jour'), 'heure' => request('heure'), 'type' => request('type')])) }}">
                    <i class="bi bi-list-ul me-1"></i> Toutes les demandes 
                    <span class="badge {{ ($filtre ?? 'tous') === 'tous' ? 'bg-light text-dark' : 'bg-secondary' }} ms-1">{{ $countTous ?? 0 }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ ($filtre ?? '') === 'en_ligne' ? 'active' : '' }}" href="{{ route('intentions.index', array_merge(['filtre' => 'en_ligne'], array_filter(['date' => request('date'), 'jour' => request('jour'), 'heure' => request('heure'), 'type' => request('type')]))) }}">
                    <i class="bi bi-globe me-1"></i> Faites en ligne 
                    <span class="badge {{ ($filtre ?? '') === 'en_ligne' ? 'bg-light text-dark' : 'bg-info text-dark' }} ms-1">{{ $countEnLigne ?? 0 }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ ($filtre ?? '') === 'en_ligne_paye' ? 'active' : '' }}" href="{{ route('intentions.index', array_merge(['filtre' => 'en_ligne_paye'], array_filter(['date' => request('date'), 'jour' => request('jour'), 'heure' => request('heure'), 'type' => request('type')]))) }}">
                    <i class="bi bi-check2-circle me-1"></i> En ligne payées (GeniusPay) 
                    <span class="badge {{ ($filtre ?? '') === 'en_ligne_paye' ? 'bg-light text-dark' : 'bg-success' }} ms-1">{{ $countEnLignePayees ?? 0 }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ ($filtre ?? '') === 'guichet' ? 'active' : '' }}" href="{{ route('intentions.index', array_merge(['filtre' => 'guichet'], array_filter(['date' => request('date'), 'jour' => request('jour'), 'heure' => request('heure'), 'type' => request('type')]))) }}">
                    <i class="bi bi-building me-1"></i> Au guichet 
                    <span class="badge {{ ($filtre ?? '') === 'guichet' ? 'bg-light text-dark' : 'bg-secondary' }} ms-1">{{ $countGuichet ?? 0 }}</span>
                </a>
            </li>
        </ul>
        <div class="text-muted small pe-2">
            <i class="bi bi-info-circle text-primary"></i> Les intentions payées en ligne ou au guichet sont directement prêtes pour les messes.
        </div>
    </div>
</div>

@if($searchable)
<form class="mb-3">
    @if(request('filtre')) <input type="hidden" name="filtre" value="{{ request('filtre') }}"> @endif
    @if(request('date')) <input type="hidden" name="date" value="{{ request('date') }}"> @endif
    @if(request('jour')) <input type="hidden" name="jour" value="{{ request('jour') }}"> @endif
    @if(request('heure')) <input type="hidden" name="heure" value="{{ request('heure') }}"> @endif
    @if(request('type')) <input type="hidden" name="type" value="{{ request('type') }}"> @endif
    <div class="input-group">
        <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Rechercher par demandeur, intention, reçu, téléphone...">
        <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i> Chercher</button>
    </div>
</form>
@endif

<div class="table-responsive">
    <table class="table table-striped table-hover bg-white align-middle shadow-sm rounded">
        <thead class="table-light">
            <tr>
                @foreach($columns as $l => $c)
                    <th>{{ $l }}</th>
                @endforeach
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
                <tr>
                    @foreach($columns as $c)
                        @php
                            $v = $c instanceof \Closure ? $c($item) : e(data_get($item, $c));
                            if ($v instanceof \Carbon\Carbon) {
                                $v = $v->format($v->format('H:i') === '00:00' ? 'd/m/Y' : 'd/m/Y H:i');
                            }
                        @endphp
                        <td>{!! $v !!}</td>
                    @endforeach
                    <td class="text-end text-nowrap">
                        @foreach($controller->linksFor($item) as $l => $u)
                            <a href="{{ $u }}" class="btn btn-sm btn-outline-secondary" @if(str_contains($l,'PDF')) target="_blank" @endif>{{ $l }}</a>
                        @endforeach
                        <a href="{{ route($route.'.edit', $item->id) }}" class="btn btn-sm btn-outline-primary" title="Modifier">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST" action="{{ route($route.'.destroy', $item->id) }}" class="d-inline" onsubmit="return confirm('Supprimer cette intention ?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" title="Supprimer">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($columns) + 1 }}" class="text-center text-muted py-4">
                        <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary"></i>
                        Aucune intention ne correspond aux critères sélectionnés.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $items->links() }}
</div>

@endsection
