<?php $__env->startSection('title', 'Réservations'); ?>
<?php $__env->startSection('page-title', 'Réservations'); ?>
<?php $__env->startSection('page-subtitle', $reservations->total() . ' réservation(s)'); ?>

<?php $__env->startSection('content'); ?>

<form method="GET" class="filter-bar mb-4" style="padding:16px 20px;">
  <div class="row g-3 align-items-end">
    <div class="col-md-4">
      <label class="form-label-premium">Recherche</label>
      <input type="text" name="search" value="<?php echo e($filters['search'] ?? ''); ?>"
        placeholder="Référence, client, voiture…" class="form-control-premium">
    </div>
    <div class="col-md-2">
      <label class="form-label-premium">Statut</label>
      <select name="statut" class="form-select-premium auto-filter">
        <option value="">Tous</option>
        <?php $__currentLoopData = ['en_attente'=>'En attente','confirmee'=>'Confirmée','annulee'=>'Annulée','terminee'=>'Terminée']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v=>$l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($v); ?>" <?php echo e(($filters['statut'] ?? '') === $v ? 'selected':''); ?>><?php echo e($l); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </div>
    <div class="col-md-2">
      <label class="form-label-premium">Début après</label>
      <input type="date" name="date_debut" value="<?php echo e($filters['date_debut'] ?? ''); ?>" class="form-control-premium">
    </div>
    <div class="col-md-2">
      <label class="form-label-premium">Fin avant</label>
      <input type="date" name="date_fin" value="<?php echo e($filters['date_fin'] ?? ''); ?>" class="form-control-premium">
    </div>
    <div class="col-md-2 d-flex gap-2">
      <button type="submit" class="btn-primary-premium" style="padding:9px 20px;font-size:.85rem;flex:1;">
        <i class="bi bi-search"></i>
      </button>
      <?php if(array_filter($filters)): ?>
        <a href="<?php echo e(route('admin.reservations.index')); ?>" style="padding:9px 14px;border:1.5px solid var(--gray-3);border-radius:var(--radius-sm);color:var(--gray-1);text-decoration:none;font-size:.85rem;display:flex;align-items:center;">
          <i class="bi bi-x"></i>
        </a>
      <?php endif; ?>
    </div>
  </div>
</form>

