@extends('layouts.app')
@section('title', 'Inscription')

@section('content')
<div class="auth-wrapper">
  <div class="auth-card" style="max-width:520px;">
    <div class="auth-logo">
      <a href="{{ route('home') }}" class="auth-logo-text text-decoration-none">
        <i class="bi bi-car-front-fill me-1"></i>Car<span>Rent</span> Pro
      </a>
    </div>

    <h2 class="auth-title">Créer un compte</h2>
    <p class="auth-subtitle">Rejoignez CarRent Pro et accédez à notre flotte premium.</p>

    @include('partials.alerts')

    <form method="POST" action="{{ route('register') }}">
      @csrf
      <div class="row g-3">
        <div class="col-12">
          <label class="form-label-premium">Nom complet <span>*</span></label>
          <input type="text" name="name" value="{{ old('name') }}"
            class="form-control-premium {{ $errors->has('name') ? 'is-invalid' : '' }}"
            placeholder="Votre nom complet" required>
          @error('name')
            <div class="form-error"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>
          @enderror
        </div>

        <div class="col-12">
          <label class="form-label-premium">Email <span>*</span></label>
          <input type="email" name="email" value="{{ old('email') }}"
            class="form-control-premium {{ $errors->has('email') ? 'is-invalid' : '' }}"
            placeholder="votre@email.com" required>
          @error('email')
            <div class="form-error"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>
          @enderror
        </div>

        <div class="col-12">
          <label class="form-label-premium">Téléphone</label>
          <input type="tel" name="phone" value="{{ old('phone') }}"
            class="form-control-premium"
            placeholder="+212 6 XX XX XX XX">
        </div>

        <div class="col-md-6">
          <label class="form-label-premium">Mot de passe <span>*</span></label>
          <div style="position:relative;">
            <input type="password" name="password" id="pwd1"
              class="form-control-premium {{ $errors->has('password') ? 'is-invalid' : '' }}"
              placeholder="Min. 8 caractères" required>
            <button type="button" onclick="togglePwd('pwd1','eye1')"
              style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--gray-2);cursor:pointer;">
              <i class="bi bi-eye" id="eye1"></i>
            </button>
          </div>
          @error('password')
            <div class="form-error"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>
          @enderror
        </div>

        <div class="col-md-6">
          <label class="form-label-premium">Confirmer <span>*</span></label>
          <div style="position:relative;">
            <input type="password" name="password_confirmation" id="pwd2"
              class="form-control-premium"
              placeholder="Répéter le mot de passe" required>
            <button type="button" onclick="togglePwd('pwd2','eye2')"
              style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--gray-2);cursor:pointer;">
              <i class="bi bi-eye" id="eye2"></i>
            </button>
          </div>
        </div>

        <div class="col-12">
          <button type="submit" class="btn-primary-premium w-100 justify-content-center" style="padding:14px;font-size:1rem;" data-loading-text="Création du compte…">
            <i class="bi bi-person-check-fill me-2"></i>Créer mon compte
          </button>
        </div>
      </div>
    </form>

    <div class="auth-divider"><span>Déjà inscrit ?</span></div>

    <a href="{{ route('login') }}" class="btn-outline-premium w-100 justify-content-center" style="padding:12px;font-size:.95rem;border-color:var(--gray-3);color:var(--dark);">
      <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter
    </a>
  </div>
</div>
@push('scripts')
<script>
function togglePwd(id, iconId) {
  const input = document.getElementById(id);
  const icon  = document.getElementById(iconId);
  if (input.type === 'password') { input.type = 'text'; icon.className = 'bi bi-eye-slash'; }
  else { input.type = 'password'; icon.className = 'bi bi-eye'; }
}
</script>
@endpush
@endsection
