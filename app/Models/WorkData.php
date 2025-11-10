<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkData extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'nip', 'nuptk', 'pangkat_gol', 'jabatan', 'unit_kerja', 'status_kepegawaian',
        'work_province_id', 'work_regency_id', 'work_district_id', 'work_village_id', 'alamat',
        'tmt_cpns', 'nama_instansi', 'jenjang_mengajar',
        'mata_pelajaran', 'sertifikat_pendidik', 'pendidikan',
    ];

    protected $casts = [
        'tmt_cpns' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function workProvince()
    {
        return $this->belongsTo(Province::class, 'work_province_id', 'id');
    }

    public function workRegency()
    {
        return $this->belongsTo(Regency::class, 'work_regency_id', 'id');
    }

    public function workDistrict()
    {
        return $this->belongsTo(District::class, 'work_district_id', 'id');
    }

    public function workVillage()
    {
        return $this->belongsTo(Village::class, 'work_village_id', 'id');
    }

    public function memberProfile()
    {
        return $this->belongsTo(MemberProfile::class, 'user_id', 'user_id');
    }
}
