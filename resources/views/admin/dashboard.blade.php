@extends('layouts.admin')
@section('title', 'Dashboard Admin')
@section('page-title', 'Tableau de bord')
@section('page-subtitle', 'Vue d\'ensemble de l\'agence · ' . now()->format('d/m/Y'))

@section('content')

{{-- KPI STATS --}}
<div class="row g-4 mb-4 stats-section">
  <div class="col-6 col-lg-3">
    <div class="stat-card primary">
      <div class="stat-card-icon"><i class="bi bi-car-front-fill"></i></div>
      <div class="stat-card-value" data-count="{{ $stats['total_cars'] }}">0</div>
      <div class="stat-card-label">Total véhicules</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card success">
      <div class="stat-card-icon"><i class="bi bi-check-circle-fill"></i></div>
      <div class="stat-card-value" data-count="{{ $stats['cars_disponible'] }}">0</div>
      <div class="stat-card-label">Disponibles</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card warning">
      <div class="stat-card-icon"><i class="bi bi-calendar-check-fill"></i></div>
      <div class="stat-card-value" data-count="{{ $stats['resas_attente'] }}">0</div>
      <div class="stat-card-label">En attente confirm.</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card success">
      <div class="stat-card-icon"><i class="bi bi-cash-coin"></i></div>
      <div class="stat-card-value" data-count="{{ intval($stats['revenus_mois']) }}">0</div>
      <div class="stat-card-label">Revenus ce mois (MAD)</div>
    </div>
  </div>
</div>

<div class="row g-4 mb-4">
  <div class="col-6 col-lg-2">
    <div class="stat-card info" style="padding:16px;">
      <div class="stat-card-icon" style="width:40px;height:40px;font-size:1.1rem;margin-bottom:10px;"><i class="bi bi-calendar2-check-fill"></i></div>
      <div class="stat-card-value" style="font-size:1.5rem;" data-count="{{ $stats['total_resas'] }}">0</div>
      <div class="stat-card-label">Total réservations</div>
    </div>
  </div>
  <div class="col-6 col-lg-2">
    <div class="stat-card dark" style="padding:16px;">
      <div class="stat-card-icon" style="width:40px;height:40px;font-size:1.1rem;margin-bottom:10px;"><i class="bi bi-people-fill"></i></div>
      <div class="stat-card-value" style="font-size:1.5rem;" data-count="{{ $stats['total_clients'] }}">0</div>
      <div class="stat-card-label">Clients</div>
    </div>
  </div>
  <div class="col-6 col-lg-2">
    <div class="stat-card warning" style="padding:16px;">
      <div class="stat-card-icon" style="width:40px;height:40px;font-size:1.1rem;margin-bottom:10px;background:#fee2e2;color:var(--danger);"><i class="bi bi-tools"></i></div>
      <div class="stat-card-value" style="font-size:1.5rem;" data-count="{{ $stats['cars_maintenance'] }}">0</div>
      <div class="stat-card-label">En maintenance</div>
    </div>
  </div>
  <div class="col-6 col-lg-2">
    <div class="stat-card info" style="padding:16px;">
      <div class="stat-card-icon" style="width:40px;height:40px;font-size:1.1rem;margin-bottom:10px;"><i class="bi bi-key-fill"></i></div>
      <div class="stat-card-value" style="font-size:1.5rem;" data-count="{{ $stats['cars_louee'] }}">0</div>
      <div class="stat-card-label">Louées</div>
    </div>
  </div>
  <div class="col-6 col-lg-2">
    <a href="{{ route('admin.cars.index') }}" style="text-decoration:none;">
      <div class="stat-card" style="padding:16px;background:linear-gradient(135deg,#fffbeb,#fef3c7);border:1px solid rgba(245,158,11,.25);cursor:pointer;"
           title="Gérer les offres spéciales">
        <div class="stat-card-icon" style="width:40px;height:40px;font-size:1.05rem;margin-bottom:10px;background:rgba(245,158,11,.15);color:var(--accent);"><i class="bi bi-star-fill"></i></div>
        <div class="stat-card-value" style="font-size:1.5rem;color:var(--accent);" data-count="{{ $stats['cars_featured'] }}">0</div>
        <div class="stat-card-label" style="color:var(--accent);">En vedette</div>
      </div>
    </a>
  </div>
  <div class="col-12 col-lg-4">
    <div class="stat-card success" style="padding:20px;">
      <div class="d-flex align-items-center justify-content-between">
        <div>
          <div class="stat-card-label mb-1">Revenus totaux</div>
          <div style="font-size:1.8rem;font-weight:800;color:var(--success);" data-count="{{ intval($stats['revenus_total']) }}">0</div>
          <div style="font-size:.75rem;color:var(--gray-1);">MAD (confirmées + terminées)</div>
        </div>
        <div class="stat-card-icon" style="width:52px;height:52px;"><i class="bi bi-graph-up-arrow"></i></div>
      </div>
    </div>
  </div>
</div>