<div class="table-premium"><div class="table-wrap">
  <table>
    <thead>
      <tr>
        <th>Référence</th>
        <th>Client</th>
        <th>Voiture</th>
        <th>Dates</th>
        <th>Jours</th>
        <th>Total</th>
        <th>Statut</th>
        <th>Créée le</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $reservations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <tr>
        <td>
          <a href="<?php echo e(route('admin.reservations.show', $r)); ?>"
            style="font-family:monospace;font-size:.78rem;font-weight:700;color:var(--primary);">
            <?php echo e($r->reference); ?>

          </a>
        </td>
        <td>
          <div style="font-weight:600;font-size:.85rem;"><?php echo e($r->user->name); ?></div>
          <div style="font-size:.75rem;color:var(--gray-1);"><?php echo e($r->user->email); ?></div>
        </td>
        <td>
          <div style="font-weight:600;font-size:.85rem;"><?php echo e($r->car->marque); ?> <?php echo e($r->car->modele); ?></div>
          <div style="font-size:.75rem;color:var(--gray-1);"><?php echo e($r->car->annee); ?></div>
        </td>
        <td>
          <div style="font-size:.82rem;"><?php echo e($r->date_debut->format('d/m/Y')); ?></div>
          <div style="font-size:.78rem;color:var(--gray-1);">→ <?php echo e($r->date_fin->format('d/m/Y')); ?></div>
        </td>
        <td style="text-align:center;font-weight:700;"><?php echo e($r->nombre_jours); ?>j</td>
        <td style="font-weight:700;color:var(--primary);font-size:.9rem;"><?php echo e(number_format($r->prix_total)); ?> MAD</td>
        <td><?php echo $r->statut_badge; ?></td>
        <td style="font-size:.78rem;color:var(--gray-1);"><?php echo e($r->created_at->format('d/m/Y H:i')); ?></td>
        <td>
          <div class="d-flex gap-1">
            <a href="<?php echo e(route('admin.reservations.show', $r)); ?>" title="Voir"
              style="width:30px;height:30px;background:var(--primary-light);color:var(--primary);border-radius:var(--radius-sm);display:flex;align-items:center;justify-content:center;font-size:.8rem;">
              <i class="bi bi-eye"></i>
            </a>
            <?php if($r->statut === 'en_attente'): ?>
            <form method="POST" action="<?php echo e(route('admin.reservations.confirm', $r)); ?>">
              <?php echo csrf_field(); ?>
              <button type="submit" title="Confirmer" class="status-action" data-action="confirm"
                style="width:30px;height:30px;background:#d1fae5;color:var(--success);border:none;border-radius:var(--radius-sm);cursor:pointer;font-size:.8rem;">
                <i class="bi bi-check-lg"></i>
              </button>
            </form>
            <?php endif; ?>
            <?php if($r->statut === 'confirmee'): ?>
            <form method="POST" action="<?php echo e(route('admin.reservations.terminate', $r)); ?>">
              <?php echo csrf_field(); ?>
              <button type="submit" title="Terminer" class="status-action" data-action="terminate"
                style="width:30px;height:30px;background:#e0e7ff;color:#3730a3;border:none;border-radius:var(--radius-sm);cursor:pointer;font-size:.8rem;">
                <i class="bi bi-flag-fill"></i>
              </button>
            </form>
            <?php endif; ?>
            <?php if(in_array($r->statut, ['en_attente','confirmee'])): ?>
            <form method="POST" action="<?php echo e(route('admin.reservations.cancel', $r)); ?>">
              <?php echo csrf_field(); ?>
              <button type="submit" title="Annuler" class="status-action" data-action="cancel"
                style="width:30px;height:30px;background:#fee2e2;color:var(--danger);border:none;border-radius:var(--radius-sm);cursor:pointer;font-size:.8rem;">
                <i class="bi bi-x-lg"></i>
              </button>
            </form>
            <?php endif; ?>
          </div>
        </td>
      </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <tr>
        <td colspan="9" style="text-align:center;padding:48px;color:var(--gray-1);">
          <i class="bi bi-calendar-x" style="font-size:2.5rem;display:block;margin-bottom:12px;color:var(--gray-3);"></i>
          Aucune réservation trouvée
        </td>
      </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
</div>

<?php if($reservations->hasPages()): ?>
<div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-3">
  <div style="font-size:.82rem;color:var(--gray-1);">
    Affichage <?php echo e($reservations->firstItem()); ?>–<?php echo e($reservations->lastItem()); ?> sur <?php echo e($reservations->total()); ?>

  </div>
  <ul class="pagination pagination-premium mb-0">
    <?php if(!$reservations->onFirstPage()): ?>
      <li class="page-item"><a class="page-link" href="<?php echo e($reservations->previousPageUrl()); ?>"><i class="bi bi-chevron-left"></i></a></li>
    <?php endif; ?>
    <?php $__currentLoopData = $reservations->getUrlRange(max(1,$reservations->currentPage()-2), min($reservations->lastPage(),$reservations->currentPage()+2)); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <li class="page-item <?php echo e($page === $reservations->currentPage() ? 'active':''); ?>">
        <a class="page-link" href="<?php echo e($url); ?>"><?php echo e($page); ?></a>
      </li>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php if($reservations->hasMorePages()): ?>
      <li class="page-item"><a class="page-link" href="<?php echo e($reservations->nextPageUrl()); ?>"><i class="bi bi-chevron-right"></i></a></li>
    <?php endif; ?>
  </ul>
</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\fadel\Desktop\carrent-pro\resources\views/admin/reservations/index.blade.php ENDPATH**/ ?>