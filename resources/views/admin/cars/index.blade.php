@extends('layouts.admin')
@section('title', 'Voitures')
@section('page-title', 'Gestion des voitures')
@section('page-subtitle', $cars->total() . ' véhicule(s) au total')

@section('content')

{{-- TOOLBAR --}}
<div class="d-flex justify-content-between align-items-start mb-3 flex-wrap gap-3">
  <form method="GET" action="{{ route('admin.cars.index') }}" class="d-flex flex-wrap gap-2 align-items-end" style="flex:1;max-width:700px;">
    <div style="flex:1;min-width:160px;">
      <input type="text" name="search" value="{{ $filters['search'] ?? '' }}"
        placeholder="Rechercher marque, modèle…"
        class="form-control-premium" style="width:100%;">
    </div>
    <div style="min-width:130px;">
      <select name="marque" class="form-select-premium auto-filter" style="width:100%;">
        <option value="">Toutes marques</option>
        @foreach($marques as $m)
          <option value="{{ $m }}" {{ ($filters['marque'] ?? '') === $m ? 'selected' : '' }}>{{ $m }}</option>
        @endforeach
      </select>
    </div>
    <div style="min-width:130px;">
      <select name="statut" class="form-select-premium auto-filter" style="width:100%;">
        <option value="">Tous statuts</option>
        @foreach(['disponible'=>'Disponible','reservee'=>'Réservée','louee'=>'Louée','maintenance'=>'Maintenance','indisponible'=>'Indisponible'] as $v=>$l)
          <option value="{{ $v }}" {{ ($filters['statut'] ?? '') === $v ? 'selected' : '' }}>{{ $l }}</option>
        @endforeach
      </select>
    </div>
    <button type="submit" class="btn-primary-premium" style="padding:9px 18px;font-size:.85rem;">
      <i class="bi bi-search"></i>
    </button>
    @if(array_filter(array_filter($filters)))
      <a href="{{ route('admin.cars.index') }}" class="btn-ghost" style="padding:9px 14px;font-size:.85rem;">
        <i class="bi bi-x"></i>
      </a>
    @endif
  </form>
  <a href="{{ route('admin.cars.create') }}" class="btn-primary-premium" style="white-space:nowrap;">
    <i class="bi bi-plus-circle-fill"></i> Ajouter une voiture
  </a>
</div>

{{-- FEATURED QUICK FILTER --}}
@php $featuredCount = $cars->getCollection()->where('is_featured', true)->count(); @endphp
<div class="d-flex align-items-center gap-3 mb-4 flex-wrap">
  <span style="font-size:.8rem;color:var(--gray-1);font-weight:500;">Filtre rapide :</span>
  <a href="{{ route('admin.cars.index', array_merge($filters, ['featured' => request('featured') ? null : '1'])) }}"
     class="admin-featured-filter {{ request('featured') ? 'active' : '' }}">
    <i class="bi bi-star{{ request('featured') ? '-fill' : '' }}"></i>
    Offres spéciales
    @php
      try { $totalFeatured = \App\Models\Car::where('is_featured', true)->count(); } catch(\Exception $e) { $totalFeatured = 0; }
    @endphp
    @if($totalFeatured > 0)
      <span style="background:{{ request('featured') ? 'rgba(255,255,255,.3)' : 'rgba(245,158,11,.2)' }};padding:2px 7px;border-radius:100px;font-size:.7rem;">
        {{ $totalFeatured }}
      </span>
    @endif
  </a>
  <span style="font-size:.75rem;color:var(--gray-2);">
    <i class="bi bi-info-circle me-1"></i>Cliquez ★ pour mettre une voiture en offre spéciale sur la page d'accueil
  </span>
</div>

