@extends('layouts.app')
@section('title', 'Réserver — ' . $car->nom_complet)

@section('content')
<div class="page-header">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb breadcrumb-premium mb-2">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
        <li class="breadcrumb-item"><a href="{{ route('cars.index') }}">Voitures</a></li>
        <li class="breadcrumb-item"><a href="{{ route('cars.show', $car) }}">{{ $car->nom_complet }}</a></li>
        <li class="breadcrumb-item active">Réservation</li>
      </ol>
    </nav>
    <h1 class="page-header-title"><i class="bi bi-calendar-plus-fill me-2"></i>Réserver ce véhicule</h1>
  </div>
</div>

<div class="container pb-5">
  <div class="row g-4">

    {{-- FORM --}}
    <div class="col-lg-7">
      <div class="form-premium">
        <h5 style="font-weight:700;margin-bottom:24px;padding-bottom:16px;border-bottom:1px solid var(--gray-4);">
          <i class="bi bi-calendar3 text-primary me-2"></i>Détails de la réservation
        </h5>

        @include('partials.alerts')

        <form method="POST" action="{{ route('reservation.store') }}" id="reservationForm">
          @csrf
          <input type="hidden" name="car_id" value="{{ $car->id }}" data-car-id="{{ $car->id }}" data-prix-jour="{{ $car->prix_par_jour }}">

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label-premium">Date de début <span>*</span></label>
              <input type="date" name="date_debut" id="date_debut"
                value="{{ old('date_debut') }}"
                class="form-control-premium {{ $errors->has('date_debut') ? 'is-invalid' : '' }}"
                required>
              @error('date_debut')
                <div class="form-error"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6">
              <label class="form-label-premium">Date de fin <span>*</span></label>
              <input type="date" name="date_fin" id="date_fin"
                value="{{ old('date_fin') }}"
                class="form-control-premium {{ $errors->has('date_fin') ? 'is-invalid' : '' }}"
                required>
              @error('date_fin')
                <div class="form-error"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>
              @enderror
            </div>

            {{-- Availability + price result --}}
            <div class="col-12">
              <div id="avail-message"></div>
              <div id="price-result" style="display:none;" class="price-calculator">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                  <div>
                    <div style="font-size:.8rem;color:var(--primary);font-weight:600;margin-bottom:2px;">Récapitulatif</div>
                    <div style="font-size:.9rem;color:var(--dark-3);">
                      <span id="nb-days">—</span> ×
                      <strong>{{ number_format($car->prix_par_jour) }} MAD/jour</strong>
                    </div>
                  </div>
                  <div style="text-align:right;">
                    <div style="font-size:.8rem;color:var(--gray-1);">Total estimé</div>
                    <div style="font-size:1.6rem;font-weight:800;color:var(--primary);" id="total-price">—</div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-md-6">
              <label class="form-label-premium">Lieu de prise en charge</label>
              <input type="text" name="lieu_depart" value="{{ old('lieu_depart') }}"
                class="form-control-premium" placeholder="Ex: Aéroport d'Agadir">
            </div>
            <div class="col-md-6">
              <label class="form-label-premium">Lieu de retour</label>
              <input type="text" name="lieu_retour" value="{{ old('lieu_retour') }}"
                class="form-control-premium" placeholder="Ex: Centre-ville Agadir">
            </div>

            <div class="col-12">
              <label class="form-label-premium">Remarques (optionnel)</label>
              <textarea name="remarques" rows="3" class="form-control-premium"
                placeholder="Informations complémentaires, demandes spéciales…">{{ old('remarques') }}</textarea>
            </div>

            <div class="col-12 mt-2">
              <button type="submit" id="reservation-submit" class="btn-primary-premium w-100 justify-content-center" style="padding:14px;font-size:1rem;" data-loading-text="Confirmation en cours…" disabled>
                <i class="bi bi-calendar-check-fill me-2"></i>Confirmer la réservation
              </button>
              <p style="font-size:.78rem;color:var(--gray-1);text-align:center;margin-top:10px;">
                Votre réservation sera en attente de confirmation par notre équipe.
              </p>
            </div>
          </div>
        </form>
      </div>
    </div>

    {{-- CAR SUMMARY --}}
    <div class="col-lg-5">
      <div style="position:sticky;top:90px;">
        <div class="resa-summary-card">

          <div class="resa-summary-label">Véhicule sélectionné</div>

          <div class="resa-summary-img-wrap">
            <img src="{{ $car->image_url }}"
              alt="{{ $car->nom_complet }}"
              onerror="this.onerror=null;this.src='{{ url('images/car-placeholder.svg') }}'">
            <div class="car-card-type">{{ ucfirst($car->type) }}</div>
          </div>

          <div class="resa-summary-brand">{{ $car->marque }}</div>
          <h5 class="resa-summary-name">{{ $car->modele }} {{ $car->annee }}</h5>

          <div class="d-flex align-items-baseline gap-2 mb-3">
            <span style="font-size:1.6rem;font-weight:800;color:var(--primary);">{{ number_format($car->prix_par_jour) }}</span>
            <span style="color:var(--gray-1);font-size:.85rem;">MAD / jour</span>
          </div>

          <div class="resa-summary-divider"></div>

          <div class="car-specs">
            <div class="car-spec-item"><i class="bi bi-people-fill"></i>{{ $car->places }} places</div>
            <div class="car-spec-item"><i class="bi bi-fuel-pump-fill"></i>{{ ucfirst($car->carburant) }}</div>
            <div class="car-spec-item"><i class="bi bi-gear-fill"></i>{{ ucfirst($car->transmission) }}</div>
            <div class="car-spec-item"><i class="bi bi-calendar3"></i>{{ $car->annee }}</div>
          </div>

          <div class="resa-summary-divider"></div>

          <div class="resa-summary-info">
            <i class="bi bi-info-circle-fill"></i>
            <span>La réservation sera confirmée par notre équipe sous 24h. Vous recevrez une notification dès la validation.</span>
          </div>

        </div>
      </div>
    </div>

  </div>