{{-- REVENUE CHART + RECENT CARS --}}
<div class="row g-4 mb-4">
  <div class="col-lg-8">
    <div style="background:#fff;border-radius:var(--radius-lg);padding:24px;border:1px solid var(--gray-4);box-shadow:var(--shadow-sm);">
      <div class="d-flex align-items-center justify-content-between mb-4">
        <h6 style="font-weight:700;font-size:.95rem;margin:0;">Revenus des 6 derniers mois</h6>
        <span style="font-size:.78rem;color:var(--gray-1);">MAD</span>
      </div>
      <canvas id="revenueChart" height="90"></canvas>
    </div>
  </div>

  <div class="col-lg-4">
    <div style="background:#fff;border-radius:var(--radius-lg);padding:20px;border:1px solid var(--gray-4);box-shadow:var(--shadow-sm);height:100%;">
      <h6 style="font-weight:700;font-size:.95rem;margin-bottom:16px;">Flotte — État rapide</h6>
      @foreach([
        ['Disponibles',  $stats['cars_disponible'],  'success', 'check-circle-fill'],
        ['Réservées',    $stats['cars_reservee'],    'warning', 'calendar-check-fill'],
        ['Louées',       $stats['cars_louee'],       'info',    'key-fill'],
        ['Maintenance',  $stats['cars_maintenance'], 'danger',  'tools'],
      ] as [$label, $count, $type, $icon])
      <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--gray-4);">
        <div style="display:flex;align-items:center;gap:10px;">
          <div style="width:32px;height:32px;border-radius:var(--radius-sm);background:var(--{{ $type }})15;display:flex;align-items:center;justify-content:center;">
            <i class="bi bi-{{ $icon }}" style="color:var(--{{ $type }});font-size:.85rem;"></i>
          </div>
          <span style="font-size:.88rem;font-weight:500;">{{ $label }}</span>
        </div>
        <div style="display:flex;align-items:center;gap:8px;">
          <div style="height:6px;width:60px;background:var(--gray-4);border-radius:3px;overflow:hidden;">
            <div style="height:100%;background:var(--{{ $type }});width:{{ $stats['total_cars'] > 0 ? ($count/$stats['total_cars']*100) : 0 }}%;border-radius:3px;transition:width 1s ease;"></div>
          </div>
          <span style="font-size:.9rem;font-weight:700;color:var(--dark);min-width:20px;">{{ $count }}</span>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</div>

{{-- RECENT RESERVATIONS + CARS --}}
<div class="row g-4">
  <div class="col-lg-8">
    <div class="table-premium">
      <div style="padding:18px 20px 14px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid var(--gray-4);">
        <h6 style="font-weight:700;font-size:.95rem;margin:0;">
          <i class="bi bi-clock-history text-primary me-2"></i>Réservations récentes
        </h6>
        <a href="{{ route('admin.reservations.index') }}" style="font-size:.82rem;color:var(--primary);font-weight:600;">
          Voir tout <i class="bi bi-arrow-right ms-1"></i>
        </a>
      </div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Référence</th>
              <th>Client</th>
              <th>Voiture</th>
              <th>Dates</th>
              <th>Total</th>
              <th>Statut</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            @foreach($recentReservations as $r)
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
              <td style="font-size:.85rem;font-weight:500;white-space:nowrap;">{{ $r->car->marque }} {{ $r->car->modele }}</td>
              <td>
                <div style="font-size:.82rem;font-weight:500;">{{ $r->date_debut->format('d/m/Y') }}</div>
                <div style="font-size:.76rem;color:var(--gray-1);">→ {{ $r->date_fin->format('d/m/Y') }}</div>
              </td>
              <td style="font-weight:700;color:var(--primary);font-size:.88rem;white-space:nowrap;">
                {{ number_format($r->prix_total) }} MAD
              </td>
              <td>{!! $r->statut_badge !!}</td>
              <td>
                <a href="{{ route('admin.reservations.show', $r) }}" class="btn-action view" title="Voir">
                  <i class="bi bi-eye"></i>
                </a>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div style="background:#fff;border-radius:var(--radius-lg);padding:20px;border:1px solid var(--gray-4);box-shadow:var(--shadow-sm);">
      <div class="d-flex justify-content-between align-items-center mb-16">
        <h6 style="font-weight:700;font-size:.95rem;margin:0;">Voitures récentes</h6>
        <a href="{{ route('admin.cars.index') }}" style="font-size:.82rem;color:var(--primary);">Tout voir</a>
      </div>
      @foreach($recentCars as $car)
      <div style="display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid var(--gray-4);">
        <img src="{{ $car->image_url }}" alt="" style="width:52px;height:40px;object-fit:cover;border-radius:var(--radius-sm);flex-shrink:0;">
        <div style="flex:1;min-width:0;">
          <div style="font-weight:600;font-size:.85rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $car->nom_complet }}</div>
          <div style="font-size:.75rem;color:var(--primary);font-weight:700;">{{ number_format($car->prix_par_jour) }} MAD/j</div>
        </div>
        <div>{!! $car->statut_badge !!}</div>
      </div>
      @endforeach
      <a href="{{ route('admin.cars.create') }}" class="btn-primary-premium mt-3 w-100 justify-content-center" style="padding:10px;font-size:.85rem;">
        <i class="bi bi-plus-circle me-1"></i>Ajouter une voiture
      </a>
    </div>
  </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const ctx = document.getElementById('revenueChart').getContext('2d');
const labels = @json(collect($monthlyRevenue)->pluck('label'));
const amounts = @json(collect($monthlyRevenue)->pluck('amount'));
new Chart(ctx, {
  type: 'bar',
  data: {
    labels,
    datasets: [{
      label: 'Revenus (MAD)',
      data: amounts,
      backgroundColor: 'rgba(26,86,219,0.12)',
      borderColor: '#1a56db',
      borderWidth: 2,
      borderRadius: 8,
      borderSkipped: false,
    }]
  },
  options: {
    responsive: true,
    plugins: { legend: { display: false }, tooltip: {
      callbacks: { label: ctx => ctx.parsed.y.toLocaleString('fr-FR') + ' MAD' }
    }},
    scales: {
      x: { grid: { display: false }, ticks: { font: { size: 11 } } },
      y: { grid: { color: '#f1f5f9' }, ticks: { font: { size: 11 }, callback: v => v.toLocaleString('fr-FR') } }
    }
  }
});
</script>
@endpush
@endsection
