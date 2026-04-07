/* ============================================================
   CarRent Pro v2 — Standalone JS (XAMPP/No-bundler compatible)
   ============================================================ */
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', init);

  function init() {
    initSidebar();
    initAutoDismiss();
    initAlertClose();
    initDeleteConfirm();
    initAutoFilter();
    initGallery();
    initImageUploadPreviews();
    initFaq();
    initToasts();
    initCounters();
    initSmoothScroll();
    initNotificationRead();
    initReservationForm();
    initStatusActions();
  }

  /* ── SIDEBAR ── */
  function initSidebar() {
    var toggleBtns = document.querySelectorAll('.sidebar-toggle, .sidebar-toggle-btn');
    var sidebar    = document.querySelector('.sidebar, .client-sidebar');
    var overlay    = document.querySelector('.overlay-sidebar');

    if (!sidebar) return;

    toggleBtns.forEach(function(btn) {
      btn.addEventListener('click', function(e) {
        e.stopPropagation();
        sidebar.classList.toggle('open');
        if (overlay) overlay.classList.toggle('open');
      });
    });

    if (overlay) {
      overlay.addEventListener('click', function() {
        sidebar.classList.remove('open');
        overlay.classList.remove('open');
      });
    }

    // Mark active sidebar link
    var path = window.location.pathname;
    document.querySelectorAll('.sidebar-link').forEach(function(link) {
      var href = link.getAttribute('href');
      if (!href) return;
      if (href === path || (href !== '/' && path.startsWith(href))) {
        link.classList.add('active');
      }
    });
  }

  /* ── AUTO-DISMISS ALERTS ── */
  function initAutoDismiss() {
    document.querySelectorAll('.auto-dismiss').forEach(function(el) {
      setTimeout(function() {
        fadeOut(el);
      }, 5000);
    });
  }

  /* ── ALERT CLOSE BUTTONS ── */
  function initAlertClose() {
    document.addEventListener('click', function(e) {
      var btn = e.target.closest('.alert-close');
      if (!btn) return;
      var alert = btn.closest('.alert-premium');
      if (alert) fadeOut(alert);
    });
  }

  /* ── DELETE / CONFIRM ── */
  function initDeleteConfirm() {
    document.addEventListener('click', function(e) {
      var el = e.target.closest('[data-confirm]');
      if (!el) return;
      var msg = el.dataset.confirm || 'Confirmer cette action ?';
      if (!confirm(msg)) e.preventDefault();
    });
  }

  /* ── STATUS ACTIONS ── */
  function initStatusActions() {
    document.addEventListener('click', function(e) {
      var btn = e.target.closest('.status-action');
      if (!btn) return;
      var msgs = {
        confirm:   'Confirmer cette réservation ?',
        cancel:    'Annuler cette réservation ? Action irréversible.',
        terminate: 'Terminer cette location ? La voiture sera remise disponible.',
        delete:    'Supprimer définitivement ? Action irréversible.'
      };
      var msg = btn.dataset.confirm || msgs[btn.dataset.action] || 'Confirmer ?';
      if (!confirm(msg)) e.preventDefault();
    });
  }

  /* ── AUTO-FILTER SELECTS ── */
  function initAutoFilter() {
    document.querySelectorAll('.auto-filter').forEach(function(el) {
      el.addEventListener('change', function() {
        var form = el.closest('form');
        if (form) form.submit();
      });
    });
  }

  /* ── IMAGE GALLERY (car detail) ── */
  function initGallery() {
    var mainImg = document.getElementById('mainCarImg') ||
                  document.querySelector('.car-gallery-main img');
    if (!mainImg) return;

    document.querySelectorAll('.car-gallery-thumb').forEach(function(thumb) {
      thumb.addEventListener('click', function() {
        var img = thumb.querySelector('img');
        if (!img) return;
        mainImg.style.opacity = '0';
        setTimeout(function() {
          mainImg.src = img.src;
          mainImg.style.opacity = '1';
        }, 180);
        document.querySelectorAll('.car-gallery-thumb').forEach(function(t) {
          t.classList.remove('active');
        });
        thumb.classList.add('active');
      });
    });
  }

  /* ── IMAGE UPLOAD PREVIEWS ── */
  function initImageUploadPreviews() {
    // Single image preview
    document.querySelectorAll('.img-upload-input').forEach(function(input) {
      input.addEventListener('change', function() {
        var previewId = input.dataset.preview;
        var preview   = previewId ? document.getElementById(previewId) : null;
        if (!preview || !input.files || !input.files[0]) return;
        var reader = new FileReader();
        reader.onload = function(e) {
          preview.src = e.target.result;
          preview.style.display = 'block';
          // Hide the upload zone
          var zone = input.previousElementSibling;
          if (zone && zone.classList.contains('img-upload-zone')) {
            zone.style.display = 'none';
          }
        };
        reader.readAsDataURL(input.files[0]);
      });
    });

    // Gallery multi-image preview
    var galleryInput   = document.getElementById('gallery-input');
    var galleryPreview = document.getElementById('gallery-preview');
    if (galleryInput && galleryPreview) {
      galleryInput.addEventListener('change', function() {
        galleryPreview.innerHTML = '';
        Array.from(galleryInput.files).forEach(function(file) {
          var reader = new FileReader();
          reader.onload = function(e) {
            var img = document.createElement('img');
            img.src   = e.target.result;
            img.style.cssText = 'width:100%;height:70px;object-fit:cover;border-radius:8px;display:block;';
            galleryPreview.appendChild(img);
          };
          reader.readAsDataURL(file);
        });
      });
    }
  }

  /* ── FAQ ACCORDION ── */
  function initFaq() {
    document.querySelectorAll('.faq-question').forEach(function(btn) {
      btn.addEventListener('click', function() {
        var answer = btn.nextElementSibling;
        var isOpen = btn.classList.contains('open');

        // Close all
        document.querySelectorAll('.faq-question.open').forEach(function(b) {
          b.classList.remove('open');
          if (b.nextElementSibling) b.nextElementSibling.classList.remove('open');
        });

        // Open clicked one
        if (!isOpen) {
          btn.classList.add('open');
          if (answer) answer.classList.add('open');
        }
      });
    });
  }

  /* ── TOAST SYSTEM ── */
  function initToasts() {
    window.showToast = function(message, type, duration) {
      type     = type || 'info';
      duration = duration || 4500;

      var container = document.querySelector('.toast-container-custom');
      if (!container) {
        container = document.createElement('div');
        container.className = 'toast-container-custom';
        document.body.appendChild(container);
      }

      var icons = {
        success: 'bi-check-circle-fill',
        danger:  'bi-x-circle-fill',
        warning: 'bi-exclamation-triangle-fill',
        info:    'bi-info-circle-fill'
      };

      var toast   = document.createElement('div');
      toast.className = 'toast-custom ' + type;
      toast.innerHTML =
        '<i class="bi ' + (icons[type] || icons.info) + '"></i>' +
        '<span>' + message + '</span>' +
        '<button class="toast-close" type="button"><i class="bi bi-x"></i></button>';

      toast.querySelector('.toast-close').addEventListener('click', function() {
        fadeOut(toast, 300);
      });

      container.appendChild(toast);

      setTimeout(function() {
        fadeOut(toast, 400);
      }, duration);
    };
  }

  /* ── COUNTER ANIMATION ── */
  function initCounters() {
    function animateAll() {
      document.querySelectorAll('[data-count]').forEach(function(el) {
        var target   = parseFloat(el.dataset.count) || 0;
        var isFloat  = String(target).includes('.');
        var duration = 1200;
        var startT   = performance.now();

        function tick(now) {
          var elapsed  = now - startT;
          var progress = Math.min(elapsed / duration, 1);
          var ease     = 1 - Math.pow(1 - progress, 3); // ease-out cubic
          var value    = target * ease;

          el.textContent = isFloat
            ? value.toLocaleString('fr-FR', { minimumFractionDigits: 0, maximumFractionDigits: 0 })
            : Math.round(value).toLocaleString('fr-FR');

          if (progress < 1) requestAnimationFrame(tick);
        }
        requestAnimationFrame(tick);
      });
    }

    var statsEl = document.querySelector('.stats-section');
    if (!statsEl) { animateAll(); return; }

    if ('IntersectionObserver' in window) {
      var observer = new IntersectionObserver(function(entries) {
        if (entries[0].isIntersecting) {
          animateAll();
          observer.disconnect();
        }
      }, { threshold: 0.2 });
      observer.observe(statsEl);
    } else {
      animateAll();
    }
  }

  /* ── SMOOTH SCROLL ── */
  function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(function(a) {
      a.addEventListener('click', function(e) {
        var href = a.getAttribute('href');
        if (href === '#') return;
        var target = document.querySelector(href);
        if (target) {
          e.preventDefault();
          target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      });
    });
  }

  /* ── NOTIFICATION READ ── */
  function initNotificationRead() {
    var btn = document.getElementById('notif-dropdown');
    if (!btn) return;
    btn.addEventListener('click', function() {
      var meta = document.querySelector('meta[name="csrf-token"]');
      if (!meta) return;
      fetch('/client/notifications/read', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': meta.content, 'Accept': 'application/json' }
      }).then(function() {
        var dot = document.querySelector('.notif-badge .badge-dot');
        if (dot) dot.remove();
        document.querySelectorAll('[data-notif-count]').forEach(function(el) {
          el.textContent = '0';
          el.style.display = 'none';
        });
      }).catch(function() {});
    });
  }

  /* ── RESERVATION PRICE CALCULATOR ── */
  function initReservationForm() {
    var dateDebut   = document.getElementById('date_debut');
    var dateFin     = document.getElementById('date_fin');
    var priceResult = document.getElementById('price-result');
    var nbDaysEl    = document.getElementById('nb-days');
    var totalEl     = document.getElementById('total-price');
    var availMsg    = document.getElementById('avail-message');
    var submitBtn   = document.getElementById('reservation-submit');
    var carIdInput  = document.querySelector('input[name="car_id"]');

    if (!dateDebut || !dateFin) return;

    var prixJour = parseFloat(document.querySelector('[data-prix-jour]')
      ? document.querySelector('[data-prix-jour]').dataset.prixJour
      : (window._prixJour || 0));
    var carId = carIdInput ? carIdInput.value : null;

    // Set min dates
    var today = new Date().toISOString().split('T')[0];
    dateDebut.setAttribute('min', today);
    dateFin.setAttribute('min', today);

    dateDebut.addEventListener('change', function() {
      if (dateFin && dateDebut.value) {
        dateFin.setAttribute('min', dateDebut.value);
        if (dateFin.value && dateFin.value < dateDebut.value) {
          dateFin.value = '';
        }
      }
      updatePrice();
    });
    dateFin.addEventListener('change', updatePrice);

    function updatePrice() {
      if (!dateDebut.value || !dateFin.value) return;

      var d1   = new Date(dateDebut.value);
      var d2   = new Date(dateFin.value);
      var diff = Math.round((d2 - d1) / 86400000);

      if (diff <= 0) {
        if (availMsg) availMsg.innerHTML =
          '<div class="alert-premium danger" style="margin:0;"><i class="bi bi-x-circle-fill"></i>' +
          '<div>La date de fin doit être après la date de début.</div></div>';
        if (priceResult) priceResult.style.display = 'none';
        if (submitBtn) submitBtn.disabled = true;
        return;
      }

      if (nbDaysEl)  nbDaysEl.textContent  = diff + ' jour' + (diff > 1 ? 's' : '');
      if (totalEl && prixJour) {
        totalEl.textContent = (diff * prixJour).toLocaleString('fr-FR') + ' MAD';
      }
      if (priceResult) priceResult.style.display = 'block';

      // AJAX availability check
      var meta = document.querySelector('meta[name="csrf-token"]');
      if (!carId || !meta) return;

      var params = new URLSearchParams({
        car_id:     carId,
        date_debut: dateDebut.value,
        date_fin:   dateFin.value
      });

      fetch('/reservation/check-availability', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded',
          'X-CSRF-TOKEN': meta.content,
          'Accept': 'application/json'
        },
        body: params
      })
      .then(function(r) { return r.json(); })
      .then(function(data) {
        if (!availMsg) return;
        if (data.disponible) {
          availMsg.innerHTML =
            '<div class="alert-premium success" style="margin-bottom:8px;">' +
            '<i class="bi bi-check-circle-fill"></i>' +
            '<div>Disponible sur cette période !</div></div>';
          if (submitBtn) submitBtn.disabled = false;
        } else {
          availMsg.innerHTML =
            '<div class="alert-premium danger" style="margin-bottom:8px;">' +
            '<i class="bi bi-x-circle-fill"></i>' +
            '<div>' + (data.message || 'Non disponible sur cette période.') + '</div></div>';
          if (submitBtn) submitBtn.disabled = true;
        }
      })
      .catch(function() {
        if (submitBtn) submitBtn.disabled = false;
      });
    }
  }

  /* ── UTILS ── */
  function fadeOut(el, ms) {
    ms = ms || 500;
    el.style.transition = 'opacity ' + ms + 'ms ease, transform ' + ms + 'ms ease';
    el.style.opacity    = '0';
    el.style.transform  = 'translateY(-8px)';
    setTimeout(function() {
      if (el.parentNode) el.parentNode.removeChild(el);
    }, ms);
  }

})();
