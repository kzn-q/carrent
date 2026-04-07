<?php $__env->startSection('title', 'Accueil'); ?>

<?php $__env->startSection('content'); ?>


<section class="hero-section">

  
  <?php
    $firstCar   = $featuredCars->first();
    $heroSlides = $featuredCars->take(5)->map(function ($car) {
      return [
        'image'        => $car->image_url,
        'marque'       => $car->marque,
        'modele'       => $car->modele,
        'annee'        => $car->annee,
        'type'         => ucfirst($car->type),
        'prix'         => number_format($car->prix_par_jour),
        'places'       => $car->places,
        'carburant'    => ucfirst($car->carburant),
        'transmission' => ucfirst($car->transmission),
        'url'          => route('cars.show', $car),
      ];
    })->values()->toArray();
  ?>

  
  <?php if(count($heroSlides) > 0): ?>
  <div class="hero-bg-slider" id="hero-bg-slider">
    <?php $__currentLoopData = $heroSlides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $si => $sl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="hero-bg-slide<?php echo e($si === 0 ? ' active' : ''); ?>"
         style="background-image:url('<?php echo e($sl['image']); ?>')"></div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
  <?php endif; ?>

  
  <div class="hero-overlay"></div>

  <div class="container position-relative" style="z-index:3;">
    <div class="row align-items-center min-vh-75">

      
      <div class="col-lg-6 col-xl-5">
        <div class="hero-badge">
          <i class="bi bi-shield-check-fill"></i>
          Agence de location premium — Maroc
        </div>
        <h1 class="hero-title">
          Conduisez la <span class="highlight">voiture</span><br>
          de vos rêves dès aujourd'hui
        </h1>
        <p class="hero-subtitle">
          Flotte premium, prix transparents, service 5 étoiles.<br class="d-none d-sm-inline">
          Réservez en 2 minutes et partez l'esprit libre.
        </p>
        <div class="d-flex flex-wrap gap-3">
          <a href="<?php echo e(route('cars.index')); ?>" class="btn-primary-premium">
            <i class="bi bi-car-front-fill"></i> Voir nos voitures
          </a>
          <?php if(auth()->guard()->guest()): ?>
          <a href="<?php echo e(route('register')); ?>" class="btn-outline-premium">
            <i class="bi bi-person-plus"></i> Créer un compte
          </a>
          <?php else: ?>
          <a href="<?php echo e(route('client.dashboard')); ?>" class="btn-outline-premium">
            <i class="bi bi-calendar-check"></i> Mes réservations
          </a>
          <?php endif; ?>
        </div>
        <div class="hero-stats">
          <div class="hero-stat-item">
            <div class="hero-stat-number"><?php echo e($stats['total_cars']); ?>+</div>
            <div class="hero-stat-label">Véhicules</div>
          </div>
          <div class="hero-stat-item">
            <div class="hero-stat-number"><?php echo e($stats['marques']); ?>+</div>
            <div class="hero-stat-label">Marques</div>
          </div>
          <div class="hero-stat-item">
            <div class="hero-stat-number">24/7</div>
            <div class="hero-stat-label">Support</div>
          </div>
          <div class="hero-stat-item">
            <div class="hero-stat-number">5★</div>
            <div class="hero-stat-label">Note client</div>
          </div>
        </div>

        
        <?php if(count($heroSlides) > 1): ?>
        <div class="hero-mobile-dots" id="hero-mobile-dots">
          <?php $__currentLoopData = $heroSlides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $di => $ds): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <button class="hero-mobile-dot<?php echo e($di === 0 ? ' active' : ''); ?>"
            data-slide="<?php echo e($di); ?>" aria-label="Slide <?php echo e($di + 1); ?>"></button>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php endif; ?>
      </div>

      
      <?php if($firstCar): ?>
      <div class="col-lg-6 col-xl-7 d-none d-lg-flex justify-content-end align-items-center" style="z-index:3;">
        <div class="hero-visual">

          <div class="hero-car-showcase" id="hero-spotlight-card">
            <div class="hero-car-img">
              <img id="hero-spotlight-img"
                src="<?php echo e($firstCar->image_url); ?>"
                alt="<?php echo e($firstCar->nom_complet); ?>"
                onerror="this.onerror=null;this.src='<?php echo e(url('images/car-placeholder.svg')); ?>'">
              <div class="hero-car-type-badge" id="hero-spotlight-type"><?php echo e(ucfirst($firstCar->type)); ?></div>
            </div>
            <div class="hero-car-footer">
              <div style="flex:1;min-width:0;">
                <div class="hero-car-brand" id="hero-spotlight-brand"><?php echo e($firstCar->marque); ?></div>
                <div class="hero-car-title" id="hero-spotlight-name"><?php echo e($firstCar->modele); ?> <?php echo e($firstCar->annee); ?></div>
                <div class="hero-spotlight-specs-row" id="hero-spotlight-specs">
                  <span><i class="bi bi-people-fill"></i><?php echo e($firstCar->places); ?> pl.</span>
                  <span><i class="bi bi-fuel-pump-fill"></i><?php echo e(ucfirst($firstCar->carburant)); ?></span>
                </div>
              </div>
              <div class="hero-car-price-tag">
                <span class="hero-car-price-num" id="hero-spotlight-price"><?php echo e(number_format($firstCar->prix_par_jour)); ?></span>
                <span class="hero-car-price-per">MAD / jour</span>
                <a href="<?php echo e(route('cars.show', $firstCar)); ?>" id="hero-spotlight-url" class="hero-spotlight-book-btn">
                  Réserver <i class="bi bi-arrow-right-short"></i>
                </a>
              </div>
            </div>
          </div>

          <?php if(count($heroSlides) > 1): ?>
          <div class="hero-progress-lines" id="hero-progress-lines">
            <?php for($pi = 0; $pi < count($heroSlides); $pi++): ?>
            <div class="hero-progress-line<?php echo e($pi === 0 ? ' active' : ''); ?>">
              <div class="hero-progress-fill"></div>
            </div>
            <?php endfor; ?>
          </div>
          <?php endif; ?>

          <div class="hero-float-badge hero-float-badge--green">
            <i class="bi bi-check-circle"></i><?php echo e($stats['cars_dispo']); ?> disponibles
          </div>

        </div>
      </div>
      <?php endif; ?>

    </div>
  </div>

  <div class="hero-scroll-hint">
    <i class="bi bi-chevron-double-down"></i>
  </div>

