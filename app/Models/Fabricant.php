<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fabricant extends Model
{
     protected $fillable = [
        'nom',
        'adresse',
    ];

    public function products()
    {
        return $this->hasMany(product::class, 'fabricants_id');
    }

}
