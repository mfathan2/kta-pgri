<?php

namespace Tests\Feature;

use App\Models\MemberProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_update_profile_creates_submission()
    {
        $user = User::factory()->create();
        $profile = MemberProfile::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user);

        $response = $this->put(route('profile.update', $profile), [
            'nik' => '1234567890',
            'nama_lengkap' => 'Nama Baru',
            'hp' => '08123456789',
        ]);

        $response->assertRedirect('http://ktapgri.test/dashboard');

        $this->assertDatabaseHas('member_profiles', [
            'id' => $profile->id,
            'nik' => '1234567890',
            'nama_lengkap' => 'Nama Baru',
            'hp' => '08123456789',
        ]);

        $this->assertDatabaseHas('profile_submissions', [
            'member_profile_id' => $profile->id,
            'user_id' => $user->id,
            'status' => 'pending',
        ]);
    }
}
