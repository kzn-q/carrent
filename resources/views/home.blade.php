@extends('layouts.app')
@section('title', 'Accueil')

@section('content')

{{-- ════════════════════════════════════════════════
     HERO — Premium background image slider
════════════════════════════════════════════════ --}}
<section class="hero-section">

  {{-- ── Build slide data ── --}}
  @php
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
  @endphp

  {{-- ── Full-bleed background slides ── --}}
  @if(count($heroSlides) > 0)
  <div class="hero-bg-slider" id="hero-bg-slider">
    @foreach($heroSlides as $si => $sl)
    <div class="hero-bg-slide{{ $si === 0 ? ' active' : '' }}"
         style="background-image:url('{{ $sl['image'] }}')"></div>
    @endforeach
  </div>
  @endif

  {{-- ── Gradient overlay ── --}}
  <div class="hero-overlay"></div>

  <div class="container position-relative" style="z-index:3;">
    <div class="row align-items-center min-vh-75">

      {{-- LEFT: text --}}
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
          <a href="{{ route('cars.index') }}" class="btn-primary-premium">
            <i class="bi bi-car-front-fill"></i> Voir nos voitures
          </a>
          @guest
          <a href="{{ route('register') }}" class="btn-outline-premium">
            <i class="bi bi-person-plus"></i> Créer un compte
          </a>
          @else
          <a href="{{ route('client.dashboard') }}" class="btn-outline-premium">
            <i class="bi bi-calendar-check"></i> Mes réservations
          </a>
          @endguest
        </div>
        <div class="hero-stats">
          <div class="hero-stat-item">
            <div class="hero-stat-number">{{ $stats['total_cars'] }}+</div>
            <div class="hero-stat-label">Véhicules</div>
          </div>
          <div class="hero-stat-item">
            <div class="hero-stat-number">{{ $stats['marques'] }}+</div>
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

        {{-- Mobile-only slide dots --}}
        @if(count($heroSlides) > 1)
        <div class="hero-mobile-dots" id="hero-mobile-dots">
          @foreach($heroSlides as $di => $ds)
          <button class="hero-mobile-dot{{ $di === 0 ? ' active' : '' }}"
            data-slide="{{ $di }}" aria-label="Slide {{ $di + 1 }}"></button>
          @endforeach
        </div>
        @endif
      </div>

      {{-- RIGHT: spotlight card (desktop) --}}
      @if($firstCar)
      <div class="col-lg-6 col-xl-7 d-none d-lg-flex justify-content-end align-items-center" style="z-index:3;">
        <div class="hero-visual">

          <div class="hero-car-showcase" id="hero-spotlight-card">
            <div class="hero-car-img">
              <img id="hero-spotlight-img"
                src="{{ $firstCar->image_url }}"
                alt="{{ $firstCar->nom_complet }}"
                onerror="this.onerror=null;this.src='{{ url('images/car-placeholder.svg') }}'">
              <div class="hero-car-type-badge" id="hero-spotlight-type">{{ ucfirst($firstCar->type) }}</div>
            </div>
            <div class="hero-car-footer">
              <div style="flex:1;min-width:0;">
                <div class="hero-car-brand" id="hero-spotlight-brand">{{ $firstCar->marque }}</div>
                <div class="hero-car-title" id="hero-spotlight-name">{{ $firstCar->modele }} {{ $firstCar->annee }}</div>
                <div class="hero-spotlight-specs-row" id="hero-spotlight-specs">
                  <span><i class="bi bi-people-fill"></i>{{ $firstCar->places }} pl.</span>
                  <span><i class="bi bi-fuel-pump-fill"></i>{{ ucfirst($firstCar->carburant) }}</span>
                </div>
              </div>
              <div class="hero-car-price-tag">
                <span class="hero-car-price-num" id="hero-spotlight-price">{{ number_format($firstCar->prix_par_jour) }}</span>
                <span class="hero-car-price-per">MAD / jour</span>
                <a href="{{ route('cars.show', $firstCar) }}" id="hero-spotlight-url" class="hero-spotlight-book-btn">
                  Réserver <i class="bi bi-arrow-right-short"></i>
                </a>
              </div>
            </div>
          </div>

          @if(count($heroSlides) > 1)
          <div class="hero-progress-lines" id="hero-progress-lines">
            @for($pi = 0; $pi < count($heroSlides); $pi++)
            <div class="hero-progress-line{{ $pi === 0 ? ' active' : '' }}">
              <div class="hero-progress-fill"></div>
            </div>
            @endfor
          </div>
          @endif

          <div class="hero-float-badge hero-float-badge--green">
            <i class="bi bi-check-circle"></i>{{ $stats['cars_dispo'] }} disponibles
          </div>

        </div>
      </div>
      @endif

    </div>
  </div>

  <div class="hero-scroll-hint">
    <i class="bi bi-chevron-double-down"></i>
  </div>