{{-- TABLE --}}
<div class="table-premium">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th style="width:60px;">Photo</th>
          <th>Véhicule</th>
          <th>Immat.</th>
          <th>Type</th>
          <th>Carburant</th>
          <th style="text-align:center;">Places</th>
          <th>Prix/jour</th>
          <th>Statut</th>
          <th style="text-align:center;width:60px;" title="Offre spéciale">
            <i class="bi bi-star-fill" style="color:var(--accent);"></i>
          </th>
          <th style="text-align:center;">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($cars as $car)
        <tr>
          <td>
            <img src="{{ $car->image_url }}" onerror="this.onerror=null;this.src='{{ url("images/car-placeholder.svg") }}'" alt="{{ $car->nom_complet }}"
              style="width:54px;height:40px;object-fit:cover;border-radius:var(--radius-sm);display:block;">
          </td>
          <td>
            <div style="font-weight:700;font-size:.88rem;color:var(--dark);">{{ $car->marque }} {{ $car->modele }}</div>
            <div style="font-size:.75rem;color:var(--gray-1);">{{ $car->annee }} · {{ $car->couleur }}</div>
          </td>
          <td><span style="font-family:'Courier New',monospace;font-size:.82rem;font-weight:600;color:var(--dark-3);">{{ $car->immatriculation }}</span></td>
          <td style="font-size:.85rem;">{{ ucfirst($car->type) }}</td>
          <td style="font-size:.85rem;">{{ ucfirst($car->carburant) }}</td>
          <td style="text-align:center;font-size:.85rem;font-weight:600;">{{ $car->places }}</td>
          <td>
            <span style="font-weight:800;color:var(--primary);font-size:.95rem;">{{ number_format($car->prix_par_jour) }}</span>
            <span style="font-size:.72rem;color:var(--gray-1);"> MAD</span>
          </td>
          <td>{!! $car->statut_badge !!}</td>
          <td style="text-align:center;">
            <form method="POST" action="{{ route('admin.cars.toggle-featured', $car) }}" style="display:inline;" data-no-loading>
              @csrf @method('PATCH')
              <button type="submit"
                class="btn-featured {{ $car->is_featured ? 'active' : '' }}"
                title="{{ $car->is_featured ? 'Retirer des offres' : 'Mettre en offre spéciale' }}"
                data-no-loading>
                <i class="bi bi-star{{ $car->is_featured ? '-fill' : '' }}"></i>
              </button>
            </form>
          </td>
          <td>
            <div class="d-flex gap-2 justify-content-center">
              <a href="{{ route('admin.cars.show', $car) }}" class="btn-action view" title="Voir détails">
                <i class="bi bi-eye"></i>
              </a>
              <a href="{{ route('admin.cars.edit', $car) }}" class="btn-action edit" title="Modifier">
                <i class="bi bi-pencil-fill"></i>
              </a>
              <form method="POST" action="{{ route('admin.cars.destroy', $car) }}" style="display:inline;">
                @csrf @method('DELETE')
                <button type="submit" class="btn-action delete" title="Supprimer"
                  data-confirm="Supprimer {{ $car->marque }} {{ $car->modele }} ? Cette action est irréversible.">
                  <i class="bi bi-trash-fill"></i>
                </button>
              </form>
            </div>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="10" style="text-align:center;padding:52px 20px;">
            <i class="bi bi-car-front" style="font-size:3rem;color:var(--gray-3);display:block;margin-bottom:12px;"></i>
            <div style="font-weight:600;color:var(--gray-1);margin-bottom:8px;">Aucune voiture trouvée</div>
            <a href="{{ route('admin.cars.create') }}" class="btn-primary-premium" style="padding:9px 22px;font-size:.88rem;">
              Ajouter la première voiture
            </a>
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

{{-- PAGINATION --}}
@if($cars->hasPages())
<div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-3">
  <div style="font-size:.8rem;color:var(--gray-1);">
    {{ $cars->firstItem() }}–{{ $cars->lastItem() }} sur {{ $cars->total() }} véhicules
  </div>
  <ul class="pagination-premium">
    @if(!$cars->onFirstPage())
      <li class="page-item"><a class="page-link" href="{{ $cars->previousPageUrl() }}"><i class="bi bi-chevron-left"></i></a></li>
    @endif
    @foreach($cars->getUrlRange(max(1,$cars->currentPage()-2), min($cars->lastPage(),$cars->currentPage()+2)) as $page => $url)
      <li class="page-item {{ $page === $cars->currentPage() ? 'active' : '' }}">
        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
      </li>
    @endforeach
    @if($cars->hasMorePages())
      <li class="page-item"><a class="page-link" href="{{ $cars->nextPageUrl() }}"><i class="bi bi-chevron-right"></i></a></li>
    @endif
  </ul>
</div>
@endif

@endsection
