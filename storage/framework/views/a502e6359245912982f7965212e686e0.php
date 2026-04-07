<?php $__env->startSection('title', 'Modifier — ' . $car->nom_complet); ?>
<?php $__env->startSection('page-title', 'Modifier le véhicule'); ?>
<?php $__env->startSection('page-subtitle', $car->marque . ' ' . $car->modele . ' ' . $car->annee); ?>

<?php $__env->startSection('content'); ?>



<div class="row justify-content-center">
  <div class="col-xl-10">

    <?php echo $__env->make('partials.alerts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    
    <form
      id="car-edit-form"
      method="POST"
      action="<?php echo e(route('admin.cars.update', $car)); ?>"
      enctype="multipart/form-data"
      novalidate
    >
      <?php echo csrf_field(); ?>
      <?php echo method_field('PUT'); ?>

      <div class="form-premium">

        
        <div class="form-section-title">
          <i class="bi bi-car-front-fill"></i> Identité du véhicule
        </div>
        <div class="row g-3 mb-4">

          <div class="col-md-4">
            <label class="form-label-premium" for="marque">
              Marque <span class="req">*</span>
            </label>
            <input
              type="text" id="marque" name="marque"
              value="<?php echo e(old('marque', $car->marque)); ?>"
              class="form-control-premium <?php echo e($errors->has('marque') ? 'is-invalid' : ''); ?>"
              placeholder="BMW, Mercedes, Audi…"
              autocomplete="off" required
            >
            <?php $__errorArgs = ['marque'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <div class="form-error">
                <i class="bi bi-exclamation-circle-fill"></i> <?php echo e($message); ?>

              </div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
          </div>

          <div class="col-md-4">
            <label class="form-label-premium" for="modele">
              Modèle <span class="req">*</span>
            </label>
            <input
              type="text" id="modele" name="modele"
              value="<?php echo e(old('modele', $car->modele)); ?>"
              class="form-control-premium <?php echo e($errors->has('modele') ? 'is-invalid' : ''); ?>"
              placeholder="Série 3, Classe C…"
              autocomplete="off" required
            >
            <?php $__errorArgs = ['modele'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <div class="form-error">
                <i class="bi bi-exclamation-circle-fill"></i> <?php echo e($message); ?>

              </div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
          </div>

          <div class="col-md-4">
            <label class="form-label-premium" for="immatriculation">
              Immatriculation <span class="req">*</span>
            </label>
            <input
              type="text" id="immatriculation" name="immatriculation"
              value="<?php echo e(old('immatriculation', $car->immatriculation)); ?>"
              class="form-control-premium <?php echo e($errors->has('immatriculation') ? 'is-invalid' : ''); ?>"
              placeholder="AA-123-BB"
              style="text-transform:uppercase;"
              autocomplete="off" required
            >
            <?php $__errorArgs = ['immatriculation'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <div class="form-error">
                <i class="bi bi-exclamation-circle-fill"></i> <?php echo e($message); ?>

              </div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
          </div>

          <div class="col-md-3">
            <label class="form-label-premium" for="annee">
              Année <span class="req">*</span>
            </label>
            <input
              type="number" id="annee" name="annee"
              value="<?php echo e(old('annee', $car->annee)); ?>"
              min="2000" max="<?php echo e(date('Y') + 1); ?>"
              class="form-control-premium <?php echo e($errors->has('annee') ? 'is-invalid' : ''); ?>"
              required
            >
            <?php $__errorArgs = ['annee'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <div class="form-error">
                <i class="bi bi-exclamation-circle-fill"></i> <?php echo e($message); ?>

              </div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
          </div>

          <div class="col-md-3">
            <label class="form-label-premium" for="couleur">
              Couleur <span class="req">*</span>
            </label>
            <input
              type="text" id="couleur" name="couleur"
              value="<?php echo e(old('couleur', $car->couleur)); ?>"
              class="form-control-premium <?php echo e($errors->has('couleur') ? 'is-invalid' : ''); ?>"
              placeholder="Noir, Blanc, Gris…"
              required
            >
            <?php $__errorArgs = ['couleur'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <div class="form-error">
                <i class="bi bi-exclamation-circle-fill"></i> <?php echo e($message); ?>

              </div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
          </div>

          <div class="col-md-3">
            <label class="form-label-premium" for="kilometrage">Kilométrage</label>
            <input
              type="number" id="kilometrage" name="kilometrage"
              value="<?php echo e(old('kilometrage', $car->kilometrage)); ?>"
              min="0"
              class="form-control-premium"
              placeholder="0"
            >
          </div>

          <div class="col-md-3">
            <label class="form-label-premium" for="statut">
              Statut <span class="req">*</span>
            </label>
            <select id="statut" name="statut" class="form-select-premium" required>
              <?php $__currentLoopData = [
                'disponible'   => 'Disponible',
                'reservee'     => 'Réservée',
                'louee'        => 'Louée',
                'maintenance'  => 'Maintenance',
                'indisponible' => 'Indisponible',
              ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option
                  value="<?php echo e($val); ?>"
                  <?php echo e(old('statut', $car->statut) === $val ? 'selected' : ''); ?>

                ><?php echo e($label); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
          </div>

        </div>

        
        <div class="form-section-title">
          <i class="bi bi-sliders"></i> Caractéristiques techniques
        </div>
        <div class="row g-3 mb-4">

          <div class="col-md-3">
            <label class="form-label-premium" for="type">
              Type <span class="req">*</span>
            </label>
            <select id="type" name="type" class="form-select-premium" required>
              <?php $__currentLoopData = [
                'berline'    => 'Berline',
                'suv'        => 'SUV',
                'citadine'   => 'Citadine',
                'cabriolet'  => 'Cabriolet',
                'utilitaire' => 'Utilitaire',
                'luxe'       => 'Luxe',
                'sport'      => 'Sport',
                'monospace'  => 'Monospace',
              ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option
                  value="<?php echo e($val); ?>"
                  <?php echo e(old('type', $car->type) === $val ? 'selected' : ''); ?>

                ><?php echo e($label); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
          </div>

          <div class="col-md-3">
            <label class="form-label-premium" for="carburant">
              Carburant <span class="req">*</span>
            </label>
            <select id="carburant" name="carburant" class="form-select-premium" required>
              <?php $__currentLoopData = [
                'essence'    => 'Essence',
                'diesel'     => 'Diesel',
                'electrique' => 'Électrique',
                'hybride'    => 'Hybride',
                'gpl'        => 'GPL',
              ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option
                  value="<?php echo e($val); ?>"
                  <?php echo e(old('carburant', $car->carburant) === $val ? 'selected' : ''); ?>

                ><?php echo e($label); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
          </div>

          <div class="col-md-3">
            <label class="form-label-premium" for="transmission">
              Transmission <span class="req">*</span>
            </label>
            <select id="transmission" name="transmission" class="form-select-premium" required>
              <option value="manuelle"
                <?php echo e(old('transmission', $car->transmission) === 'manuelle' ? 'selected' : ''); ?>>
                Manuelle
              </option>
              <option value="automatique"
                <?php echo e(old('transmission', $car->transmission) === 'automatique' ? 'selected' : ''); ?>>
                Automatique
              </option>
            </select>
          </div>

          <div class="col-md-3">
            <label class="form-label-premium" for="places">
              Places <span class="req">*</span>
            </label>
            <input
              type="number" id="places" name="places"
              value="<?php echo e(old('places', $car->places)); ?>"
              min="2" max="9"
              class="form-control-premium <?php echo e($errors->has('places') ? 'is-invalid' : ''); ?>"
              required
            >
            <?php $__errorArgs = ['places'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <div class="form-error">
                <i class="bi bi-exclamation-circle-fill"></i> <?php echo e($message); ?>

              </div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
          </div>

          <div class="col-md-4">
            <label class="form-label-premium" for="prix_par_jour">
              Prix / jour (MAD) <span class="req">*</span>
            </label>
            <input
              type="number" id="prix_par_jour" name="prix_par_jour"
              value="<?php echo e(old('prix_par_jour', (float)$car->prix_par_jour)); ?>"
              min="1" step="0.01"
              class="form-control-premium <?php echo e($errors->has('prix_par_jour') ? 'is-invalid' : ''); ?>"
              placeholder="250.00"
              required
            >
            <?php $__errorArgs = ['prix_par_jour'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <div class="form-error">
                <i class="bi bi-exclamation-circle-fill"></i> <?php echo e($message); ?>

              </div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
          </div>

          <div class="col-md-8">
            <label class="form-label-premium" style="display:block; margin-bottom:12px;">
              Équipements
            </label>
            <div class="d-flex flex-wrap gap-4" style="padding-top:6px;">
              <label class="form-check-premium">
                <input
                  type="checkbox" name="climatisation" value="1"
                  <?php echo e(old('climatisation', $car->climatisation ? '1' : '') ? 'checked' : ''); ?>

                >
                <span>Climatisation</span>
              </label>
              <label class="form-check-premium">
                <input
                  type="checkbox" name="gps" value="1"
                  <?php echo e(old('gps', $car->gps ? '1' : '') ? 'checked' : ''); ?>

                >
                <span>GPS</span>
              </label>
              <label class="form-check-premium">
                <input
                  type="checkbox" name="bluetooth" value="1"
                  <?php echo e(old('bluetooth', $car->bluetooth ? '1' : '') ? 'checked' : ''); ?>

                >
                <span>Bluetooth</span>
              </label>
            </div>
          </div>

          
          <div class="col-12">
            <div style="border-top:1px solid var(--gray-4);padding-top:18px;margin-top:4px;">
              <label class="form-check-premium" style="cursor:pointer;">
                <input type="checkbox" name="is_featured" value="1"
                  <?php echo e(old('is_featured', $car->is_featured ? '1' : '') ? 'checked' : ''); ?>>
                <span style="font-weight:700;color:var(--dark);">
                  <i class="bi bi-star-fill" style="color:var(--accent);margin-right:6px;"></i>
                  Mettre en offre spéciale
                </span>
              </label>
              <p style="font-size:.78rem;color:var(--gray-1);margin-top:5px;margin-left:26px;">
                Ce véhicule apparaîtra dans la section "Offres Spéciales" de la page d'accueil.
              </p>
            </div>
          </div>

        </div>

        
        <div class="form-section-title">
          <i class="bi bi-text-paragraph"></i> Description
        </div>
        <div class="mb-4">
          <textarea
            id="description" name="description"
            rows="4" class="form-control-premium"
            placeholder="Description du véhicule, équipements, particularités…"
          ><?php echo e(old('description', $car->description)); ?></textarea>
        </div>

        
        <div class="form-section-title">
          <i class="bi bi-images"></i> Photos du véhicule
        </div>

        <div class="imgup-wrapper mb-4">
          <div class="row g-4">

            
            <div class="col-lg-7">
              <div class="imgup-block">

                <div class="imgup-block-header">
                  <span class="imgup-block-label">
                    <i class="bi bi-image-fill"></i> Image principale
                  </span>
                  <span class="imgup-block-hint">Photo mise en avant sur le catalogue</span>
                </div>

                
                <div class="imgup-main-zone <?php echo e($car->image_principale ? 'has-file' : ''); ?>"
                  id="main-drop-zone"
                  onclick="document.getElementById('img-principale-edit').click()">

                  
                  <div class="imgup-empty" id="main-empty-state"
                    style="<?php echo e($car->image_principale ? 'display:none;' : ''); ?>">
                    <i class="bi bi-cloud-arrow-up imgup-empty-icon"></i>
                    <div class="imgup-empty-title">Cliquer ou glisser une photo ici</div>
                    <div class="imgup-empty-hint">JPG, PNG, WEBP — max 5 Mo</div>
                    <div class="imgup-empty-badge">
                      <i class="bi bi-star-fill"></i> Image principale du véhicule
                    </div>
                  </div>

                  
                  <img id="main-preview-img"
                    src="<?php echo e($car->image_principale ? $car->image_url : ''); ?>"
                    alt="Image principale"
                    class="imgup-preview-img"
                    style="<?php echo e($car->image_principale ? '' : 'display:none;'); ?>"
                    onerror="this.onerror=null;this.src='<?php echo e(url('images/car-placeholder.svg')); ?>';">

                  
                  <div class="imgup-overlay" id="main-overlay">
                    <button type="button" class="imgup-overlay-btn imgup-overlay-btn--change"
                      onclick="event.stopPropagation();document.getElementById('img-principale-edit').click()">
                      <i class="bi bi-arrow-repeat"></i> Changer
                    </button>
                    <button type="button" class="imgup-overlay-btn imgup-overlay-btn--remove"
                      id="cancel-new-main-btn" style="display:none;"
                      onclick="event.stopPropagation();cancelNewMainImage()">
                      <i class="bi bi-x-circle"></i> Annuler
                    </button>
                  </div>
                </div>

                
                <div class="imgup-status" id="main-status"
                  style="<?php echo e($car->image_principale ? 'display:flex;' : 'display:none;'); ?>">
                  <i class="bi bi-check-circle-fill"></i>
                  <span class="imgup-status-name" id="main-status-name">
                    <?php echo e($car->image_principale ? basename($car->image_principale) : ''); ?>

                  </span>
                  <span class="imgup-status-size" id="main-status-size">
                    <?php echo e($car->image_principale ? 'Image actuelle' : ''); ?>

                  </span>
                </div>

                
                <?php if($car->image_principale): ?>
                  <div style="margin-top:6px; font-size:.74rem; color:var(--gray-1);">
                    <i class="bi bi-info-circle"></i>
                    Laisser vide pour conserver l'image actuelle.
                  </div>
                <?php endif; ?>

                <input type="file" id="img-principale-edit" name="image_principale"
                  accept="image/jpeg,image/png,image/jpg,image/webp" style="display:none;">

                <?php $__errorArgs = ['image_principale'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <div class="form-error mt-2">
                    <i class="bi bi-exclamation-circle-fill"></i> <?php echo e($message); ?>

                  </div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

              </div>
            </div>

            
            <div class="col-lg-5">
              <div class="imgup-block">

                <div class="imgup-block-header">
                  <span class="imgup-block-label">
                    <i class="bi bi-grid-3x3-gap-fill"></i> Galerie
                  </span>
                  <span class="imgup-count-badge" id="gallery-count-badge"
                    style="<?php echo e($car->images->count() > 0 ? 'display:inline-flex;' : 'display:none;'); ?>">
                    <i class="bi bi-images" style="font-size:.65rem;"></i>
                    <span id="gallery-count-num"><?php echo e($car->images->count()); ?></span> photo(s)
                  </span>
                </div>

                
                <div class="imgup-gallery-grid" id="gallery-grid">

                  
                  <?php $__currentLoopData = $car->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="imgup-thumb imgup-thumb--existing"
                      data-image-id="<?php echo e($img->id); ?>">
                      <img src="<?php echo e($img->url); ?>" alt="Galerie <?php echo e($loop->iteration); ?>"
                        onerror="this.onerror=null;this.src='<?php echo e(url('images/car-placeholder.svg')); ?>';">
                      <button type="button" class="imgup-thumb-del gallery-delete-btn"
                        data-image-id="<?php echo e($img->id); ?>" title="Supprimer cette image">
                        <i class="bi bi-x"></i>
                      </button>
                    </div>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                  
                  <div class="imgup-add-btn" id="gallery-add-btn"
                    onclick="document.getElementById('gallery-new-input').click()">
                    <i class="bi bi-plus-lg"></i>
                    <span>Ajouter</span>
                  </div>
                </div>

                <div class="imgup-gallery-hint">
                  <i class="bi bi-info-circle"></i>
                  Plusieurs fichiers possibles — JPG, PNG, WEBP, max 5&thinsp;Mo chacun. Cliquez le&nbsp;<strong>+</strong> pour ajouter d'autres photos.
                </div>

                <input type="file" id="gallery-new-input" name="images[]"
                  accept="image/jpeg,image/png,image/jpg,image/webp"
                  multiple style="display:none;">

                <?php $__errorArgs = ['images.*'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <div class="form-error mt-2">
                    <i class="bi bi-exclamation-circle-fill"></i> <?php echo e($message); ?>

                  </div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

              </div>
            </div>

          </div>
        </div>

        
        <div style="border-top:1px solid var(--gray-4); padding-top:20px;
                    display:flex; justify-content:space-between;
                    align-items:center; flex-wrap:wrap; gap:12px;">
          <a href="<?php echo e(route('admin.cars.show', $car)); ?>"
            style="font-size:.85rem; color:var(--gray-1);
                   display:inline-flex; align-items:center; gap:6px; text-decoration:none;">
            <i class="bi bi-eye"></i> Voir la fiche
          </a>
          <div class="d-flex gap-3 flex-wrap">
            <a href="<?php echo e(route('admin.cars.index')); ?>" class="btn-ghost"
              style="padding:10px 22px;">
              Annuler
            </a>
            <button
              type="submit"
              id="submit-btn"
              class="btn-primary-premium"
              style="padding:11px 32px; min-width:220px; justify-content:center;"
            >
              <i class="bi bi-check-circle-fill"></i>
              <span id="submit-text">Enregistrer les modifications</span>
            </button>
          </div>
        </div>

      </div>
    </form>

    
    <?php $__currentLoopData = $car->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <form
        id="delete-image-form-<?php echo e($img->id); ?>"
        method="POST"
        action="<?php echo e(route('admin.cars.image.delete', $img)); ?>"
        style="display:none;"
      >
        <?php echo csrf_field(); ?>
        <?php echo method_field('DELETE'); ?>
      </form>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

  </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
(function () {
  'use strict';

  /* ────────────────────────────────────────────
     CONSTANTES
  ──────────────────────────────────────────── */
  var ALLOWED_TYPES      = ['image/jpeg', 'image/png', 'image/webp'];
  var MAX_SIZE_MB        = 5;
  var MAX_SIZE_B         = MAX_SIZE_MB * 1024 * 1024;
  var HAS_ORIGINAL_IMAGE = <?php echo e($car->image_principale ? 'true' : 'false'); ?>;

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
  var mainInput      = document.getElementById('img-principale-edit');
  var mainDropZone   = document.getElementById('main-drop-zone');
  var mainEmpty      = document.getElementById('main-empty-state');
  var mainPreviewImg = document.getElementById('main-preview-img');
  var mainStatus     = document.getElementById('main-status');
  var mainStatName   = document.getElementById('main-status-name');
  var mainStatSize   = document.getElementById('main-status-size');
  var cancelNewBtn   = document.getElementById('cancel-new-main-btn');

  var originalSrc    = mainPreviewImg ? mainPreviewImg.getAttribute('src') : '';
  var originalName   = '<?php echo e($car->image_principale ? addslashes(basename($car->image_principale)) : ''); ?>';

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
    var reader = new FileReader();
    reader.onload = function (e) {
      mainPreviewImg.src = e.target.result;
      mainPreviewImg.style.display = 'block';
      if (mainEmpty) mainEmpty.style.display = 'none';
      mainDropZone.classList.add('has-file');
      if (cancelNewBtn) cancelNewBtn.style.display = '';
      if (mainStatus) {
        if (mainStatName) mainStatName.textContent = file.name;
        if (mainStatSize) mainStatSize.textContent = formatSize(file.size) + ' — nouvelle image';
        mainStatus.style.display = 'flex';
      }
    };
    reader.readAsDataURL(file);
  }

  /* Annuler la nouvelle sélection → revenir à l'image actuelle */
  window.cancelNewMainImage = function () {
    clearMainError();
    if (mainInput) mainInput.value = '';
    if (cancelNewBtn) cancelNewBtn.style.display = 'none';
    if (HAS_ORIGINAL_IMAGE) {
      mainPreviewImg.src = originalSrc;
      mainPreviewImg.style.display = 'block';
      if (mainEmpty) mainEmpty.style.display = 'none';
      mainDropZone.classList.add('has-file');
      if (mainStatus) {
        if (mainStatName) mainStatName.textContent = originalName;
        if (mainStatSize) mainStatSize.textContent = 'Image actuelle';
        mainStatus.style.display = 'flex';
      }
    } else {
      mainPreviewImg.src = '';
      mainPreviewImg.style.display = 'none';
      if (mainEmpty) mainEmpty.style.display = '';
      mainDropZone.classList.remove('has-file');
      if (mainStatus) mainStatus.style.display = 'none';
    }
  };

  if (mainInput) {
    mainInput.addEventListener('change', function () {
      loadMainImage(this.files && this.files[0]);
    });
  }

  /* Drag & Drop image principale */
  if (mainDropZone) {
    mainDropZone.addEventListener('dragover', function (e) {
      e.preventDefault();
      this.classList.add('drag-over');
    });
    ['dragleave', 'dragend'].forEach(function (ev) {
      mainDropZone.addEventListener(ev, function () {
        mainDropZone.classList.remove('drag-over');
      });
    });
    mainDropZone.addEventListener('drop', function (e) {
      e.preventDefault();
      this.classList.remove('drag-over');
      var file = e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files[0];
      if (!file) return;
      try {
        var dt = new DataTransfer();
        dt.items.add(file);
        mainInput.files = dt.files;
      } catch (err) { /* fallback — preview only */ }
      loadMainImage(file);
    });
  }

  /* ────────────────────────────────────────────
     GALERIE — NOUVELLES PHOTOS
     Même approche que create.blade.php :
     tableau galleryFiles[] + sync au submit.
  ──────────────────────────────────────────── */
  var galleryInput  = document.getElementById('gallery-new-input');
  var galleryGrid   = document.getElementById('gallery-grid');
  var galleryAddBtn = document.getElementById('gallery-add-btn');
  var countBadge    = document.getElementById('gallery-count-badge');
  var countNum      = document.getElementById('gallery-count-num');
  var theForm       = galleryInput && galleryInput.closest('form');

  /* Compteur des images existantes (diminue si on en supprime) */
  var existingCount = <?php echo e($car->images->count()); ?>;

  /* Tableau de File objects pour les nouvelles photos — source of truth */
  var galleryFiles = [];

  function updateCountBadge() {
    if (!countBadge) return;
    var total = existingCount + galleryFiles.length;
    countBadge.style.display = total > 0 ? 'inline-flex' : 'none';
    if (countNum) countNum.textContent = total;
  }

  function renderNewGallery() {
    if (!galleryGrid) return;
    /* Supprimer seulement les thumbs de nouvelles photos */
    galleryGrid.querySelectorAll('.imgup-thumb--new').forEach(function (el) { el.remove(); });

    galleryFiles.forEach(function (file, index) {
      var reader = new FileReader();
      reader.onload = function (e) {
        var thumb = document.createElement('div');
        thumb.className = 'imgup-thumb imgup-thumb--new';

        var img = document.createElement('img');
        img.src = e.target.result;
        img.alt = file.name;

        var delBtn = document.createElement('button');
        delBtn.type = 'button';
        delBtn.className = 'imgup-thumb-del';
        delBtn.title = 'Retirer';
        delBtn.innerHTML = '<i class="bi bi-x"></i>';
        delBtn.addEventListener('click', function (ev) {
          ev.stopPropagation();
          galleryFiles.splice(index, 1);
          renderNewGallery();
          updateCountBadge();
        });

        thumb.appendChild(img);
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
      renderNewGallery();
    });
  }

  /* ─── SYNC GALERIE À LA SOUMISSION ────────────
     Injecter galleryFiles dans l'input juste avant envoi.
  ─────────────────────────────────────────────── */
  if (theForm) {
    theForm.addEventListener('submit', function () {
      if (galleryInput && galleryFiles.length > 0) {
        try {
          var dt = new DataTransfer();
          galleryFiles.forEach(function (f) { dt.items.add(f); });
          galleryInput.files = dt.files;
        } catch (err) { /* fallback */ }
      }
      /* Loading state sur le bouton submit */
      var submitBtn = document.getElementById('submit-btn');
      var submitTxt = document.getElementById('submit-text');
      if (submitBtn) {
        submitBtn.disabled = true;
        if (submitTxt) submitTxt.textContent = 'Enregistrement…';
        submitBtn.style.opacity = '0.75';
      }
    });
  }

  /* ────────────────────────────────────────────
     SUPPRESSION IMAGE GALERIE EXISTANTE
     (via hidden forms soumis par JS)
  ──────────────────────────────────────────── */
  document.querySelectorAll('.gallery-delete-btn').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();

      var imageId = btn.dataset.imageId;
      if (!imageId) return;
      if (!confirm('Supprimer cette image définitivement ?')) return;

      var form = document.getElementById('delete-image-form-' + imageId);
      if (!form) { alert('Erreur : formulaire de suppression introuvable.'); return; }

      /* Feedback visuel immédiat */
      var thumb = btn.closest('.imgup-thumb--existing');
      if (thumb) { thumb.style.opacity = '0.35'; thumb.style.pointerEvents = 'none'; }
      existingCount = Math.max(0, existingCount - 1);
      updateCountBadge();

      form.submit();
    });
  });

})();
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\fadel\Desktop\carrent-pro\resources\views/admin/cars/edit.blade.php ENDPATH**/ ?>