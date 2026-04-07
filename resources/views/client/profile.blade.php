@extends('layouts.app')
@section('title', 'Mon profil')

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
      <a href="{{ route('client.reservations') }}" class="sidebar-link"><i class="bi bi-calendar-check"></i> Mes réservations</a>
      <a href="{{ route('client.profile') }}"      class="sidebar-link active"><i class="bi bi-person-circle"></i> Mon profil</a>
    </nav>
    <div class="sidebar-user">
      <img src="{{ auth()->user()->avatar_url }}" alt="">
      <div class="sidebar-user-info">
        <div class="sidebar-user-name">{{ auth()->user()->name }}</div>
        <div class="sidebar-user-role">Client</div>
      </div>
    </div>
  </aside>
  <div class="overlay-sidebar"></div>

  <div class="client-main" style="background:var(--gray-5);">
    <div class="admin-topbar">
      <div class="d-flex align-items-center gap-3">
        <button class="btn btn-sm sidebar-toggle d-lg-none" style="background:var(--gray-4);border:none;border-radius:var(--radius-sm);width:36px;height:36px;">
          <i class="bi bi-list" style="font-size:1.2rem;"></i>
        </button>
        <div>
          <div class="admin-topbar-title">Mon profil</div>
          <div class="admin-topbar-subtitle">Gérez vos informations personnelles</div>
        </div>
      </div>
    </div>

    <div class="admin-content">
      @include('partials.alerts')

      <div class="row g-4">
        {{-- Profile card --}}
        <div class="col-lg-4">
          <div style="background:#fff;border-radius:var(--radius-lg);padding:32px;text-align:center;border:1px solid var(--gray-4);box-shadow:var(--shadow-sm);">
            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
              style="width:96px;height:96px;border-radius:50%;object-fit:cover;border:4px solid var(--primary-light);margin-bottom:16px;">
            <h5 style="font-weight:700;margin-bottom:4px;">{{ $user->name }}</h5>
            <p style="color:var(--gray-1);font-size:.85rem;margin-bottom:4px;">{{ $user->email }}</p>
            @if($user->phone)
            <p style="color:var(--gray-1);font-size:.85rem;margin-bottom:16px;">{{ $user->phone }}</p>
            @endif
            <span class="badge" style="background:var(--primary-light);color:var(--primary);">
              <i class="bi bi-person-fill me-1"></i>Client
            </span>
            <div style="margin-top:20px;padding-top:20px;border-top:1px solid var(--gray-4);display:grid;grid-template-columns:1fr 1fr;gap:12px;">
              <div>
                <div style="font-size:1.4rem;font-weight:800;color:var(--primary);">{{ $user->reservations()->count() }}</div>
                <div style="font-size:.75rem;color:var(--gray-1);">Réservations</div>
              </div>
              <div>
                <div style="font-size:1.4rem;font-weight:800;color:var(--success);">{{ $user->reservations()->where('statut','terminee')->count() }}</div>
                <div style="font-size:.75rem;color:var(--gray-1);">Terminées</div>
              </div>
            </div>
            <div style="font-size:.78rem;color:var(--gray-2);margin-top:12px;">
              Membre depuis {{ $user->created_at->format('F Y') }}
            </div>
          </div>
        </div>

        {{-- Edit forms --}}
        <div class="col-lg-8">

          {{-- Profile info --}}
          <div class="form-premium mb-4">
            <h5 style="font-weight:700;margin-bottom:24px;padding-bottom:16px;border-bottom:1px solid var(--gray-4);">
              <i class="bi bi-person-fill text-primary me-2"></i>Informations personnelles
            </h5>
            <form method="POST" action="{{ route('client.profile.update') }}">
              @csrf
              @method('PUT')
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label-premium">Nom complet <span>*</span></label>
                  <input type="text" name="name" value="{{ old('name', $user->name) }}"
                    class="form-control-premium" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label-premium">Email <span>*</span></label>
                  <input type="email" name="email" value="{{ old('email', $user->email) }}"
                    class="form-control-premium" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label-premium">Téléphone</label>
                  <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}"
                    class="form-control-premium" placeholder="+212 6 XX XX XX XX">
                </div>
                <div class="col-12">
                  <button type="submit" class="btn-primary-premium" style="padding:10px 28px;font-size:.9rem;">
                    <i class="bi bi-check-lg me-1"></i>Enregistrer les modifications
                  </button>
                </div>
              </div>
            </form>
          </div>

          {{-- Password --}}
          <div class="form-premium">
            <h5 style="font-weight:700;margin-bottom:24px;padding-bottom:16px;border-bottom:1px solid var(--gray-4);">
              <i class="bi bi-shield-lock-fill text-primary me-2"></i>Changer le mot de passe
            </h5>
            <form method="POST" action="{{ route('client.password.update') }}">
              @csrf
              @method('PUT')
              <div class="row g-3">
                <div class="col-12">
                  <label class="form-label-premium">Mot de passe actuel <span>*</span></label>
                  <input type="password" name="current_password"
                    class="form-control-premium {{ $errors->has('current_password') ? 'is-invalid' : '' }}"
                    placeholder="••••••••" required>
                  @error('current_password')
                    <div class="form-error"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>
                  @enderror
                </div>
                <div class="col-md-6">
                  <label class="form-label-premium">Nouveau mot de passe <span>*</span></label>
                  <input type="password" name="password"
                    class="form-control-premium" placeholder="Min. 8 caractères" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label-premium">Confirmer <span>*</span></label>
                  <input type="password" name="password_confirmation"
                    class="form-control-premium" placeholder="Répéter" required>
                </div>
                <div class="col-12">
                  <button type="submit" class="btn-primary-premium" style="padding:10px 28px;font-size:.9rem;">
                    <i class="bi bi-shield-check me-1"></i>Modifier le mot de passe
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
