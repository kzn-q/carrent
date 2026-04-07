<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'car_id', 'date_debut', 'date_fin',
        'lieu_depart', 'lieu_retour', 'remarques',
        'nombre_jours', 'prix_total', 'statut', 'reference',
        'confirmed_at', 'cancelled_at', 'motif_annulation',
    ];

    protected $casts = [
        'date_debut'   => 'date',
        'date_fin'     => 'date',
        'confirmed_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'prix_total'   => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($reservation) {
            $reservation->reference = 'RES-' . strtoupper(uniqid());
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function car()
    {
        return $this->belongsTo(Car::class);
    }

    public function getStatutBadgeAttribute(): string
    {
        return match($this->statut) {
            'en_attente' => '<span class="badge badge-pending">En attente</span>',
            'confirmee'  => '<span class="badge badge-confirmed">Confirmée</span>',
            'annulee'    => '<span class="badge badge-cancelled">Annulée</span>',
            'terminee'   => '<span class="badge badge-finished">Terminée</span>',
            default      => '<span class="badge bg-secondary">Inconnu</span>',
        };
    }

    public function canBeCancelled(): bool
    {
        return in_array($this->statut, ['en_attente', 'confirmee'])
            && $this->date_debut->isFuture();
    }

    public function scopeRecent($query, int $limit = 10)
    {
        return $query->latest()->limit($limit);
    }

    public function scopeFilter($query, array $filters)
    {
        if (!empty($filters['statut'])) {
            $query->where('statut', $filters['statut']);
        }
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('reference', 'like', "%$search%")
                  ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%$search%"))
                  ->orWhereHas('car', fn($c) => $c->where('marque', 'like', "%$search%")
                      ->orWhere('modele', 'like', "%$search%"));
            });
        }
        if (!empty($filters['date_debut'])) {
            $query->whereDate('date_debut', '>=', $filters['date_debut']);
        }
        if (!empty($filters['date_fin'])) {
            $query->whereDate('date_fin', '<=', $filters['date_fin']);
        }
        return $query;
    }
}
