<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = ['user_id', 'titre', 'message', 'type', 'icon', 'is_read', 'link'];

    protected $casts = ['is_read' => 'boolean'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function create_for(User $user, string $titre, string $message, string $type = 'info', string $icon = null, string $link = null): self
    {
        return static::create([
            'user_id' => $user->id,
            'titre'   => $titre,
            'message' => $message,
            'type'    => $type,
            'icon'    => $icon ?? match($type) {
                'success' => 'bi-check-circle-fill',
                'warning' => 'bi-exclamation-triangle-fill',
                'danger'  => 'bi-x-circle-fill',
                default   => 'bi-info-circle-fill',
            },
            'link'    => $link,
        ]);
    }
}
