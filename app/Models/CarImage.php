<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class CarImage extends Model
{
    protected $fillable = [
        'car_id',
        'image_path',
        'ordre',
        'is_principale',
    ];

    protected $casts = [
        'is_principale' => 'boolean',
        'ordre'         => 'integer',
    ];

    public function car()
    {
        return $this->belongsTo(Car::class);
    }

    /**
     * url() بدل asset() — يشتغل مع artisan serve و XAMPP
     */
    public function getUrlAttribute(): string
    {
        if ($this->image_path && trim($this->image_path) !== '') {
            return url('storage/' . ltrim($this->image_path, '/'));
        }
        return url('images/car-placeholder.svg');
    }

    public function deleteFile(): bool
    {
        if (!$this->image_path) return true;

        $path = ltrim($this->image_path, '/');

        // طريقة 1: Laravel Storage
        try {
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
                return true;
            }
        } catch (\Exception $e) {}

        // طريقة 2: file_exists مباشرة
        $physical = storage_path('app/public/' . $path);
        if (file_exists($physical)) {
            @unlink($physical);
        }

        return true;
    }
}
