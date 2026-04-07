@extends('layouts.admin')
@section('title', 'Réservations')
@section('page-title', 'Réservations')
@section('page-subtitle', $reservations->total() . ' réservation(s)')

@section('content')

<form method="GET" class="filter-bar mb-4" style="padding:16px 20px;">
  <div class="row g-3 align-items-end">
    <div class="col-md-4">
      <label class="form-label-premium">Recherche</label>
      <input type="text" name="search" value="{{ $filters['search'] ?? '' }}"
        placeholder="Référence, client, voiture…" class="form-control-premium">
    </div>
    <div class="col-md-2">
      <label class="form-label-premium">Statut</label>
      <select name="statut" class="form-select-premium auto-filter">
        <option value="">Tous</option>
        @foreach(['en_attente'=>'En attente','confirmee'=>'Confirmée','annulee'=>'Annulée','terminee'=>'Terminée'] as $v=>$l)
          <option value="{{ $v }}" {{ ($filters['statut'] ?? '') === $v ? 'selected':'' }}>{{ $l }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-md-2">
      <label class="form-label-premium">Début après</label>
      <input type="date" name="date_debut" value="{{ $filters['date_debut'] ?? '' }}" class="form-control-premium">
    </div>
    <div class="col-md-2">
      <label class="form-label-premium">Fin avant</label>
      <input type="date" name="date_fin" value="{{ $filters['date_fin'] ?? '' }}" class="form-control-premium">
    </div>
    <div class="col-md-2 d-flex gap-2">
      <button type="submit" class="btn-primary-premium" style="padding:9px 20px;font-size:.85rem;flex:1;">
        <i class="bi bi-search"></i>
      </button>
      @if(array_filter($filters))
        <a href="{{ route('admin.reservations.index') }}" style="padding:9px 14px;border:1.5px solid var(--gray-3);border-radius:var(--radius-sm);color:var(--gray-1);text-decoration:none;font-size:.85rem;display:flex;align-items:center;">
          <i class="bi bi-x"></i>
        </a>
      @endif
    </div>
  </div>
</form>

<div class="table-premium"><div class="table-wrap">
  <table>
    <thead>
      <tr>
        <th>Référence</th>
        <th>Client</th>
        <th>Voiture</th>
        <th>Dates</th>
        <th>Jours</th>
        <th>Total</th>
        <th>Statut</th>
        <th>Créée le</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      @forelse($reservations as $r)
      <tr>
        <td>
          <a href="{{ route('admin.reservations.show', $r) }}"
            style="font-family:monospace;font-size:.78rem;font-weight:700;color:var(--primary);">
            {{ $r->reference }}
          </a>
        </td>
        <td>
          <div style="font-weight:600;font-size:.85rem;">{{ $r->user->name }}</div>
          <div style="font-size:.75rem;color:var(--gray-1);">{{ $r->user->email }}</div>
        </td>
        <td>
          <div style="font-weight:600;font-size:.85rem;">{{ $r->car->marque }} {{ $r->car->modele }}</div>
          <div style="font-size:.75rem;color:var(--gray-1);">{{ $r->car->annee }}</div>
        </td>
        <td>
          <div style="font-size:.82rem;">{{ $r->date_debut->format('d/m/Y') }}</div>
          <div style="font-size:.78rem;color:var(--gray-1);">→ {{ $r->date_fin->format('d/m/Y') }}</div>
        </td>
        <td style="text-align:center;font-weight:700;">{{ $r->nombre_jours }}j</td>
        <td style="font-weight:700;color:var(--primary);font-size:.9rem;">{{ number_format($r->prix_total) }} MAD</td>
        <td>{!! $r->statut_badge !!}</td>
        <td style="font-size:.78rem;color:var(--gray-1);">{{ $r->created_at->format('d/m/Y H:i') }}</td>
        <td>
          <div class="d-flex gap-1">
            <a href="{{ route('admin.reservations.show', $r) }}" title="Voir"
              style="width:30px;height:30px;background:var(--primary-light);color:var(--primary);border-radius:var(--radius-sm);display:flex;align-items:center;justify-content:center;font-size:.8rem;">
              <i class="bi bi-eye"></i>
            </a>
            @if($r->statut === 'en_attente')
            <form method="POST" action="{{ route('admin.reservations.confirm', $r) }}">
              @csrf
              <button type="submit" title="Confirmer" class="status-action" data-action="confirm"
                style="width:30px;height:30px;background:#d1fae5;color:var(--success);border:none;border-radius:var(--radius-sm);cursor:pointer;font-size:.8rem;">
                <i class="bi bi-check-lg"></i>
              </button>
            </form>
            @endif
            @if($r->statut === 'confirmee')
            <form method="POST" action="{{ route('admin.reservations.terminate', $r) }}">
              @csrf
              <button type="submit" title="Terminer" class="status-action" data-action="terminate"
                style="width:30px;height:30px;background:#e0e7ff;color:#3730a3;border:none;border-radius:var(--radius-sm);cursor:pointer;font-size:.8rem;">
                <i class="bi bi-flag-fill"></i>
              </button>
            </form>
            @endif
            @if(in_array($r->statut, ['en_attente','confirmee']))
            <form method="POST" action="{{ route('admin.reservations.cancel', $r) }}">
              @csrf
              <button type="submit" title="Annuler" class="status-action" data-action="cancel"
                style="width:30px;height:30px;background:#fee2e2;color:var(--danger);border:none;border-radius:var(--radius-sm);cursor:pointer;font-size:.8rem;">
                <i class="bi bi-x-lg"></i>
              </button>
            </form>
            @endif
          </div>
        </td>
      </tr>
      @empty
      <tr>
        <td colspan="9" style="text-align:center;padding:48px;color:var(--gray-1);">
          <i class="bi bi-calendar-x" style="font-size:2.5rem;display:block;margin-bottom:12px;color:var(--gray-3);"></i>
          Aucune réservation trouvée
        </td>
      </tr>
      @endforelse
    </tbody>
  </table>
</div>{{-- /.table-wrap --}}
</div>{{-- /.table-premium --}}

@if($reservations->hasPages())
<div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-3">
  <div style="font-size:.82rem;color:var(--gray-1);">
    Affichage {{ $reservations->firstItem() }}–{{ $reservations->lastItem() }} sur {{ $reservations->total() }}
  </div>
  <ul class="pagination pagination-premium mb-0">
    @if(!$reservations->onFirstPage())
      <li class="page-item"><a class="page-link" href="{{ $reservations->previousPageUrl() }}"><i class="bi bi-chevron-left"></i></a></li>
    @endif
    @foreach($reservations->getUrlRange(max(1,$reservations->currentPage()-2), min($reservations->lastPage(),$reservations->currentPage()+2)) as $page => $url)
      <li class="page-item {{ $page === $reservations->currentPage() ? 'active':'' }}">
        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
      </li>
    @endforeach
    @if($reservations->hasMorePages())
      <li class="page-item"><a class="page-link" href="{{ $reservations->nextPageUrl() }}"><i class="bi bi-chevron-right"></i></a></li>
    @endif
  </ul>
</div>
@endif
@endsection
