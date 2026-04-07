@php
  $toasts = [];
  if (session('success'))
    $toasts[] = ['type' => 'success', 'icon' => 'bi-check-circle-fill',        'title' => 'Succès',     'msg' => session('success')];
  if (session('error'))
    $toasts[] = ['type' => 'danger',  'icon' => 'bi-x-circle-fill',            'title' => 'Erreur',     'msg' => session('error')];
  if (session('warning'))
    $toasts[] = ['type' => 'warning', 'icon' => 'bi-exclamation-triangle-fill','title' => 'Attention',  'msg' => session('warning')];
  if (session('info'))
    $toasts[] = ['type' => 'info',    'icon' => 'bi-info-circle-fill',         'title' => 'Information','msg' => session('info')];
  if ($errors->any())
    $toasts[] = ['type' => 'danger',  'icon' => 'bi-exclamation-triangle-fill','title' => 'Corrigez les erreurs', 'msg' => implode(' · ', $errors->all())];
@endphp

@if(count($toasts))
<div class="toast-stack" id="toast-stack" role="alert" aria-live="polite" aria-atomic="false">
  @foreach($toasts as $ti => $t)
  <div class="toast-pill toast-pill--{{ $t['type'] }}" style="animation-delay:{{ $ti * 120 }}ms">
    <div class="toast-pill-icon"><i class="bi {{ $t['icon'] }}"></i></div>
    <div class="toast-pill-body">
      <div class="toast-pill-title">{{ $t['title'] }}</div>
      <div class="toast-pill-msg">{{ $t['msg'] }}</div>
    </div>
    <button class="toast-pill-close" type="button" aria-label="Fermer">
      <i class="bi bi-x"></i>
    </button>
    <div class="toast-pill-bar"></div>
  </div>
  @endforeach
</div>

<script>
(function () {
  var AUTO_MS = 5800;

  function dismiss(el) {
    if (!el || el.dataset.dying) return;
    el.dataset.dying = '1';
    el.classList.add('toast-pill--out');
    setTimeout(function () {
      if (el.parentNode) el.parentNode.removeChild(el);
    }, 340);
  }

  document.querySelectorAll('.toast-pill').forEach(function (pill, i) {
    /* close button */
    var btn = pill.querySelector('.toast-pill-close');
    if (btn) btn.addEventListener('click', function () { dismiss(pill); });

    /* auto dismiss — stagger so pills don't vanish all at once */
    var delay = AUTO_MS + i * 700;
    var timer = setTimeout(function () { dismiss(pill); }, delay);

    /* pause on hover */
    pill.addEventListener('mouseenter', function () { clearTimeout(timer); });
    pill.addEventListener('mouseleave', function () {
      timer = setTimeout(function () { dismiss(pill); }, 2200);
    });
  });
})();
</script>
@endif
