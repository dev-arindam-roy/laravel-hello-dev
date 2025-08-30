<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Traits\FakeFactory;
use App\Models\UserAccountBusiness;
use App\Models\UserAccount;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UserBusiness>
 */
class UserAccountBusinessFactory extends Factory
{
    use FakeFactory;

    protected $model = UserAccountBusiness::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $isHouseNameOrNumber = (fake()->boolean()) ? fake()->words(3, true) : fake()->buildingNumber();

        return [
            //'user_id' => User::factory(),
            //'user_account_id' => UserAccount::factory(),
            'name' => fake()->company() . ' ' . fake()->companySuffix(),
            'logo' => (fake()->boolean()) ? 'dummy-user-business-logo.png' : null,
            'email' => (fake()->boolean()) ? fake()->unique()->safeEmail() : null,
            'phone_number1' => (fake()->boolean()) ? self::businessPhoneNumber() : null,
            'phone_number2' => (fake()->boolean()) ? self::businessPhoneNumber() : null,
            'whatsapp_number' => (fake()->boolean()) ? self::removePhoneNumberFormat(fake()->phoneNumber()) : null,
            'address' => (fake()->boolean()) ? fake()->address() : null,
            'landmark' => (fake()->boolean()) ? fake()->streetAddress() : null,
            'building_name_no' => (fake()->boolean()) ? $isHouseNameOrNumber : null,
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
