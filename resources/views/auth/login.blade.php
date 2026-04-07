@extends('layouts.app')
@section('title', 'Connexion')

@section('content')
<div class="auth-wrapper">
  <div class="auth-card">
    <div class="auth-logo">
      <a href="{{ route('home') }}" class="auth-logo-text text-decoration-none">
        <i class="bi bi-car-front-fill me-1"></i>Car<span>Rent</span> Pro
      </a>
    </div>

    <h2 class="auth-title">Bon retour !</h2>
    <p class="auth-subtitle">Connectez-vous à votre espace client.</p>

    @include('partials.alerts')

    <form method="POST" action="{{ route('login') }}">
      @csrf
      <div class="mb-4">
        <label class="form-label-premium">Adresse email <span>*</span></label>
        <input type="email" name="email" value="{{ old('email') }}"
          class="form-control-premium {{ $errors->has('email') ? 'is-invalid' : '' }}"
          placeholder="votre@email.com" autocomplete="email" required>
        @error('email')
          <div class="form-error"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-4">
        <label class="form-label-premium">Mot de passe <span>*</span></label>
        <div style="position:relative;">
          <input type="password" name="password" id="passwordInput"
            class="form-control-premium {{ $errors->has('password') ? 'is-invalid' : '' }}"
            placeholder="••••••••" autocomplete="current-password" required>
          <button type="button" onclick="togglePassword()" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--gray-2);cursor:pointer;font-size:.9rem;">
            <i class="bi bi-eye" id="eyeIcon"></i>
          </button>
        </div>
        @error('password')
          <div class="form-error"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>
        @enderror
      </div>

      <div class="d-flex justify-content-between align-items-center mb-4">
        <label class="form-check-premium">
          <input type="checkbox" name="remember"> Se souvenir de moi
        </label>
      </div>

      <button type="submit" class="btn-primary-premium w-100 justify-content-center" style="padding:14px;font-size:1rem;" data-loading-text="Connexion en cours…">
        <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter
      </button>
    </form>

    <div class="auth-divider"><span>Nouveau sur CarRent Pro ?</span></div>

    <a href="{{ route('register') }}" class="btn-outline-premium w-100 justify-content-center" style="padding:12px;font-size:.95rem;border-color:var(--gray-3);color:var(--dark);">
      <i class="bi bi-person-plus me-2"></i>Créer un compte gratuit
    </a>

    <div class="mt-4 p-3" style="background:var(--gray-5);border-radius:var(--radius-md);border:1px solid var(--gray-4);">
      <p style="font-size:.78rem;color:var(--gray-1);margin:0;text-align:center;"><strong>Comptes de démo :</strong><br>
        Admin : admin@carrentpro.com · password<br>
        Client : youssef@example.com · password
      </p>
    </div>
  </div>
</div>
@push('scripts')
<script>
function togglePassword() {
  const input = document.getElementById('passwordInput');
  const icon  = document.getElementById('eyeIcon');
  if (input.type === 'password') {
    input.type = 'text';
    icon.className = 'bi bi-eye-slash';
  } else {
    input.type = 'password';
    icon.className = 'bi bi-eye';
  }
}
</script>
@endpush
@endsection
