@extends('layouts.app')
@section('title', 'Mes réservations')

@section('content')
<div style="display:flex;min-height:100vh;">
  <aside class="client-sidebar">
    <div class="sidebar-brand">
      <a href="{{ route('home') }}" class="sidebar-brand-text text-decoration-none">
        <i class="bi bi-car-front-fill me-1"></i>Car<span>Rent</span>
      </a>
      <div class="sidebar-brand-sub">Espace Client</div>
    </div>
    <nav class="sidebar-nav">
      <a href="{{ route('client.dashboard') }}"    class="sidebar-link"><i class="bi bi-speedometer2"></i> Tableau de bord</a>
      <a href="{{ route('cars.index') }}"          class="sidebar-link"><i class="bi bi-car-front"></i> Parcourir les voitures</a>
      <a href="{{ route('client.reservations') }}" class="sidebar-link active"><i class="bi bi-calendar-check"></i> Mes réservations</a>
      <a href="{{ route('client.profile') }}"      class="sidebar-link"><i class="bi bi-person-circle"></i> Mon profil</a>
    </nav>
    <div class="sidebar-user">
      <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}">
      <div class="sidebar-user-info">
        <div class="sidebar-user-name">{{ auth()->user()->name }}</div>
        <div class="sidebar-user-role">Client</div>
      </div>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" title="Déconnexion"
          style="background:none;border:none;color:rgba(255,255,255,.4);cursor:pointer;padding:4px;font-size:1rem;transition:var(--transition);"
          onmouseover="this.style.color='rgba(255,255,255,.9)'" onmouseout="this.style.color='rgba(255,255,255,.4)'">
          <i class="bi bi-box-arrow-right"></i>
        </button>
      </form>
    </div>
  </aside>
  <div class="overlay-sidebar"></div>

  <div class="client-main" style="background:var(--gray-5);">

    {{-- Topbar --}}
    <div class="admin-topbar">
      <div class="d-flex align-items-center gap-3">
        <button class="btn btn-sm sidebar-toggle d-lg-none"
          style="background:var(--gray-4);border:none;border-radius:var(--radius-sm);width:36px;height:36px;">
          <i class="bi bi-list" style="font-size:1.2rem;"></i>
        </button>
        <div>
          <div class="admin-topbar-title">Mes réservations</div>
          <div class="admin-topbar-subtitle">{{ $reservations->total() }} réservation(s)</div>
        </div>
      </div>
      <a href="{{ route('cars.index') }}" class="btn-primary-premium" style="padding:8px 20px;font-size:.85rem;">
        <i class="bi bi-plus-circle me-1"></i>Nouvelle
      </a>
    </div>

    <div class="admin-content">
      @include('partials.alerts')

      {{-- Filtre statut --}}
      <form method="GET" class="filter-bar mb-4">
        <div class="d-flex gap-3 align-items-end flex-wrap">
          <div>
            <label class="form-label-premium">Statut</label>
            <select name="statut" class="form-select-premium auto-filter" style="min-width:170px;">
              <option value="">Tous les statuts</option>
              @foreach(['en_attente' => 'En attente', 'confirmee' => 'Confirmée', 'annulee' => 'Annulée', 'terminee' => 'Terminée'] as $val => $label)
                <option value="{{ $val }}" {{ request('statut') === $val ? 'selected' : '' }}>{{ $label }}</option>
              @endforeach
            </select>
          </div>
          <button type="submit" class="btn-primary-premium" style="padding:9px 20px;font-size:.85rem;">
            <i class="bi bi-funnel me-1"></i>Filtrer
          </button>
          @if(request('statut'))
            <a href="{{ route('client.reservations') }}" class="btn-ghost" style="padding:9px 16px;font-size:.85rem;">
              <i class="bi bi-x me-1"></i>Réinitialiser
            </a>
          @endif
        </div>
      </form>

      {{-- Liste des réservations --}}
      @forelse($reservations as $r)
      <div class="resa-card">

        {{-- En-tête mobile-first --}}
        <div class="resa-card-header">
          <div class="d-flex align-items-center gap-2">
            <span class="resa-ref">{{ $r->reference }}</span>
            {!! $r->statut_badge !!}
          </div>
          <div class="resa-created">{{ $r->created_at->format('d/m/Y') }}</div>
        </div>

        <div class="resa-card-body">

          {{-- Image véhicule (BUG CORRIGÉ : $r->car->image_url) --}}
          <div class="resa-car-img-wrap">
            <img
              src="{{ $r->car->image_url }}"
              alt="{{ $r->car->nom_complet }}"
              onerror="this.onerror=null;this.src='{{ url('images/car-placeholder.svg') }}'">
          </div>

          {{-- Infos voiture --}}
          <div class="resa-car-info">
            <div class="resa-car-brand">{{ $r->car->marque }}</div>
            <div class="resa-car-name">{{ $r->car->modele }} {{ $r->car->annee }}</div>
            <div class="resa-car-type">{{ ucfirst($r->car->type) }}</div>
          </div>

          {{-- Période --}}
          <div class="resa-period">
            <div class="resa-period-label">Période</div>
            <div class="resa-period-dates">
              <span class="resa-date">{{ $r->date_debut->format('d/m/Y') }}</span>
              <i class="bi bi-arrow-right" style="color:var(--primary);font-size:.75rem;"></i>
              <span class="resa-date">{{ $r->date_fin->format('d/m/Y') }}</span>
            </div>
            <div class="resa-duration">{{ $r->nombre_jours }} jour{{ $r->nombre_jours > 1 ? 's' : '' }}</div>
          </div>

          {{-- Total --}}
          <div class="resa-total">
            <div class="resa-period-label">Total</div>
            <div class="resa-total-amount">{{ number_format($r->prix_total) }}</div>
            <div class="resa-total-currency">MAD</div>
          </div>

          {{-- Actions --}}
          <div class="resa-actions">
            @if($r->canBeCancelled())
            <form method="POST" action="{{ route('reservation.cancel', $r) }}">
              @csrf
              <button type="submit" class="btn-cancel-resa status-action" data-action="cancel">
                <i class="bi bi-x-circle me-1"></i>Annuler
              </button>
            </form>
            @endif
          </div>

        </div>

        {{-- Détails supplémentaires --}}
        @if($r->lieu_depart || $r->lieu_retour || $r->remarques)
        <div class="resa-card-footer">
          @if($r->lieu_depart)
          <div class="resa-detail-item">
            <i class="bi bi-geo-alt-fill text-primary"></i>
            <span><strong>Départ :</strong> {{ $r->lieu_depart }}</span>
          </div>
          @endif
          @if($r->lieu_retour)
          <div class="resa-detail-item">
            <i class="bi bi-geo text-primary"></i>
            <span><strong>Retour :</strong> {{ $r->lieu_retour }}</span>
          </div>
          @endif
          @if($r->remarques)
          <div class="resa-detail-item">
            <i class="bi bi-chat-text text-primary"></i>
            <span>{{ Str::limit($r->remarques, 80) }}</span>
          </div>
          @endif
        </div>
        @endif

      </div>
      @empty
      <div class="resa-empty">
        <i class="bi bi-calendar-x"></i>
        <h5>Aucune réservation trouvée</h5>
        <p>Vous n'avez pas encore de réservation{{ request('statut') ? ' avec ce statut' : '' }}.</p>
        <a href="{{ route('cars.index') }}" class="btn-primary-premium mt-2" style="padding:10px 28px;">
          <i class="bi bi-search me-1"></i>Parcourir le catalogue
        </a>
      </div>
      @endforelse

      {{-- Pagination --}}
      @if($reservations->hasPages())
      <div class="d-flex justify-content-center mt-4">
        <ul class="pagination pagination-premium">
          @if(!$reservations->onFirstPage())
            <li class="page-item">
              <a class="page-link" href="{{ $reservations->previousPageUrl() }}">
                <i class="bi bi-chevron-left"></i>
              </a>
            </li>
          @endif
          @foreach($reservations->getUrlRange(1, $reservations->lastPage()) as $page => $url)
            <li class="page-item {{ $page === $reservations->currentPage() ? 'active' : '' }}">
              <a class="page-link" href="{{ $url }}">{{ $page }}</a>
            </li>
          @endforeach
          @if($reservations->hasMorePages())
            <li class="page-item">
              <a class="page-link" href="{{ $reservations->nextPageUrl() }}">
                <i class="bi bi-chevron-right"></i>
              </a>
            </li>
          @endif
        </ul>
      </div>
      @endif

    </div>{{-- /.admin-content --}}
  </div>{{-- /.client-main --}}
</div>
@endsection
