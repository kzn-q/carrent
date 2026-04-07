<div class="footer-accent"></div>
<footer class="footer-premium">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-4">
        <div class="footer-brand-text mb-3">
          <i class="bi bi-car-front-fill me-1"></i>Car<span>Rent</span> Pro
        </div>
        <p class="footer-desc">
          Votre agence de location de voitures premium. Une flotte moderne, des prix transparents, un service irréprochable.
        </p>
        <div class="footer-social mt-4">
          <a href="https://www.facebook.com/fadel.maalainine.75098/"><i class="bi bi-facebook"></i></a>
          <a href="https://www.instagram.com/_______fadel_______/"><i class="bi bi-instagram"></i></a>
          <a href="https://x.com/Restorm_vx"><i class="bi bi-twitter-x"></i></a>
          <a href="https://www.linkedin.com/in/fadel-mln-0163b3384/"><i class="bi bi-linkedin"></i></a>
        </div>
      </div>
      <div class="col-lg-2 col-6">
        <div class="footer-heading">Navigation</div>
        <ul class="footer-links">
          <li><a href="<?php echo e(route('home')); ?>">Accueil</a></li>
          <li><a href="<?php echo e(route('cars.index')); ?>">Nos Voitures</a></li>
          <li><a href="<?php echo e(route('cars.index', ['type'=>'suv'])); ?>">SUV</a></li>
          <li><a href="<?php echo e(route('cars.index', ['type'=>'luxe'])); ?>">Luxe</a></li>
          <li><a href="<?php echo e(route('cars.index', ['type'=>'sport'])); ?>">Sport</a></li>
        </ul>
      </div>
      <div class="col-lg-2 col-6">
        <div class="footer-heading">Compte</div>
        <ul class="footer-links">
          <?php if(auth()->guard()->guest()): ?>
            <li><a href="<?php echo e(route('login')); ?>">Se connecter</a></li>
            <li><a href="<?php echo e(route('register')); ?>">S'inscrire</a></li>
          <?php else: ?>
            <li><a href="<?php echo e(route('client.dashboard')); ?>">Mon espace</a></li>
            <li><a href="<?php echo e(route('client.reservations')); ?>">Mes réservations</a></li>
            <li><a href="<?php echo e(route('client.profile')); ?>">Mon profil</a></li>
          <?php endif; ?>
        </ul>
      </div>
      <div class="col-lg-4">
        <div class="footer-heading">Contact</div>
        <ul class="footer-contact-list">
          <li><i class="bi bi-geo-alt"></i><span>Agadir, Maroc</span></li>
          <li><i class="bi bi-telephone"></i><a href="tel:+212600000000">+212 7 67 87 30 45</a></li>
          <li><i class="bi bi-envelope"></i><a href="mailto:contact@carrentpro.com">fadelmaalainine1@gmail.com</a></li>
          <li><i class="bi bi-clock"></i><span>Lun – Sam : 8h00 – 20h00</span></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; <?php echo e(date('Y')); ?> CarRent Pro &mdash; Tous droits réservés.</p>
      
    </div>
  </div>
</footer>
<?php /**PATH C:\Users\fadel\Desktop\carrent-pro\resources\views/partials/footer.blade.php ENDPATH**/ ?>