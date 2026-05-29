<?php

/**
 * CreateCustomerTest.php
 * Author: Kashif Bhatti
 * 11/09/2025
 */

use App\Actions\Customer\RegisterAction;
use App\Models\Country;
use App\Models\Language;
use Illuminate\Support\Facades\Hash;

test('can create a new customer', function () {

    $registerAction = new RegisterAction();
    $password = Hash::make('password123');
    $dob = now()->subYears(25);

    $userData = [
        'first_name' => fake()->firstName(),
        'last_name' => fake()->lastName(),
        'email' => fake()->unique()->safeEmail(),
        'password' => $password,
        'dob' => $dob,
        'newsletterEmail' => false,
        'newsletterSms' => false,
        'newsletterPush' => false,
    ];

    $profileData = [
        'sex' => 1,
        'interestedIn' => 0,
        'fromAge' => 18,
        'toAge' => 35,
        'city' => 'London',
        'location' => 'London, UK',
        'country_id' => Country::whereIso('GB')->first()->id,
        'language_id' => Language::whereLocale('en')->first()->id,
        'lat' => 51.50744560, // Example latitude for London
        'lon' => -0.12776530, // Example longitude for London
    ];

    $user = $registerAction->handle($userData, $profileData);

    $this->expect($user)->whereNotNull('id')
        ->and($user->first_name)->toBe($userData['first_name'])
        ->and($user->email)->toBe($userData['email']);

    $data = [
        'first_name' => $userData['first_name'],
        'last_name' => $userData['last_name'],
        'email' => $userData['email'],
        'password' => $password,
    ];
    $this->assertDatabaseHas('users', $data);

    $data = [
        'dob' => \Carbon\Carbon::parse($dob)->format('Y-m-d'),
        'sex' => $profileData['sex'],
        'sexual_preference' => $profileData['interestedIn'],
        'age' => 25,
        'min_age' => $profileData['fromAge'],
        'max_age' => $profileData['toAge'],
        'city' => $profileData['city'],
        'latitude' => $profileData['lat'],
        'longitude' => $profileData['lon'],
        'country_id' => $profileData['country_id'],
    ];
    $this->assertDatabaseHas('profiles', $data);
});
