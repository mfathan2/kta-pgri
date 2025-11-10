<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    protected $table = 'ref_wilayah_provinces';

    protected $fillable = ['id', 'name', 'latitude', 'longitude'];

    public $incrementing = false;

    public function regencies()
    {
        return $this->hasMany(Regency::class);
    }
}
