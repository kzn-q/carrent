@extends('layouts.app')
@section('title', $car->nom_complet)

@section('content')

<div class="page-header">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb breadcrumb-premium mb-2">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
        <li class="breadcrumb-item"><a href="{{ route('cars.index') }}">Voitures</a></li>
        <li class="breadcrumb-item active">{{ $car->nom_complet }}</li>
      </ol>
    </nav>
    <h1 class="page-header-title">{{ $car->marque }} {{ $car->modele }}</h1>
    <p class="page-header-subtitle">{{ $car->annee }} · {{ ucfirst($car->type) }} · {{ ucfirst($car->carburant) }}</p>
  </div>
</div>

<div class="container pb-5">
  <div class="row g-4">

    {{-- ──────────────────────────────────────────
         GAUCHE : Galerie + Specs techniques
    ────────────────────────────────────────── --}}
    <div class="col-lg-8">

      {{-- Galerie principale --}}
      <div class="car-gallery-main mb-2">
        <img id="mainCarImg"
          src="{{ $car->image_url }}"
          alt="{{ $car->nom_complet }}"
          onerror="this.onerror=null;this.src='{{ url('images/car-placeholder.svg') }}'"
          class="car-gallery-main-img">
      </div>

      {{-- Miniatures --}}
      @if($car->images->count())
      <div class="car-gallery-thumbs">
        <div class="car-gallery-thumb active">
          <img src="{{ $car->image_url }}"
            alt="Vue principale"
            onerror="this.onerror=null;this.src='{{ url('images/car-placeholder.svg') }}'"
            onclick="setMain(this.src)">
        </div>
        @foreach($car->images as $img)
        <div class="car-gallery-thumb">
          <img src="{{ $img->url }}"
            alt="Image {{ $loop->iteration }}"
            onerror="this.onerror=null;this.src='{{ url('images/car-placeholder.svg') }}'"
            onclick="setMain(this.src)">
        </div>
        @endforeach
      </div>
      @endif

      {{-- Description --}}
      @if($car->description)
      <div class="car-section-block mt-4">
        <h5 class="car-section-title"><i class="bi bi-info-circle text-primary me-2"></i>Description</h5>
        <p style="color:var(--gray-1);line-height:1.8;margin:0;">{{ $car->description }}</p>
      </div>
      @endif

      {{-- Caractéristiques techniques --}}
      <div class="car-section-block mt-4">
        <h5 class="car-section-title"><i class="bi bi-sliders text-primary me-2"></i>Caractéristiques techniques</h5>
        <div class="car-detail-specs">

          <div class="car-detail-spec">
            <i class="bi bi-car-front-fill"></i>
            <div>
              <div class="car-detail-spec-label">Marque</div>
              <div class="car-detail-spec-value">{{ $car->marque }}</div>
            </div>
          </div>

          <div class="car-detail-spec">
            <i class="bi bi-tag-fill"></i>
            <div>
              <div class="car-detail-spec-label">Modèle</div>
              <div class="car-detail-spec-value">{{ $car->modele }}</div>
            </div>
          </div>

          <div class="car-detail-spec">
            <i class="bi bi-calendar3"></i>
            <div>
              <div class="car-detail-spec-label">Année</div>
              <div class="car-detail-spec-value">{{ $car->annee }}</div>
            </div>
          </div>

          <div class="car-detail-spec">
            <i class="bi bi-palette-fill"></i>
            <div>
              <div class="car-detail-spec-label">Couleur</div>
              <div class="car-detail-spec-value">{{ $car->couleur }}</div>
            </div>
          </div>

          <div class="car-detail-spec">
            <i class="bi bi-fuel-pump-fill"></i>
            <div>
              <div class="car-detail-spec-label">Carburant</div>
              <div class="car-detail-spec-value">{{ ucfirst($car->carburant) }}</div>
            </div>
          </div>

          <div class="car-detail-spec">
            <i class="bi bi-gear-fill"></i>
            <div>
              <div class="car-detail-spec-label">Transmission</div>
              <div class="car-detail-spec-value">{{ ucfirst($car->transmission) }}</div>
            </div>
          </div>

          <div class="car-detail-spec">
            <i class="bi bi-people-fill"></i>
            <div>
              <div class="car-detail-spec-label">Places</div>
              <div class="car-detail-spec-value">{{ $car->places }} passagers</div>
            </div>
          </div>

          <div class="car-detail-spec">
            <i class="bi bi-layers-fill"></i>
            <div>
              <div class="car-detail-spec-label">Type</div>
              <div class="car-detail-spec-value">{{ ucfirst($car->type) }}</div>
            </div>
          </div>

          {{-- Kilométrage : visible admin uniquement --}}
          @if(auth()->check() && auth()->user()->isAdmin())
          <div class="car-detail-spec">
            <i class="bi bi-speedometer"></i>
            <div>
              <div class="car-detail-spec-label">Kilométrage</div>
              <div class="car-detail-spec-value">{{ number_format($car->kilometrage) }} km</div>
            </div>
          </div>
          @endif

        </div>
        {{-- Bluetooth / GPS / Climatisation : masqués côté client --}}
      </div>
    </div>

    {{-- ──────────────────────────────────────────
         DROITE : Panneau de réservation
    ────────────────────────────────────────── --}}
    <div class="col-lg-4">
      <div style="position:sticky;top:90px;">

        {{-- Prix + statut --}}
        <div class="car-booking-card mb-3">
          <div class="d-flex align-items-baseline gap-2 mb-4">
            <span class="car-booking-price">{{ number_format($car->prix_par_jour) }}</span>
            <span style="color:var(--gray-1);font-size:.9rem;">MAD / jour</span>
          </div>

          <div class="mb-4">{!! $car->statut_badge !!}</div>

          @if($car->isDisponible())
            @auth
              @if(auth()->user()->isClient())
                <a href="{{ route('reservation.create', $car) }}"
                  class="btn-primary-premium w-100 justify-content-center"
                  style="font-size:1rem;padding:14px;">
                  <i class="bi bi-calendar-plus-fill me-2"></i>Réserver maintenant
                </a>
              @endif
            @else
              <a href="{{ route('login') }}"
                class="btn-primary-premium w-100 justify-content-center"
                style="font-size:1rem;padding:14px;">
                <i class="bi bi-lock-fill me-2"></i>Se connecter pour réserver
              </a>
              <p style="font-size:.78rem;color:var(--gray-1);text-align:center;margin-top:10px;">
                Pas encore de compte ? <a href="{{ route('register') }}">Créer un compte gratuit</a>
              </p>
            @endauth
          @else
            {{-- Véhicule non disponible : afficher la vraie date --}}
            <div class="car-unavailable-block">
              <div class="car-unavailable-icon">
                <i class="bi bi-clock-history"></i>
              </div>
              <div>
                <div class="car-unavailable-title">Véhicule non disponible</div>
                @if($nextAvailability)
                  <div class="car-unavailable-date">
                    Disponible à partir du
                    <strong>{{ \Carbon\Carbon::parse($nextAvailability)->addDay()->format('d/m/Y') }}</strong>
                  </div>
                @else
                  <div class="car-unavailable-date">Consultez-nous pour la disponibilité</div>
                @endif
              </div>
            </div>
            <a href="{{ route('cars.index') }}"
              class="btn-primary-premium w-100 justify-content-center mt-3"
              style="font-size:.9rem;padding:12px;">
              <i class="bi bi-grid me-1"></i>Voir d'autres véhicules
            </a>
          @endif
        </div>

        {{-- Inclus dans la location --}}
        <div class="car-included-card mb-3">
          <h6 class="car-included-title">
            <i class="bi bi-shield-check-fill"></i>Inclus dans la location
          </h6>

          <div class="car-included-item car-included-item--rich">
            <div class="car-included-icon-wrap">
              <i class="bi bi-shield-fill-check"></i>
            </div>
            <div>
              <div class="car-included-name">Assurance tous risques</div>
              <div class="car-included-sub">Couverture complète, sans franchise</div>
            </div>
          </div>

          <div class="car-included-item car-included-item--rich">
            <div class="car-included-icon-wrap">
              <i class="bi bi-headset"></i>
            </div>
            <div>
              <div class="car-included-name">Assistance 24h/24</div>
              <div class="car-included-sub">Support disponible partout, tout le temps</div>
            </div>
          </div>
        </div>

        {{-- Immatriculation : admin uniquement --}}
        @if(auth()->check() && auth()->user()->isAdmin())
        <div class="car-admin-badge">
          <div class="car-admin-badge-label"><i class="bi bi-shield-lock me-1"></i>Admin — Immatriculation</div>
          <div class="car-admin-badge-value">{{ $car->immatriculation }}</div>
        </div>
        @endif

      </div>
    </div>

  </div>{{-- /.row --}}

  {{-- ──────────────────────────────────────────
       VÉHICULES SIMILAIRES
  ────────────────────────────────────────── --}}
  @if($similarCars->count())
  <div class="similar-cars-section mt-5">
    <div class="similar-cars-header">
      <div>
        <div class="section-tag">Du même type</div>
        <h4 class="similar-cars-title">Véhicules similaires</h4>
      </div>
      <a href="{{ route('cars.index', ['type' => $car->type]) }}" class="btn-ghost">
        Voir plus <i class="bi bi-arrow-right ms-1"></i>
      </a>
    </div>

    <div class="row g-4">
      @foreach($similarCars as $similar)
      <div class="col-lg-4 col-md-6">
        <div class="car-card h-100">

          {{-- Image bien cadrée --}}
          <div class="car-card-img-wrap">
            <img
              src="{{ $similar->image_url }}"
              alt="{{ $similar->nom_complet }}"
              onerror="this.onerror=null;this.src='{{ url('images/car-placeholder.svg') }}'">
            <div class="car-card-badge">{!! $similar->statut_badge !!}</div>
            <div class="car-card-type">{{ ucfirst($similar->type) }}</div>
          </div>

          {{-- Infos --}}
          <div class="car-card-body">
            <div class="car-card-brand">{{ $similar->marque }}</div>
            <h5 class="car-card-name">{{ $similar->modele }} {{ $similar->annee }}</h5>
            <div class="car-specs">
              <div class="car-spec-item">
                <i class="bi bi-people-fill"></i>{{ $similar->places }} places
              </div>
              <div class="car-spec-item">
                <i class="bi bi-fuel-pump-fill"></i>{{ ucfirst($similar->carburant) }}
              </div>
              <div class="car-spec-item">
                <i class="bi bi-gear-fill"></i>{{ ucfirst($similar->transmission) }}
              </div>
              <div class="car-spec-item">
                <i class="bi bi-calendar3"></i>{{ $similar->annee }}
              </div>
            </div>
          </div>

          {{-- Footer : prix + lien --}}
          <div class="car-card-footer">
            <div class="car-price">
              <span class="car-price-amount">{{ number_format($similar->prix_par_jour) }}</span>
              <span class="car-price-per">MAD/jour</span>
            </div>
            <div class="d-flex gap-2">
              <a href="{{ route('cars.show', $similar) }}"
                class="btn-ghost"
                style="padding:7px 14px;font-size:.82rem;">
                Détails
              </a>
              @if($similar->isDisponible())
              <a href="{{ route('reservation.create', $similar) }}"
                class="btn-primary-premium"
                style="padding:7px 16px;font-size:.82rem;border-radius:var(--radius-sm);">
                Réserver
              </a>
              @endif
            </div>
          </div>

        </div>
      </div>
      @endforeach
    </div>
  </div>
  @endif

</div>{{-- /.container --}}

@push('scripts')
<script>
function setMain(src) {
  const main = document.getElementById('mainCarImg');
  main.style.opacity = '0';
  setTimeout(() => { main.src = src; main.style.opacity = '1'; }, 200);
  document.querySelectorAll('.car-gallery-thumb').forEach(t => {
    t.classList.toggle('active', t.querySelector('img').src === src);
  });
}
</script>
@endpush
@endsection
