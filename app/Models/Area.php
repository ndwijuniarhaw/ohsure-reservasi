<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    protected $table = 'area';

    protected $fillable = ['nama_area'];

    public function meja()
    {
        return $this->hasMany(Meja::class);
    }
}