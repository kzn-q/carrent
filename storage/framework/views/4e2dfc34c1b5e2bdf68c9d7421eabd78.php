<nav class="navbar navbar-expand-lg navbar-premium">
  <div class="container">

    <a class="navbar-brand navbar-brand-logo text-white" href="<?php echo e(route('home')); ?>">
      <i class="bi bi-car-front-fill me-1"></i>Car<span>Rent</span><span class="brand-dot"></span>
    </a>

    <button class="navbar-toggler border-0 sidebar-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain"
      style="color:rgba(255,255,255,.8);">
      <i class="bi bi-list" style="font-size:1.4rem;"></i>
    </button>

    <div class="collapse navbar-collapse" id="navbarMain">
      <ul class="navbar-nav mx-auto gap-1">
        <li class="nav-item">
          <a class="nav-link <?php echo e(request()->routeIs('home') ? 'active' : ''); ?>" href="<?php echo e(route('home')); ?>">
            <i class="bi bi-house-fill me-1"></i>Accueil
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo e(request()->routeIs('cars.*') ? 'active' : ''); ?>" href="<?php echo e(route('cars.index')); ?>">
            <i class="bi bi-car-front me-1"></i>Nos Voitures
          </a>
        </li>
      </ul>

      <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
        <?php if(auth()->guard()->check()): ?>
          <?php if(auth()->user()->isAdmin()): ?>
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn-nav-login">
              <i class="bi bi-speedometer2 me-1"></i>Admin
            </a>
          <?php else: ?>
            <!-- Notifications -->
            <div class="dropdown">
              <button class="btn-nav-login notif-badge" id="notif-dropdown" data-bs-toggle="dropdown"
                style="position:relative;cursor:pointer;">
                <i class="bi bi-bell"></i>
                <?php if(auth()->user()->unread_notifications_count > 0): ?>
                  <span class="badge-dot"></span>
                <?php endif; ?>
              </button>
              <div class="dropdown-menu dropdown-menu-end shadow-lg" style="width:300px;border-radius:var(--radius-md);">
                <div class="p-3 border-bottom d-flex justify-content-between">
                  <strong style="font-size:.88rem;">Notifications</strong>
                  <?php if(auth()->user()->unread_notifications_count > 0): ?>
                    <span class="badge bg-danger" style="font-size:.7rem;"><?php echo e(auth()->user()->unread_notifications_count); ?> new</span>
                  <?php endif; ?>
                </div>
                <?php $notifs = auth()->user()->notifications()->latest()->limit(5)->get(); ?>
                <?php $__empty_1 = true; $__currentLoopData = $notifs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                  <a href="<?php echo e($notif->link ?? '#'); ?>" class="dropdown-item py-2 px-3 <?php echo e(!$notif->is_read ? 'bg-light' : ''); ?>">
                    <div style="font-size:.82rem;font-weight:600;display:flex;align-items:center;gap:6px;">
                      <i class="bi <?php echo e($notif->icon ?? 'bi-info-circle'); ?> text-<?php echo e($notif->type); ?>"></i>
                      <?php echo e($notif->titre); ?>

                    </div>
                    <div style="font-size:.76rem;color:var(--gray-1);"><?php echo e(Str::limit($notif->message, 60)); ?></div>
                  </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                  <div class="p-3 text-center" style="font-size:.85rem;color:var(--gray-1);">Aucune notification</div>
                <?php endif; ?>
              </div>
            </div>

            <a href="<?php echo e(route('client.dashboard')); ?>" class="btn-nav-login">
              <img src="<?php echo e(auth()->user()->avatar_url); ?>" alt="" style="width:22px;height:22px;border-radius:50%;object-fit:cover;">
              <?php echo e(Str::limit(auth()->user()->name, 12)); ?>

            </a>
          <?php endif; ?>
          <form method="POST" action="<?php echo e(route('logout')); ?>" class="d-inline">
            <?php echo csrf_field(); ?>
            <button type="submit" class="btn-nav-register" style="background:rgba(255,255,255,.15) !important;border:1px solid rgba(255,255,255,.2) !important;">
              <i class="bi bi-box-arrow-right"></i>
            </button>
          </form>
        <?php else: ?>
          <a href="<?php echo e(route('login')); ?>"    class="btn-nav-login">Connexion</a>
          <a href="<?php echo e(route('register')); ?>" class="btn-nav-register">
            <i class="bi bi-person-plus me-1"></i>S'inscrire
          </a>
        <?php endif; ?>
      </div>
    </div>

  </div>
</nav>
<?php /**PATH C:\Users\fadel\Desktop\carrent-pro\resources\views/partials/navbar.blade.php ENDPATH**/ ?>