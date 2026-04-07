@extends('layouts.app')
@section('title', 'Catalogue')

@section('content')

{{-- ── PAGE HEADER ── --}}
<div class="page-header">
  <div class="container">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
      <div>
        <h1 class="page-header-title"><i class="bi bi-car-front-fill me-2"></i>Notre Catalogue</h1>
        <p class="page-header-subtitle">{{ $cars->total() }} véhicule(s) trouvé(s)</p>
      </div>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb breadcrumb-premium mb-0">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
          <li class="breadcrumb-item active">Voitures</li>
        </ol>
      </nav>
    </div>
  </div>
</div>

<div class="container pb-5">

  {{-- ── CATEGORY TYPE PILLS ── --}}
  <div class="category-pills-wrap">
    <div class="category-pills">
      <a href="{{ route('cars.index', array_merge(request()->except('type','page'), ['type'=>''])) }}"
         class="category-pill {{ empty($filters['type']) ? 'active' : '' }}">
        <i class="bi bi-grid-fill"></i> Tous
      </a>
      @foreach([
        'berline'    => ['Berline',    'bi-car-front'],
        'suv'        => ['SUV',        'bi-truck'],
        'citadine'   => ['Citadine',   'bi-ev-front'],
        'sport'      => ['Sport',      'bi-speedometer2'],
        'luxe'       => ['Luxe',       'bi-gem'],
        'cabriolet'  => ['Cabriolet',  'bi-sun'],
        'monospace'  => ['Monospace',  'bi-people-fill'],
        'utilitaire' => ['Utilitaire', 'bi-box2-fill'],
      ] as $val => [$label, $icon])
      <a href="{{ route('cars.index', array_merge(request()->except('type','page'), ['type'=>$val])) }}"
         class="category-pill {{ ($filters['type'] ?? '') === $val ? 'active' : '' }}">
        <i class="bi {{ $icon }}"></i> {{ $label }}
      </a>
      @endforeach
    </div>
  </div>

  {{-- ── FILTER TOOLBAR ── --}}
  @php
    $activeFilters = array_filter([
      'search'    => $filters['search']    ?? null,
      'marque'    => $filters['marque']    ?? null,
      'type'      => $filters['type']      ?? null,
      'carburant' => $filters['carburant'] ?? null,
      'places'    => $filters['places']    ?? null,
    ]);
    $activeCount = count($activeFilters);
  @endphp

  <form method="GET" action="{{ route('cars.index') }}" id="filter-form">

    <div class="filter-toolbar">
      <div class="filter-toolbar-top">

        {{-- Mobile toggle --}}
        <button type="button"
          class="filter-toggle-btn {{ $activeCount ? 'has-active' : '' }}"
          id="filter-toggle" aria-expanded="false">
          <i class="bi bi-sliders"></i>
          <span id="filter-toggle-text">Filtres</span>
          @if($activeCount)
            <span class="filter-count-badge">{{ $activeCount }}</span>
          @endif
        </button>

        {{-- Search — always visible --}}
        <div style="flex:1;min-width:180px;position:relative;">
          <i class="bi bi-search" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--gray-2);font-size:.85rem;pointer-events:none;"></i>
          <input type="text" name="search" value="{{ $filters['search'] ?? '' }}"
            placeholder="Marque, modèle…"
            class="form-control-premium" style="padding-left:36px;min-height:42px;">
        </div>

        {{-- Sort — always visible --}}
        <select name="sort" class="form-select-premium auto-filter" style="min-width:170px;flex-shrink:0;">
          <option value="prix_asc"   {{ $sort === 'prix_asc'   ? 'selected' : '' }}>Prix croissant</option>
          <option value="prix_desc"  {{ $sort === 'prix_desc'  ? 'selected' : '' }}>Prix décroissant</option>
          <option value="annee_desc" {{ $sort === 'annee_desc' ? 'selected' : '' }}>Année récente</option>
          <option value="marque_asc" {{ $sort === 'marque_asc' ? 'selected' : '' }}>Marque A-Z</option>
        </select>

        {{-- Desktop submit --}}
        <button type="submit" class="btn-primary-premium d-none d-md-inline-flex" style="padding:9px 22px;font-size:.88rem;flex-shrink:0;">
          <i class="bi bi-search"></i> Filtrer
        </button>
      </div>

      {{-- Collapsible advanced filters --}}
      <div class="filter-drawer-body" id="filter-body">
        <div class="row g-3">
          <div class="col-sm-6 col-lg-3">
            <label class="form-label-premium">Marque</label>
            <select name="marque" class="form-select-premium auto-filter">
              <option value="">Toutes les marques</option>
              @foreach($marques as $m)
                <option value="{{ $m }}" {{ ($filters['marque'] ?? '') === $m ? 'selected' : '' }}>{{ $m }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-sm-6 col-lg-3">
            <label class="form-label-premium">Type</label>
            <select name="type" class="form-select-premium auto-filter">
              <option value="">Tous les types</option>
              @foreach(['berline','suv','citadine','cabriolet','utilitaire','luxe','sport','monospace'] as $t)
                <option value="{{ $t }}" {{ ($filters['type'] ?? '') === $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-sm-6 col-lg-3">
            <label class="form-label-premium">Carburant</label>
            <select name="carburant" class="form-select-premium auto-filter">
              <option value="">Tous</option>
              @foreach(['essence','diesel','electrique','hybride','gpl'] as $c)
                <option value="{{ $c }}" {{ ($filters['carburant'] ?? '') === $c ? 'selected' : '' }}>{{ ucfirst($c) }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-sm-6 col-lg-3">
            <label class="form-label-premium">Places minimum</label>
            <select name="places" class="form-select-premium auto-filter">
              <option value="">Toutes</option>
              @foreach([2,4,5,7,9] as $p)
                <option value="{{ $p }}" {{ ($filters['places'] ?? '') == $p ? 'selected' : '' }}>{{ $p }}+ places</option>
              @endforeach
            </select>
          </div>
        </div>
        {{-- Mobile apply button --}}
        <div class="d-flex gap-2 mt-3 d-md-none">
          <button type="submit" class="btn-primary-premium" style="flex:1;justify-content:center;padding:10px;">
            <i class="bi bi-check2"></i> Appliquer les filtres
          </button>
          @if($activeCount)
          <a href="{{ route('cars.index') }}" class="btn-ghost" style="padding:10px 16px;" data-no-loading>
            <i class="bi bi-x-lg"></i>
          </a>
          @endif
        </div>
      </div>
    </div>

  </form>

  {{-- ── ACTIVE FILTER CHIPS ── --}}
  @if($activeCount)
  <div class="active-filters">
    @if(!empty($filters['search']))
    <span class="filter-chip">
      <i class="bi bi-search"></i>&nbsp;"{{ $filters['search'] }}"
      <a href="{{ route('cars.index', array_merge(request()->except('search','page'))) }}" data-no-loading><i class="bi bi-x"></i></a>
    </span>
    @endif
    @if(!empty($filters['marque']))
    <span class="filter-chip">
      <i class="bi bi-award-fill"></i>&nbsp;{{ $filters['marque'] }}
      <a href="{{ route('cars.index', array_merge(request()->except('marque','page'))) }}" data-no-loading><i class="bi bi-x"></i></a>
    </span>
    @endif
    @if(!empty($filters['type']))
    <span class="filter-chip">
      <i class="bi bi-tag-fill"></i>&nbsp;{{ ucfirst($filters['type']) }}
      <a href="{{ route('cars.index', array_merge(request()->except('type','page'))) }}" data-no-loading><i class="bi bi-x"></i></a>
    </span>
    @endif
    @if(!empty($filters['carburant']))
    <span class="filter-chip">
      <i class="bi bi-fuel-pump-fill"></i>&nbsp;{{ ucfirst($filters['carburant']) }}
      <a href="{{ route('cars.index', array_merge(request()->except('carburant','page'))) }}" data-no-loading><i class="bi bi-x"></i></a>
    </span>
    @endif
    @if(!empty($filters['places']))
    <span class="filter-chip">
      <i class="bi bi-people-fill"></i>&nbsp;{{ $filters['places'] }}+ places
      <a href="{{ route('cars.index', array_merge(request()->except('places','page'))) }}" data-no-loading><i class="bi bi-x"></i></a>
    </span>
    @endif
    <a href="{{ route('cars.index') }}" class="filter-reset-link" data-no-loading>
      <i class="bi bi-x-circle"></i> Tout effacer
    </a>
  </div>
  @endif

  {{-- ── RESULTS COUNT ── --}}
  <div class="results-header">
    <p class="results-count">
      <strong>{{ $cars->total() }}</strong>&nbsp;véhicule{{ $cars->total() > 1 ? 's' : '' }} trouvé{{ $cars->total() > 1 ? 's' : '' }}
    </p>
    @if($cars->hasPages())
    <span style="font-size:.8rem;color:var(--gray-2);">Page {{ $cars->currentPage() }}/{{ $cars->lastPage() }}</span>
    @endif
  </div>

  {{-- ── CARS GRID ── --}}
  @if($cars->count())
  <div class="row g-3 g-md-4 cars-grid">
    @foreach($cars as $car)
    <div class="col-12 col-sm-6 col-lg-4">
      <div class="car-card-v3">

        {{-- Image --}}
        <div class="cc3-img">
          <img src="{{ $car->image_url }}"
               alt="{{ $car->nom_complet }}"
               onerror="this.onerror=null;this.src='{{ url('images/car-placeholder.svg') }}'"
               loading="lazy">
          @if($car->is_featured)
            <div class="cc3-featured-badge"><i class="bi bi-star-fill"></i> Offre</div>
          @endif
          <div class="cc3-type">{{ ucfirst($car->type) }}</div>
          <div class="cc3-status">{!! $car->statut_badge !!}</div>
        </div>

        {{-- Body --}}
        <div class="cc3-body">
          <div class="cc3-brand">{{ $car->marque }}</div>
          <h5 class="cc3-name">{{ $car->modele }} <span style="color:var(--gray-2);font-weight:500;font-size:.88em;">{{ $car->annee }}</span></h5>
          <div class="cc3-specs">
            <div class="cc3-spec"><i class="bi bi-people-fill"></i>{{ $car->places }} places</div>
            <div class="cc3-spec"><i class="bi bi-fuel-pump-fill"></i>{{ ucfirst($car->carburant) }}</div>
            <div class="cc3-spec"><i class="bi bi-gear-fill"></i>{{ ucfirst($car->transmission) }}</div>
            <div class="cc3-spec"><i class="bi bi-calendar3"></i>{{ $car->annee }}</div>
          </div>
        </div>

        {{-- Footer --}}
        <div class="cc3-footer">
          <div class="cc3-price">
            <span class="cc3-price-amount">{{ number_format($car->prix_par_jour) }}</span>
            <span class="cc3-price-per">MAD/j</span>
          </div>
          <div class="cc3-actions">
            <a href="{{ route('cars.show', $car) }}" class="btn-cc3-ghost">
              <i class="bi bi-eye"></i> Détails
            </a>
            @if($car->isDisponible())
              <a href="{{ route('reservation.create', $car) }}" class="btn-cc3-primary">
                <i class="bi bi-calendar-plus"></i> Réserver
              </a>
            @else
              <span class="btn-cc3-unavailable">Indispo.</span>
            @endif
          </div>
        </div>

      </div>
    </div>
    @endforeach
  </div>

  {{-- ── PAGINATION ── --}}
  @if($cars->hasPages())
  <div class="d-flex justify-content-center mt-5">
    <nav>
      <ul class="pagination pagination-premium">
        @if($cars->onFirstPage())
          <li class="page-item disabled"><span class="page-link"><i class="bi bi-chevron-left"></i></span></li>
        @else
          <li class="page-item"><a class="page-link" href="{{ $cars->previousPageUrl() }}"><i class="bi bi-chevron-left"></i></a></li>
        @endif
        @foreach($cars->getUrlRange(max(1,$cars->currentPage()-2), min($cars->lastPage(),$cars->currentPage()+2)) as $page => $url)
          <li class="page-item {{ $page === $cars->currentPage() ? 'active' : '' }}">
            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
          </li>
        @endforeach
        @if($cars->hasMorePages())
          <li class="page-item"><a class="page-link" href="{{ $cars->nextPageUrl() }}"><i class="bi bi-chevron-right"></i></a></li>
        @else
          <li class="page-item disabled"><span class="page-link"><i class="bi bi-chevron-right"></i></span></li>
        @endif
      </ul>
    </nav>
  </div>
  @endif

  @else
  <div class="text-center" style="padding:72px 20px;">
    <i class="bi bi-search" style="font-size:3.5rem;color:var(--gray-3);display:block;margin-bottom:20px;"></i>
    <h4 style="color:var(--gray-1);font-weight:700;margin-bottom:8px;">Aucun véhicule trouvé</h4>
    <p style="color:var(--gray-2);max-width:340px;margin:0 auto 28px;font-size:.9rem;">
      Essayez d'élargir vos critères ou de réinitialiser les filtres.
    </p>
    <a href="{{ route('cars.index') }}" class="btn-primary-premium" style="padding:10px 28px;">
      <i class="bi bi-arrow-counterclockwise me-1"></i> Voir tous les véhicules
    </a>
  </div>
  @endif

</div>
@endsection

@push('scripts')
<script>
(function () {
  var btn   = document.getElementById('filter-toggle');
  var body  = document.getElementById('filter-body');
  var label = document.getElementById('filter-toggle-text');

  if (btn && body) {
    btn.addEventListener('click', function () {
      var open = body.classList.toggle('open');
      btn.setAttribute('aria-expanded', String(open));
      label.textContent = open ? 'Fermer' : 'Filtres';
    });
  }

  document.querySelectorAll('.auto-filter').forEach(function (el) {
    el.addEventListener('change', function () {
      document.getElementById('filter-form').submit();
    });
  });
})();
</script>
@endpush
