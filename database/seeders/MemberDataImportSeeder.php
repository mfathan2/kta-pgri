<?php

namespace Database\Seeders;

use App\Models\User;
use App\Services\WilayahMapper;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MemberDataImportSeeder extends Seeder
{
    private WilayahMapper $wilayahMapper;

    private array $wilayahCache = [];

    private array $existingUsernames = [];

    private int $batchSize = 500; // Increase batch size untuk performa lebih baik

    private array $existingEmails = []; // Cache existing emails

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Disable foreign key checks untuk performa maksimal
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        // Initialize wilayah mapper
        $this->command->info('Loading wilayah data...');
        $startTime = microtime(true);
        $this->wilayahMapper = new WilayahMapper;
        $loadTime = round((microtime(true) - $startTime) * 1000, 2);
        $stats = $this->wilayahMapper->getStats();
        $this->command->info("Loaded wilayah data in {$loadTime}ms");

        // Preload existing usernames & emails untuk check duplikat lebih cepat
        $this->command->info('Preloading existing users...');
        $existingUsers = DB::table('users')->get(['name', 'email']);
        foreach ($existingUsers as $user) {
            $this->existingUsernames[$user->name] = true;
            $this->existingEmails[$user->email] = true;
        }
        $this->command->info('Loaded '.count($this->existingUsernames).' existing users');

        $csvFile = public_path('data/data_anggota_aceh.csv');

        if (! file_exists($csvFile)) {
            $this->command->error('File CSV tidak ditemukan: '.$csvFile);

            return;
        }

        $this->command->info('Membaca file CSV...');

        $handle = fopen($csvFile, 'r');
        $header = fgetcsv($handle, 0, ';'); // Skip header

        // Count total rows untuk progress bar
        $totalRows = 0;
        while (fgets($handle) !== false) {
            $totalRows++;
        }
        rewind($handle);
        fgetcsv($handle, 0, ';'); // Skip header lagi setelah rewind

        $this->command->info("Total rows to process: {$totalRows}");
        $this->command->newLine();

        // Create progress bar
        $progressBar = $this->command->getOutput()->createProgressBar($totalRows);
        $progressBar->setFormat(' %current%/%max% [%bar%] %percent:3s%% - %message%');
        $progressBar->setMessage('Starting...');
        $progressBar->start();

        $processedCount = 0;
        $errorCount = 0;
        $startTime = microtime(true);

        $userBatch = [];
        $memberBatch = [];
        $workBatch = [];
        $roleBatch = [];

        while (($row = fgetcsv($handle, 0, ';')) !== false) {
            try {
                // Update progress bar
                $progressBar->advance();

                // Skip jika row kosong
                if (empty($row[0])) {
                    $progressBar->setMessage('Skipping empty row');

                    continue;
                }

                // Bersihkan data dari prefix '
                $cleanData = array_map(function ($value) {
                    return ltrim($value, "'");
                }, $row);

                // Parse data sesuai kolom CSV
                $npa = $cleanData[0] ?? null;
                $statusAnggota = $cleanData[1] ?? 'Aktif';
                $nik = $cleanData[2] ?? null;
                $nama = $cleanData[3] ?? null;
                $tempatLahir = $cleanData[4] ?? null;
                $tanggalLahir = $this->parseDate($cleanData[5] ?? null);
                $jenisKelamin = $this->mapJenisKelamin($this->parseGender($cleanData[6] ?? null));
                $agama = $this->mapAgama($cleanData[7] ?? null);
                $golDarah = $this->mapGolDarah($cleanData[8] ?? null);
                $pekerjaan = $cleanData[9] ?? null;
                $pendidikan = $this->mapPendidikan($cleanData[10] ?? null);
                $pangkatGol = $this->cleanPangkatGol($cleanData[11] ?? null);
                $tempatTugas = $this->cleanText($cleanData[12] ?? null);
                $mataPelajaran = $this->cleanText($cleanData[13] ?? null);
                $sertifikatPendidik = $this->mapSertifikatPendidik($cleanData[14] ?? null);
                $jenjangMengajar = $this->mapJenjangMengajar($cleanData[15] ?? null);
                $statusPegawai = $this->mapStatusPegawai($cleanData[16] ?? null);
                $alamatTinggal = $cleanData[17] ?? null;
                $alamatKtp = $cleanData[18] ?? null;
                $desaKelurahan = $cleanData[19] ?? null;
                $kecamatan = $cleanData[20] ?? null;
                $kabupaten = $cleanData[21] ?? null;
                $provinsi = $cleanData[22] ?? 'Aceh';
                $email = $cleanData[23] ?? null;
                $handphone = $cleanData[24] ?? null;
                $kodePos = $cleanData[25] ?? null;

                // Validasi data wajib
                if (empty($nik) || empty($nama)) {
                    $progressBar->setMessage('Skipped: NIK atau Nama kosong');
                    $errorCount++;

                    continue;
                }

                $progressBar->setMessage("Processing: {$nama}");

                // Pisahkan gelar dari nama
                $nameParts = $this->splitNameAndTitles($nama);
                $gelarDepan = $nameParts['gelar_depan'];
                $namaLengkap = $nameParts['nama_lengkap'];
                $gelarBelakang = $nameParts['gelar_belakang'];

                // Generate username tanpa spasi dari nama lengkap (tanpa gelar)
                $baseUsername = strtolower(str_replace(' ', '', $namaLengkap));

                // Handle duplicate username dengan cache
                $username = $baseUsername;
                $counter = 2;
                while (isset($this->existingUsernames[$username])) {
                    $username = $baseUsername.$counter;
                    $counter++;
                }

                // Tambah ke cache
                $this->existingUsernames[$username] = true;

                // Generate email jika kosong
                if (empty($email)) {
                    $email = $username.'-'.substr($nik, -4).'@ktapgri.or.id';
                }

                // Cari wilayah menggunakan mapper dengan cache
                $wilayahKey = $provinsi.'|'.$kabupaten.'|'.$kecamatan.'|'.$desaKelurahan;

                if (! isset($this->wilayahCache[$wilayahKey])) {
                    $provinceId = $this->wilayahMapper->findProvinceId($provinsi);
                    $regencyId = $provinceId ? $this->wilayahMapper->findRegencyId($kabupaten, $provinceId) : null;
                    $districtId = $regencyId ? $this->wilayahMapper->findDistrictId($kecamatan, $regencyId) : null;
                    $villageId = $districtId ? $this->wilayahMapper->findVillageId($desaKelurahan, $districtId) : null;

                    $this->wilayahCache[$wilayahKey] = [
                        'province_id' => $provinceId,
                        'regency_id' => $regencyId,
                        'district_id' => $districtId,
                        'village_id' => $villageId,
                    ];
                }

                $wilayah = $this->wilayahCache[$wilayahKey];

                // Tambahkan ke batch
                $now = now();
                $passwordHash = Hash::make('password');

                $userBatch[] = [
                    'name' => $username,
                    'email' => $email,
                    'password' => $passwordHash,
                    'email_verified_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                    '_temp_username' => $username, // untuk reference
                ];

                $memberBatch[] = [
                    '_temp_username' => $username,
                    'nik' => $nik,
                    'nama_lengkap' => $namaLengkap,
                    'gelar_depan' => $gelarDepan,
                    'gelar_belakang' => $gelarBelakang,
                    'tmp_lhr' => $this->cleanText($tempatLahir),
                    'tgl_lhr' => $tanggalLahir,
                    'jenis_kelamin' => $jenisKelamin,
                    'agama' => $agama,
                    'gol_darah' => $golDarah,
                    'no_hp' => $this->cleanPhone($handphone),
                    'alamat' => $this->cleanText($alamatKtp ?: $alamatTinggal),
                    'kode_pos' => $kodePos,
                    'residence_province_id' => $wilayah['province_id'],
                    'residence_regency_id' => $wilayah['regency_id'],
                    'residence_district_id' => $wilayah['district_id'],
                    'residence_village_id' => $wilayah['village_id'],
                    'status' => $statusAnggota === 'Aktif' ? 'active' : 'inactive',
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                $workBatch[] = [
                    '_temp_username' => $username,
                    'nuptk' => null,
                    'pangkat_gol' => $pangkatGol,
                    'status_kepegawaian' => $statusPegawai,
                    'nama_instansi' => $tempatTugas,
                    'jenjang_mengajar' => $jenjangMengajar,
                    'mata_pelajaran' => $mataPelajaran,
                    'sertifikat_pendidik' => $sertifikatPendidik,
                    'pendidikan' => $pendidikan,
                    'work_province_id' => $wilayah['province_id'],
                    'work_regency_id' => $wilayah['regency_id'],
                    'work_district_id' => $wilayah['district_id'],
                    'work_village_id' => $wilayah['village_id'],
                    'alamat' => $tempatTugas,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                $processedCount++;

                // Insert batch setiap mencapai batchSize
                if (count($userBatch) >= $this->batchSize) {
                    $progressBar->setMessage("Inserting batch ({$processedCount} records)...");
                    $this->insertBatch($userBatch, $memberBatch, $workBatch, $roleBatch);
                    $userBatch = [];
                    $memberBatch = [];
                    $workBatch = [];
                    $roleBatch = [];
                    $progressBar->setMessage('Batch inserted successfully');
                }
            } catch (\Exception $e) {
                $progressBar->setMessage('Error: '.$e->getMessage());
                $errorCount++;
            }
        }

        // Insert sisa batch
        if (count($userBatch) > 0) {
            $progressBar->setMessage('Inserting final batch...');
            $this->insertBatch($userBatch, $memberBatch, $workBatch, $roleBatch);
        }

        $progressBar->finish();
        $this->command->newLine(2);

        fclose($handle);

        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // Calculate elapsed time
        $elapsedTime = round(microtime(true) - $startTime, 2);
        $recordsPerSecond = $elapsedTime > 0 ? round($processedCount / $elapsedTime, 2) : 0;

        $this->command->info('✓ Import selesai!');
        $this->command->table(
            ['Metric', 'Value'],
            [
                ['Total Records', $processedCount],
                ['Errors', $errorCount],
                ['Elapsed Time', $elapsedTime.' seconds'],
                ['Records/Second', $recordsPerSecond],
                ['Wilayah Cache', count($this->wilayahCache).' entries'],
                ['Batch Size', $this->batchSize],
            ]
        );
    }

    /**
     * Insert batch data ke database - OPTIMIZED
     */
    private function insertBatch(array $userBatch, array $memberBatch, array $workBatch, array &$roleBatch): void
    {
        DB::beginTransaction();

        try {
            // Get anggota role ID (cache ini sekali saja)
            static $anggotaRoleId = null;
            if ($anggotaRoleId === null) {
                $anggotaRoleId = DB::table('roles')->where('name', 'anggota')->value('id');
            }

            // Get emails dari batch
            $emails = array_column($userBatch, 'email');

            // Cek user yang sudah exist berdasarkan email - SINGLE QUERY
            $existingUsers = DB::table('users')
                ->whereIn('email', $emails)
                ->get(['id', 'email', 'name'])
                ->keyBy('email');

            // Get existing roles untuk batch ini - SINGLE QUERY
            $existingUserIds = $existingUsers->pluck('id')->toArray();
            $existingRoles = [];
            if (! empty($existingUserIds)) {
                $existingRoles = DB::table('model_has_roles')
                    ->whereIn('model_id', $existingUserIds)
                    ->where('role_id', $anggotaRoleId)
                    ->where('model_type', 'App\\Models\\User')
                    ->pluck('model_id')
                    ->flip()
                    ->toArray();
            }

            $usersToInsert = [];
            $usersToUpdate = [];
            $userMapping = []; // email => user_id

            foreach ($userBatch as $user) {
                $email = $user['email'];
                unset($user['_temp_username']);

                if (isset($existingUsers[$email])) {
                    // User sudah ada - collect untuk bulk update
                    $userId = $existingUsers[$email]->id;
                    $userMapping[$email] = $userId;

                    $usersToUpdate[] = [
                        'id' => $userId,
                        'name' => $user['name'],
                        'password' => $user['password'],
                        'email_verified_at' => $user['email_verified_at'],
                        'updated_at' => $user['updated_at'],
                    ];

                    // Check jika role belum ada
                    if (! isset($existingRoles[$userId])) {
                        $roleBatch[] = [
                            'role_id' => $anggotaRoleId,
                            'model_type' => 'App\\Models\\User',
                            'model_id' => $userId,
                        ];
                    }
                } else {
                    // User baru - insert
                    $usersToInsert[] = $user;
                }
            }

            // Bulk update users
            foreach ($usersToUpdate as $userData) {
                $userId = $userData['id'];
                unset($userData['id']);
                DB::table('users')->where('id', $userId)->update($userData);
            }

            // Insert users baru
            if (! empty($usersToInsert)) {
                DB::table('users')->insert($usersToInsert);

                // Get IDs user yang baru di-insert
                $newEmails = array_column($usersToInsert, 'email');
                $newUsers = DB::table('users')->whereIn('email', $newEmails)->get(['id', 'email'])->keyBy('email');

                foreach ($newUsers as $email => $user) {
                    $userMapping[$email] = $user->id;

                    // Add role untuk user baru
                    $roleBatch[] = [
                        'role_id' => $anggotaRoleId,
                        'model_type' => 'App\\Models\\User',
                        'model_id' => $user->id,
                    ];
                }
            }

            // Map user_id ke member dan work data berdasarkan email
            foreach ($memberBatch as &$member) {
                $username = $member['_temp_username'];
                unset($member['_temp_username']);

                // Cari email dari userBatch berdasarkan username
                $email = null;
                foreach ($userBatch as $user) {
                    if ($user['name'] === $username) {
                        $email = $user['email'];
                        break;
                    }
                }

                if ($email && isset($userMapping[$email])) {
                    $member['user_id'] = $userMapping[$email];
                }
            }

            foreach ($workBatch as &$work) {
                $username = $work['_temp_username'];
                unset($work['_temp_username']);

                // Cari email dari userBatch berdasarkan username
                $email = null;
                foreach ($userBatch as $user) {
                    if ($user['name'] === $username) {
                        $email = $user['email'];
                        break;
                    }
                }

                if ($email && isset($userMapping[$email])) {
                    $work['user_id'] = $userMapping[$email];
                }
            }

            // Upsert member profiles (insert or update)
            foreach ($memberBatch as $member) {
                if (isset($member['user_id'])) {
                    DB::table('member_profiles')->updateOrInsert(
                        ['user_id' => $member['user_id']],
                        $member
                    );
                }
            }

            // Upsert work data (insert or update)
            foreach ($workBatch as $work) {
                if (isset($work['user_id'])) {
                    DB::table('work_data')->updateOrInsert(
                        ['user_id' => $work['user_id']],
                        $work
                    );
                }
            }

            // Insert role assignments
            if (! empty($roleBatch)) {
                DB::table('model_has_roles')->insert($roleBatch);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('Error inserting batch: '.$e->getMessage());
            throw $e;
        }
    }

    /**
     * Parse tanggal dari format DD/MM/YYYY
     */
    private function parseDate(?string $date): ?string
    {
        if (empty($date)) {
            return null;
        }

        try {
            $parts = explode('/', $date);
            if (count($parts) === 3) {
                return sprintf('%s-%s-%s', $parts[2], $parts[1], $parts[0]); // YYYY-MM-DD
            }
        } catch (\Exception $e) {
            return null;
        }

        return null;
    }

    /**
     * Parse jenis kelamin
     */
    private function parseGender(?string $gender): ?string
    {
        if (empty($gender)) {
            return null;
        }

        $gender = strtolower($gender);

        if (str_contains($gender, 'laki')) {
            return 'L';
        }

        if (str_contains($gender, 'perempuan')) {
            return 'P';
        }

        return null;
    }

    /**
     * Split nama menjadi gelar depan, nama lengkap, dan gelar belakang
     */
    private function splitNameAndTitles(?string $fullName): array
    {
        if (empty($fullName)) {
            return ['gelar_depan' => null, 'nama_lengkap' => null, 'gelar_belakang' => null];
        }

        $fullName = trim($fullName);

        // Daftar gelar depan yang umum
        $gelarDepanList = ['Dr\.', 'Prof\.', 'Ir\.', 'Drs\.', 'Dra\.', 'H\.', 'Hj\.', 'KH\.'];

        // Daftar gelar belakang yang umum
        $gelarBelakangList = ['S\.Pd\.?I?', 'M\.Pd\.?I?', 'S\.Ag', 'M\.Ag', 'S\.Si', 'M\.Si', 'S\.Kom', 'M\.Kom', 'S\.T', 'M\.T', 'S\.E', 'M\.E', 'S\.H', 'M\.H', 'S\.Sos', 'M\.Sos'];

        $gelarDepan = '';
        $namaLengkap = $fullName;
        $gelarBelakang = '';

        // Ekstrak gelar depan
        foreach ($gelarDepanList as $gelar) {
            if (preg_match('/^('.$gelar.')\s+(.+)$/i', $namaLengkap, $matches)) {
                $gelarDepan .= ($gelarDepan ? ' ' : '').trim($matches[1]);
                $namaLengkap = trim($matches[2]);
            }
        }

        // Ekstrak gelar belakang
        foreach ($gelarBelakangList as $gelar) {
            if (preg_match('/^(.+?)[,\s]+('.$gelar.')(.*)$/i', $namaLengkap, $matches)) {
                $namaLengkap = trim($matches[1]);
                $gelarBelakang = trim($matches[2]).trim($matches[3]);
                break;
            }
        }

        // Clean up gelar belakang (hapus koma di awal)
        $gelarBelakang = ltrim($gelarBelakang, ',');
        $gelarBelakang = trim($gelarBelakang);

        return [
            'gelar_depan' => $gelarDepan ?: null,
            'nama_lengkap' => $namaLengkap,
            'gelar_belakang' => $gelarBelakang ?: null,
        ];
    }

    /**
     * Clean text dari karakter aneh
     */
    private function cleanText(?string $text): ?string
    {
        if (empty($text)) {
            return null;
        }

        $text = trim($text);
        $text = preg_replace('/\s+/', ' ', $text); // Multiple spaces jadi 1 space

        return $text ?: null;
    }

    /**
     * Clean phone number
     */
    private function cleanPhone(?string $phone): ?string
    {
        if (empty($phone)) {
            return null;
        }

        // Hapus semua karakter selain angka dan +
        $phone = preg_replace('/[^0-9+]/', '', $phone);

        // Jika diawali 0, ganti dengan +62
        if (substr($phone, 0, 1) === '0') {
            $phone = '+62'.substr($phone, 1);
        }

        return $phone ?: null;
    }

    /**
     * Map jenis kelamin ke enum value
     */
    private function mapJenisKelamin(?string $jenisKelamin): ?string
    {
        if (empty($jenisKelamin)) {
            return null;
        }

        $jenisKelamin = strtoupper(trim($jenisKelamin));

        // Map ke enum JenisKelaminEnum
        $mapping = [
            'L' => 'Laki-laki',
            'LAKI' => 'Laki-laki',
            'LAKI-LAKI' => 'Laki-laki',
            'P' => 'Perempuan',
            'PEREMPUAN' => 'Perempuan',
        ];

        return $mapping[$jenisKelamin] ?? null;
    }

    /**
     * Map agama ke enum value
     */
    private function mapAgama(?string $agama): ?string
    {
        if (empty($agama)) {
            return null;
        }

        $agama = trim($agama);

        // Map ke enum AgamaEnum
        $mapping = [
            'Islam' => 'Islam',
            'Kristen' => 'Kristen',
            'Katolik' => 'Katolik',
            'Hindu' => 'Hindu',
            'Budha' => 'Budha',
            'Buddha' => 'Budha',
            'Konghucu' => 'Konghucu',
            'Kong Hu Cu' => 'Konghucu',
        ];

        return $mapping[$agama] ?? 'Islam'; // Default Islam
    }

    /**
     * Map golongan darah ke enum value
     */
    private function mapGolDarah(?string $golDarah): ?string
    {
        if (empty($golDarah)) {
            return null;
        }

        $golDarah = strtoupper(trim($golDarah));

        // Map ke enum GolDarahEnum
        $mapping = [
            'A' => 'A',
            'B' => 'B',
            'AB' => 'AB',
            'O' => 'O',
        ];

        return $mapping[$golDarah] ?? null;
    }

    /**
     * Map pendidikan ke enum value
     */
    private function mapPendidikan(?string $pendidikan): ?string
    {
        if (empty($pendidikan)) {
            return 'S1'; // Default
        }

        $pendidikan = strtoupper(trim($pendidikan));

        // Map ke enum PendidikanEnum
        if (str_contains($pendidikan, 'D3') || str_contains($pendidikan, 'D2') || str_contains($pendidikan, 'DIPLOMA')) {
            return 'D3/D2';
        }

        if (str_contains($pendidikan, 'S3') || str_contains($pendidikan, 'DOKTOR')) {
            return 'S3';
        }

        if (str_contains($pendidikan, 'S2') || str_contains($pendidikan, 'MAGISTER') || str_contains($pendidikan, 'MASTER')) {
            return 'S2';
        }

        if (str_contains($pendidikan, 'S1') || str_contains($pendidikan, 'SARJANA')) {
            return 'S1';
        }

        return 'S1'; // Default
    }

    /**
     * Map sertifikat pendidik ke enum value
     */
    private function mapSertifikatPendidik(?string $sertifikat): ?string
    {
        if (empty($sertifikat)) {
            return 'Belum';
        }

        $sertifikat = strtolower(trim($sertifikat));

        // Map ke enum SertifikatPendidikEnum
        if (str_contains($sertifikat, 'sudah') || str_contains($sertifikat, 'ada') || str_contains($sertifikat, 'ya')) {
            return 'Sudah';
        }

        if (str_contains($sertifikat, 'proses')) {
            return 'Dalam Proses';
        }

        return 'Belum';
    }

    /**
     * Map jenjang mengajar ke enum value
     */
    private function mapJenjangMengajar(?string $jenjang): ?string
    {
        if (empty($jenjang)) {
            return 'SD/MI'; // Default
        }

        $jenjang = strtoupper(trim($jenjang));

        // Map ke enum JenjangMengajarEnum
        if (str_contains($jenjang, 'PAUD') || str_contains($jenjang, 'KB') || str_contains($jenjang, 'TPA')) {
            return 'PAUD';
        }

        if (str_contains($jenjang, 'TK') || str_contains($jenjang, 'RA') || str_contains($jenjang, 'RAUDHATUL')) {
            return 'TK/RA';
        }

        if (str_contains($jenjang, 'SMP') || str_contains($jenjang, 'MTS') || str_contains($jenjang, 'TSANAWIYAH')) {
            return 'SMP/MTS';
        }

        if (str_contains($jenjang, 'SMA') || str_contains($jenjang, 'MA') || str_contains($jenjang, 'ALIYAH')) {
            return 'SMA/MA';
        }

        if (str_contains($jenjang, 'SMK')) {
            return 'SMK';
        }

        if (str_contains($jenjang, 'SD') || str_contains($jenjang, 'MI') || str_contains($jenjang, 'IBTIDAIYAH')) {
            return 'SD/MI';
        }

        return 'SD/MI'; // Default
    }

    /**
     * Map status pegawai ke enum value
     */
    private function mapStatusPegawai(?string $status): ?string
    {
        if (empty($status)) {
            return 'PNS'; // Default
        }

        $status = strtoupper(trim($status));

        // Map ke enum StatusPegawaiEnum
        if (str_contains($status, 'PNS')) {
            return 'PNS';
        }

        if (str_contains($status, 'PPPK') || str_contains($status, 'P3K')) {
            return 'PPPK';
        }

        if (str_contains($status, 'GTT') || str_contains($status, 'TIDAK TETAP')) {
            return 'GTT (Guru Tidak Tetap)';
        }

        if (str_contains($status, 'GTY') || str_contains($status, 'YAYASAN')) {
            return 'GTY (Guru Tetap Yayasan)';
        }

        if (str_contains($status, 'HONORER') || str_contains($status, 'HONOR')) {
            return 'Honorer';
        }

        return 'PNS'; // Default
    }

    /**
     * Clean pangkat/golongan
     */
    private function cleanPangkatGol(?string $pangkatGol): ?string
    {
        if (empty($pangkatGol)) {
            return null;
        }

        return $this->cleanText($pangkatGol);
    }
}