</section>


<div class="metrics-strip">
  <div class="container">
    <div class="metrics-strip-inner">
      <div class="metrics-item">
        <i class="bi bi-car-front-fill"></i>
        <div>
          <div class="metrics-num"><?php echo e($stats['total_cars']); ?>+</div>
          <div class="metrics-label">Véhicules disponibles</div>
        </div>
      </div>
      <div class="metrics-divider"></div>
      <div class="metrics-item">
        <i class="bi bi-award-fill"></i>
        <div>
          <div class="metrics-num"><?php echo e($stats['marques']); ?>+</div>
          <div class="metrics-label">Marques premium</div>
        </div>
      </div>
      <div class="metrics-divider"></div>
      <div class="metrics-item">
        <i class="bi bi-star-fill"></i>
        <div>
          <div class="metrics-num">4.9/5</div>
          <div class="metrics-label">Satisfaction client</div>
        </div>
      </div>
      <div class="metrics-divider"></div>
      <div class="metrics-item">
        <i class="bi bi-headset"></i>
        <div>
          <div class="metrics-num">24/7</div>
          <div class="metrics-label">Assistance route</div>
        </div>
      </div>
    </div>
  </div>
</div>


<?php if(isset($offers) && $offers->count()): ?>
<section class="offers-section">
  <div class="container position-relative" style="z-index:2;">

    <div class="offers-header">
      <div>
        <?php if(isset($offersFeatured) && $offersFeatured): ?>
          <div class="section-tag"><i class="bi bi-lightning-fill me-1"></i>Sélection du moment</div>
          <h2 class="section-title">Offres <span class="text-accent">Spéciales</span></h2>
          <p class="section-subtitle" style="margin:0;">Véhicules premium mis en avant par notre équipe, disponibles dès aujourd'hui.</p>
        <?php else: ?>
          <div class="section-tag"><i class="bi bi-car-front-fill me-1"></i>Nos meilleurs véhicules</div>
          <h2 class="section-title">Sélection <span class="text-accent">Premium</span></h2>
          <p class="section-subtitle" style="margin:0;">Découvrez notre gamme de véhicules haut de gamme disponibles à la location.</p>
        <?php endif; ?>
      </div>
      <a href="<?php echo e(route('cars.index')); ?>" class="btn-ghost">
        Voir tout le catalogue <i class="bi bi-arrow-right ms-1"></i>
      </a>
    </div>

    <div class="row g-4">
      <?php $__currentLoopData = $offers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $car): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <div class="col-lg-4 col-md-6">
        <div class="offer-card">

          <div class="offer-card-img">
            <img src="<?php echo e($car->image_url); ?>"
                 alt="<?php echo e($car->nom_complet); ?>"
                 loading="lazy"
                 onerror="this.onerror=null;this.src='<?php echo e(url('images/car-placeholder.svg')); ?>'">
            <?php if(isset($offersFeatured) && $offersFeatured): ?>
              <div class="offer-badge"><i class="bi bi-star-fill"></i> Offre sélectionnée</div>
            <?php else: ?>
              <div class="offer-badge" style="background:linear-gradient(135deg,var(--primary),#6366f1);box-shadow:0 4px 12px rgba(26,86,219,.4);">
                <i class="bi bi-award-fill"></i> Top sélection
              </div>
            <?php endif; ?>
            <div class="offer-type"><?php echo e(ucfirst($car->type)); ?></div>
          </div>

          <div class="offer-card-body">
            <div class="offer-brand"><?php echo e($car->marque); ?></div>
            <h4 class="offer-name"><?php echo e($car->modele); ?> <?php echo e($car->annee); ?></h4>
            <div class="offer-specs">
              <span><i class="bi bi-people-fill"></i><?php echo e($car->places); ?> places</span>
              <span><i class="bi bi-fuel-pump-fill"></i><?php echo e(ucfirst($car->carburant)); ?></span>
              <span><i class="bi bi-gear-fill"></i><?php echo e(ucfirst($car->transmission)); ?></span>
            </div>
          </div>

          <div class="offer-card-footer">
            <div>
              <div class="offer-price-amount"><?php echo e(number_format($car->prix_par_jour)); ?> <span>MAD</span></div>
              <div class="offer-price-label">par jour · tout inclus</div>
            </div>
            <?php if(auth()->guard()->check()): ?>
              <?php if(auth()->user()->isClient()): ?>
                <a href="<?php echo e(route('reservation.create', $car)); ?>" class="offer-cta">
                  Réserver <i class="bi bi-arrow-right-short"></i>
                </a>
              <?php else: ?>
                <a href="<?php echo e(route('cars.show', $car)); ?>" class="offer-cta">
                  Voir détails <i class="bi bi-arrow-right-short"></i>
                </a>
              <?php endif; ?>
            <?php else: ?>
              <a href="<?php echo e(route('login')); ?>" class="offer-cta">
                Réserver <i class="bi bi-arrow-right-short"></i>
              </a>
            <?php endif; ?>
          </div>

        </div>
      </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <?php if(auth()->guard()->check()): ?>
      <?php if(auth()->user()->isAdmin() && (!isset($offersFeatured) || !$offersFeatured)): ?>
      <div class="text-center mt-4">
        <a href="<?php echo e(route('admin.cars.index')); ?>" style="font-size:.8rem;color:var(--gray-2);text-decoration:none;">
          <i class="bi bi-star me-1" style="color:var(--accent);"></i>
          Admin : cliquez ★ sur vos voitures pour les mettre en « Offres Spéciales »
        </a>
      </div>
      <?php endif; ?>
    <?php endif; ?>

  </div>
