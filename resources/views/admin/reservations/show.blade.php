@extends('layouts.admin')
@section('title', 'Réservation ' . $reservation->reference)
@section('page-title', 'Détail réservation')
@section('page-subtitle', $reservation->reference)

@section('content')
@include('partials.alerts')

<div class="row g-4">
  {{-- LEFT --}}
  <div class="col-lg-8">

    {{-- Infos générales --}}
    <div style="background:#fff;border-radius:var(--radius-lg);padding:28px;border:1px solid var(--gray-4);box-shadow:var(--shadow-sm);margin-bottom:20px;">
      <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
        <div>
          <h5 style="font-weight:700;margin-bottom:4px;">{{ $reservation->reference }}</h5>
          <div style="font-size:.82rem;color:var(--gray-1);">Créée le {{ $reservation->created_at->format('d/m/Y à H:i') }}</div>
        </div>
        <div class="d-flex align-items-center gap-3">
          {!! $reservation->statut_badge !!}
          @if($reservation->confirmed_at)
            <span style="font-size:.78rem;color:var(--gray-1);">Confirmée le {{ $reservation->confirmed_at->format('d/m/Y') }}</span>
          @endif
        </div>
      </div>

      <div class="row g-3">
        <div class="col-md-6">
          <div style="background:var(--gray-5);border-radius:var(--radius-md);padding:16px;">
            <div style="font-size:.75rem;color:var(--gray-1);text-transform:uppercase;letter-spacing:.05em;margin-bottom:10px;font-weight:600;">Période de location</div>
            <div style="display:flex;align-items:center;gap:12px;">
              <div>
                <div style="font-size:.75rem;color:var(--gray-1);">Début</div>
                <div style="font-size:1rem;font-weight:700;">{{ $reservation->date_debut->format('d/m/Y') }}</div>
              </div>
              <i class="bi bi-arrow-right text-primary" style="font-size:1.2rem;"></i>
              <div>
                <div style="font-size:.75rem;color:var(--gray-1);">Fin</div>
                <div style="font-size:1rem;font-weight:700;">{{ $reservation->date_fin->format('d/m/Y') }}</div>
              </div>
            </div>
            <div style="margin-top:8px;font-size:.85rem;color:var(--primary);font-weight:600;">{{ $reservation->nombre_jours }} jour(s)</div>
          </div>
        </div>
        <div class="col-md-6">
          <div style="background:var(--primary);border-radius:var(--radius-md);padding:16px;color:#fff;">
            <div style="font-size:.75rem;opacity:.75;text-transform:uppercase;letter-spacing:.05em;margin-bottom:6px;">Total de la réservation</div>
            <div style="font-size:2rem;font-weight:800;">{{ number_format($reservation->prix_total) }} MAD</div>
            <div style="font-size:.8rem;opacity:.75;">{{ $reservation->nombre_jours }}j × {{ number_format($reservation->car->prix_par_jour) }} MAD/j</div>
          </div>
        </div>
        @if($reservation->lieu_depart)
        <div class="col-md-6">
          <div style="font-size:.75rem;color:var(--gray-1);margin-bottom:4px;"><i class="bi bi-geo-alt-fill text-primary me-1"></i>Lieu de départ</div>
          <div style="font-weight:600;font-size:.9rem;">{{ $reservation->lieu_depart }}</div>
        </div>
        @endif
        @if($reservation->lieu_retour)
        <div class="col-md-6">
          <div style="font-size:.75rem;color:var(--gray-1);margin-bottom:4px;"><i class="bi bi-geo text-primary me-1"></i>Lieu de retour</div>
          <div style="font-weight:600;font-size:.9rem;">{{ $reservation->lieu_retour }}</div>
        </div>
        @endif
        @if($reservation->remarques)
        <div class="col-12">
          <div style="font-size:.75rem;color:var(--gray-1);margin-bottom:4px;"><i class="bi bi-chat-text text-primary me-1"></i>Remarques du client</div>
          <div style="font-size:.9rem;color:var(--dark-3);line-height:1.6;">{{ $reservation->remarques }}</div>
        </div>
        @endif
      </div>
    </div>

    {{-- Actions --}}
    <div style="background:#fff;border-radius:var(--radius-lg);padding:24px;border:1px solid var(--gray-4);box-shadow:var(--shadow-sm);">
      <h6 style="font-weight:700;margin-bottom:16px;">Actions</h6>
      <div class="d-flex flex-wrap gap-3">
        @if($reservation->statut === 'en_attente')
        <form method="POST" action="{{ route('admin.reservations.confirm', $reservation) }}">
          @csrf
          <button type="submit" class="btn-primary-premium status-action" data-action="confirm"
            style="padding:10px 24px;font-size:.9rem;">
            <i class="bi bi-check-circle-fill me-1"></i>Confirmer
          </button>
        </form>
        @endif

        @if($reservation->statut === 'confirmee')
        <form method="POST" action="{{ route('admin.reservations.terminate', $reservation) }}">
          @csrf
          <button type="submit" class="status-action" data-action="terminate"
            style="background:#e0e7ff;color:#3730a3;border:none;padding:10px 24px;border-radius:var(--radius-md);font-weight:600;font-size:.9rem;cursor:pointer;">
            <i class="bi bi-flag-fill me-1"></i>Terminer la location
          </button>
        </form>
        @endif

        @if(in_array($reservation->statut, ['en_attente','confirmee']))
        <form method="POST" action="{{ route('admin.reservations.cancel', $reservation) }}" class="d-flex gap-2 align-items-center flex-wrap">
          @csrf
          <input type="text" name="motif" placeholder="Motif d'annulation (optionnel)"
            class="form-control-premium" style="width:280px;">
          <button type="submit" class="status-action" data-action="cancel"
            style="background:#fee2e2;color:var(--danger);border:none;padding:10px 24px;border-radius:var(--radius-md);font-weight:600;font-size:.9rem;cursor:pointer;">
            <i class="bi bi-x-circle-fill me-1"></i>Annuler
          </button>
        </form>
        @endif

        @if($reservation->statut === 'annulee' && $reservation->motif_annulation)
        <div class="alert-premium warning" style="margin:0;">
          <i class="bi bi-exclamation-triangle-fill"></i>
          <div><strong>Motif d'annulation :</strong> {{ $reservation->motif_annulation }}</div>
        </div>
        @endif

        <a href="{{ route('admin.reservations.index') }}"
          style="padding:10px 24px;border:1.5px solid var(--gray-3);border-radius:var(--radius-md);color:var(--dark);text-decoration:none;font-weight:600;font-size:.9rem;display:inline-flex;align-items:center;gap:6px;">
          <i class="bi bi-arrow-left"></i>Retour
        </a>
      </div>
    </div>
  </div>

  {{-- RIGHT --}}
  <div class="col-lg-4">

    {{-- Client --}}
    <div style="background:#fff;border-radius:var(--radius-lg);padding:24px;border:1px solid var(--gray-4);box-shadow:var(--shadow-sm);margin-bottom:16px;">
      <h6 style="font-weight:700;margin-bottom:16px;font-size:.88rem;text-transform:uppercase;letter-spacing:.04em;color:var(--gray-1);">Client</h6>
      <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px;">
        <img src="{{ $reservation->user->avatar_url }}" alt=""
          style="width:48px;height:48px;border-radius:50%;object-fit:cover;border:2px solid var(--primary-light);">
        <div>
          <div style="font-weight:700;font-size:.95rem;">{{ $reservation->user->name }}</div>
          <div style="font-size:.8rem;color:var(--gray-1);">{{ $reservation->user->email }}</div>
        </div>
      </div>
      @if($reservation->user->phone)
      <div style="font-size:.85rem;color:var(--gray-1);margin-bottom:8px;">
        <i class="bi bi-telephone me-1 text-primary"></i>{{ $reservation->user->phone }}
      </div>
      @endif
      <div style="font-size:.78rem;color:var(--gray-2);">
        {{ $reservation->user->reservations()->count() }} réservation(s) au total
      </div>
      <a href="{{ route('admin.users.show', $reservation->user) }}"
        style="display:inline-flex;align-items:center;gap:6px;margin-top:12px;font-size:.82rem;color:var(--primary);">
        <i class="bi bi-person-circle"></i> Voir le profil client
      </a>
    </div>

    {{-- Vehicle --}}
    <div style="background:#fff;border-radius:var(--radius-lg);padding:24px;border:1px solid var(--gray-4);box-shadow:var(--shadow-sm);">
      <h6 style="font-weight:700;margin-bottom:16px;font-size:.88rem;text-transform:uppercase;letter-spacing:.04em;color:var(--gray-1);">Véhicule</h6>
      <img src="{{ $reservation->car->image_url }}" alt="{{ $reservation->car->nom_complet }}"
        style="width:100%;height:140px;object-fit:cover;border-radius:var(--radius-md);margin-bottom:12px;">
      <div style="font-size:.75rem;color:var(--gray-1);">{{ $reservation->car->marque }}</div>
      <div style="font-weight:700;font-size:1rem;margin-bottom:4px;">{{ $reservation->car->modele }} {{ $reservation->car->annee }}</div>
      <div style="font-family:monospace;font-size:.82rem;color:var(--gray-1);margin-bottom:8px;">{{ $reservation->car->immatriculation }}</div>
      {!! $reservation->car->statut_badge !!}
      <a href="{{ route('admin.cars.show', $reservation->car) }}"
        style="display:inline-flex;align-items:center;gap:6px;margin-top:12px;font-size:.82rem;color:var(--primary);">
        <i class="bi bi-car-front"></i> Voir la fiche voiture
      </a>
    </div>
  </div>
</div>
@endsection
