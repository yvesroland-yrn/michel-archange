<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Clerge extends Model
{
    protected $guarded = [];

    public const ROLES = [
        'cure' => 'Curé',
        'vicaire' => 'Vicaire',
        'resident' => 'Résident',
    ];

    public function getNomCompletAttribute()
    {
        return trim($this->prenom . ' ' . $this->nom);
    }

    public function getTitreNomAttribute()
    {
        if ($this->role === 'cure') {
            return 'Père Curé ' . $this->nom_complet;
        }
        return 'Père ' . $this->nom_complet;
    }

    public function getPhotoUrlAttribute()
    {
        if ($this->photo) {
            if (str_starts_with($this->photo, 'http://') || str_starts_with($this->photo, 'https://') || str_starts_with($this->photo, 'images/')) {
                return asset($this->photo);
            }
            return asset('storage/' . $this->photo);
        }
        if ($this->role === 'cure') {
            return asset('images/cure.jpeg');
        }
        return asset('images/saint-vincent-logo.jpg');
    }

    public function getPortraitUrlAttribute()
    {
        if ($this->role === 'cure' && (!$this->photo || str_starts_with($this->photo, 'images/'))) {
            return asset('images/cure-portrait.jpg');
        }
        return $this->photo_url;
    }
}
