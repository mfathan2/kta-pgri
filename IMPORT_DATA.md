# Import Data Anggota dari CSV

## Persiapan

1. Pastikan file CSV berada di: `public/data/data_anggota_aceh.csv`
2. Pastikan data wilayah (provinces, regencies, districts, villages) sudah di-import ke database

## Struktur CSV

CSV file menggunakan delimiter `;` (semicolon) dengan kolom:

```
NPA;STATUS ANGGOTA;NIK;NAMA;TEMPAT LAHIR;TANGGAL LAHIR;JENIS KELAMIN;AGAMA;GOL. DARAH;
PEKERJAAN;PENDIDIKAN;PANGKAT/GOL.;TEMPAT TUGAS;MATA PELAJARAN;SERTIFIKAT PENDIDIK;
JENJANG MENGAJAR;STATUS PEGAWAI;ALAMAT TINGGAL;ALAMAT KTP;DESA/KELURAHAN;KECAMATAN;
KABUPATEN;PROVINSI;EMAIL;HANDPHONE;KODE POS
```

## Format Data

- **Prefix apostrof (`'`)**: Akan dihapus otomatis dari semua field
- **Tanggal**: Format `DD/MM/YYYY` akan dikonversi ke `YYYY-MM-DD`
- **Jenis Kelamin**: "Laki-laki" → `L`, "Perempuan" → `P`
- **Email kosong**: Generate otomatis: `{slug-nama}-{4-digit-nik}@ktapgri.or.id`

## Menjalankan Import

### Full Import (Fresh Database)

```bash
# Reset database dan import semua data
php artisan migrate:fresh --seed
```

### Import Hanya Data Anggota

```bash
# Jika database sudah ada, import hanya member data
php artisan db:seed --class=MemberDataImportSeeder
```

## Data yang Di-Import

Seeder akan membuat/update:

1. **Users** - Account untuk login
   - Email dari CSV atau generated
   - Password default: `password123`
   - Role: `member`

2. **Member Profiles** - Data pribadi
   - NIK, Nama Lengkap, Tempat/Tanggal Lahir
   - Jenis Kelamin, Agama, Gol. Darah
   - Alamat (KTP & Tinggal)
   - Wilayah (Province, Regency, District, Village)
   - No HP, Kode Pos

3. **Work Data** - Data pekerjaan
   - Pangkat/Golongan
   - Status Kepegawaian
   - Nama Instansi (Tempat Tugas)
   - Jenjang Mengajar
   - Mata Pelajaran
   - Sertifikat Pendidik
   - Pendidikan
   - Wilayah Kerja

## Validasi

- Skip row jika NIK atau Nama kosong
- Log error jika data tidak valid
- Progress update setiap 100 records

## Output

```
Membaca file CSV...
Header: NPA, STATUS ANGGOTA, NIK, ...
Processed: 100 records
Processed: 200 records
...
Import selesai!
Berhasil: 16398 records
Error: 2 records
```

## Troubleshooting

### Error: File CSV tidak ditemukan
- Pastikan file ada di `public/data/data_anggota_aceh.csv`
- Cek path absolute

### Error: Wilayah tidak ditemukan
- Import data wilayah terlebih dahulu:
```bash
php artisan wilayah:import
```

### Error: Duplicate email
- Data akan di-update (bukan create baru)
- Gunakan `updateOrCreate` untuk user yang sudah ada

## Schema Database

### member_profiles
```sql
- user_id (FK users)
- nik, nama_lengkap
- tmp_lhr, tgl_lhr
- jenis_kelamin, agama, gol_darah
- no_hp, alamat_ktp, alamat_tinggal, kode_pos
- residence_province_id (FK provinces)
- residence_regency_id (FK regencies)
- residence_district_id (FK districts)
- residence_village_id (FK villages)
- status
```

### work_data
```sql
- user_id (FK users)
- nuptk, pangkat_gol
- status_kepegawaian
- nama_instansi
- jenjang_mengajar, mata_pelajaran
- sertifikat_pendidik, pendidikan
- work_province_id (FK provinces)
- work_regency_id (FK regencies)
- work_district_id (FK districts)
- work_village_id (FK villages)
- work_address
```

## Notes

- Seeder menggunakan `updateOrCreate` jadi aman dijalankan berulang kali
- Data yang sudah ada akan di-update, bukan duplicate
- Prefix apostrof (`'`) di CSV akan dihapus otomatis
- Wilayah di-match menggunakan `LIKE` untuk fleksibilitas
