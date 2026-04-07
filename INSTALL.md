# CarRent Pro v2 — Installation rapide XAMPP

## ⚡ En 5 étapes

### 1. Copier le projet
```
C:\xampp\htdocs\carrent-pro\
```

### 2. Base de données (phpMyAdmin)
- Créer la base : **carrent_pro** (utf8mb4_unicode_ci)
- Onglet Import → sélectionner **carrent_pro.sql**

### 3. Configurer `.env`
Le fichier `.env` est déjà prêt avec une APP_KEY valide.
Modifier uniquement si besoin :
```env
DB_DATABASE=carrent_pro
DB_USERNAME=root
DB_PASSWORD=        ← vide par défaut XAMPP
APP_URL=http://localhost/carrent-pro/public
```

### 4. Installer les dépendances
```bash
cd C:\xampp\htdocs\carrent-pro
composer install
php artisan storage:link
php artisan optimize:clear
```

### 5. Accéder au site
| Page | URL |
|------|-----|
| Site public | http://localhost/carrent-pro/public |
| Dashboard Admin | http://localhost/carrent-pro/public/admin/dashboard |
| Connexion | http://localhost/carrent-pro/public/login |

## 🔑 Comptes demo
| Rôle | Email | Mot de passe |
|------|-------|-------------|
| Admin | admin@carrentpro.com | password |
| Client | youssef@example.com | password |
| Client | fatima@example.com | password |

## ⚠️ Sans Composer (mode rapide)
Les fichiers CSS et JS compilés sont déjà dans `public/css/` et `public/js/`.
Pour le storage, créer le lien manuellement sous Windows (cmd en admin) :
```
mklink /D "C:\xampp\htdocs\carrent-pro\public\storage" "C:\xampp\htdocs\carrent-pro\storage\app\public"
```

## 🛠️ Commandes utiles
```bash
php artisan config:clear   # Vider le cache config
php artisan cache:clear    # Vider le cache
php artisan view:clear     # Vider les vues compilées
php artisan migrate        # Lancer les migrations (optionnel si SQL importé)
php artisan db:seed        # Relancer les seeders
```
