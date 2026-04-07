<aside class="sidebar">

  <div class="sidebar-brand">
    <a href="<?php echo e(route('home')); ?>" class="sidebar-brand-text text-decoration-none">
      <i class="bi bi-car-front-fill me-1"></i>Car<span>Rent</span>
    </a>
    <div class="sidebar-brand-sub">Administration</div>
  </div>

  <nav class="sidebar-nav">

    <div class="sidebar-nav-section">
      <div class="sidebar-nav-section-title">Principal</div>
    </div>
    <a href="<?php echo e(route('admin.dashboard')); ?>" class="sidebar-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
      <i class="bi bi-speedometer2"></i> Tableau de bord
    </a>

    <div class="sidebar-nav-section" style="margin-top:12px;">
      <div class="sidebar-nav-section-title">Gestion</div>
    </div>
    <a href="<?php echo e(route('admin.cars.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('admin.cars.*') ? 'active' : ''); ?>">
      <i class="bi bi-car-front"></i> Voitures
      <?php $totalCars = \App\Models\Car::count(); ?>
      <span class="badge-count"><?php echo e($totalCars); ?></span>
    </a>
    <a href="<?php echo e(route('admin.reservations.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('admin.reservations.*') ? 'active' : ''); ?>">
      <i class="bi bi-calendar-check"></i> Réservations
      <?php $pendingCount = \App\Models\Reservation::where('statut','en_attente')->count(); ?>
      <?php if($pendingCount > 0): ?>
        <span class="badge-count" style="background:var(--danger);"><?php echo e($pendingCount); ?></span>
      <?php endif; ?>
    </a>
    <a href="<?php echo e(route('admin.users.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('admin.users.*') ? 'active' : ''); ?>">
      <i class="bi bi-people"></i> Clients
    </a>

    <div class="sidebar-nav-section" style="margin-top:12px;">
      <div class="sidebar-nav-section-title">Actions rapides</div>
    </div>
    <a href="<?php echo e(route('admin.cars.create')); ?>" class="sidebar-link">
      <i class="bi bi-plus-circle"></i> Ajouter une voiture
    </a>

    <div class="sidebar-nav-section" style="margin-top:12px;">
      <div class="sidebar-nav-section-title">Site</div>
    </div>
    <a href="<?php echo e(route('home')); ?>" class="sidebar-link" target="_blank">
      <i class="bi bi-globe"></i> Voir le site
    </a>
    <a href="<?php echo e(route('cars.index')); ?>" class="sidebar-link" target="_blank">
      <i class="bi bi-eye"></i> Catalogue
    </a>

  </nav>

  <div class="sidebar-user">
    <img src="<?php echo e(auth()->user()->avatar_url); ?>" alt="<?php echo e(auth()->user()->name); ?>">
    <div class="sidebar-user-info">
      <div class="sidebar-user-name"><?php echo e(auth()->user()->name); ?></div>
      <div class="sidebar-user-role">Administrateur</div>
    </div>
    <form method="POST" action="<?php echo e(route('logout')); ?>">
      <?php echo csrf_field(); ?>
      <button type="submit" title="Déconnexion"
        style="background:none;border:none;color:rgba(255,255,255,.4);cursor:pointer;padding:4px;font-size:1rem;transition:var(--transition);"
        onmouseover="this.style.color='rgba(255,255,255,.9)'" onmouseout="this.style.color='rgba(255,255,255,.4)'">
        <i class="bi bi-box-arrow-right"></i>
      </button>
    </form>
  </div>

</aside>
<?php /**PATH C:\Users\fadel\Desktop\carrent-pro\resources\views/partials/sidebar.blade.php ENDPATH**/ ?>