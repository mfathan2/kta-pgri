<?php

use App\Models\KtaCard;
use App\Models\ProfileSubmission;
use App\Models\User;
use App\Services\KtaCardService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
});

it('generates unique KTA card number', function () {
    $service = new KtaCardService;

    $number1 = $service->generateCardNumber();
    $number2 = $service->generateCardNumber();

    expect($number1)->toStartWith('KTA');
    expect($number2)->toStartWith('KTA');
    expect(strlen($number1))->toBe(11); // KTA + 8 digits
    expect($number1)->not->toBe($number2);
});

it('creates KTA card with correct data', function () {
    $service = new KtaCardService;

    $ktaCard = $service->createCard($this->user);

    expect($ktaCard)->toBeInstanceOf(KtaCard::class);
    expect($ktaCard->user_id)->toBe($this->user->id);
    expect($ktaCard->card_number)->toStartWith('KTA');
    expect($ktaCard->status)->toBe('active');
    expect($ktaCard->issue_date)->not->toBeNull();
    expect($ktaCard->expiry_date)->not->toBeNull();

    // Check 5 year validity
    $issueDate = $ktaCard->issue_date;
    $expiryDate = $ktaCard->expiry_date;
    expect($issueDate->diffInYears($expiryDate))->toEqual(5);
});

it('does not create duplicate KTA if user already has active card', function () {
    $service = new KtaCardService;

    $firstCard = $service->createCard($this->user);
    $secondCard = $service->createCard($this->user);

    expect($firstCard->id)->toBe($secondCard->id);
    expect(KtaCard::where('user_id', $this->user->id)->count())->toBe(1);
});

it('can manually create KTA card for approved member', function () {
    $user = User::factory()->create(['email' => 'member@example.com']);

    // Simulate that user has approved profile
    ProfileSubmission::factory()->create([
        'user_id' => $user->id,
        'type' => 'profile_complete',
        'status' => 'approved',
    ]);

    // Admin manually creates KTA through Filament resource
    $service = new KtaCardService;
    $ktaCard = $service->createCard($user);

    expect($ktaCard)->toBeInstanceOf(KtaCard::class);
    expect($ktaCard->user_id)->toBe($user->id);
    expect($ktaCard->card_number)->toStartWith('KTA');
    expect($ktaCard->status)->toBe('active');
});

it('can create multiple KTA cards for different users', function () {
    $user1 = User::factory()->create();
    $user2 = User::factory()->create();

    $service = new KtaCardService;

    $ktaCard1 = $service->createCard($user1);
    $ktaCard2 = $service->createCard($user2);

    expect($ktaCard1->user_id)->toBe($user1->id);
    expect($ktaCard2->user_id)->toBe($user2->id);
    expect($ktaCard1->card_number)->not->toBe($ktaCard2->card_number);
    expect(KtaCard::count())->toBe(2);
});

it('checks if KTA card is expired', function () {
    $service = new KtaCardService;

    // Create expired card
    $expiredCard = KtaCard::factory()->create([
        'user_id' => $this->user->id,
        'expiry_date' => now()->subDay(),
        'status' => 'active',
    ]);

    expect($service->isExpired($expiredCard))->toBeTrue();

    // Create active card
    $activeCard = KtaCard::factory()->create([
        'user_id' => $this->user->id,
        'expiry_date' => now()->addYear(),
        'status' => 'active',
    ]);

    expect($service->isExpired($activeCard))->toBeFalse();
});

it('updates expired card status', function () {
    $service = new KtaCardService;

    $card = KtaCard::factory()->create([
        'user_id' => $this->user->id,
        'expiry_date' => now()->subDay(),
        'status' => 'active',
    ]);

    $service->updateExpiredStatus($card);

    expect($card->fresh()->status)->toBe('expired');
});
