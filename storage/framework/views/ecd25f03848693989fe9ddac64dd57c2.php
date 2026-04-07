<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
  <title><?php echo $__env->yieldContent('title', 'Admin'); ?> — CarRent Pro Dashboard</title>

  <!-- Google Fonts — preconnect + async (non-blocking) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" media="print" onload="this.media='all'">
  <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"></noscript>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <?php if(file_exists(public_path('build/manifest.json'))): ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
  <?php else: ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
  <?php endif; ?>
  <?php echo $__env->yieldPushContent('styles'); ?>
  <style>
    @keyframes _ux_in{from{opacity:0;transform:translateY(6px)}to{opacity:1;transform:translateY(0)}}
    .admin-content{animation:_ux_in .28s cubic-bezier(.4,0,.2,1) both}
    #ux-bar{position:fixed;top:0;left:0;right:0;height:3px;z-index:99999;pointer-events:none}
    #ux-bar-fill{height:100%;width:0%;background:linear-gradient(90deg,#1a56db,#6366f1 55%,#f59e0b);border-radius:0 2px 2px 0;box-shadow:0 0 8px rgba(26,86,219,.45);transition:width .35s ease,opacity .25s ease}
    @keyframes _ux_spin{to{transform:rotate(360deg)}}
    .ux-spin{display:inline-block;animation:_ux_spin .65s linear infinite;margin-right:7px;vertical-align:middle}
  </style>
</head>
<body style="background: var(--gray-5);">

<div id="ux-bar"><div id="ux-bar-fill"></div></div>

