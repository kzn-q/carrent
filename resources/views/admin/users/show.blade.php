@extends('layouts.admin')
@section('title', $user->name)
@section('page-title', 'Profil client')
@section('page-subtitle', $user->name)

@section('content')
@include('partials.alerts')

<div class="row g-4">
  <div class="col-lg-4">
    <div style="background:#fff;border-radius:var(--radius-lg);padding:28px;text-align:center;border:1px solid var(--gray-4);box-shadow:var(--shadow-sm);">
      <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
        style="width:80px;height:80px;border-radius:50%;object-fit:cover;border:3px solid var(--primary-light);margin-bottom:16px;">
      <h5 style="font-weight:700;margin-bottom:4px;">{{ $user->name }}</h5>
      <p style="color:var(--gray-1);font-size:.85rem;margin-bottom:4px;">{{ $user->email }}</p>
      @if($user->phone)
        <p style="color:var(--gray-1);font-size:.85rem;margin-bottom:12px;">{{ $user->phone }}</p>
      @endif
      <span class="badge {{ $user->is_active ? 'badge-confirmed' : 'badge-cancelled' }}">
        {{ $user->is_active ? 'Compte actif' : 'Compte inactif' }}
      </span>
      <div style="margin-top:20px;padding-top:20px;border-top:1px solid var(--gray-4);display:grid;grid-template-columns:1fr 1fr;gap:12px;">
        <div>
          <div style="font-size:1.4rem;font-weight:800;color:var(--primary);">{{ $stats['total'] }}</div>
          <div style="font-size:.75rem;color:var(--gray-1);">Total réservations</div>
        </div>
        <div>
          <div style="font-size:1.4rem;font-weight:800;color:var(--success);">{{ number_format($stats['depenses']) }}</div>
          <div style="font-size:.75rem;color:var(--gray-1);">MAD dépensés</div>
        </div>
      </div>
      <div style="margin-top:16px;font-size:.78rem;color:var(--gray-2);">
        Membre depuis {{ $user->created_at->format('d/m/Y') }}
      </div>
      @if(!$user->isAdmin())
      <div class="d-flex gap-2 justify-content-center mt-4">
        <form method="POST" action="{{ route('admin.users.toggle', $user) }}">
          @csrf
          <button type="submit"
            style="padding:8px 20px;background:{{ $user->is_active ? '#fef3c7' : '#d1fae5' }};color:{{ $user->is_active ? '#92400e' : 'var(--success)' }};border:none;border-radius:var(--radius-md);font-weight:600;font-size:.85rem;cursor:pointer;">
            {{ $user->is_active ? 'Désactiver' : 'Activer' }}
          </button>
        </form>
      </div>
      @endif
    </div>
  </div>

  <div class="col-lg-8">
    <div class="table-premium">
      <div style="padding:20px;display:flex;align-items:center;justify-content:space-between;">
        <h6 style="font-weight:700;font-size:.95rem;margin:0;">Historique des réservations</h6>
        <span style="font-size:.82rem;color:var(--gray-1);">{{ $user->reservations->count() }} au total</span>
      </div>
      <table>
        <thead>
          <tr>
            <th>Référence</th>
            <th>Voiture</th>
            <th>Dates</th>
            <th>Total</th>
            <th>Statut</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @forelse($user->reservations->sortByDesc('created_at') as $r)
          <tr>
            <td><span style="font-family:monospace;font-size:.78rem;font-weight:600;color:var(--primary);">{{ $r->reference }}</span></td>
            <td style="font-size:.85rem;font-weight:600;">{{ $r->car->marque }} {{ $r->car->modele }}</td>
            <td>
              <div style="font-size:.82rem;">{{ $r->date_debut->format('d/m/Y') }} → {{ $r->date_fin->format('d/m/Y') }}</div>
            </td>
            <td style="font-weight:700;color:var(--primary);font-size:.9rem;">{{ number_format($r->prix_total) }} MAD</td>
            <td>{!! $r->statut_badge !!}</td>
            <td><a href="{{ route('admin.reservations.show', $r) }}" style="font-size:.8rem;color:var(--primary);"><i class="bi bi-eye"></i></a></td>
          </tr>
          @empty
          <tr>
            <td colspan="6" style="text-align:center;padding:28px;color:var(--gray-1);">Aucune réservation</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <a href="{{ route('admin.users.index') }}" style="display:inline-flex;align-items:center;gap:6px;margin-top:16px;color:var(--primary);font-size:.85rem;">
      <i class="bi bi-arrow-left"></i> Retour à la liste
    </a>
  </div>
</div>
@endsection
