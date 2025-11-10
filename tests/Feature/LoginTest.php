beforeEach(function () {
    \Artisan::call('migrate');
});
<?php
use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('login dengan email berhasil', function () {
    $user = User::factory()->create([
        'email' => 'test@example.com',
        'password' => Hash::make('password123'),
        'npa' => '12345678',
    ]);

    $response = $this->post('/login', [
        'login' => 'test@example.com',
        'password' => 'password123',
    ]);

    $response->assertRedirect('/dashboard');
    $this->assertAuthenticatedAs($user);
});

test('login dengan NPA berhasil', function () {
    $user = User::factory()->create([
        'email' => 'test2@example.com',
        'password' => Hash::make('password456'),
        'npa' => '87654321',
    ]);

    $response = $this->post('/login', [
        'login' => '87654321',
        'password' => 'password456',
    ]);

    $response->assertRedirect('/dashboard');
    $this->assertAuthenticatedAs($user);
});

test('login gagal jika password salah', function () {
    $user = User::factory()->create([
        'email' => 'test3@example.com',
        'password' => Hash::make('benar'),
        'npa' => '11223344',
    ]);

    $response = $this->post('/login', [
        'login' => 'test3@example.com',
        'password' => 'salah',
    ]);

    $response->assertSessionHasErrors();
    $this->assertGuest();
});
