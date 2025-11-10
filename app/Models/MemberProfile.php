<?php

namespace App\Models;

use App\Traits\HasWilayahScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MemberProfile extends Model
{
    use HasFactory;
    use HasWilayahScope;

    protected $fillable = [
        'user_id', 'nik', 'gelar_depan', 'nama_lengkap', 'gelar_belakang',
        'tmp_lhr', 'tgl_lhr', 'jenis_kelamin', 'agama', 'gol_darah',
        'no_hp', 'alamat', 'kode_pos',
        'residence_province_id', 'residence_regency_id', 'residence_district_id', 'residence_village_id',
        'status', 'foto', 'ktp_file', 'ijazah_file', 'sertifikat_pendidik',
    ];

    protected $casts = [
        'tgl_lhr' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function submissions()
    {
        return $this->hasMany(ProfileSubmission::class);
    }

    public function ktaCard()
    {
        return $this->hasOneThrough(
            KtaCard::class,
            User::class,
            'id', // Foreign key on member_profiles table
            'user_id', // Foreign key on kta_cards table
            'user_id', // Local key on member_profiles table
            'id' // Local key on users table
        );
    }

    public function workData()
    {
        return $this->hasOne(WorkData::class, 'user_id', 'user_id');
    }

    public function documents()
    {
        return $this->hasMany(UserDocument::class, 'user_id', 'user_id');
    }

    public function residenceProvince()
    {
        return $this->belongsTo(Province::class, 'residence_province_id');
    }

    public function residenceRegency()
    {
        return $this->belongsTo(Regency::class, 'residence_regency_id');
    }

    public function residenceDistrict()
    {
        return $this->belongsTo(District::class, 'residence_district_id');
    }

    public function residenceVillage()
    {
        return $this->belongsTo(Village::class, 'residence_village_id');
    }

    /**
     * Return true if required profile fields are present (simple completeness check).
     * Adjust the fields list below to match your real required fields.
     */
    public function isComplete(): bool
    {
        $required = [
            'nik', 'nama_lengkap', 'tgl_lhr', 'alamat', 'hp',
        ];

        foreach ($required as $field) {
            if (empty($this->{$field})) {
                return false;
            }
        }

        return true;
    }

    /**
     * Return true if there's an outstanding submission for this profile.
     */
    public function hasPendingSubmission(): bool
    {
        return $this->submissions()
            ->whereIn('status', ['pending', 'partial'])
            ->exists();
    }
}
