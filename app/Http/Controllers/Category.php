<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'description'];

    public function bundles()
    {
        return $this->hasMany(Bundle::class);
    }
}
