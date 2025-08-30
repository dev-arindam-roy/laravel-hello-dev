<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Traits\FakeFactory;
use App\Models\UserBusinessAccountUser;
use App\Models\UserAccountBusiness;
use App\Models\UserAccount;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UserBusinessAccountUser>
 */
class UserBusinessAccountUserFactory extends Factory
{

    use FakeFactory;

    protected $model = UserBusinessAccountUser::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //'user_id' => User::factory(),
            //'user_account_id' => UserAccount::factory(),
            //'user_business_account_id' => UserAccountBusiness::factory(),
            'status' => fake()->randomKey(['0' => 'Inactive', '1' => 'Active']),
        ];
    }
}
