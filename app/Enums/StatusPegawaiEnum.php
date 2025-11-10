<?php

namespace App\Enums;

enum StatusPegawaiEnum: string
{
    case PNS = 'PNS';
    case PPPK = 'PPPK';
    case GTT = 'GTT (Guru Tidak Tetap)';
    case GTY = 'GTY (Guru Tetap Yayasan)';
    case HONORER = 'Honorer';
}
