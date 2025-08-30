<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Traits\FakeFactory;
use Carbon\Carbon;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    use FakeFactory;

    protected $model = User::class;

    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $uniqueMeId = self::uniqueMe('users'); 
        $isEmailVerified = fake()->boolean();
        $isPhoneNumberAdded = (fake()->boolean()) ? self::uniquePhoneNumber($uniqueMeId) : null; 
        
        return [
            'salutation' => self::salutation(fake()->randomElement(['Male', 'Female', 'Other', ''])),
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => self::uniqueEmail(fake()->unique()->safeEmail(), $uniqueMeId),
            'username' => (fake()->boolean()) ? self::uniqueUsername(fake()->userName(), $uniqueMeId) : null,
            'phone_number' => $isPhoneNumberAdded,
            'email_verified_at' => ($isEmailVerified) ? now() : null,
            'phone_number_verified_at' => (fake()->boolean() && !empty($isPhoneNumberAdded)) ? Carbon::now()->addDays(rand(5, 20)) : null,
            'password' => Hash::make('Test#123456'),
            'status' => ($isEmailVerified) ? fake()->randomKey(['0' => 'Inactive', '1' => 'Active']) : 0,
            'remember_token' => Str::random(10),
            'deleted_at' => (fake()->boolean()) ? now() : null,
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
