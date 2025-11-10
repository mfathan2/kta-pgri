<?php

use App\Livewire\ProfileComplete;
use App\Models\User;
use Livewire\Livewire;

use function Pest\Laravel\actingAs;

test('profile complete page can be rendered', function () {
    $user = User::factory()->create();

    actingAs($user)
        ->get('/profile/complete')
        ->assertSuccessful()
        ->assertSeeLivewire(ProfileComplete::class);
});

test('can submit complete profile with all data', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test(ProfileComplete::class)
        ->set('nama_lengkap', 'John Doe')
        ->set('nik', '1234567890123456')
        ->set('tmp_lhr', 'Surabaya')
        ->set('tgl_lhr', '1990-01-01')
        ->set('jenis_kelamin', 'Laki-laki')
        ->set('agama', 'Islam')
        ->set('alamat_ktp', 'Jl. Test No. 123')
        ->set('no_hp', '081234567890')
        ->set('nama_instansi', 'SD Negeri 1')
        ->set('status_pegawai', 'PNS')
        ->set('jenjang_mengajar', 'SD')
        ->set('pendidikan', 'S1')
        ->set('currentStep', 3)
        ->call('submit');

    expect($user->fresh()->memberProfile)->not->toBeNull();
});

test('step 1 validation requires all fields', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test(ProfileComplete::class)
        ->set('currentStep', 1)
        ->call('nextStep')
        ->assertHasErrors(['nama_lengkap', 'nik', 'tmp_lhr', 'tgl_lhr', 'jenis_kelamin', 'agama', 'alamat_ktp', 'no_hp']);
});

test('step 2 validation requires work fields', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test(ProfileComplete::class)
        ->set('currentStep', 2)
        ->call('nextStep')
        ->assertHasErrors(['nama_instansi', 'status_pegawai', 'jenjang_mengajar', 'pendidikan']);
});
