<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Place extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    public function place()
    {
        return $this->hasMany(Place::class, 'place_id');
    }
}
