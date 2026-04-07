@extends('layouts.admin')
@section('title', 'Nouvelle voiture')
@section('page-title', 'Ajouter une voiture')
@section('page-subtitle', 'Renseignez les informations du nouveau véhicule')

@section('content')
<div class="row justify-content-center">
  <div class="col-xl-10">
    <div class="form-premium">
      <form method="POST" action="{{ route('admin.cars.store') }}" enctype="multipart/form-data" novalidate>
        @csrf

        {{-- ── IDENTITÉ ── --}}
        <div class="form-section-title"><i class="bi bi-car-front-fill"></i> Identité du véhicule</div>
        <div class="row g-3 mb-4">
          <div class="col-md-4">
            <label class="form-label-premium">Marque <span class="req">*</span></label>
            <input type="text" name="marque" value="{{ old('marque') }}"
              class="form-control-premium {{ $errors->has('marque') ? 'is-invalid' : '' }}"
              placeholder="BMW, Mercedes, Audi…" autocomplete="off" required>
            @error('marque')<div class="form-error"><i class="bi bi-exclamation-circle-fill"></i>{{ $message }}</div>@enderror
          </div>
          <div class="col-md-4">
            <label class="form-label-premium">Modèle <span class="req">*</span></label>
            <input type="text" name="modele" value="{{ old('modele') }}"
              class="form-control-premium {{ $errors->has('modele') ? 'is-invalid' : '' }}"
              placeholder="Série 3, Classe C…" autocomplete="off" required>
            @error('modele')<div class="form-error"><i class="bi bi-exclamation-circle-fill"></i>{{ $message }}</div>@enderror
          </div>
          <div class="col-md-4">
            <label class="form-label-premium">Immatriculation <span class="req">*</span></label>
            <input type="text" name="immatriculation" value="{{ old('immatriculation') }}"
              class="form-control-premium {{ $errors->has('immatriculation') ? 'is-invalid' : '' }}"
              placeholder="AA-123-BB" autocomplete="off"
              style="text-transform:uppercase;" required>
            @error('immatriculation')<div class="form-error"><i class="bi bi-exclamation-circle-fill"></i>{{ $message }}</div>@enderror
          </div>
          <div class="col-md-3">
            <label class="form-label-premium">Année <span class="req">*</span></label>
            <input type="number" name="annee" value="{{ old('annee', date('Y')) }}"
              min="2000" max="{{ date('Y') + 1 }}"
              class="form-control-premium {{ $errors->has('annee') ? 'is-invalid' : '' }}" required>
            @error('annee')<div class="form-error"><i class="bi bi-exclamation-circle-fill"></i>{{ $message }}</div>@enderror
          </div>
          <div class="col-md-3">
            <label class="form-label-premium">Couleur <span class="req">*</span></label>
            <input type="text" name="couleur" value="{{ old('couleur') }}"
              class="form-control-premium {{ $errors->has('couleur') ? 'is-invalid' : '' }}"
              placeholder="Noir, Blanc, Gris…" required>
            @error('couleur')<div class="form-error"><i class="bi bi-exclamation-circle-fill"></i>{{ $message }}</div>@enderror
          </div>
          <div class="col-md-3">
            <label class="form-label-premium">Kilométrage</label>
            <input type="number" name="kilometrage" value="{{ old('kilometrage', 0) }}"
              min="0" class="form-control-premium" placeholder="0">
          </div>
          <div class="col-md-3">
            <label class="form-label-premium">Statut <span class="req">*</span></label>
            <select name="statut" class="form-select-premium" required>
              @foreach(['disponible'=>'Disponible','reservee'=>'Réservée','louee'=>'Louée','maintenance'=>'Maintenance','indisponible'=>'Indisponible'] as $v=>$l)
                <option value="{{ $v }}" {{ old('statut','disponible') === $v ? 'selected' : '' }}>{{ $l }}</option>
              @endforeach
            </select>
          </div>
        </div>

        {{-- ── TECHNIQUE ── --}}
        <div class="form-section-title"><i class="bi bi-sliders"></i> Caractéristiques techniques</div>
        <div class="row g-3 mb-4">
          <div class="col-md-3">
            <label class="form-label-premium">Type <span class="req">*</span></label>
            <select name="type" class="form-select-premium {{ $errors->has('type') ? 'is-invalid' : '' }}" required>
              @foreach(['berline'=>'Berline','suv'=>'SUV','citadine'=>'Citadine','cabriolet'=>'Cabriolet','utilitaire'=>'Utilitaire','luxe'=>'Luxe','sport'=>'Sport','monospace'=>'Monospace'] as $v=>$l)
                <option value="{{ $v }}" {{ old('type') === $v ? 'selected' : '' }}>{{ $l }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label-premium">Carburant <span class="req">*</span></label>
            <select name="carburant" class="form-select-premium {{ $errors->has('carburant') ? 'is-invalid' : '' }}" required>
              @foreach(['essence'=>'Essence','diesel'=>'Diesel','electrique'=>'Électrique','hybride'=>'Hybride','gpl'=>'GPL'] as $v=>$l)
                <option value="{{ $v }}" {{ old('carburant') === $v ? 'selected' : '' }}>{{ $l }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label-premium">Transmission <span class="req">*</span></label>
            <select name="transmission" class="form-select-premium" required>
              <option value="manuelle"    {{ old('transmission') === 'manuelle'    ? 'selected' : '' }}>Manuelle</option>
              <option value="automatique" {{ old('transmission') === 'automatique' ? 'selected' : '' }}>Automatique</option>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label-premium">Places <span class="req">*</span></label>
            <input type="number" name="places" value="{{ old('places', 5) }}"
              min="2" max="9" class="form-control-premium" required>
          </div>
          <div class="col-md-4">
            <label class="form-label-premium">Prix par jour (MAD) <span class="req">*</span></label>
            <input type="number" name="prix_par_jour" value="{{ old('prix_par_jour') }}"
              min="1" step="0.01"
              class="form-control-premium {{ $errors->has('prix_par_jour') ? 'is-invalid' : '' }}"
              placeholder="250.00" required>
            @error('prix_par_jour')<div class="form-error"><i class="bi bi-exclamation-circle-fill"></i>{{ $message }}</div>@enderror
          </div>
          <div class="col-md-8">
            <label class="form-label-premium" style="display:block;margin-bottom:12px;">Équipements</label>
            <div class="d-flex flex-wrap gap-4">
              <label class="form-check-premium">
                <input type="checkbox" name="climatisation" value="1" {{ old('climatisation', '1') ? 'checked' : '' }}>
                <span>Climatisation</span>
              </label>
              <label class="form-check-premium">
                <input type="checkbox" name="gps" value="1" {{ old('gps') ? 'checked' : '' }}>
                <span>GPS</span>
              </label>
              <label class="form-check-premium">
                <input type="checkbox" name="bluetooth" value="1" {{ old('bluetooth') ? 'checked' : '' }}>
                <span>Bluetooth</span>
              </label>
            </div>
          </div>
        </div>

        {{-- ── DESCRIPTION ── --}}
        <div class="form-section-title"><i class="bi bi-text-paragraph"></i> Description</div>
        <div class="mb-4">
          <textarea name="description" rows="4" class="form-control-premium"
            placeholder="Décrivez le véhicule : équipements, confort, particularités, prestations…">{{ old('description') }}</textarea>
        </div>

        {{-- ── PHOTOS DU VÉHICULE ── --}}
        <div class="form-section-title"><i class="bi bi-images"></i> Photos du véhicule</div>

        <div class="imgup-wrapper mb-4">
          <div class="row g-4">

            {{-- ─── IMAGE PRINCIPALE ─────────────────────────────── --}}
            <div class="col-lg-7">
              <div class="imgup-block">

                <div class="imgup-block-header">
                  <span class="imgup-block-label">
                    <i class="bi bi-image-fill"></i> Image principale
                  </span>
                  <span class="imgup-block-hint">Photo mise en avant sur le catalogue</span>
                </div>

                {{-- Drop zone --}}
                <div class="imgup-main-zone" id="main-drop-zone"
                  onclick="document.getElementById('img-principale').click()">

                  {{-- État vide --}}
                  <div class="imgup-empty" id="main-empty-state">
                    <i class="bi bi-cloud-arrow-up imgup-empty-icon"></i>
                    <div class="imgup-empty-title">Cliquer ou glisser une photo ici</div>
                    <div class="imgup-empty-hint">JPG, PNG, WEBP — max 5 Mo</div>
                    <div class="imgup-empty-badge">
                      <i class="bi bi-star-fill"></i> Image principale du véhicule
                    </div>
                  </div>

                  {{-- Preview (masqué jusqu'à sélection) --}}
                  <img id="main-preview-img" src="" alt="Aperçu image principale"
                    class="imgup-preview-img" style="display:none;">

                  {{-- Overlay Changer / Retirer (visible au hover quand image chargée) --}}
                  <div class="imgup-overlay" id="main-overlay">
                    <button type="button" class="imgup-overlay-btn imgup-overlay-btn--change"
                      onclick="event.stopPropagation();document.getElementById('img-principale').click()">
                      <i class="bi bi-arrow-repeat"></i> Changer
                    </button>
                    <button type="button" class="imgup-overlay-btn imgup-overlay-btn--remove"
                      onclick="event.stopPropagation();removeMainImage()">
                      <i class="bi bi-trash3"></i> Retirer
                    </button>
                  </div>
                </div>

                {{-- Barre de statut (après sélection) --}}
                <div class="imgup-status" id="main-status" style="display:none;">
                  <i class="bi bi-check-circle-fill"></i>
                  <span class="imgup-status-name" id="main-status-name"></span>
                  <span class="imgup-status-size" id="main-status-size"></span>
                </div>

                {{-- Input caché — name inchangé --}}
                <input type="file" id="img-principale" name="image_principale"
                  accept="image/jpeg,image/png,image/jpg,image/webp"
                  style="display:none;">
                @error('image_principale')
                  <div class="form-error mt-2">
                    <i class="bi bi-exclamation-circle-fill"></i>{{ $message }}
                  </div>
                @enderror

              </div>{{-- /imgup-block --}}
            </div>

            {{-- ─── GALERIE PHOTOS ────────────────────────────────── --}}
            <div class="col-lg-5">
              <div class="imgup-block">

                <div class="imgup-block-header">
                  <span class="imgup-block-label">
                    <i class="bi bi-grid-3x3-gap-fill"></i> Galerie
                  </span>
                  <span class="imgup-count-badge" id="gallery-count-badge" style="display:none;">
                    <i class="bi bi-images" style="font-size:.65rem;"></i>
                    <span id="gallery-count-num">0</span> photo(s)
                  </span>
                </div>

                {{-- Grille miniatures + bouton Ajouter --}}
                <div class="imgup-gallery-grid" id="gallery-grid">
                  <div class="imgup-add-btn" id="gallery-add-btn"
                    onclick="document.getElementById('gallery-input').click()">
                    <i class="bi bi-plus-lg"></i>
                    <span>Ajouter</span>
                  </div>
                </div>

                {{-- Conseil --}}
                <div class="imgup-gallery-hint">
                  <i class="bi bi-info-circle"></i>
                  Plusieurs fichiers possibles — JPG, PNG, WEBP, max 5&thinsp;Mo chacun. Cliquez le&nbsp;<strong>+</strong> pour ajouter d'autres photos.
                </div>

                {{-- Input caché — name inchangé --}}
                <input type="file" id="gallery-input" name="gallery_images[]"
                  accept="image/jpeg,image/png,image/jpg,image/webp"
                  multiple style="display:none;">
                @error('images.*')
                  <div class="form-error mt-2">
                    <i class="bi bi-exclamation-circle-fill"></i>{{ $message }}
                  </div>
                @enderror

              </div>{{-- /imgup-block --}}
            </div>

          </div>{{-- /row --}}
        </div>{{-- /imgup-wrapper --}}

        {{-- ── SUBMIT ── --}}
        <div style="border-top:1px solid var(--gray-4);padding-top:20px;display:flex;justify-content:flex-end;gap:12px;flex-wrap:wrap;">
          <a href="{{ route('admin.cars.index') }}" class="btn-ghost" style="padding:10px 24px;">
            Annuler
          </a>
          <button type="submit" class="btn-primary-premium" style="padding:11px 32px;">
            <i class="bi bi-plus-circle-fill"></i> Ajouter le véhicule
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
  'use strict';

  /* ────────────────────────────────────────────
     CONSTANTES
  ──────────────────────────────────────────── */
  var ALLOWED_TYPES = ['image/jpeg', 'image/png', 'image/webp'];
  var MAX_SIZE_MB   = 5;
  var MAX_SIZE_B    = MAX_SIZE_MB * 1024 * 1024;

  /* ────────────────────────────────────────────
     UTILITAIRES
  ──────────────────────────────────────────── */
  function formatSize(bytes) {
    if (bytes < 1024)    return bytes + ' o';
    if (bytes < 1048576) return (bytes / 1024).toFixed(1) + ' Ko';
    return (bytes / 1048576).toFixed(1) + ' Mo';
  }
  function isAllowedFile(file) {
    return file && ALLOWED_TYPES.indexOf(file.type) !== -1 && file.size <= MAX_SIZE_B;
  }
  function fileKey(file) {
    return file.name + '|' + file.size + '|' + file.lastModified;
  }

  /* ────────────────────────────────────────────
     IMAGE PRINCIPALE
  ──────────────────────────────────────────── */
  var mainInput      = document.getElementById('img-principale');
  var mainDropZone   = document.getElementById('main-drop-zone');
  var mainEmpty      = document.getElementById('main-empty-state');
  var mainPreviewImg = document.getElementById('main-preview-img');
  var mainStatus     = document.getElementById('main-status');
  var mainStatName   = document.getElementById('main-status-name');
  var mainStatSize   = document.getElementById('main-status-size');

  /* File object de l'image principale — source of truth */
  var mainFile = null;

  function showMainError(msg) {
    var existing = document.getElementById('main-inline-error');
    if (existing) existing.remove();
    var el = document.createElement('div');
    el.id = 'main-inline-error';
    el.className = 'form-error mt-2';
    el.innerHTML = '<i class="bi bi-exclamation-circle-fill"></i> ' + msg;
    mainDropZone.parentNode.insertBefore(el, mainDropZone.nextSibling);
  }
  function clearMainError() {
    var el = document.getElementById('main-inline-error');
    if (el) el.remove();
  }

  /* Affiche la preview d'un File dans la zone principale */
  function applyMainPreview(file) {
    var reader = new FileReader();
    reader.onload = function (e) {
      mainPreviewImg.src = e.target.result;
      mainPreviewImg.style.display = 'block';
      if (mainEmpty) mainEmpty.style.display = 'none';
      mainDropZone.classList.add('has-file');
      if (mainStatus) {
        if (mainStatName) mainStatName.textContent = file.name;
        if (mainStatSize) mainStatSize.textContent = formatSize(file.size);
        mainStatus.style.display = 'flex';
      }
    };
    reader.readAsDataURL(file);
  }

  function loadMainImage(file) {
    clearMainError();
    if (!file) return;
    if (ALLOWED_TYPES.indexOf(file.type) === -1) {
      showMainError('Format non supporté. Utilisez JPG, PNG ou WEBP.');
      if (mainInput) mainInput.value = '';
      return;
    }
    if (file.size > MAX_SIZE_B) {
      showMainError('Fichier trop lourd (max ' + MAX_SIZE_MB + ' Mo). Taille : ' + formatSize(file.size));
      if (mainInput) mainInput.value = '';
      return;
    }
    mainFile = file;
    applyMainPreview(file);
  }

  window.removeMainImage = function () {
    clearMainError();
    mainFile = null;
    if (mainInput) mainInput.value = '';
    if (mainPreviewImg) { mainPreviewImg.src = ''; mainPreviewImg.style.display = 'none'; }
    if (mainEmpty) mainEmpty.style.display = '';
    if (mainDropZone) mainDropZone.classList.remove('has-file');
    if (mainStatus) mainStatus.style.display = 'none';
  };

  if (mainInput) {
    mainInput.addEventListener('change', function () {
      loadMainImage(this.files && this.files[0]);
    });
  }

  /* Drag & Drop */
  if (mainDropZone) {
    mainDropZone.addEventListener('dragover', function (e) {
      e.preventDefault();
      if (!this.classList.contains('has-file')) this.classList.add('drag-over');
    });
    ['dragleave', 'dragend'].forEach(function (ev) {
      mainDropZone.addEventListener(ev, function () { mainDropZone.classList.remove('drag-over'); });
    });
    mainDropZone.addEventListener('drop', function (e) {
      e.preventDefault();
      this.classList.remove('drag-over');
      if (this.classList.contains('has-file')) return;
      var file = e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files[0];
      if (!file) return;
      try { var dt = new DataTransfer(); dt.items.add(file); mainInput.files = dt.files; } catch (err) {}
      loadMainImage(file);
    });
  }

  /* ────────────────────────────────────────────
     GALERIE PHOTOS
     Tableau JS simple + sync au submit.
     Les miniatures sont cliquables pour définir
     l'image principale (swap bidirectionnel).
  ──────────────────────────────────────────── */
  var galleryInput  = document.getElementById('gallery-input');
  var galleryGrid   = document.getElementById('gallery-grid');
  var galleryAddBtn = document.getElementById('gallery-add-btn');
  var countBadge    = document.getElementById('gallery-count-badge');
  var countNum      = document.getElementById('gallery-count-num');
  var theForm       = galleryInput && galleryInput.closest('form');

  var galleryFiles = [];

  function updateCountBadge() {
    if (!countBadge) return;
    var n = galleryFiles.length;
    countBadge.style.display = n > 0 ? 'inline-flex' : 'none';
    if (countNum) countNum.textContent = n;
  }

  /* ─── Définir une miniature galerie comme image principale ─── */
  function setGalleryFileAsMain(index) {
    var newMain = galleryFiles[index];
    if (!newMain) return;

    /* L'ancienne principale retourne en galerie à la même position */
    if (mainFile) {
      galleryFiles.splice(index, 1, mainFile);
    } else {
      galleryFiles.splice(index, 1);
    }

    mainFile = newMain;

    /* Injecter dans l'input principal */
    try {
      var dtMain = new DataTransfer();
      dtMain.items.add(mainFile);
      mainInput.files = dtMain.files;
    } catch (err) {}

    clearMainError();
    applyMainPreview(mainFile);
    renderGallery();
    updateCountBadge();
  }

  function renderGallery() {
    if (!galleryGrid) return;
    galleryGrid.querySelectorAll('.imgup-thumb').forEach(function (el) { el.remove(); });

    galleryFiles.forEach(function (file, index) {
      var reader = new FileReader();
      reader.onload = function (e) {
        var thumb = document.createElement('div');
        thumb.className = 'imgup-thumb';
        thumb.title = 'Cliquer pour définir comme image principale';

        var img = document.createElement('img');
        img.src = e.target.result;
        img.alt = file.name;

        /* Hint overlay au hover : "Définir comme principale" */
        var hint = document.createElement('div');
        hint.className = 'imgup-thumb-set-main';
        hint.innerHTML = '<i class="bi bi-star-fill" style="font-size:.75rem;display:block;margin-bottom:3px;"></i>Principale';

        var delBtn = document.createElement('button');
        delBtn.type = 'button';
        delBtn.className = 'imgup-thumb-del';
        delBtn.title = 'Retirer';
        delBtn.innerHTML = '<i class="bi bi-x"></i>';
        delBtn.addEventListener('click', function (ev) {
          ev.stopPropagation();
          galleryFiles.splice(index, 1);
          renderGallery();
          updateCountBadge();
        });

        /* Clic sur la miniature = swap avec l'image principale */
        thumb.addEventListener('click', function () {
          setGalleryFileAsMain(index);
        });

        thumb.appendChild(img);
        thumb.appendChild(hint);
        thumb.appendChild(delBtn);

        if (galleryAddBtn && galleryAddBtn.parentNode === galleryGrid) {
          galleryGrid.insertBefore(thumb, galleryAddBtn);
        } else {
          galleryGrid.appendChild(thumb);
        }
      };
      reader.readAsDataURL(file);
    });

    updateCountBadge();
  }

  if (galleryInput) {
    galleryInput.addEventListener('change', function () {
      Array.from(this.files || []).forEach(function (file) {
        if (!isAllowedFile(file)) return;
        var key = fileKey(file);
        var isDup = galleryFiles.some(function (f) { return fileKey(f) === key; });
        if (!isDup) galleryFiles.push(file);
      });
      renderGallery();
    });
  }

  /* ─── SYNC AU SUBMIT ────────────────────────────
     Injecter mainFile + galleryFiles dans leurs inputs
     juste avant l'envoi — aucun risque d'effacement.
  ─────────────────────────────────────────────── */
  if (theForm) {
    theForm.addEventListener('submit', function () {
      /* Sync image principale */
      if (mainFile && mainInput) {
        try {
          var dtMain = new DataTransfer();
          dtMain.items.add(mainFile);
          mainInput.files = dtMain.files;
        } catch (err) {}
      }
      /* Sync galerie */
      if (galleryInput && galleryFiles.length > 0) {
        try {
          var dt = new DataTransfer();
          galleryFiles.forEach(function (f) { dt.items.add(f); });
          galleryInput.files = dt.files;
        } catch (err) {}
      }
    });
  }

})();
</script>
@endpush
