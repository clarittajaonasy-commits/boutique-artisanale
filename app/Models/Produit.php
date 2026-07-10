<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Produit extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'nom', 'slug', 'description',
        'prix', 'stock', 'image',
        'categorie_id', 'est_disponible'
    ];

    protected $casts = [
        'prix'           => 'decimal:2',
        'est_disponible' => 'boolean',
    ];

    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }

    public function panierItems()
    {
        return $this->hasMany(PanierItem::class);
    }

    public function commandeItems()
    {
        return $this->hasMany(CommandeItem::class);
    }
}