</div>

@push('scripts')
<script>
(function () {
  var prixJour  = {{ $car->prix_par_jour }};
  var carId     = {{ $car->id }};
  var csrfToken = document.querySelector('meta[name="csrf-token"]').content;

  var dateDebut   = document.getElementById('date_debut');
  var dateFin     = document.getElementById('date_fin');
  var priceResult = document.getElementById('price-result');
  var nbDaysEl    = document.getElementById('nb-days');
  var totalEl     = document.getElementById('total-price');
  var availMsg    = document.getElementById('avail-message');
  var submitBtn   = document.getElementById('reservation-submit');

  var today = new Date().toISOString().split('T')[0];
  dateDebut.min = today;
  dateFin.min   = today;

  /* ── Debounce ── */
  var debounceTimer = null;

  dateDebut.addEventListener('change', function () {
    if (dateFin.value && dateFin.value <= dateDebut.value) {
      dateFin.value = '';
    }
    dateFin.min = dateDebut.value;
    scheduleUpdate();
  });
  dateFin.addEventListener('change', scheduleUpdate);

  function scheduleUpdate() {
    submitBtn.disabled = true;
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(updatePrice, 350);
  }

  function showAvailChecking() {
    availMsg.innerHTML =
      '<div class="avail-checking">' +
        '<span class="avail-spin"></span>' +
        '<span>Vérification de la disponibilité…</span>' +
      '</div>';
  }

  function setAvailOk() {
    availMsg.innerHTML =
      '<div class="alert-premium success" style="margin-bottom:8px;">' +
        '<i class="bi bi-check-circle-fill"></i>' +
        '<div><strong>Disponible !</strong> Ce véhicule est libre sur la période sélectionnée.</div>' +
      '</div>';
    submitBtn.disabled = false;
  }

  function setAvailKo(msg) {
    availMsg.innerHTML =
      '<div class="alert-premium danger" style="margin-bottom:8px;">' +
        '<i class="bi bi-x-circle-fill"></i>' +
        '<div>' + (msg || 'Voiture non disponible sur cette période. Choisissez d\'autres dates.') + '</div>' +
      '</div>';
    submitBtn.disabled = true;
  }

  function setAvailWarn(msg) {
    availMsg.innerHTML =
      '<div class="alert-premium warning" style="margin-bottom:8px;">' +
        '<i class="bi bi-exclamation-triangle-fill"></i>' +
        '<div>' + (msg || 'Impossible de vérifier. Réessayez.') + '</div>' +
      '</div>';
    submitBtn.disabled = true;
  }

  function updatePrice() {
    if (!dateDebut.value || !dateFin.value) {
      availMsg.innerHTML = '';
      priceResult.style.display = 'none';
      submitBtn.disabled = true;
      return;
    }

    var d1   = new Date(dateDebut.value);
    var d2   = new Date(dateFin.value);
    var diff = Math.round((d2 - d1) / 86400000);

    if (diff <= 0) {
      setAvailKo('La date de fin doit être après la date de début.');
      priceResult.style.display = 'none';
      return;
    }

    /* Prix (immédiat) */
    nbDaysEl.textContent = diff + ' jour' + (diff > 1 ? 's' : '');
    totalEl.textContent  = (diff * prixJour).toLocaleString('fr-FR') + ' MAD';
    priceResult.style.display = 'block';

    /* Spinner + bouton verrouillé pendant la vérification */
    submitBtn.disabled = true;
    showAvailChecking();

    var params = new URLSearchParams({
      car_id:     carId,
      date_debut: dateDebut.value,
      date_fin:   dateFin.value
    });

    fetch('/reservation/check-availability', {
      method:  'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
        'X-CSRF-TOKEN': csrfToken
      },
      body: params
    })
    .then(function (r) {
      /* 422 = validation error from Laravel — parse JSON for message */
      return r.json().then(function (data) {
        return { ok: r.ok, status: r.status, data: data };
      });
    })
    .then(function (res) {
      if (!res.ok) {
        /* Extract first Laravel validation message if present */
        var msg = 'Une erreur est survenue. Réessayez.';
        if (res.data && res.data.errors) {
          var firstKey = Object.keys(res.data.errors)[0];
          if (firstKey) msg = res.data.errors[firstKey][0];
        } else if (res.data && res.data.message) {
          msg = res.data.message;
        }
        setAvailWarn(msg);
        return;
      }
      if (res.data.disponible) {
        setAvailOk();
      } else {
        setAvailKo(res.data.message || null);
      }
    })
    .catch(function () {
      setAvailWarn('Connexion interrompue. Vérifiez votre réseau et réessayez.');
    });
  }

  /* ── Auto-check on page load if old() dates are already set ── */
  if (dateDebut.value && dateFin.value) {
    dateFin.min = dateDebut.value;
    updatePrice();
  } else if (dateDebut.value) {
    dateFin.min = dateDebut.value;
  }

})();
</script>
@endpush
@endsection
