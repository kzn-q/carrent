<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
  <title><?php echo $__env->yieldContent('title', 'CarRent Pro'); ?> — Location de Voitures Premium</title>
  <meta name="description" content="<?php echo $__env->yieldContent('meta_desc', 'CarRent Pro - Agence de location de voitures premium. Large gamme de véhicules disponibles.'); ?>">

  <!-- Google Fonts — preconnect + async (non-blocking) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" media="print" onload="this.media='all'">
  <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"></noscript>
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <!-- Bootstrap 5 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <!-- Custom CSS (compiled by Vite or direct link for XAMPP) -->
  <?php if(file_exists(public_path('build/manifest.json'))): ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
  <?php else: ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
  <?php endif; ?>

  <?php echo $__env->yieldPushContent('styles'); ?>
  <style>
    @keyframes _ux_in{from{opacity:0;transform:translateY(6px)}to{opacity:1;transform:translateY(0)}}
    main{animation:_ux_in .28s cubic-bezier(.4,0,.2,1) both}
    #ux-bar{position:fixed;top:0;left:0;right:0;height:3px;z-index:99999;pointer-events:none}
    #ux-bar-fill{height:100%;width:0%;background:linear-gradient(90deg,#1a56db,#6366f1 55%,#f59e0b);border-radius:0 2px 2px 0;box-shadow:0 0 8px rgba(26,86,219,.45);transition:width .35s ease,opacity .25s ease}
    @keyframes _ux_spin{to{transform:rotate(360deg)}}
    .ux-spin{display:inline-block;animation:_ux_spin .65s linear infinite;margin-right:7px;vertical-align:middle}
  </style>
</head>
<body>

<div id="ux-bar"><div id="ux-bar-fill"></div></div>

<?php echo $__env->make('partials.navbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<div class="overlay-sidebar"></div>

<main>
  <?php echo $__env->yieldContent('content'); ?>
</main>

<?php echo $__env->make('partials.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('partials.alerts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<!-- Bootstrap JS -->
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
<?php /**PATH C:\Users\fadel\Desktop\carrent-pro\resources\views/layouts/app.blade.php ENDPATH**/ ?>