</section>
<?php endif; ?>


<?php if($featuredCars->count() >= 1): ?>
<section class="showcase-section">
  <div class="container position-relative" style="z-index:2;">

    <div class="showcase-header text-center">
      <div class="section-tag showcase-section-tag">Notre sélection</div>
      <h2 class="section-title showcase-section-title">Des véhicules d'exception</h2>
      <p class="showcase-section-sub">
        Une flotte premium, soigneusement entretenue et disponible dès maintenant pour votre prochaine aventure.
      </p>
    </div>

    <div class="row g-4 justify-content-center">
      <?php $__currentLoopData = $featuredCars->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $showcaseCar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <div class="col-lg-4 col-md-6">
        <div class="showcase-card">
          <div class="showcase-card-img">
            <img src="<?php echo e($showcaseCar->image_url); ?>" alt="<?php echo e($showcaseCar->nom_complet); ?>"
                 onerror="this.onerror=null;this.src='<?php echo e(url('images/car-placeholder.svg')); ?>'">
            <div class="showcase-card-type"><?php echo e(ucfirst($showcaseCar->type)); ?></div>
          </div>
          <div class="showcase-card-body">
            <div class="showcase-card-brand"><?php echo e($showcaseCar->marque); ?></div>
            <h5 class="showcase-card-name"><?php echo e($showcaseCar->modele); ?> <?php echo e($showcaseCar->annee); ?></h5>
            <div class="showcase-card-specs">
              <div class="showcase-card-spec"><i class="bi bi-people-fill"></i><?php echo e($showcaseCar->places); ?> pl.</div>
              <div class="showcase-card-spec"><i class="bi bi-fuel-pump-fill"></i><?php echo e(ucfirst($showcaseCar->carburant)); ?></div>
              <div class="showcase-card-spec"><i class="bi bi-gear-fill"></i><?php echo e(ucfirst($showcaseCar->transmission)); ?></div>
            </div>
          </div>
          <div class="showcase-card-footer">
            <div class="showcase-price">
              <span class="showcase-price-amount"><?php echo e(number_format($showcaseCar->prix_par_jour)); ?></span>
              <span class="showcase-price-per">MAD/jour</span>
            </div>
            <a href="<?php echo e(route('cars.show', $showcaseCar)); ?>" class="showcase-btn">
              Voir <i class="bi bi-arrow-right"></i>
            </a>
          </div>
        </div>
      </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="text-center mt-5">
      <a href="<?php echo e(route('cars.index')); ?>" class="btn-outline-premium">
        <i class="bi bi-grid-3x3-gap-fill me-2"></i>Voir tout le catalogue
      </a>
    </div>

  </div>
