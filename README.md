# CarRent Pro — Guide d'installation XAMPP

## 🚀 Installation en 5 étapes

---

### ÉTAPE 1 — Copier le projet

Copier le dossier `carrent-pro` dans :
```
C:\xampp\htdocs\carrent-pro
```

---

### ÉTAPE 2 — Créer la base de données

1. Ouvrir **phpMyAdmin** → `http://localhost/phpmyadmin`
2. Créer une base : `carrent_pro` (utf8mb4_unicode_ci)
3. Importer le fichier `carrent_pro.sql` (onglet Import)

---

### ÉTAPE 3 — Configurer l'environnement

Copier `.env.example` en `.env` :
```
copy .env.example .env
```

Éditer `.env` :
```env
APP_NAME="CarRent Pro"
APP_URL=http://localhost/carrent-pro/public

DB_HOST=127.0.0.1
DB_DATABASE=carrent_pro
DB_USERNAME=root
DB_PASSWORD=          ← laisser vide si pas de mot de passe XAMPP
```

---

### ÉTAPE 4 — Installer les dépendances PHP

Ouvrir un terminal dans le dossier du projet :
```bash
composer install
php artisan key:generate
php artisan storage:link
```

> ⚠️ Si Composer n'est pas installé : https://getcomposer.org/download/

**Alternative sans Composer** (si PHP/Composer non disponible en terminal) :
- Remplacer la clé dans `.env` par une clé générée :
  ```
  APP_KEY=base64:k3EFDzMvBdZeE8mPqLn+7PbHoFhbXalTBWqASmDxHag=
  ```
- Créer manuellement le lien symbolique :
  ```
  mklink /D C:\xampp\htdocs\carrent-pro\public\storage C:\xampp\htdocs\carrent-pro\storage\app\public
  ```

---

### ÉTAPE 5 — Assets CSS/JS

Les fichiers CSS et JS sont **déjà compilés** dans `public/css/app.css` et `public/js/app.js`.

**Pas besoin de Vite ou npm pour XAMPP.**

> Si vous voulez utiliser Vite en développement :
> ```bash
> npm install
> npm run build
> ```

---

## 🌐 Accès au site

| URL | Description |
|-----|-------------|
| `http://localhost/carrent-pro/public` | Site public |
| `http://localhost/carrent-pro/public/admin/dashboard` | Admin |
| `http://localhost/carrent-pro/public/login` | Connexion |

---

## 🔑 Comptes de démonstration

| Rôle | Email | Mot de passe |
|------|-------|--------------|
| **Admin** | admin@carrentpro.com | password |
| **Client** | youssef@example.com | password |
| **Client** | fatima@example.com | password |
| **Client** | mehdi@example.com | password |

---

## 📁 Structure du projet

```
carrent-pro/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          ← AdminDashboard, AdminCar, AdminReservation, AdminUser
│   │   │   ├── Auth/           ← AuthController
│   │   │   ├── Client/         ← ClientDashboardController
│   │   │   ├── HomeController.php
│   │   │   ├── CarController.php
│   │   │   └── ReservationController.php
│   │   └── Middleware/         ← IsAdmin, IsClient
│   ├── Models/                 ← User, Car, Reservation, CarImage, Notification
│   └── Providers/
├── database/
│   ├── migrations/             ← 5 migrations
│   └── seeders/                ← DatabaseSeeder
├── public/
│   ├── css/app.css             ← CSS compilé (2000+ lignes)
│   ├── js/app.js               ← JS compilé
│   ├── images/
│   ├── .htaccess
│   └── index.php
├── resources/
│   ├── css/app.css             ← Source CSS
│   ├── js/app.js               ← Source JS
│   └── views/
│       ├── layouts/            ← app.blade.php, admin.blade.php
│       ├── partials/           ← navbar, footer, sidebar, alerts
│       ├── home.blade.php
│       ├── auth/               ← login, register
│       ├── cars/               ← index, show
│       ├── reservations/       ← create
│       ├── client/             ← dashboard, reservations, profile
│       └── admin/              ← dashboard, cars/*, reservations/*, users/*
├── routes/
│   └── web.php                 ← Toutes les routes
├── carrent_pro.sql             ← Import SQL direct phpMyAdmin
├── .env.example
├── .htaccess
└── README.md
```

---

## ⚡ Fonctionnalités

### Front Office
- ✅ Page d'accueil premium avec hero, features, témoignages, FAQ
- ✅ Catalogue filtrable (marque, type, carburant, prix, places…)
- ✅ Tri et pagination
- ✅ Page détail véhicule avec galerie
- ✅ Formulaire de réservation avec calcul automatique du prix
- ✅ Vérification de disponibilité en temps réel (AJAX)

### Authentification
- ✅ Inscription / Connexion / Déconnexion
- ✅ Gestion des rôles admin/client
- ✅ Protection des routes par middleware

### Espace Client
- ✅ Dashboard avec statistiques personnelles
- ✅ Liste des réservations avec filtres
- ✅ Annulation de réservation
- ✅ Modification du profil et mot de passe
- ✅ Notifications en temps réel

### Dashboard Admin
- ✅ Statistiques globales (KPIs, graphique revenus)
- ✅ CRUD voitures complet (avec upload images)
- ✅ CRUD réservations (confirmer, annuler, terminer)
- ✅ Gestion clients (activer/désactiver)
- ✅ State machine des statuts (voitures + réservations)

### Technique
- ✅ Compatible PHP 8.2.12
- ✅ Compatible XAMPP / Apache
- ✅ MySQL avec données de démonstration
- ✅ Design responsive (mobile, tablette, desktop)
- ✅ CSS premium 2000+ lignes
- ✅ JS vanilla (pas de dépendance externe lourde)
- ✅ Bootstrap 5 via CDN
- ✅ Bootstrap Icons via CDN

---

## 🛠️ Commandes utiles

```bash
# Migrations + Seeders (si vous n'utilisez pas le SQL direct)
php artisan migrate --seed

# Régénérer clé
php artisan key:generate

# Lien storage
php artisan storage:link

# Vider le cache
php artisan config:clear
php artisan cache:clear
php artisan view:clear

# Serveur développement (sans XAMPP)
php artisan serve
```

---

## 🎨 Design System

- **Couleur primaire** : `#1a56db` (bleu professionnel)
- **Couleur accent** : `#f59e0b` (doré)
- **Police** : Inter (Google Fonts)
- **Icônes** : Bootstrap Icons 1.11
- **Framework CSS** : Bootstrap 5.3

---

## 📸 Screenshots attendus

1. **Home** — Hero section sombre avec CTA, voitures populaires, features, témoignages
2. **Catalogue** — Grille de cartes avec filtres avancés
3. **Détail voiture** — Galerie + specs + panel réservation sticky
4. **Formulaire réservation** — Calcul prix AJAX en temps réel
5. **Dashboard client** — Stats, réservations récentes, notifications
6. **Dashboard admin** — KPIs, graphique, tableau réservations
7. **CRUD admin voitures** — Table premium avec actions
8. **Détail réservation admin** — Actions de workflow

---

*CarRent Pro — Projet Laravel semi-commercial · PHP 8.2 · MySQL · Bootstrap 5*