<div class="admin-wrapper">
  <?php echo $__env->make('partials.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

  <div class="overlay-sidebar"></div>

  <div class="admin-main">

    <!-- Topbar -->
    <div class="admin-topbar">
      <div class="d-flex align-items-center gap-3">
        <button class="btn btn-sm sidebar-toggle d-lg-none" style="background:var(--gray-4);border:none;border-radius:var(--radius-sm);width:36px;height:36px;">
          <i class="bi bi-list" style="font-size:1.2rem;"></i>
        </button>
        <div>
          <div class="admin-topbar-title"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></div>
          <div class="admin-topbar-subtitle"><?php echo $__env->yieldContent('page-subtitle', ''); ?></div>
        </div>
      </div>
      <div class="d-flex align-items-center gap-3">
        <!-- Notifications -->
        <div class="dropdown">
          <button class="btn btn-sm position-relative" id="adminNotifBtn" data-bs-toggle="dropdown"
            style="background:var(--gray-5);border:1.5px solid var(--gray-3);border-radius:var(--radius-sm);width:38px;height:38px;">
            <i class="bi bi-bell"></i>
            <?php $pendingCount = \App\Models\Reservation::where('statut','en_attente')->count(); ?>
            <?php if($pendingCount > 0): ?>
              <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:.6rem;"><?php echo e($pendingCount); ?></span>
            <?php endif; ?>
          </button>
          <div class="dropdown-menu dropdown-menu-end shadow-lg" style="width:320px;border-radius:var(--radius-md);border:1px solid var(--gray-4);">
            <div class="p-3 border-bottom">
              <strong style="font-size:.9rem;">Réservations en attente</strong>
            </div>
            <?php $pendingResas = \App\Models\Reservation::with(['user','car'])->where('statut','en_attente')->latest()->limit(5)->get(); ?>
            <?php $__empty_1 = true; $__currentLoopData = $pendingResas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
              <a href="<?php echo e(route('admin.reservations.show', $r)); ?>" class="dropdown-item py-2 px-3">
                <div style="font-size:.82rem;font-weight:600;"><?php echo e($r->user->name); ?></div>
                <div style="font-size:.78rem;color:var(--gray-1);"><?php echo e($r->car->nom_complet); ?> · <?php echo e($r->reference); ?></div>
              </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
              <div class="p-3 text-center" style="font-size:.85rem;color:var(--gray-1);">Aucune réservation en attente</div>
            <?php endif; ?>
            <?php if($pendingCount > 5): ?>
              <div class="p-2 border-top text-center">
                <a href="<?php echo e(route('admin.reservations.index', ['statut'=>'en_attente'])); ?>" style="font-size:.82rem;">Voir toutes (<?php echo e($pendingCount); ?>)</a>
              </div>
            <?php endif; ?>
          </div>
        </div>

        <!-- User dropdown -->
        <div class="dropdown">
          <button class="btn btn-sm d-flex align-items-center gap-2" data-bs-toggle="dropdown"
            style="background:var(--gray-5);border:1.5px solid var(--gray-3);border-radius:var(--radius-sm);padding:6px 12px;">
            <img src="<?php echo e(auth()->user()->avatar_url); ?>" alt="" style="width:26px;height:26px;border-radius:50%;object-fit:cover;">
            <span style="font-size:.85rem;font-weight:600;"><?php echo e(auth()->user()->name); ?></span>
            <i class="bi bi-chevron-down" style="font-size:.7rem;"></i>
          </button>
          <div class="dropdown-menu dropdown-menu-end shadow" style="border-radius:var(--radius-md);">
            <a class="dropdown-item" href="<?php echo e(route('home')); ?>"><i class="bi bi-globe me-2"></i>Voir le site</a>
            <div class="dropdown-divider"></div>
            <form method="POST" action="<?php echo e(route('logout')); ?>">
              <?php echo csrf_field(); ?>
              <button type="submit" class="dropdown-item text-danger" data-no-loading><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</button>
            </form>
          </div>
        </div>
      </div>
    </div>

    <!-- Content -->
    <div class="admin-content">
      <?php echo $__env->make('partials.alerts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php echo $__env->yieldContent('content'); ?>
    </div>

  </div><!-- /.admin-main -->
</div><!-- /.admin-wrapper -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?php if(!file_exists(public_path('build/manifest.json'))): ?>
  <script src="<?php echo e(asset('js/app.js')); ?>"></script>
<?php endif; ?>
<?php echo $__env->yieldPushContent('scripts'); ?>
<script>
(function(){
  var fill = document.getElementById('ux-bar-fill');

  /* ── Terminer la barre au chargement ── */
  function endBar() {
    if (!fill) return;
    fill.style.width = '100%';
    setTimeout(function(){ fill.style.opacity = '0'; }, 220);
    setTimeout(function(){ fill.style.width = '0'; fill.style.opacity = '1'; }, 500);
  }
  endBar();

  /* ── Démarrer la barre sur navigation ── */
  document.addEventListener('click', function(e) {
    var a = e.target.closest('a[href]');
    if (!a) return;
    var h = a.getAttribute('href');
    if (!h || h[0] === '#' || h.startsWith('javascript') || h.startsWith('mailto') || a.target === '_blank') return;
    try { if (new URL(h, location.href).hostname !== location.hostname) return; } catch(x) { return; }
    if (!fill) return;
    fill.style.opacity = '1';
    fill.style.width = '0%';
    setTimeout(function(){ fill.style.width = '72%'; }, 10);
  });

  /* ── Loading state universel sur les formulaires ── */
  document.addEventListener('submit', function(e) {
    var btn = e.target.querySelector('[type="submit"]:not([data-no-loading])');
    if (!btn || btn.disabled) return;
    var orig = btn.innerHTML;
    var txt  = btn.dataset.loadingText || 'En cours…';
    btn.disabled = true;
    btn.style.opacity = '.78';
    btn.innerHTML = '<span class="ux-spin"><i class="bi bi-arrow-repeat"></i></span>' + txt;
    /* Restaurer si on revient (bouton précédent) */
    window.addEventListener('pageshow', function fn(ev) {
      if (ev.persisted) {
        btn.disabled = false;
        btn.style.opacity = '';
        btn.innerHTML = orig;
      }
      window.removeEventListener('pageshow', fn);
    });
  });
})();
</script>
</body>
</html>
<?php /**PATH C:\Users\fadel\Desktop\carrent-pro\resources\views/layouts/admin.blade.php ENDPATH**/ ?>