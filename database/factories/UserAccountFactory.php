<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Traits\FakeFactory;
use App\Models\UserAccount;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class UserAccountFactory extends Factory
{
    use FakeFactory;

    protected $model = UserAccount::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $uniqueMeId = self::uniqueMe('user_accounts');

        return [
            //'user_id' => User::factory(),
            'account_id' => self::uniqueAccountId($uniqueMeId),
            'account_name' => fake()->company() . ' ' . fake()->companySuffix(),
            'account_logo' => (fake()->boolean()) ? 'dummy-user-account-logo.png' : null,
            'account_info' => (fake()->boolean()) ? fake()->paragraph(rand(2, 5), false) : null,
            'status' => fake()->randomKey(['0' => 'Inactive', '1' => 'Active']),
        ];
    }
}