</section>
<?php endif; ?>


<section class="home-section home-section--white">
  <div class="container">
    <div class="text-center mb-60">
      <div class="section-tag">Pourquoi nous choisir</div>
      <h2 class="section-title">L'expérience CarRent Pro</h2>
      <p class="section-subtitle">Technologie, confort et excellence — tout ce qu'il faut pour une location sans stress, du premier clic jusqu'au retour des clés.</p>
    </div>
    <div class="row g-4 mt-4">
      <div class="col-lg-3 col-md-6">
        <div class="feature-card" data-num="01">
          <div class="feature-icon feature-icon--blue"><i class="bi bi-shield-check-fill"></i></div>
          <h5 class="feature-title">100% Sécurisé</h5>
          <p class="feature-desc">Tous nos véhicules sont assurés tous risques. Vous partez serein, nous gérons le reste.</p>
        </div>
      </div>
      <div class="col-lg-3 col-md-6">
        <div class="feature-card" data-num="02">
          <div class="feature-icon feature-icon--amber"><i class="bi bi-lightning-charge-fill"></i></div>
          <h5 class="feature-title">Réservation rapide</h5>
          <p class="feature-desc">Réservez en moins de 2 minutes. Confirmation immédiate, aucune paperasse inutile.</p>
        </div>
      </div>
      <div class="col-lg-3 col-md-6">
        <div class="feature-card" data-num="03">
          <div class="feature-icon feature-icon--green"><i class="bi bi-geo-alt-fill"></i></div>
          <h5 class="feature-title">Livraison partout</h5>
          <p class="feature-desc">Nous livrons la voiture à l'aéroport, à votre hôtel ou à toute adresse de votre choix.</p>
        </div>
      </div>
      <div class="col-lg-3 col-md-6">
        <div class="feature-card" data-num="04">
          <div class="feature-icon feature-icon--red"><i class="bi bi-headset"></i></div>
          <h5 class="feature-title">Support 24/7</h5>
          <p class="feature-desc">Notre équipe est disponible 24h/24 pour vous assister en cas de besoin sur la route.</p>
        </div>
      </div>
    </div>
  </div>
</section>


