<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Village extends Model
{
    protected $table = 'ref_wilayah_villages';

    protected $fillable = ['id', 'district_id', 'name', 'latitude', 'longitude'];

    public $incrementing = false;

    public function district()
    {
        return $this->belongsTo(District::class);
    }
}
