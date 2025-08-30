<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Traits\FakeFactory;
use App\Models\UserAdditionalInformation;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UserAdditionalInformation>
 */
class UserAdditionalInformationFactory extends Factory
{
    use FakeFactory;

    protected $model = UserAdditionalInformation::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //'user_id' => User::factory(),
            'facebook_profile_url' => (fake()->boolean()) ? fake()->url() : null,
            'instagram_profile_url' => (fake()->boolean()) ? fake()->url() : null,
            'linkedin_profile_url' => (fake()->boolean()) ? fake()->url() : null,
            'github_profile_url' => (fake()->boolean()) ? fake()->url() : null,
            'twitter_profile_url' => (fake()->boolean()) ? fake()->url() : null,
            'skype_id' => (fake()->boolean()) ? 'skype-' . fake()->randomNumber(5, true) : null,
            'telegram_id' => (fake()->boolean()) ? 'TG-' . fake()->bothify('?????-#####') : null,
            'slack_id' => (fake()->boolean()) ? fake()->lexify('slack-????????') : null,
            'discord_id' => (fake()->boolean()) ? fake()->numerify('discord-########') : null,
        ];
    }
}
