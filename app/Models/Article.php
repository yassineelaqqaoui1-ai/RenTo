<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = [
        'category_id',
        'nom',
        'description',
        'caracteristiques',
        'prix_jour',
        'quantite_stock',
        'ville',
        'etat',
        'statut',
    ];

    protected $casts = [
        'prix_jour' => 'decimal:2',
        'quantite_stock' => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ArticleImage::class);
    }

    public function locations()
    {
        return $this->hasMany(Location::class);
    }
}