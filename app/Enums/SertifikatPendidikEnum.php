<?php

namespace App\Enums;

enum SertifikatPendidikEnum: string
{
    case SUDAH = 'Sudah';
    case BELUM = 'Belum';
    case PROSES = 'Dalam Proses';
}