</section>

{{-- ════════════════════════════════════════════════
     METRICS STRIP
════════════════════════════════════════════════ --}}
<div class="metrics-strip">
  <div class="container">
    <div class="metrics-strip-inner">
      <div class="metrics-item">
        <i class="bi bi-car-front-fill"></i>
        <div>
          <div class="metrics-num">{{ $stats['total_cars'] }}+</div>
          <div class="metrics-label">Véhicules disponibles</div>
        </div>
      </div>
      <div class="metrics-divider"></div>
      <div class="metrics-item">
        <i class="bi bi-award-fill"></i>
        <div>
          <div class="metrics-num">{{ $stats['marques'] }}+</div>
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

{{-- ════════════════════════════════════════════════
     OFFRES SPÉCIALES — Véhicules mis en avant
════════════════════════════════════════════════ --}}
@if(isset($offers) && $offers->count())
<section class="offers-section">
  <div class="container position-relative" style="z-index:2;">

    <div class="offers-header">
      <div>
        @if(isset($offersFeatured) && $offersFeatured)
          <div class="section-tag"><i class="bi bi-lightning-fill me-1"></i>Sélection du moment</div>
          <h2 class="section-title">Offres <span class="text-accent">Spéciales</span></h2>
          <p class="section-subtitle" style="margin:0;">Véhicules premium mis en avant par notre équipe, disponibles dès aujourd'hui.</p>
        @else
          <div class="section-tag"><i class="bi bi-car-front-fill me-1"></i>Nos meilleurs véhicules</div>
          <h2 class="section-title">Sélection <span class="text-accent">Premium</span></h2>
          <p class="section-subtitle" style="margin:0;">Découvrez notre gamme de véhicules haut de gamme disponibles à la location.</p>
        @endif
      </div>
      <a href="{{ route('cars.index') }}" class="btn-ghost">
        Voir tout le catalogue <i class="bi bi-arrow-right ms-1"></i>
      </a>
    </div>

    <div class="row g-4">
      @foreach($offers as $car)
      <div class="col-lg-4 col-md-6">
        <div class="offer-card">

          <div class="offer-card-img">
            <img src="{{ $car->image_url }}"
                 alt="{{ $car->nom_complet }}"
                 loading="lazy"
                 onerror="this.onerror=null;this.src='{{ url('images/car-placeholder.svg') }}'">
            @if(isset($offersFeatured) && $offersFeatured)
              <div class="offer-badge"><i class="bi bi-star-fill"></i> Offre sélectionnée</div>
            @else
              <div class="offer-badge" style="background:linear-gradient(135deg,var(--primary),#6366f1);box-shadow:0 4px 12px rgba(26,86,219,.4);">
                <i class="bi bi-award-fill"></i> Top sélection
              </div>
            @endif
            <div class="offer-type">{{ ucfirst($car->type) }}</div>
          </div>

          <div class="offer-card-body">
            <div class="offer-brand">{{ $car->marque }}</div>
            <h4 class="offer-name">{{ $car->modele }} {{ $car->annee }}</h4>
            <div class="offer-specs">
              <span><i class="bi bi-people-fill"></i>{{ $car->places }} places</span>
              <span><i class="bi bi-fuel-pump-fill"></i>{{ ucfirst($car->carburant) }}</span>
              <span><i class="bi bi-gear-fill"></i>{{ ucfirst($car->transmission) }}</span>
            </div>
          </div>

          <div class="offer-card-footer">
            <div>
              <div class="offer-price-amount">{{ number_format($car->prix_par_jour) }} <span>MAD</span></div>
              <div class="offer-price-label">par jour · tout inclus</div>
            </div>
            @auth
              @if(auth()->user()->isClient())
                <a href="{{ route('reservation.create', $car) }}" class="offer-cta">
                  Réserver <i class="bi bi-arrow-right-short"></i>
                </a>
              @else
                <a href="{{ route('cars.show', $car) }}" class="offer-cta">
                  Voir détails <i class="bi bi-arrow-right-short"></i>
                </a>
              @endif
            @else
              <a href="{{ route('login') }}" class="offer-cta">
                Réserver <i class="bi bi-arrow-right-short"></i>
              </a>
            @endauth
          </div>

        </div>
      </div>
      @endforeach
    </div>

    {{-- Admin hint: shown only to admin users to nudge starring cars --}}
    @auth
      @if(auth()->user()->isAdmin() && (!isset($offersFeatured) || !$offersFeatured))
      <div class="text-center mt-4">
        <a href="{{ route('admin.cars.index') }}" style="font-size:.8rem;color:var(--gray-2);text-decoration:none;">
          <i class="bi bi-star me-1" style="color:var(--accent);"></i>
          Admin : cliquez ★ sur vos voitures pour les mettre en « Offres Spéciales »
        </a>
      </div>
      @endif
    @endauth

  </div>