<section class="home-section home-section--gray" id="voitures">
  <div class="container">
    <div class="d-flex align-items-end justify-content-between mb-5 flex-wrap gap-3">
      <div>
        <div class="section-tag">Notre flotte</div>
        <h2 class="section-title mb-0">Voitures populaires</h2>
      </div>
      <a href="<?php echo e(route('cars.index')); ?>" class="btn-primary-premium btn-primary-sm">
        Voir tout le catalogue <i class="bi bi-arrow-right ms-1"></i>
      </a>
    </div>
    <div class="row g-4 stats-section">
      <?php $__empty_1 = true; $__currentLoopData = $featuredCars; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $car): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <div class="col-lg-4 col-md-6">
        <div class="car-card">
          <div class="car-card-img-wrap">
            <img src="<?php echo e($car->image_url); ?>" alt="<?php echo e($car->nom_complet); ?>"
                 onerror="this.onerror=null;this.src='<?php echo e(url('images/car-placeholder.svg')); ?>'" loading="lazy">
            <div class="car-card-badge"><?php echo $car->statut_badge; ?></div>
            <div class="car-card-type"><?php echo e(ucfirst($car->type)); ?></div>
          </div>
          <div class="car-card-body">
            <div class="car-card-brand"><?php echo e($car->marque); ?></div>
            <h5 class="car-card-name"><?php echo e($car->modele); ?> <?php echo e($car->annee); ?></h5>
            <div class="car-specs">
              <div class="car-spec-item"><i class="bi bi-people-fill"></i><?php echo e($car->places); ?> places</div>
              <div class="car-spec-item"><i class="bi bi-fuel-pump-fill"></i><?php echo e(ucfirst($car->carburant)); ?></div>
              <div class="car-spec-item"><i class="bi bi-gear-fill"></i><?php echo e(ucfirst($car->transmission)); ?></div>
              <div class="car-spec-item"><i class="bi bi-calendar3"></i><?php echo e($car->annee); ?></div>
            </div>
          </div>
          <div class="car-card-footer">
            <div class="car-price">
              <span class="car-price-amount"><?php echo e(number_format($car->prix_par_jour)); ?></span>
              <span class="car-price-per">MAD/jour</span>
            </div>
            <div class="d-flex gap-2">
              <a href="<?php echo e(route('cars.show', $car)); ?>" class="btn-card-ghost">Détails</a>
              <?php if($car->isDisponible()): ?>
              <a href="<?php echo e(route('reservation.create', $car)); ?>" class="btn-card-primary">Réserver</a>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <div class="col-12 text-center py-5">
        <i class="bi bi-car-front" style="font-size:3rem;color:var(--gray-3);"></i>
        <p class="mt-3 text-muted">Aucune voiture disponible pour le moment.</p>
      </div>
      <?php endif; ?>
    </div>
  </div>
</section>


<section class="home-section home-section--white">
  <div class="container">
    <div class="text-center mb-5">
      <div class="section-tag">Simple et rapide</div>
      <h2 class="section-title">Comment ça marche ?</h2>
      <p class="section-subtitle mt-2">De la recherche à la route, en quatre étapes claires.</p>
    </div>
    <div class="row g-4 mt-2">
      <?php $__currentLoopData = [
        ['01','bi-search','Choisissez votre voiture','Parcourez notre catalogue et filtrez selon vos besoins : type, budget, transmission...','var(--primary)','#1a56db'],
        ['02','bi-calendar-check','Réservez en ligne','Sélectionnez vos dates, renseignez le lieu de prise en charge. Confirmation en quelques secondes.','var(--accent)','#f59e0b'],
        ['03','bi-car-front-fill','Récupérez le véhicule','Présentez-vous au point de rendez-vous. La voiture est prête, propre et plein fait.','var(--success)','#10b981'],
        ['04','bi-star-fill','Profitez du voyage','Conduisez en toute sérénité. Notre support est disponible 24h/24 si besoin.','var(--danger)','#ef4444'],
      ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$num,$icon,$title,$desc,$color,$hex]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <div class="col-lg-3 col-md-6">
        <div class="process-step">
          <div class="process-icon-wrap" style="background:<?php echo e($hex); ?>18;">
            <i class="bi <?php echo e($icon); ?>" style="font-size:1.85rem;color:<?php echo e($color); ?>;"></i>
            <span class="process-step-num" style="background:<?php echo e($color); ?>;"><?php echo e($num); ?></span>
          </div>
          <h5 class="process-step-title"><?php echo e($title); ?></h5>
          <p class="process-step-desc"><?php echo e($desc); ?></p>
        </div>
      </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
  </div>
</section>


