<?php $__env->startSection('title', 'Voitures'); ?>
<?php $__env->startSection('page-title', 'Gestion des voitures'); ?>
<?php $__env->startSection('page-subtitle', $cars->total() . ' véhicule(s) au total'); ?>

<?php $__env->startSection('content'); ?>


<div class="d-flex justify-content-between align-items-start mb-3 flex-wrap gap-3">
  <form method="GET" action="<?php echo e(route('admin.cars.index')); ?>" class="d-flex flex-wrap gap-2 align-items-end" style="flex:1;max-width:700px;">
    <div style="flex:1;min-width:160px;">
      <input type="text" name="search" value="<?php echo e($filters['search'] ?? ''); ?>"
        placeholder="Rechercher marque, modèle…"
        class="form-control-premium" style="width:100%;">
    </div>
    <div style="min-width:130px;">
      <select name="marque" class="form-select-premium auto-filter" style="width:100%;">
        <option value="">Toutes marques</option>
        <?php $__currentLoopData = $marques; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($m); ?>" <?php echo e(($filters['marque'] ?? '') === $m ? 'selected' : ''); ?>><?php echo e($m); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </div>
    <div style="min-width:130px;">
      <select name="statut" class="form-select-premium auto-filter" style="width:100%;">
        <option value="">Tous statuts</option>
        <?php $__currentLoopData = ['disponible'=>'Disponible','reservee'=>'Réservée','louee'=>'Louée','maintenance'=>'Maintenance','indisponible'=>'Indisponible']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v=>$l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($v); ?>" <?php echo e(($filters['statut'] ?? '') === $v ? 'selected' : ''); ?>><?php echo e($l); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </div>
    <button type="submit" class="btn-primary-premium" style="padding:9px 18px;font-size:.85rem;">
      <i class="bi bi-search"></i>
    </button>
    <?php if(array_filter(array_filter($filters))): ?>
      <a href="<?php echo e(route('admin.cars.index')); ?>" class="btn-ghost" style="padding:9px 14px;font-size:.85rem;">
        <i class="bi bi-x"></i>
      </a>
    <?php endif; ?>
  </form>
  <a href="<?php echo e(route('admin.cars.create')); ?>" class="btn-primary-premium" style="white-space:nowrap;">
    <i class="bi bi-plus-circle-fill"></i> Ajouter une voiture
  </a>
</div>


<?php $featuredCount = $cars->getCollection()->where('is_featured', true)->count(); ?>
<div class="d-flex align-items-center gap-3 mb-4 flex-wrap">
  <span style="font-size:.8rem;color:var(--gray-1);font-weight:500;">Filtre rapide :</span>
  <a href="<?php echo e(route('admin.cars.index', array_merge($filters, ['featured' => request('featured') ? null : '1']))); ?>"
     class="admin-featured-filter <?php echo e(request('featured') ? 'active' : ''); ?>">
    <i class="bi bi-star<?php echo e(request('featured') ? '-fill' : ''); ?>"></i>
    Offres spéciales
    <?php
      try { $totalFeatured = \App\Models\Car::where('is_featured', true)->count(); } catch(\Exception $e) { $totalFeatured = 0; }
    ?>
    <?php if($totalFeatured > 0): ?>
      <span style="background:<?php echo e(request('featured') ? 'rgba(255,255,255,.3)' : 'rgba(245,158,11,.2)'); ?>;padding:2px 7px;border-radius:100px;font-size:.7rem;">
        <?php echo e($totalFeatured); ?>

      </span>
    <?php endif; ?>
  </a>
  <span style="font-size:.75rem;color:var(--gray-2);">
    <i class="bi bi-info-circle me-1"></i>Cliquez ★ pour mettre une voiture en offre spéciale sur la page d'accueil
  </span>
</div>