</section>
@endif

{{-- ════════════════════════════════════════════════
     SHOWCASE — 3 voitures premium (dark section)
════════════════════════════════════════════════ --}}
@if($featuredCars->count() >= 1)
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
      @foreach($featuredCars->take(3) as $showcaseCar)
      <div class="col-lg-4 col-md-6">
        <div class="showcase-card">
          <div class="showcase-card-img">
            <img src="{{ $showcaseCar->image_url }}" alt="{{ $showcaseCar->nom_complet }}"
                 onerror="this.onerror=null;this.src='{{ url('images/car-placeholder.svg') }}'">
            <div class="showcase-card-type">{{ ucfirst($showcaseCar->type) }}</div>
          </div>
          <div class="showcase-card-body">
            <div class="showcase-card-brand">{{ $showcaseCar->marque }}</div>
            <h5 class="showcase-card-name">{{ $showcaseCar->modele }} {{ $showcaseCar->annee }}</h5>
            <div class="showcase-card-specs">
              <div class="showcase-card-spec"><i class="bi bi-people-fill"></i>{{ $showcaseCar->places }} pl.</div>
              <div class="showcase-card-spec"><i class="bi bi-fuel-pump-fill"></i>{{ ucfirst($showcaseCar->carburant) }}</div>
              <div class="showcase-card-spec"><i class="bi bi-gear-fill"></i>{{ ucfirst($showcaseCar->transmission) }}</div>
            </div>
          </div>
          <div class="showcase-card-footer">
            <div class="showcase-price">
              <span class="showcase-price-amount">{{ number_format($showcaseCar->prix_par_jour) }}</span>
              <span class="showcase-price-per">MAD/jour</span>
            </div>
            <a href="{{ route('cars.show', $showcaseCar) }}" class="showcase-btn">
              Voir <i class="bi bi-arrow-right"></i>
            </a>
          </div>
        </div>
      </div>
      @endforeach
    </div>

    <div class="text-center mt-5">
      <a href="{{ route('cars.index') }}" class="btn-outline-premium">
        <i class="bi bi-grid-3x3-gap-fill me-2"></i>Voir tout le catalogue
      </a>
    </div>

  </div>
</section>
@endif

{{-- ════════════════════════════════════════════════
     FEATURES
════════════════════════════════════════════════ --}}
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