<section class="home-section home-section--gray">
  <div class="container">
    <div class="text-center mb-5">
      <div class="section-tag">Témoignages</div>
      <h2 class="section-title">Ils nous font confiance</h2>
      <p class="section-subtitle mt-2">Des centaines de clients satisfaits chaque mois. Voici ce qu'ils disent de leur expérience.</p>
    </div>
    <div class="row g-4">
      <?php $__currentLoopData = [
        ['Youssef B.','Client fidèle','Service impeccable ! J\'ai loué une BMW Série 3 pour un week-end à Marrakech. La voiture était parfaite, propre et bien entretenue. Je recommande vivement.',5,'#1a56db'],
        ['Fatima Z.','Cliente depuis 2023','Réservation ultra rapide, livraison à l\'aéroport ponctuelle. L\'équipe est professionnelle et très arrangeante. CarRent Pro, c\'est mon choix numéro 1 !',5,'#10b981'],
        ['Karim A.','Voyageur d\'affaires','Pour mes déplacements professionnels, je fais toujours appel à CarRent Pro. Flotte moderne, prix compétitifs et support réactif. Parfait.',5,'#f59e0b'],
      ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$name,$role,$text,$stars,$avatarColor]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <div class="col-lg-4">
        <div class="testimonial-card">
          <div class="testimonial-stars">
            <?php for($i = 0; $i < $stars; $i++): ?> <i class="bi bi-star-fill"></i> <?php endfor; ?>
          </div>
          <p class="testimonial-text">"<?php echo e($text); ?>"</p>
          <div class="testimonial-author">
            <div class="testimonial-avatar" style="background:<?php echo e($avatarColor); ?>;"><?php echo e(substr($name,0,1)); ?></div>
            <div>
              <div class="testimonial-author-name"><?php echo e($name); ?></div>
              <div class="testimonial-author-info"><?php echo e($role); ?></div>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
  </div>
</section>


