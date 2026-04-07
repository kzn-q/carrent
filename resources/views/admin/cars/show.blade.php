@extends('layouts.admin')
@section('title', $car->nom_complet)
@section('page-title', $car->nom_complet)
@section('page-subtitle', $car->immatriculation . ' · ' . ucfirst($car->type))

@section('content')
@include('partials.alerts')

<div class="row g-4">
  <div class="col-lg-4">
    <div style="background:#fff;border-radius:var(--radius-lg);padding:24px;
                border:1px solid var(--gray-4);box-shadow:var(--shadow-sm);">

      {{-- IMAGE PRINCIPALE --}}
      <div style="margin-bottom:16px;border-radius:var(--radius-md);
                  overflow:hidden;background:var(--gray-5);height:200px;">
        <img
          src="{{ $car->image_url }}"
          alt="{{ $car->nom_complet }}"
          style="width:100%;height:200px;object-fit:cover;display:block;"
          onerror="this.onerror=null; this.src='{{ url('images/car-placeholder.svg') }}';"
        >
      </div>

      {{-- GALERIE MINIATURES --}}
      @if($car->images->isNotEmpty())
        <div style="display:grid;grid-template-columns:repeat(3,1fr);
                    gap:6px;margin-bottom:16px;">
          @foreach($car->images->take(6) as $img)
            <div style="border-radius:var(--radius-sm);overflow:hidden;
                        height:58px;background:var(--gray-5);">
              <img
                src="{{ $img->url }}"
                alt="Galerie {{ $loop->iteration }}"
                style="width:100%;height:58px;object-fit:cover;display:block;"
                onerror="this.onerror=null; this.src='{{ url('images/car-placeholder.svg') }}';"
              >
            </div>
          @endforeach
        </div>
        @if($car->images->count() > 6)
          <div style="font-size:.78rem;color:var(--gray-1);margin-bottom:12px;text-align:center;">
            +{{ $car->images->count() - 6 }} photo(s) de plus
          </div>
        @endif
      @endif

      {{-- NOM & PRIX --}}
      <div style="font-size:.75rem;color:var(--gray-1);text-transform:uppercase;
                  letter-spacing:.05em;margin-bottom:3px;">{{ $car->marque }}</div>
      <h5 style="font-weight:700;margin-bottom:4px;">{{ $car->modele }} {{ $car->annee }}</h5>
      <div style="display:flex;align-items:baseline;gap:6px;margin-bottom:14px;">
        <span style="font-size:1.7rem;font-weight:800;color:var(--primary);">
          {{ number_format($car->prix_par_jour) }}
        </span>
        <span style="font-size:.85rem;color:var(--gray-1);">MAD / jour</span>
      </div>

      {!! $car->statut_badge !!}

      <div class="d-flex gap-2 mt-4">
        <a href="{{ route('admin.cars.edit', $car) }}"
          class="btn-primary-premium"
          style="padding:9px 20px;font-size:.85rem;flex:1;justify-content:center;">
          <i class="bi bi-pencil-fill me-1"></i> Modifier
        </a>
      </div>
    </div>
  </div>

  <div class="col-lg-8">
    {{-- CARACTÉRISTIQUES --}}
    <div style="background:#fff;border-radius:var(--radius-lg);padding:24px;
                border:1px solid var(--gray-4);box-shadow:var(--shadow-sm);margin-bottom:20px;">
      <h6 style="font-weight:700;margin-bottom:20px;">Caractéristiques</h6>
      <div class="car-detail-specs" style="grid-template-columns:repeat(3,1fr);">
        <div class="car-detail-spec">
          <i class="bi bi-car-front-fill"></i>
          <div><div class="car-detail-spec-label">Type</div>
          <div class="car-detail-spec-value">{{ ucfirst($car->type) }}</div></div>
        </div>
        <div class="car-detail-spec">
          <i class="bi bi-fuel-pump-fill"></i>
          <div><div class="car-detail-spec-label">Carburant</div>
          <div class="car-detail-spec-value">{{ ucfirst($car->carburant) }}</div></div>
        </div>
        <div class="car-detail-spec">
          <i class="bi bi-gear-fill"></i>
          <div><div class="car-detail-spec-label">Transmission</div>
          <div class="car-detail-spec-value">{{ ucfirst($car->transmission) }}</div></div>
        </div>
        <div class="car-detail-spec">
          <i class="bi bi-people-fill"></i>
          <div><div class="car-detail-spec-label">Places</div>
          <div class="car-detail-spec-value">{{ $car->places }}</div></div>
        </div>
        <div class="car-detail-spec">
          <i class="bi bi-palette-fill"></i>
          <div><div class="car-detail-spec-label">Couleur</div>
          <div class="car-detail-spec-value">{{ $car->couleur }}</div></div>
        </div>
        <div class="car-detail-spec">
          <i class="bi bi-speedometer"></i>
          <div><div class="car-detail-spec-label">Kilométrage</div>
          <div class="car-detail-spec-value">{{ number_format($car->kilometrage) }} km</div></div>
        </div>
      </div>

      <div class="d-flex flex-wrap gap-2 mt-3">
        @if($car->climatisation)
          <span class="badge badge-confirmed"><i class="bi bi-thermometer-snow"></i> Climatisation</span>
        @endif
        @if($car->gps)
          <span class="badge badge-confirmed"><i class="bi bi-geo-alt-fill"></i> GPS</span>
        @endif
        @if($car->bluetooth)
          <span class="badge badge-confirmed"><i class="bi bi-bluetooth"></i> Bluetooth</span>
        @endif
      </div>

      @if($car->description)
        <div style="margin-top:16px;padding-top:16px;border-top:1px solid var(--gray-4);">
          <div style="font-size:.78rem;color:var(--gray-1);margin-bottom:6px;">Description</div>
          <p style="font-size:.9rem;color:var(--dark-3);line-height:1.7;margin:0;">
            {{ $car->description }}
          </p>
        </div>
      @endif
    </div>

    {{-- RÉSERVATIONS --}}
    <div class="table-premium">
      <div style="padding:20px;">
        <h6 style="font-weight:700;font-size:.95rem;margin:0;">
          Réservations ({{ $car->reservations->count() }})
        </h6>
      </div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Référence</th><th>Client</th>
              <th>Dates</th><th>Total</th><th>Statut</th>
            </tr>
          </thead>
          <tbody>
            @forelse($car->reservations->sortByDesc('created_at')->take(10) as $r)
              <tr>
                <td>
                  <a href="{{ route('admin.reservations.show', $r) }}"
                    style="font-family:monospace;font-size:.78rem;font-weight:600;color:var(--primary);">
                    {{ $r->reference }}
                  </a>
                </td>
                <td style="font-size:.85rem;font-weight:600;">{{ $r->user->name }}</td>
                <td style="font-size:.82rem;">
                  {{ $r->date_debut->format('d/m/Y') }} → {{ $r->date_fin->format('d/m/Y') }}
                </td>
                <td style="font-weight:700;color:var(--primary);font-size:.85rem;">
                  {{ number_format($r->prix_total) }} MAD
                </td>
                <td>{!! $r->statut_badge !!}</td>
              </tr>
            @empty
              <tr>
                <td colspan="5" style="text-align:center;padding:32px;color:var(--gray-1);">
                  Aucune réservation
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <a href="{{ route('admin.cars.index') }}"
      style="display:inline-flex;align-items:center;gap:6px;
             margin-top:16px;color:var(--primary);font-size:.85rem;">
      <i class="bi bi-arrow-left"></i> Retour au catalogue
    </a>
  </div>
</div>
@endsection
