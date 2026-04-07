@extends('layouts.admin')
@section('title', 'Clients')
@section('page-title', 'Clients')
@section('page-subtitle', $users->total() . ' utilisateur(s)')

@section('content')

<form method="GET" class="filter-bar mb-4" style="padding:16px 20px;">
  <div class="d-flex gap-3 align-items-end flex-wrap">
    <div>
      <label class="form-label-premium">Recherche</label>
      <input type="text" name="search" value="{{ request('search') }}"
        placeholder="Nom, email, téléphone…" class="form-control-premium" style="width:260px;">
    </div>
    <div>
      <label class="form-label-premium">Rôle</label>
      <select name="role" class="form-select-premium auto-filter" style="width:150px;">
        <option value="">Tous</option>
        <option value="client" {{ request('role')==='client' ? 'selected':'' }}>Clients</option>
        <option value="admin"  {{ request('role')==='admin'  ? 'selected':'' }}>Admins</option>
      </select>
    </div>
    <button type="submit" class="btn-primary-premium" style="padding:9px 20px;font-size:.85rem;"><i class="bi bi-search"></i></button>
    @if(request('search') || request('role'))
      <a href="{{ route('admin.users.index') }}" style="font-size:.82rem;color:var(--gray-1);">Réinitialiser</a>
    @endif
  </div>
</form>

<div class="table-premium"><div class="table-wrap">
  <table>
    <thead>
      <tr>
        <th>Utilisateur</th>
        <th>Téléphone</th>
        <th>Rôle</th>
        <th>Réservations</th>
        <th>Inscription</th>
        <th>Statut</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      @forelse($users as $user)
      <tr>
        <td>
          <div style="display:flex;align-items:center;gap:12px;">
            <img src="{{ $user->avatar_url }}" alt=""
              style="width:40px;height:40px;border-radius:50%;object-fit:cover;border:2px solid var(--gray-4);">
            <div>
              <div style="font-weight:700;font-size:.88rem;">{{ $user->name }}</div>
              <div style="font-size:.75rem;color:var(--gray-1);">{{ $user->email }}</div>
            </div>
          </div>
        </td>
        <td style="font-size:.85rem;">{{ $user->phone ?? '—' }}</td>
        <td>
          <span class="badge {{ $user->isAdmin() ? 'badge-louee' : 'badge-confirmed' }}">
            {{ $user->isAdmin() ? 'Admin' : 'Client' }}
          </span>
        </td>
        <td style="text-align:center;font-weight:700;font-size:.9rem;color:var(--primary);">
          {{ $user->reservations_count }}
        </td>
        <td style="font-size:.82rem;color:var(--gray-1);">{{ $user->created_at->format('d/m/Y') }}</td>
        <td>
          @if($user->is_active)
            <span class="badge badge-confirmed"><i class="bi bi-check-circle-fill"></i> Actif</span>
          @else
            <span class="badge badge-cancelled"><i class="bi bi-x-circle-fill"></i> Inactif</span>
          @endif
        </td>
        <td>
          <div class="d-flex gap-1 align-items-center">
            <a href="{{ route('admin.users.show', $user) }}" class="btn-action view" title="Voir le profil">
              <i class="bi bi-eye"></i>
            </a>
            @if(!$user->isAdmin())
            <form method="POST" action="{{ route('admin.users.toggle', $user) }}">
              @csrf
              <button type="submit" title="{{ $user->is_active ? 'Désactiver' : 'Activer' }}"
                class="btn-action {{ $user->is_active ? 'edit' : 'success' }}">
                <i class="bi bi-{{ $user->is_active ? 'pause-fill' : 'play-fill' }}"></i>
              </button>
            </form>
            <form method="POST" action="{{ route('admin.users.destroy', $user) }}">
              @csrf @method('DELETE')
              <button type="submit" title="Supprimer"
                class="btn-action delete status-action"
                data-confirm="Supprimer {{ $user->name }} ? Action irréversible."
                data-action="delete">
                <i class="bi bi-trash-fill"></i>
              </button>
            </form>
            @endif
          </div>
        </td>
      </tr>
      @empty
      <tr>
        <td colspan="7" style="text-align:center;padding:48px;color:var(--gray-1);">
          <i class="bi bi-people" style="font-size:2.5rem;display:block;margin-bottom:12px;color:var(--gray-3);"></i>
          Aucun utilisateur trouvé
        </td>
      </tr>
      @endforelse
    </tbody>
  </table>
</div><!-- /.table-wrap -->
</div><!-- /.close -->

@if($users->hasPages())
<div class="d-flex justify-content-center mt-4">
  <ul class="pagination pagination-premium">
    @if(!$users->onFirstPage())
      <li class="page-item"><a class="page-link" href="{{ $users->previousPageUrl() }}"><i class="bi bi-chevron-left"></i></a></li>
    @endif
    @foreach($users->getUrlRange(max(1,$users->currentPage()-2), min($users->lastPage(),$users->currentPage()+2)) as $page => $url)
      <li class="page-item {{ $page === $users->currentPage() ? 'active':'' }}">
        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
      </li>
    @endforeach
    @if($users->hasMorePages())
      <li class="page-item"><a class="page-link" href="{{ $users->nextPageUrl() }}"><i class="bi bi-chevron-right"></i></a></li>
    @endif
  </ul>
</div>
@endif
@endsection