<section class="home-section home-section--white">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="text-center mb-5">
          <div class="section-tag">FAQ</div>
          <h2 class="section-title">Questions fréquentes</h2>
        </div>
        <?php $__currentLoopData = [
          ['Quels documents sont nécessaires pour louer une voiture ?','Vous devez présenter une pièce d\'identité valide (CIN ou passeport), un permis de conduire en cours de validité et une carte de crédit au nom du locataire.'],
          ['Puis-je annuler ma réservation ?','Oui, vous pouvez annuler jusqu\'à 24h avant la date de prise en charge depuis votre espace client. Au-delà, des frais peuvent s\'appliquer.'],
          ['L\'assurance est-elle incluse ?','Oui, tous nos véhicules sont couverts par une assurance tous risques. Une franchise réduite est disponible en option.'],
          ['Puis-je conduire la voiture hors du Maroc ?','La location est valable uniquement sur le territoire marocain, sauf accord préalable spécifique avec notre équipe.'],
          ['Y a-t-il un kilométrage limité ?','La plupart de nos offres incluent un kilométrage illimité. Vérifiez les conditions spécifiques lors de votre réservation.'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$q,$a]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="faq-item">
          <div class="faq-question"><?php echo e($q); ?><i class="bi bi-chevron-down"></i></div>
          <div class="faq-answer"><?php echo e($a); ?></div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </div>
  </div>
</section>


<section class="home-cta-section">
  <div class="container text-center">
    <div class="section-tag home-cta-tag">Prêt à partir ?</div>
    <h2 class="home-cta-title">Votre prochaine aventure commence ici</h2>
    <p class="home-cta-subtitle">
      Rejoignez des centaines de clients qui nous font confiance chaque mois.<br class="d-none d-md-inline">
      Réservez en 2 minutes, roulez l'esprit libre.
    </p>
    <div class="d-flex justify-content-center gap-3 flex-wrap">
      <a href="<?php echo e(route('cars.index')); ?>" class="btn-cta-primary">
        <i class="bi bi-car-front-fill"></i> Explorer le catalogue
      </a>
      <?php if(auth()->guard()->guest()): ?>
      <a href="<?php echo e(route('register')); ?>" class="btn-cta-outline">
        <i class="bi bi-person-plus"></i> Créer un compte gratuit
      </a>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
/* ════════════════════════════════════════════════
   HERO — Unified slider: background + spotlight card + progress lines
════════════════════════════════════════════════ */
(function () {
  var slides  = <?php echo json_encode($heroSlides ?? [], 15, 512) ?>;
  if (!slides.length) return;

  var SLIDE_MS  = 5500;
  var CARD_FADE = 360;
  var idx       = 0;

  var bgSlides   = document.querySelectorAll('#hero-bg-slider .hero-bg-slide');
  var progLines  = document.querySelectorAll('#hero-progress-lines .hero-progress-line');
  var mobileDots = document.querySelectorAll('#hero-mobile-dots .hero-mobile-dot');
  var spotImg   = document.getElementById('hero-spotlight-img');
  var spotType  = document.getElementById('hero-spotlight-type');
  var spotBrand = document.getElementById('hero-spotlight-brand');
  var spotName  = document.getElementById('hero-spotlight-name');
  var spotSpecs = document.getElementById('hero-spotlight-specs');
  var spotPrice = document.getElementById('hero-spotlight-price');
  var spotUrl   = document.getElementById('hero-spotlight-url');

  function fillProgress(line) {
    if (!line) return;
    var f = line.querySelector('.hero-progress-fill');
    if (!f) return;
    f.style.transition = 'none';
    f.style.width = '0%';
    f.offsetWidth;
    f.style.transition = 'width ' + SLIDE_MS + 'ms linear';
    f.style.width = '100%';
  }
  function emptyProgress(line) {
    if (!line) return;
    var f = line.querySelector('.hero-progress-fill');
    if (f) { f.style.transition = 'none'; f.style.width = '0%'; }
  }
  function doneProgress(line) {
    if (!line) return;
    var f = line.querySelector('.hero-progress-fill');
    if (f) { f.style.transition = 'none'; f.style.width = '100%'; }
  }

  function goTo(next) {
    idx = ((next % slides.length) + slides.length) % slides.length;
    var car = slides[idx];

    bgSlides.forEach(function (s, i) { s.classList.toggle('active', i === idx); });

    mobileDots.forEach(function (dot, i) { dot.classList.toggle('active', i === idx); });

    progLines.forEach(function (line, i) {
      line.classList.toggle('active', i === idx);
      if (i < idx)      doneProgress(line);
      else if (i > idx) emptyProgress(line);
    });
    fillProgress(progLines[idx]);

    if (spotImg) {
      spotImg.style.opacity = '0';
      setTimeout(function () {
        spotImg.src = car.image;
        spotImg.style.opacity = '1';
      }, CARD_FADE);
    }
    if (spotType)  spotType.textContent  = car.type;
    if (spotBrand) spotBrand.textContent = car.marque;
    if (spotName)  spotName.textContent  = car.modele + ' ' + car.annee;
    if (spotPrice) spotPrice.textContent = car.prix;
    if (spotSpecs) spotSpecs.innerHTML   =
      '<span><i class="bi bi-people-fill"></i>' + car.places + ' pl.</span>' +
      '<span><i class="bi bi-fuel-pump-fill"></i>' + car.carburant + '</span>';
    if (spotUrl) spotUrl.setAttribute('href', car.url);
  }

  fillProgress(progLines[0]);
  var timer = setInterval(function () { goTo(idx + 1); }, SLIDE_MS);

  progLines.forEach(function (line, i) {
    line.addEventListener('click', function () {
      clearInterval(timer);
      goTo(i);
      timer = setInterval(function () { goTo(idx + 1); }, SLIDE_MS);
    });
  });

  mobileDots.forEach(function (dot, i) {
    dot.addEventListener('click', function () {
      clearInterval(timer);
      goTo(i);
      timer = setInterval(function () { goTo(idx + 1); }, SLIDE_MS);
    });
  });

  var card = document.getElementById('hero-spotlight-card');
  if (card) {
    card.addEventListener('mouseenter', function () { clearInterval(timer); });
    card.addEventListener('mouseleave', function () {
      timer = setInterval(function () { goTo(idx + 1); }, SLIDE_MS);
    });
  }
})();

/* ── FAQ accordion ── */
document.querySelectorAll('.faq-question').forEach(function (q) {
  q.addEventListener('click', function () {
    var answer = this.nextElementSibling;
    var isOpen = this.classList.contains('open');
    document.querySelectorAll('.faq-question.open').forEach(function (openQ) {
      openQ.classList.remove('open');
      openQ.nextElementSibling.classList.remove('open');
    });
    if (!isOpen) { this.classList.add('open'); answer.classList.add('open'); }
  });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\fadel\Desktop\carrent-pro\resources\views/home.blade.php ENDPATH**/ ?>