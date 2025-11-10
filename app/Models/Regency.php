<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Regency extends Model
{
    protected $table = 'ref_wilayah_regencies';

    protected $fillable = ['id', 'province_id', 'name', 'latitude', 'longitude'];

    public $incrementing = false;

    public function province()
    {
        return $this->belongsTo(Province::class);
    }

    public function districts()
    {
        return $this->hasMany(District::class);
    }
}