<div class="table-premium">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th style="width:60px;">Photo</th>
          <th>Véhicule</th>
          <th>Immat.</th>
          <th>Type</th>
          <th>Carburant</th>
          <th style="text-align:center;">Places</th>
          <th>Prix/jour</th>
          <th>Statut</th>
          <th style="text-align:center;width:60px;" title="Offre spéciale">
            <i class="bi bi-star-fill" style="color:var(--accent);"></i>
          </th>
          <th style="text-align:center;">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $cars; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $car): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td>
            <img src="<?php echo e($car->image_url); ?>" onerror="this.onerror=null;this.src='<?php echo e(url("images/car-placeholder.svg")); ?>'" alt="<?php echo e($car->nom_complet); ?>"
              style="width:54px;height:40px;object-fit:cover;border-radius:var(--radius-sm);display:block;">
          </td>
          <td>
            <div style="font-weight:700;font-size:.88rem;color:var(--dark);"><?php echo e($car->marque); ?> <?php echo e($car->modele); ?></div>
            <div style="font-size:.75rem;color:var(--gray-1);"><?php echo e($car->annee); ?> · <?php echo e($car->couleur); ?></div>
          </td>
          <td><span style="font-family:'Courier New',monospace;font-size:.82rem;font-weight:600;color:var(--dark-3);"><?php echo e($car->immatriculation); ?></span></td>
          <td style="font-size:.85rem;"><?php echo e(ucfirst($car->type)); ?></td>
          <td style="font-size:.85rem;"><?php echo e(ucfirst($car->carburant)); ?></td>
          <td style="text-align:center;font-size:.85rem;font-weight:600;"><?php echo e($car->places); ?></td>
          <td>
            <span style="font-weight:800;color:var(--primary);font-size:.95rem;"><?php echo e(number_format($car->prix_par_jour)); ?></span>
            <span style="font-size:.72rem;color:var(--gray-1);"> MAD</span>
          </td>
          <td><?php echo $car->statut_badge; ?></td>
          <td style="text-align:center;">
            <form method="POST" action="<?php echo e(route('admin.cars.toggle-featured', $car)); ?>" style="display:inline;" data-no-loading>
              <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
              <button type="submit"
                class="btn-featured <?php echo e($car->is_featured ? 'active' : ''); ?>"
                title="<?php echo e($car->is_featured ? 'Retirer des offres' : 'Mettre en offre spéciale'); ?>"
                data-no-loading>
                <i class="bi bi-star<?php echo e($car->is_featured ? '-fill' : ''); ?>"></i>
              </button>
            </form>
          </td>
          <td>
            <div class="d-flex gap-2 justify-content-center">
              <a href="<?php echo e(route('admin.cars.show', $car)); ?>" class="btn-action view" title="Voir détails">
                <i class="bi bi-eye"></i>
              </a>
              <a href="<?php echo e(route('admin.cars.edit', $car)); ?>" class="btn-action edit" title="Modifier">
                <i class="bi bi-pencil-fill"></i>
              </a>
              <form method="POST" action="<?php echo e(route('admin.cars.destroy', $car)); ?>" style="display:inline;">
                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                <button type="submit" class="btn-action delete" title="Supprimer"
                  data-confirm="Supprimer <?php echo e($car->marque); ?> <?php echo e($car->modele); ?> ? Cette action est irréversible.">
                  <i class="bi bi-trash-fill"></i>
                </button>
              </form>
            </div>
          </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
          <td colspan="10" style="text-align:center;padding:52px 20px;">
            <i class="bi bi-car-front" style="font-size:3rem;color:var(--gray-3);display:block;margin-bottom:12px;"></i>
            <div style="font-weight:600;color:var(--gray-1);margin-bottom:8px;">Aucune voiture trouvée</div>
            <a href="<?php echo e(route('admin.cars.create')); ?>" class="btn-primary-premium" style="padding:9px 22px;font-size:.88rem;">
              Ajouter la première voiture
            </a>
          </td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>


<?php if($cars->hasPages()): ?>
<div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-3">
  <div style="font-size:.8rem;color:var(--gray-1);">
    <?php echo e($cars->firstItem()); ?>–<?php echo e($cars->lastItem()); ?> sur <?php echo e($cars->total()); ?> véhicules
  </div>
  <ul class="pagination-premium">
    <?php if(!$cars->onFirstPage()): ?>
      <li class="page-item"><a class="page-link" href="<?php echo e($cars->previousPageUrl()); ?>"><i class="bi bi-chevron-left"></i></a></li>
    <?php endif; ?>
    <?php $__currentLoopData = $cars->getUrlRange(max(1,$cars->currentPage()-2), min($cars->lastPage(),$cars->currentPage()+2)); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <li class="page-item <?php echo e($page === $cars->currentPage() ? 'active' : ''); ?>">
        <a class="page-link" href="<?php echo e($url); ?>"><?php echo e($page); ?></a>
      </li>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php if($cars->hasMorePages()): ?>
      <li class="page-item"><a class="page-link" href="<?php echo e($cars->nextPageUrl()); ?>"><i class="bi bi-chevron-right"></i></a></li>
    <?php endif; ?>
  </ul>
</div>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\fadel\Desktop\carrent-pro\resources\views/admin/cars/index.blade.php ENDPATH**/ ?>