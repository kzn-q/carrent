<nav class="navbar navbar-expand-lg navbar-premium">
  <div class="container">

    <a class="navbar-brand navbar-brand-logo text-white" href="{{ route('home') }}">
      <i class="bi bi-car-front-fill me-1"></i>Car<span>Rent</span><span class="brand-dot"></span>
    </a>

    <button class="navbar-toggler border-0 sidebar-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain"
      style="color:rgba(255,255,255,.8);">
      <i class="bi bi-list" style="font-size:1.4rem;"></i>
    </button>

    <div class="collapse navbar-collapse" id="navbarMain">
      <ul class="navbar-nav mx-auto gap-1">
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
            <i class="bi bi-house-fill me-1"></i>Accueil
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('cars.*') ? 'active' : '' }}" href="{{ route('cars.index') }}">
            <i class="bi bi-car-front me-1"></i>Nos Voitures
          </a>
        </li>
      </ul>

      <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
        @auth
          @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}" class="btn-nav-login">
              <i class="bi bi-speedometer2 me-1"></i>Admin
            </a>
          @else
            <!-- Notifications -->
            <div class="dropdown">
              <button class="btn-nav-login notif-badge" id="notif-dropdown" data-bs-toggle="dropdown"
                style="position:relative;cursor:pointer;">
                <i class="bi bi-bell"></i>
                @if(auth()->user()->unread_notifications_count > 0)
                  <span class="badge-dot"></span>
                @endif
              </button>
              <div class="dropdown-menu dropdown-menu-end shadow-lg" style="width:300px;border-radius:var(--radius-md);">
                <div class="p-3 border-bottom d-flex justify-content-between">
                  <strong style="font-size:.88rem;">Notifications</strong>
                  @if(auth()->user()->unread_notifications_count > 0)
                    <span class="badge bg-danger" style="font-size:.7rem;">{{ auth()->user()->unread_notifications_count }} new</span>
                  @endif
                </div>
                @php $notifs = auth()->user()->notifications()->latest()->limit(5)->get(); @endphp
                @forelse($notifs as $notif)
                  <a href="{{ $notif->link ?? '#' }}" class="dropdown-item py-2 px-3 {{ !$notif->is_read ? 'bg-light' : '' }}">
                    <div style="font-size:.82rem;font-weight:600;display:flex;align-items:center;gap:6px;">
                      <i class="bi {{ $notif->icon ?? 'bi-info-circle' }} text-{{ $notif->type }}"></i>
                      {{ $notif->titre }}
                    </div>
                    <div style="font-size:.76rem;color:var(--gray-1);">{{ Str::limit($notif->message, 60) }}</div>
                  </a>
                @empty
                  <div class="p-3 text-center" style="font-size:.85rem;color:var(--gray-1);">Aucune notification</div>
                @endforelse
              </div>
            </div>

            <a href="{{ route('client.dashboard') }}" class="btn-nav-login">
              <img src="{{ auth()->user()->avatar_url }}" alt="" style="width:22px;height:22px;border-radius:50%;object-fit:cover;">
              {{ Str::limit(auth()->user()->name, 12) }}
            </a>
          @endif
          <form method="POST" action="{{ route('logout') }}" class="d-inline">
            @csrf
            <button type="submit" class="btn-nav-register" style="background:rgba(255,255,255,.15) !important;border:1px solid rgba(255,255,255,.2) !important;">
              <i class="bi bi-box-arrow-right"></i>
            </button>
          </form>
        @else
          <a href="{{ route('login') }}"    class="btn-nav-login">Connexion</a>
          <a href="{{ route('register') }}" class="btn-nav-register">
            <i class="bi bi-person-plus me-1"></i>S'inscrire
          </a>
        @endauth
      </div>
    </div>

  </div>
</nav>
