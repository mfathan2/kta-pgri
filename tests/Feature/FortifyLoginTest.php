<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

describe('Fortify Login', function () {
    beforeEach(function () {
        \Artisan::call('migrate');
    });

    it('login dengan email berhasil', function () {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'npa' => '12345678',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->post('/masuk', [
            'login' => 'test@example.com',
            'password' => 'password123',
        ]);
        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    });

    it('login dengan NPA berhasil', function () {
        $user = User::factory()->create([
            'email' => 'test2@example.com',
            'npa' => '87654321',
            'password' => Hash::make('password456'),
        ]);

        $response = $this->post('/masuk', [
            'login' => '87654321',
            'password' => 'password456',
        ]);
        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    });

    it('login gagal jika password salah', function () {
        $user = User::factory()->create([
            'email' => 'test3@example.com',
            'npa' => '11223344',
            'password' => Hash::make('benar'),
        ]);

        $response = $this->post('/masuk', [
            'login' => 'test3@example.com',
            'password' => 'salah',
        ]);
        $response->assertSessionHasErrors();
        $this->assertGuest();
    });
});