{{-- ════════════════════════════════════════════════
     FEATURED CARS
════════════════════════════════════════════════ --}}
<section class="home-section home-section--gray" id="voitures">
  <div class="container">
    <div class="d-flex align-items-end justify-content-between mb-5 flex-wrap gap-3">
      <div>
        <div class="section-tag">Notre flotte</div>
        <h2 class="section-title mb-0">Voitures populaires</h2>
      </div>
      <a href="{{ route('cars.index') }}" class="btn-primary-premium btn-primary-sm">
        Voir tout le catalogue <i class="bi bi-arrow-right ms-1"></i>
      </a>
    </div>
    <div class="row g-4 stats-section">
      @forelse($featuredCars as $car)
      <div class="col-lg-4 col-md-6">
        <div class="car-card">
          <div class="car-card-img-wrap">
            <img src="{{ $car->image_url }}" alt="{{ $car->nom_complet }}"
                 onerror="this.onerror=null;this.src='{{ url('images/car-placeholder.svg') }}'" loading="lazy">
            <div class="car-card-badge">{!! $car->statut_badge !!}</div>
            <div class="car-card-type">{{ ucfirst($car->type) }}</div>
          </div>
          <div class="car-card-body">
            <div class="car-card-brand">{{ $car->marque }}</div>
            <h5 class="car-card-name">{{ $car->modele }} {{ $car->annee }}</h5>
            <div class="car-specs">
              <div class="car-spec-item"><i class="bi bi-people-fill"></i>{{ $car->places }} places</div>
              <div class="car-spec-item"><i class="bi bi-fuel-pump-fill"></i>{{ ucfirst($car->carburant) }}</div>
              <div class="car-spec-item"><i class="bi bi-gear-fill"></i>{{ ucfirst($car->transmission) }}</div>
              <div class="car-spec-item"><i class="bi bi-calendar3"></i>{{ $car->annee }}</div>
            </div>
          </div>
          <div class="car-card-footer">
            <div class="car-price">
              <span class="car-price-amount">{{ number_format($car->prix_par_jour) }}</span>
              <span class="car-price-per">MAD/jour</span>
            </div>
            <div class="d-flex gap-2">
              <a href="{{ route('cars.show', $car) }}" class="btn-card-ghost">Détails</a>
              @if($car->isDisponible())
              <a href="{{ route('reservation.create', $car) }}" class="btn-card-primary">Réserver</a>
              @endif
            </div>
          </div>
        </div>
      </div>
      @empty
      <div class="col-12 text-center py-5">
        <i class="bi bi-car-front" style="font-size:3rem;color:var(--gray-3);"></i>
        <p class="mt-3 text-muted">Aucune voiture disponible pour le moment.</p>
      </div>
      @endforelse
    </div>
  </div>
</section>

{{-- ════════════════════════════════════════════════
     PROCESS
════════════════════════════════════════════════ --}}
<section class="home-section home-section--white">
  <div class="container">
    <div class="text-center mb-5">
      <div class="section-tag">Simple et rapide</div>
      <h2 class="section-title">Comment ça marche ?</h2>
      <p class="section-subtitle mt-2">De la recherche à la route, en quatre étapes claires.</p>
    </div>
    <div class="row g-4 mt-2">
      @foreach([
        ['01','bi-search','Choisissez votre voiture','Parcourez notre catalogue et filtrez selon vos besoins : type, budget, transmission...','var(--primary)','#1a56db'],
        ['02','bi-calendar-check','Réservez en ligne','Sélectionnez vos dates, renseignez le lieu de prise en charge. Confirmation en quelques secondes.','var(--accent)','#f59e0b'],
        ['03','bi-car-front-fill','Récupérez le véhicule','Présentez-vous au point de rendez-vous. La voiture est prête, propre et plein fait.','var(--success)','#10b981'],
        ['04','bi-star-fill','Profitez du voyage','Conduisez en toute sérénité. Notre support est disponible 24h/24 si besoin.','var(--danger)','#ef4444'],
      ] as [$num,$icon,$title,$desc,$color,$hex])
      <div class="col-lg-3 col-md-6">
        <div class="process-step">
          <div class="process-icon-wrap" style="background:{{ $hex }}18;">
            <i class="bi {{ $icon }}" style="font-size:1.85rem;color:{{ $color }};"></i>
            <span class="process-step-num" style="background:{{ $color }};">{{ $num }}</span>
          </div>
          <h5 class="process-step-title">{{ $title }}</h5>
          <p class="process-step-desc">{{ $desc }}</p>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- ════════════════════════════════════════════════
     TESTIMONIALS
