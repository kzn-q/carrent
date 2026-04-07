<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'marque',
        'modele',
        'immatriculation',
        'annee',
        'couleur',
        'type',
        'carburant',
        'transmission',
        'places',
        'prix_par_jour',
        'image_principale',
        'description',
        'climatisation',
        'gps',
        'bluetooth',
        'kilometrage',
        'statut',
        'is_featured',
    ];

    protected $casts = [
        'climatisation' => 'boolean',
        'gps'           => 'boolean',
        'bluetooth'     => 'boolean',
        'is_featured'   => 'boolean',
        'annee'         => 'integer',
        'places'        => 'integer',
        'kilometrage'   => 'integer',
        'prix_par_jour' => 'decimal:2',
    ];

    /* ─────────────────────────────
     | RELATIONS
     ───────────────────────────── */

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function images()
    {
        return $this->hasMany(CarImage::class)->orderBy('ordre')->orderBy('id');
    }

    /* ─────────────────────────────
     | ACCESSORS
     ───────────────────────────── */

    /**
     * URL الصورة الرئيسية
     */
    public function getImageUrlAttribute(): string
    {
        if (!empty($this->image_principale)) {
            // نحيّد / إلا كانت فالبداية
            $path = ltrim($this->image_principale, '/');

            // إلا كانت الصورة موجودة فعلاً ف storage/app/public
            if (Storage::disk('public')->exists($path)) {
                return asset('storage/' . $path);
            }
        }

        // Placeholder افتراضي
        return asset('images/car-placeholder.svg');
    }

    public function getNomCompletAttribute(): string
    {
        return trim($this->marque . ' ' . $this->modele . ' ' . $this->annee);
    }

    public function getStatutBadgeAttribute(): string
    {
        return match ($this->statut) {
            'disponible'   => '<span class="badge badge-disponible">Disponible</span>',
            'reservee'     => '<span class="badge badge-reservee">Réservée</span>',
            'louee'        => '<span class="badge badge-louee">Louée</span>',
            'maintenance'  => '<span class="badge badge-maintenance">Maintenance</span>',
            'indisponible' => '<span class="badge badge-indisponible">Indisponible</span>',
            default        => '<span class="badge bg-secondary">Inconnu</span>',
        };
    }

    /* ─────────────────────────────
     | HELPERS
     ───────────────────────────── */

    public function isDisponible(): bool
    {
        return $this->statut === 'disponible';
    }

    public function isDisponibleForPeriod(
        string $dateDebut,
        string $dateFin,
        ?int $excludeReservationId = null
    ): bool {
        if (!$this->isDisponible() && $this->statut !== 'reservee') {
            return false;
        }

        $query = $this->reservations()
            ->whereIn('statut', ['en_attente', 'confirmee'])
            ->where(function ($q) use ($dateDebut, $dateFin) {
                $q->whereBetween('date_debut', [$dateDebut, $dateFin])
                  ->orWhereBetween('date_fin', [$dateDebut, $dateFin])
                  ->orWhere(function ($q2) use ($dateDebut, $dateFin) {
                      $q2->where('date_debut', '<=', $dateDebut)
                         ->where('date_fin', '>=', $dateFin);
                  });
            });

        if ($excludeReservationId) {
            $query->where('id', '!=', $excludeReservationId);
        }

        return $query->count() === 0;
    }

    /* ─────────────────────────────
     | SCOPES
     ───────────────────────────── */

    public function scopeDisponible($query)
    {
        return $query->where('statut', 'disponible');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeFilter($query, array $filters)
    {
        if (!empty($filters['marque'])) {
            $query->where('marque', $filters['marque']);
        }

        if (!empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (!empty($filters['carburant'])) {
            $query->where('carburant', $filters['carburant']);
        }

        if (!empty($filters['transmission'])) {
            $query->where('transmission', $filters['transmission']);
        }

        if (!empty($filters['statut'])) {
            $query->where('statut', $filters['statut']);
        }

        if (!empty($filters['places'])) {
            $query->where('places', '>=', (int) $filters['places']);
        }

        if (!empty($filters['prix_min'])) {
            $query->where('prix_par_jour', '>=', (float) $filters['prix_min']);
        }

        if (!empty($filters['prix_max'])) {
            $query->where('prix_par_jour', '<=', (float) $filters['prix_max']);
        }

        if (!empty($filters['search'])) {
            $s = $filters['search'];
            $query->where(function ($q) use ($s) {
                $q->where('marque', 'like', "%{$s}%")
                  ->orWhere('modele', 'like', "%{$s}%")
                  ->orWhere('description', 'like', "%{$s}%")
                  ->orWhere('immatriculation', 'like', "%{$s}%");
            });
        }

        return $query;
    }
}