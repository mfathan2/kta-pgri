<?php

use App\Enums\AgamaEnum;
use App\Enums\GolDarahEnum;
use App\Enums\JenisKelaminEnum;
use App\Models\KtaCard;
use App\Models\KtaRequest;
use App\Models\MemberProfile;
use App\Models\ProfileSubmission;
use App\Models\User;
use App\Models\UserDocument;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;
use function Pest\Livewire\livewire;

uses(RefreshDatabase::class);

it('shows dashboard page for authenticated user', function () {
    /** @var User $user */
    $user = User::factory()->create();

    // Create a profile with default values
    $profile = MemberProfile::factory()->create([
        'user_id' => $user->id,
        'nama_lengkap' => 'Test User',
        'nik' => '1234567890',
        'tmp_lhr' => 'Jakarta',
        'tgl_lhr' => '1990-01-01',
        'jenis_kelamin' => JenisKelaminEnum::LAKI_LAKI->value,
        'agama' => AgamaEnum::ISLAM->value,
        'gol_darah' => GolDarahEnum::A->value,
        'hp' => '08123456789',
        'status' => 'active',
    ]);

    actingAs($user)->get('/dashboard')
        ->assertOk()
        ->assertSeeLivewire('dashboard');
});

it('redirects unauthenticated user to login', function () {
    get('/dashboard')->assertRedirect('/login');
});

test('dashboard component is properly mounted with complete data', function () {
    /** @var User $user */
    $user = User::factory()->create();

    // Create test data with factory state
    $profile = MemberProfile::factory()->create([
        'user_id' => $user->id,
        'status' => 'active',
        'nik' => '1234567890',
        'nama_lengkap' => 'Test User',
        'tmp_lhr' => 'Test City',
        'tgl_lhr' => '1990-01-01',
        'jenis_kelamin' => JenisKelaminEnum::LAKI_LAKI->value,
        'agama' => AgamaEnum::ISLAM->value,
        'gol_darah' => GolDarahEnum::A->value,
        'alamat_ktp' => 'Test Address',
        'pos' => '12345',
        'hp' => '08123456789',
    ]);

    // Create active KTA card
    $ktaCard = KtaCard::factory()->create([
        'user_id' => $user->id,
        'status' => 'active',
        'expiry_date' => now()->addMonths(6),
    ]);

    // Create KTA request
    $ktaRequest = KtaRequest::factory()->create([
        'user_id' => $user->id,
        'status' => 'pending',
    ]);

    // Create profile submission
    $profileSubmission = ProfileSubmission::factory()->create([
        'user_id' => $user->id,
        'status' => 'pending',
    ]);

    // Create documents
    $documents = UserDocument::factory(3)->create([
        'user_id' => $user->id,
        'status' => 'verified',
    ]);

    actingAs($user);

    livewire('dashboard')
        ->assertSet('profile.id', $profile->id)
        ->assertSet('profileCompleteness', 100)
        ->assertSet('profile.id', $profile->id)
        ->assertSee('100%')
        ->assertSee('Anggota Aktif')
        ->assertSee('3 Terverifikasi')
        ->assertSee('Pengajuan Aktif')
        ->assertSee(Carbon::parse($ktaCard->expiry_date)->format('d M Y'))
        ->assertDontSee('Lengkapi Profil Anda');
});

test('dashboard shows correct profile completion percentage', function () {
    /** @var User $user */
    $user = User::factory()->create();

    // Create profile with partial data (3 dari 8 field wajib)
    $profile = MemberProfile::factory()->create([
        'user_id' => $user->id,
        'status' => 'pending',
        'nama_lengkap' => 'Test User',
        'nik' => '1234567890',
        'hp' => '08123456789',
        'tmp_lhr' => null,
        'tgl_lhr' => null,
        'jenis_kelamin' => null,
        'agama' => null,
        'gol_darah' => null,
    ]);

    actingAs($user);

    // Should show 38% completion (3 out of 8 required fields)
    livewire('dashboard')
        ->assertSet('profileCompleteness', 38)
        ->assertSee('38%')
        ->assertSee('Lengkapi Profil');
});

test('dashboard shows correct status for new user', function () {
    /** @var User $user */
    $user = User::factory()->create();

    actingAs($user);

    // Should show 0% completion and "Belum Terdaftar" status for new users
    livewire('dashboard')
        ->assertSet('profileCompleteness', 0)
        ->assertSee('0%')
        ->assertSee('Belum Terdaftar')
        ->assertSee('Buat Profil');
});

test('dashboard shows KTA expiration warning', function () {
    /** @var User $user */
    $user = User::factory()->create();

    // Create profile with active status
    $profile = MemberProfile::factory()->create([
        'user_id' => $user->id,
        'status' => 'active',
    ]);

    // Create soon-to-expire KTA card
    $ktaCard = KtaCard::factory()->create([
        'user_id' => $user->id,
        'status' => 'active',
        'expiry_date' => now()->addMonth(), // Will expire in 1 month
    ]);

    actingAs($user);

    livewire('dashboard')
        ->assertSee('KTA Akan Kadaluarsa')
        ->assertSee(Carbon::parse($ktaCard->expiry_date)->format('d M Y'));
});

test('dashboard shows expired KTA notification', function () {
    /** @var User $user */
    $user = User::factory()->create();

    // Create profile with active status
    $profile = MemberProfile::factory()->create([
        'user_id' => $user->id,
        'status' => 'active',
    ]);

    // Create expired KTA card
    $ktaCard = KtaCard::factory()->create([
        'user_id' => $user->id,
        'status' => 'active',
        'expiry_date' => now()->subDay(), // Expired yesterday
    ]);

    actingAs($user);

    livewire('dashboard')
        ->assertSee('Kartu Anggota Kadaluarsa')
        ->assertSee('KTA Anda telah kadaluarsa');
});

test('dashboard shows correct activity feed', function () {
    /** @var User $user */
    $user = User::factory()->create();

    // Create various activities
    $ktaRequest = KtaRequest::factory()->create([
        'user_id' => $user->id,
        'status' => 'pending',
        'created_at' => now()->subHours(2),
    ]);

    $profileSubmission = ProfileSubmission::factory()->create([
        'user_id' => $user->id,
        'status' => 'approved',
        'created_at' => now()->subHour(),
    ]);

    $document = UserDocument::factory()->create([
        'user_id' => $user->id,
        'status' => 'pending',
        'created_at' => now(),
    ]);

    actingAs($user);

    livewire('dashboard')
        ->assertSee($user->name)
        ->assertSee('mengajukan permohonan KTA')
        ->assertSee('mengajukan perubahan data profil')
        ->assertSee('mengunggah dokumen baru');
});

test('dashboard handles non-existent profile gracefully', function () {
    /** @var User $user */
    $user = User::factory()->create();

    actingAs($user);

    livewire('dashboard')
        ->assertSet('profileCompleteness', 0)
        ->assertSet('profile', null)
        ->assertSee('Belum Terdaftar')
        ->assertSee('0%')
        ->assertSee('Buat Profil');
});

test('dashboard redirects to profile creation page', function () {
    /** @var User $user */
    $user = User::factory()->create();
    actingAs($user);

    livewire('dashboard')
        ->call('createProfile')
        ->assertRedirect('/profile/create');
});
