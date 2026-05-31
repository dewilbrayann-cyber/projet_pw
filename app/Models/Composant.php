<?php

namespace App\Models;

use App\Models\Categorie;
use App\Models\Fabricant;
use Illuminate\Database\Eloquent\Model;

class Composant extends Model
{
    protected $table = 'composants';

    protected $fillable = [
        'cle',
        'nom',
        'marque',
        'image',
        'specs',
        'fabricants_id',
        'categories_id',
        'url_fabricants',
        'categorie',
    ];

    protected $casts = [
        'specs' =>'array'
    ];

    public function fabricant()
    {
        return $this->belongsTo(Fabricant::class, 'fabricants_id');

    }

    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'categorie_id');

    }

}
