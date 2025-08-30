<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Traits\FakeFactory;
use App\Models\UserProfile;
use App\Models\User;
use Carbon\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class UserProfileFactory extends Factory
{
    use FakeFactory;

    protected $model = UserProfile::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $uniqueMeId = self::uniqueMe('user_profiles');
        $isEmailAdded = (fake()->boolean()) ? self::uniqueEmail(fake()->unique()->safeEmail(), $uniqueMeId) : null;
        $isPhoneNumberAdded = (fake()->boolean()) ? self::uniquePhoneNumber($uniqueMeId) : null;
        $isWhatsAppNumberAdded = (fake()->boolean()) ? self::uniquePhoneNumber($uniqueMeId) : null;
        $isHouseNameOrNumber = (fake()->boolean()) ? fake()->words(3, true) : fake()->buildingNumber();

        return [
            //'user_id' => User::factory(),
            'profile_id' => self::uniqueProfileId($uniqueMeId),
            'profile_biography' => fake()->paragraph(rand(2, 10), false),
            'alternate_email' => $isEmailAdded,
            'alternate_phone_number' => $isPhoneNumberAdded,
            'whatsapp_number' => $isWhatsAppNumberAdded,
            'alternate_email_verified_at' => ($isEmailAdded && fake()->boolean()) ? now() : null,
            'alternate_phone_number_verified_at' => ($isPhoneNumberAdded && fake()->boolean()) ? Carbon::now()->addDays(rand(5, 20)) : null,
            'whatsapp_number_verified_at' => ($isWhatsAppNumberAdded && fake()->boolean()) ? Carbon::now()->addDays(rand(5, 20)) : null,
            'profile_image' => (fake()->boolean()) ? 'dummy-user-profile-image.png' : null,
            'cover_image' => (fake()->boolean()) ? 'dummy-user-cover-image.png' : null,
            'sex' => (fake()->boolean()) ? fake()->randomElement(['male', 'female', 'others']) : null,
            'dob' => (fake()->boolean()) ? fake()->date('Y-m-d') : null,
            'address' => (fake()->boolean()) ? fake()->address() : null,
            'landmark' => (fake()->boolean()) ? fake()->streetAddress() : null,
            'house_name_no' => (fake()->boolean()) ? $isHouseNameOrNumber : null,
            'street_name' => (fake()->boolean()) ? fake()->streetName() : null,
            'city' => (fake()->boolean()) ? fake()->city() : null,
            'state' => (fake()->boolean()) ? fake()->state() : null,
            'pincode' => (fake()->boolean()) ? fake()->postcode() : null,
            'country_code' => (fake()->boolean()) ? fake()->countryCode() : null,
            'full_address' => (fake()->boolean()) ? self::fullAddress() : null,
            'geo_address' => (fake()->boolean()) ? self::geoAddress() : null,
        ];
    }
}
