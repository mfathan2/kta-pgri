<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    protected $table = 'ref_wilayah_districts';

    protected $fillable = ['id', 'regency_id', 'name', 'latitude', 'longitude'];

    public $incrementing = false;

    public function regency()
    {
        return $this->belongsTo(Regency::class);
    }

    public function villages()
    {
        return $this->hasMany(Village::class);
    }
}
