<?php $__env->startSection('title', 'Mon espace'); ?>

<?php $__env->startSection('content'); ?>


<div style="display:flex;min-height:100vh;">
  <aside class="client-sidebar">
    <div class="sidebar-brand">
      <a href="<?php echo e(route('home')); ?>" class="sidebar-brand-text text-decoration-none">
        <i class="bi bi-car-front-fill me-1"></i>Car<span>Rent</span>
      </a>
      <div class="sidebar-brand-sub">Espace Client</div>
    </div>
    <nav class="sidebar-nav">
      <a href="<?php echo e(route('client.dashboard')); ?>" class="sidebar-link <?php echo e(request()->routeIs('client.dashboard') ? 'active' : ''); ?>">
        <i class="bi bi-speedometer2"></i> Tableau de bord
      </a>
      <a href="<?php echo e(route('cars.index')); ?>" class="sidebar-link">
        <i class="bi bi-car-front"></i> Parcourir les voitures
      </a>
      <a href="<?php echo e(route('client.reservations')); ?>" class="sidebar-link <?php echo e(request()->routeIs('client.reservations') ? 'active' : ''); ?>">
        <i class="bi bi-calendar-check"></i> Mes réservations
        <?php if($stats['en_attente'] > 0): ?>
          <span class="badge-count"><?php echo e($stats['en_attente']); ?></span>
        <?php endif; ?>
      </a>
      <a href="<?php echo e(route('client.profile')); ?>" class="sidebar-link <?php echo e(request()->routeIs('client.profile') ? 'active' : ''); ?>">
        <i class="bi bi-person-circle"></i> Mon profil
      </a>
    </nav>
    <div class="sidebar-user">
      <img src="<?php echo e(auth()->user()->avatar_url); ?>" alt="">
      <div class="sidebar-user-info">
        <div class="sidebar-user-name"><?php echo e(auth()->user()->name); ?></div>
        <div class="sidebar-user-role">Client</div>
      </div>
      <form method="POST" action="<?php echo e(route('logout')); ?>">
        <?php echo csrf_field(); ?>
        <button type="submit" title="Déconnexion" style="background:none;border:none;color:rgba(255,255,255,.4);cursor:pointer;padding:4px;font-size:1rem;">
          <i class="bi bi-box-arrow-right"></i>
        </button>
      </form>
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
          <div class="admin-topbar-title">Bonjour, <?php echo e($user->name); ?> 👋</div>
          <div class="admin-topbar-subtitle"><?php echo e(now()->format('d/m/Y')); ?></div>
        </div>
      </div>
      <a href="<?php echo e(route('cars.index')); ?>" class="btn-primary-premium" style="padding:8px 20px;font-size:.85rem;">
        <i class="bi bi-plus-circle me-1"></i>Nouvelle réservation
      </a>
    </div>

    <div class="admin-content">
      <?php echo $__env->make('partials.alerts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

      
      <div class="row g-4 mb-4 stats-section">
        <div class="col-6 col-lg-3">
          <div class="stat-card primary">
            <div class="stat-card-icon"><i class="bi bi-calendar-check-fill"></i></div>
            <div class="stat-card-value" data-count="<?php echo e($stats['total']); ?>">0</div>
            <div class="stat-card-label">Total réservations</div>
          </div>
        </div>
        <div class="col-6 col-lg-3">
          <div class="stat-card warning">
            <div class="stat-card-icon"><i class="bi bi-hourglass-split"></i></div>
            <div class="stat-card-value" data-count="<?php echo e($stats['en_attente']); ?>">0</div>
            <div class="stat-card-label">En attente</div>
          </div>
        </div>
        <div class="col-6 col-lg-3">
          <div class="stat-card success">
            <div class="stat-card-icon"><i class="bi bi-check-circle-fill"></i></div>
            <div class="stat-card-value" data-count="<?php echo e($stats['confirmees']); ?>">0</div>
            <div class="stat-card-label">Confirmées</div>
          </div>
        </div>
        <div class="col-6 col-lg-3">
          <div class="stat-card dark">
            <div class="stat-card-icon"><i class="bi bi-flag-fill"></i></div>
            <div class="stat-card-value" data-count="<?php echo e($stats['terminees']); ?>">0</div>
            <div class="stat-card-label">Terminées</div>
          </div>
        </div>
      </div>

      <div class="row g-4">
        
        <div class="col-lg-8">
          <div class="table-premium">
            <div style="padding:20px 20px 14px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid var(--gray-4);">
              <h6 style="font-weight:700;font-size:.95rem;margin:0;">
                <i class="bi bi-clock-history text-primary me-2"></i>Réservations récentes
              </h6>
              <a href="<?php echo e(route('client.reservations')); ?>" style="font-size:.82rem;color:var(--primary);font-weight:600;">
                Voir tout <i class="bi bi-arrow-right ms-1"></i>
              </a>
            </div>
            <div class="table-wrap">
              <table>
                <thead>
                  <tr>
                    <th>Référence</th>
                    <th>Véhicule</th>
                    <th>Dates</th>
                    <th>Total</th>
                    <th>Statut</th>
                    <th></th>
                  </tr>
                </thead>
                <tbody>
                  <?php $__empty_1 = true; $__currentLoopData = $recentReservations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                  <tr>
                    <td>
                      <span style="font-family:monospace;font-size:.8rem;font-weight:600;color:var(--primary);">
                        <?php echo e($r->reference); ?>

                      </span>
                    </td>
                    <td>
                      <div style="font-weight:600;font-size:.88rem;"><?php echo e($r->car->nom_complet); ?></div>
                      <div style="font-size:.75rem;color:var(--gray-1);"><?php echo e(ucfirst($r->car->type)); ?></div>
                    </td>
                    <td>
                      <div style="font-size:.82rem;font-weight:500;"><?php echo e($r->date_debut->format('d/m/Y')); ?></div>
                      <div style="font-size:.76rem;color:var(--gray-1);">→ <?php echo e($r->date_fin->format('d/m/Y')); ?></div>
                    </td>
                    <td style="font-weight:700;color:var(--primary);white-space:nowrap;">
                      <?php echo e(number_format($r->prix_total)); ?> MAD
                    </td>
                    <td><?php echo $r->statut_badge; ?></td>
                    <td>
                      <?php if($r->canBeCancelled()): ?>
                      <form method="POST" action="<?php echo e(route('reservation.cancel', $r)); ?>" style="display:inline;">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn-action delete status-action" data-action="cancel" title="Annuler">
                          <i class="bi bi-x-circle"></i>
                        </button>
                      </form>
                      <?php endif; ?>
                    </td>
                  </tr>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                  <tr>
                    <td colspan="6" style="text-align:center;padding:48px 20px;color:var(--gray-1);">
                      <i class="bi bi-calendar-x" style="font-size:2.2rem;display:block;margin-bottom:10px;color:var(--gray-3);"></i>
                      <div style="font-weight:600;margin-bottom:6px;">Aucune réservation pour le moment</div>
                      <a href="<?php echo e(route('cars.index')); ?>" style="font-size:.85rem;color:var(--primary);">
                        Parcourir le catalogue →
                      </a>
                    </td>
                  </tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        
        <div class="col-lg-4">
          <div style="background:#fff;border-radius:var(--radius-lg);padding:20px;border:1px solid var(--gray-4);box-shadow:var(--shadow-sm);">
            <h6 style="font-weight:700;font-size:.95rem;margin-bottom:16px;">
              <i class="bi bi-bell-fill text-primary me-2"></i>Notifications
            </h6>
            <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div style="display:flex;gap:12px;padding:12px 0;border-bottom:1px solid var(--gray-4);<?php echo e(!$notif->is_read ? 'background:var(--primary-light);margin:-1px;padding:12px;border-radius:var(--radius-sm);' : ''); ?>">
              <div style="width:36px;height:36px;border-radius:50%;background:var(--<?php echo e($notif->type === 'success' ? 'success' : ($notif->type === 'danger' ? 'danger' : ($notif->type === 'warning' ? 'warning' : 'info'))); ?>)15;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="bi <?php echo e($notif->icon ?? 'bi-info-circle'); ?>" style="color:var(--<?php echo e($notif->type === 'success' ? 'success' : ($notif->type === 'danger' ? 'danger' : ($notif->type === 'warning' ? 'warning' : 'info'))); ?>);font-size:.85rem;"></i>
              </div>
              <div style="flex:1;min-width:0;">
                <div style="font-size:.83rem;font-weight:600;margin-bottom:2px;"><?php echo e($notif->titre); ?></div>
                <div style="font-size:.76rem;color:var(--gray-1);line-height:1.5;"><?php echo e(Str::limit($notif->message, 80)); ?></div>
                <div style="font-size:.72rem;color:var(--gray-2);margin-top:4px;"><?php echo e($notif->created_at->diffForHumans()); ?></div>
              </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div style="text-align:center;padding:24px;color:var(--gray-1);">
              <i class="bi bi-bell-slash" style="font-size:1.5rem;display:block;margin-bottom:8px;"></i>
              Aucune notification
            </div>
            <?php endif; ?>
          </div>
        </div>
      </div>

      
      <?php if($stats['total'] === 0): ?>
      <div style="margin-top:24px;background:linear-gradient(135deg,var(--primary) 0%,var(--primary-dark) 100%);border-radius:var(--radius-lg);padding:32px;color:#fff;text-align:center;">
        <i class="bi bi-car-front-fill" style="font-size:2.5rem;opacity:.6;display:block;margin-bottom:12px;"></i>
        <h5 style="font-weight:700;margin-bottom:8px;">Prêt pour votre première location ?</h5>
        <p style="opacity:.8;font-size:.9rem;margin-bottom:20px;">Découvrez notre flotte de véhicules premium et réservez en quelques clics.</p>
        <a href="<?php echo e(route('cars.index')); ?>" style="background:#fff;color:var(--primary);font-weight:700;padding:12px 32px;border-radius:var(--radius-md);text-decoration:none;font-size:.9rem;display:inline-flex;align-items:center;gap:8px;">
          <i class="bi bi-search"></i>Explorer le catalogue
        </a>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\fadel\Desktop\carrent-pro\resources\views/client/dashboard.blade.php ENDPATH**/ ?>