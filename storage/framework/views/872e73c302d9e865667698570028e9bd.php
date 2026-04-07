<?php $__env->startSection('title', 'Catalogue'); ?>

<?php $__env->startSection('content'); ?>


<div class="page-header">
  <div class="container">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
      <div>
        <h1 class="page-header-title"><i class="bi bi-car-front-fill me-2"></i>Notre Catalogue</h1>
        <p class="page-header-subtitle"><?php echo e($cars->total()); ?> véhicule(s) trouvé(s)</p>
      </div>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb breadcrumb-premium mb-0">
          <li class="breadcrumb-item"><a href="<?php echo e(route('home')); ?>">Accueil</a></li>
          <li class="breadcrumb-item active">Voitures</li>
        </ol>
      </nav>
    </div>
  </div>
</div>

<div class="container pb-5">

  
  <div class="category-pills-wrap">
    <div class="category-pills">
      <a href="<?php echo e(route('cars.index', array_merge(request()->except('type','page'), ['type'=>'']))); ?>"
         class="category-pill <?php echo e(empty($filters['type']) ? 'active' : ''); ?>">
        <i class="bi bi-grid-fill"></i> Tous
      </a>
      <?php $__currentLoopData = [
        'berline'    => ['Berline',    'bi-car-front'],
        'suv'        => ['SUV',        'bi-truck'],
        'citadine'   => ['Citadine',   'bi-ev-front'],
        'sport'      => ['Sport',      'bi-speedometer2'],
        'luxe'       => ['Luxe',       'bi-gem'],
        'cabriolet'  => ['Cabriolet',  'bi-sun'],
        'monospace'  => ['Monospace',  'bi-people-fill'],
        'utilitaire' => ['Utilitaire', 'bi-box2-fill'],
      ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => [$label, $icon]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <a href="<?php echo e(route('cars.index', array_merge(request()->except('type','page'), ['type'=>$val]))); ?>"
         class="category-pill <?php echo e(($filters['type'] ?? '') === $val ? 'active' : ''); ?>">
        <i class="bi <?php echo e($icon); ?>"></i> <?php echo e($label); ?>

      </a>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
  </div>

  
  <?php
    $activeFilters = array_filter([
      'search'    => $filters['search']    ?? null,
      'marque'    => $filters['marque']    ?? null,
      'type'      => $filters['type']      ?? null,
      'carburant' => $filters['carburant'] ?? null,
      'places'    => $filters['places']    ?? null,
    ]);
    $activeCount = count($activeFilters);
  ?>

  <form method="GET" action="<?php echo e(route('cars.index')); ?>" id="filter-form">

    <div class="filter-toolbar">
      <div class="filter-toolbar-top">

        
        <button type="button"
          class="filter-toggle-btn <?php echo e($activeCount ? 'has-active' : ''); ?>"
          id="filter-toggle" aria-expanded="false">
          <i class="bi bi-sliders"></i>
          <span id="filter-toggle-text">Filtres</span>
          <?php if($activeCount): ?>
            <span class="filter-count-badge"><?php echo e($activeCount); ?></span>
          <?php endif; ?>
        </button>

        
        <div style="flex:1;min-width:180px;position:relative;">
          <i class="bi bi-search" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--gray-2);font-size:.85rem;pointer-events:none;"></i>
          <input type="text" name="search" value="<?php echo e($filters['search'] ?? ''); ?>"
            placeholder="Marque, modèle…"
            class="form-control-premium" style="padding-left:36px;min-height:42px;">
        </div>

        
        <select name="sort" class="form-select-premium auto-filter" style="min-width:170px;flex-shrink:0;">
          <option value="prix_asc"   <?php echo e($sort === 'prix_asc'   ? 'selected' : ''); ?>>Prix croissant</option>
          <option value="prix_desc"  <?php echo e($sort === 'prix_desc'  ? 'selected' : ''); ?>>Prix décroissant</option>
          <option value="annee_desc" <?php echo e($sort === 'annee_desc' ? 'selected' : ''); ?>>Année récente</option>
          <option value="marque_asc" <?php echo e($sort === 'marque_asc' ? 'selected' : ''); ?>>Marque A-Z</option>
        </select>

        
        <button type="submit" class="btn-primary-premium d-none d-md-inline-flex" style="padding:9px 22px;font-size:.88rem;flex-shrink:0;">
          <i class="bi bi-search"></i> Filtrer
        </button>
      </div>

      
      <div class="filter-drawer-body" id="filter-body">
        <div class="row g-3">
          <div class="col-sm-6 col-lg-3">
            <label class="form-label-premium">Marque</label>
            <select name="marque" class="form-select-premium auto-filter">
              <option value="">Toutes les marques</option>
              <?php $__currentLoopData = $marques; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($m); ?>" <?php echo e(($filters['marque'] ?? '') === $m ? 'selected' : ''); ?>><?php echo e($m); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
          </div>
          <div class="col-sm-6 col-lg-3">
            <label class="form-label-premium">Type</label>
            <select name="type" class="form-select-premium auto-filter">
              <option value="">Tous les types</option>
              <?php $__currentLoopData = ['berline','suv','citadine','cabriolet','utilitaire','luxe','sport','monospace']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($t); ?>" <?php echo e(($filters['type'] ?? '') === $t ? 'selected' : ''); ?>><?php echo e(ucfirst($t)); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
          </div>
          <div class="col-sm-6 col-lg-3">
            <label class="form-label-premium">Carburant</label>
            <select name="carburant" class="form-select-premium auto-filter">
              <option value="">Tous</option>
              <?php $__currentLoopData = ['essence','diesel','electrique','hybride','gpl']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($c); ?>" <?php echo e(($filters['carburant'] ?? '') === $c ? 'selected' : ''); ?>><?php echo e(ucfirst($c)); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
          </div>
          <div class="col-sm-6 col-lg-3">
            <label class="form-label-premium">Places minimum</label>
            <select name="places" class="form-select-premium auto-filter">
              <option value="">Toutes</option>
              <?php $__currentLoopData = [2,4,5,7,9]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($p); ?>" <?php echo e(($filters['places'] ?? '') == $p ? 'selected' : ''); ?>><?php echo e($p); ?>+ places</option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
          </div>
        </div>
        
        <div class="d-flex gap-2 mt-3 d-md-none">
          <button type="submit" class="btn-primary-premium" style="flex:1;justify-content:center;padding:10px;">
            <i class="bi bi-check2"></i> Appliquer les filtres
          </button>
          <?php if($activeCount): ?>
          <a href="<?php echo e(route('cars.index')); ?>" class="btn-ghost" style="padding:10px 16px;" data-no-loading>
            <i class="bi bi-x-lg"></i>
          </a>
          <?php endif; ?>
        </div>
      </div>
    </div>

  </form>

  
  <?php if($activeCount): ?>
  <div class="active-filters">
    <?php if(!empty($filters['search'])): ?>
    <span class="filter-chip">
      <i class="bi bi-search"></i>&nbsp;"<?php echo e($filters['search']); ?>"
      <a href="<?php echo e(route('cars.index', array_merge(request()->except('search','page')))); ?>" data-no-loading><i class="bi bi-x"></i></a>
    </span>
    <?php endif; ?>
    <?php if(!empty($filters['marque'])): ?>
    <span class="filter-chip">
      <i class="bi bi-award-fill"></i>&nbsp;<?php echo e($filters['marque']); ?>

      <a href="<?php echo e(route('cars.index', array_merge(request()->except('marque','page')))); ?>" data-no-loading><i class="bi bi-x"></i></a>
    </span>
    <?php endif; ?>
    <?php if(!empty($filters['type'])): ?>
    <span class="filter-chip">
      <i class="bi bi-tag-fill"></i>&nbsp;<?php echo e(ucfirst($filters['type'])); ?>

      <a href="<?php echo e(route('cars.index', array_merge(request()->except('type','page')))); ?>" data-no-loading><i class="bi bi-x"></i></a>
    </span>
    <?php endif; ?>
    <?php if(!empty($filters['carburant'])): ?>
    <span class="filter-chip">
      <i class="bi bi-fuel-pump-fill"></i>&nbsp;<?php echo e(ucfirst($filters['carburant'])); ?>

      <a href="<?php echo e(route('cars.index', array_merge(request()->except('carburant','page')))); ?>" data-no-loading><i class="bi bi-x"></i></a>
    </span>
    <?php endif; ?>
    <?php if(!empty($filters['places'])): ?>
    <span class="filter-chip">
      <i class="bi bi-people-fill"></i>&nbsp;<?php echo e($filters['places']); ?>+ places
      <a href="<?php echo e(route('cars.index', array_merge(request()->except('places','page')))); ?>" data-no-loading><i class="bi bi-x"></i></a>
    </span>
    <?php endif; ?>
    <a href="<?php echo e(route('cars.index')); ?>" class="filter-reset-link" data-no-loading>
      <i class="bi bi-x-circle"></i> Tout effacer
    </a>
  </div>
  <?php endif; ?>

  
  <div class="results-header">
    <p class="results-count">
      <strong><?php echo e($cars->total()); ?></strong>&nbsp;véhicule<?php echo e($cars->total() > 1 ? 's' : ''); ?> trouvé<?php echo e($cars->total() > 1 ? 's' : ''); ?>

    </p>
    <?php if($cars->hasPages()): ?>
    <span style="font-size:.8rem;color:var(--gray-2);">Page <?php echo e($cars->currentPage()); ?>/<?php echo e($cars->lastPage()); ?></span>
    <?php endif; ?>
  </div>

  
  <?php if($cars->count()): ?>
  <div class="row g-3 g-md-4 cars-grid">
    <?php $__currentLoopData = $cars; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $car): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-12 col-sm-6 col-lg-4">
      <div class="car-card-v3">

        
        <div class="cc3-img">
          <img src="<?php echo e($car->image_url); ?>"
               alt="<?php echo e($car->nom_complet); ?>"
               onerror="this.onerror=null;this.src='<?php echo e(url('images/car-placeholder.svg')); ?>'"
               loading="lazy">
          <?php if($car->is_featured): ?>
            <div class="cc3-featured-badge"><i class="bi bi-star-fill"></i> Offre</div>
          <?php endif; ?>
          <div class="cc3-type"><?php echo e(ucfirst($car->type)); ?></div>
          <div class="cc3-status"><?php echo $car->statut_badge; ?></div>
        </div>

        
        <div class="cc3-body">
          <div class="cc3-brand"><?php echo e($car->marque); ?></div>
          <h5 class="cc3-name"><?php echo e($car->modele); ?> <span style="color:var(--gray-2);font-weight:500;font-size:.88em;"><?php echo e($car->annee); ?></span></h5>
          <div class="cc3-specs">
            <div class="cc3-spec"><i class="bi bi-people-fill"></i><?php echo e($car->places); ?> places</div>
            <div class="cc3-spec"><i class="bi bi-fuel-pump-fill"></i><?php echo e(ucfirst($car->carburant)); ?></div>
            <div class="cc3-spec"><i class="bi bi-gear-fill"></i><?php echo e(ucfirst($car->transmission)); ?></div>
            <div class="cc3-spec"><i class="bi bi-calendar3"></i><?php echo e($car->annee); ?></div>
          </div>
        </div>

        
        <div class="cc3-footer">
          <div class="cc3-price">
            <span class="cc3-price-amount"><?php echo e(number_format($car->prix_par_jour)); ?></span>
            <span class="cc3-price-per">MAD/j</span>
          </div>
          <div class="cc3-actions">
            <a href="<?php echo e(route('cars.show', $car)); ?>" class="btn-cc3-ghost">
              <i class="bi bi-eye"></i> Détails
            </a>
            <?php if($car->isDisponible()): ?>
              <a href="<?php echo e(route('reservation.create', $car)); ?>" class="btn-cc3-primary">
                <i class="bi bi-calendar-plus"></i> Réserver
              </a>
            <?php else: ?>
              <span class="btn-cc3-unavailable">Indispo.</span>
            <?php endif; ?>
          </div>
        </div>

      </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>

  
  <?php if($cars->hasPages()): ?>
  <div class="d-flex justify-content-center mt-5">
    <nav>
      <ul class="pagination pagination-premium">
        <?php if($cars->onFirstPage()): ?>
          <li class="page-item disabled"><span class="page-link"><i class="bi bi-chevron-left"></i></span></li>
        <?php else: ?>
          <li class="page-item"><a class="page-link" href="<?php echo e($cars->previousPageUrl()); ?>"><i class="bi bi-chevron-left"></i></a></li>
        <?php endif; ?>
        <?php $__currentLoopData = $cars->getUrlRange(max(1,$cars->currentPage()-2), min($cars->lastPage(),$cars->currentPage()+2)); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <li class="page-item <?php echo e($page === $cars->currentPage() ? 'active' : ''); ?>">
            <a class="page-link" href="<?php echo e($url); ?>"><?php echo e($page); ?></a>
          </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php if($cars->hasMorePages()): ?>
          <li class="page-item"><a class="page-link" href="<?php echo e($cars->nextPageUrl()); ?>"><i class="bi bi-chevron-right"></i></a></li>
        <?php else: ?>
          <li class="page-item disabled"><span class="page-link"><i class="bi bi-chevron-right"></i></span></li>
        <?php endif; ?>
      </ul>
    </nav>
  </div>
  <?php endif; ?>

  <?php else: ?>
  <div class="text-center" style="padding:72px 20px;">
    <i class="bi bi-search" style="font-size:3.5rem;color:var(--gray-3);display:block;margin-bottom:20px;"></i>
    <h4 style="color:var(--gray-1);font-weight:700;margin-bottom:8px;">Aucun véhicule trouvé</h4>
    <p style="color:var(--gray-2);max-width:340px;margin:0 auto 28px;font-size:.9rem;">
      Essayez d'élargir vos critères ou de réinitialiser les filtres.
    </p>
    <a href="<?php echo e(route('cars.index')); ?>" class="btn-primary-premium" style="padding:10px 28px;">
      <i class="bi bi-arrow-counterclockwise me-1"></i> Voir tous les véhicules
    </a>
  </div>
  <?php endif; ?>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
(function () {
  var btn   = document.getElementById('filter-toggle');
  var body  = document.getElementById('filter-body');
  var label = document.getElementById('filter-toggle-text');

  if (btn && body) {
    btn.addEventListener('click', function () {
      var open = body.classList.toggle('open');
      btn.setAttribute('aria-expanded', String(open));
      label.textContent = open ? 'Fermer' : 'Filtres';
    });
  }

  document.querySelectorAll('.auto-filter').forEach(function (el) {
    el.addEventListener('change', function () {
      document.getElementById('filter-form').submit();
    });
  });
})();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\fadel\Desktop\carrent-pro\resources\views/cars/index.blade.php ENDPATH**/ ?>