<?php

namespace Database\Factories;

use App\Enums\ActivityType;
use App\Models\Activity;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Activity>
 */
class ActivityFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Activity::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = $this->faker->randomElement(ActivityType::cases());
        $metadata = $type->getMetadata();

        return [
            'title' => $metadata['title'],
            'description' => $this->faker->sentence,
            'icon' => $metadata['icon'],
            'icon_color' => $metadata['color'],
            'type' => $type,
            'user_id' => User::factory(),
        ];
    }
}