════════════════════════════════════════════════ --}}
<section class="home-section home-section--gray">
  <div class="container">
    <div class="text-center mb-5">
      <div class="section-tag">Témoignages</div>
      <h2 class="section-title">Ils nous font confiance</h2>
      <p class="section-subtitle mt-2">Des centaines de clients satisfaits chaque mois. Voici ce qu'ils disent de leur expérience.</p>
    </div>
    <div class="row g-4">
      @foreach([
        ['Youssef B.','Client fidèle','Service impeccable ! J\'ai loué une BMW Série 3 pour un week-end à Marrakech. La voiture était parfaite, propre et bien entretenue. Je recommande vivement.',5,'#1a56db'],
        ['Fatima Z.','Cliente depuis 2023','Réservation ultra rapide, livraison à l\'aéroport ponctuelle. L\'équipe est professionnelle et très arrangeante. CarRent Pro, c\'est mon choix numéro 1 !',5,'#10b981'],
        ['Karim A.','Voyageur d\'affaires','Pour mes déplacements professionnels, je fais toujours appel à CarRent Pro. Flotte moderne, prix compétitifs et support réactif. Parfait.',5,'#f59e0b'],
      ] as [$name,$role,$text,$stars,$avatarColor])
      <div class="col-lg-4">
        <div class="testimonial-card">
          <div class="testimonial-stars">
            @for($i = 0; $i < $stars; $i++) <i class="bi bi-star-fill"></i> @endfor
          </div>
          <p class="testimonial-text">"{{ $text }}"</p>
          <div class="testimonial-author">
            <div class="testimonial-avatar" style="background:{{ $avatarColor }};">{{ substr($name,0,1) }}</div>
            <div>
              <div class="testimonial-author-name">{{ $name }}</div>
              <div class="testimonial-author-info">{{ $role }}</div>
            </div>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- ════════════════════════════════════════════════
     FAQ
════════════════════════════════════════════════ --}}
<section class="home-section home-section--white">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="text-center mb-5">
          <div class="section-tag">FAQ</div>
          <h2 class="section-title">Questions fréquentes</h2>
        </div>
        @foreach([
          ['Quels documents sont nécessaires pour louer une voiture ?','Vous devez présenter une pièce d\'identité valide (CIN ou passeport), un permis de conduire en cours de validité et une carte de crédit au nom du locataire.'],
          ['Puis-je annuler ma réservation ?','Oui, vous pouvez annuler jusqu\'à 24h avant la date de prise en charge depuis votre espace client. Au-delà, des frais peuvent s\'appliquer.'],
          ['L\'assurance est-elle incluse ?','Oui, tous nos véhicules sont couverts par une assurance tous risques. Une franchise réduite est disponible en option.'],
          ['Puis-je conduire la voiture hors du Maroc ?','La location est valable uniquement sur le territoire marocain, sauf accord préalable spécifique avec notre équipe.'],
          ['Y a-t-il un kilométrage limité ?','La plupart de nos offres incluent un kilométrage illimité. Vérifiez les conditions spécifiques lors de votre réservation.'],
        ] as [$q,$a])
        <div class="faq-item">
          <div class="faq-question">{{ $q }}<i class="bi bi-chevron-down"></i></div>
          <div class="faq-answer">{{ $a }}</div>
        </div>
        @endforeach
      </div>
    </div>
  </div>
</section>

{{-- ════════════════════════════════════════════════
     CTA
════════════════════════════════════════════════ --}}
<section class="home-cta-section">
  <div class="container text-center">
    <div class="section-tag home-cta-tag">Prêt à partir ?</div>
    <h2 class="home-cta-title">Votre prochaine aventure commence ici</h2>
    <p class="home-cta-subtitle">
      Rejoignez des centaines de clients qui nous font confiance chaque mois.<br class="d-none d-md-inline">
      Réservez en 2 minutes, roulez l'esprit libre.
    </p>
    <div class="d-flex justify-content-center gap-3 flex-wrap">
      <a href="{{ route('cars.index') }}" class="btn-cta-primary">
        <i class="bi bi-car-front-fill"></i> Explorer le catalogue
      </a>
      @guest
      <a href="{{ route('register') }}" class="btn-cta-outline">
        <i class="bi bi-person-plus"></i> Créer un compte gratuit
      </a>
      @endguest
    </div>
  </div>
</section>

@endsection

@push('scripts')
<script>
/* ════════════════════════════════════════════════
   HERO — Unified slider: background + spotlight card + progress lines
════════════════════════════════════════════════ */
(function () {
  var slides  = @json($heroSlides ?? []);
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
@endpush
