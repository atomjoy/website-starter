<?php

namespace Database\Factories;

use App\Enums\LeadStatus;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Lead>
 */
class LeadFactory extends Factory
{
    public function definition(): array
    {
        $this->faker = \Faker\Factory::create('pl_PL');

        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->optional(0.8)->phoneNumber(),
            'message' => $this->faker->optional(0.7)->paragraph(),
            'note' => $this->faker->optional(0.5)->sentence(),
            'utm_source' => $this->faker->randomElement(['website', 'facebook', 'google', 'recommendation', 'linkedin']),
            'status' => $this->faker->randomElement(LeadStatus::values()),
            'cost' => $this->faker->optional(0.6, 0)->randomFloat(2, 500, 15000), // 50% szans na kwotę, domyślnie 0
            'ip' => $this->faker->optional(0.9)->ipv4(),
            'meta_data' => [
                'utm_source' => $this->faker->randomElement(['cpc', 'organic', 'social', null]),
                'browser' => $this->faker->randomElement(['Chrome', 'Firefox', 'Safari', 'Edge']),
                'device_type' => $this->faker->randomElement(['desktop', 'mobile', 'tablet']),
            ],
            'user_id' => User::inRandomOrder()->first()?->id ?? User::factory(),
            'created_at' => $this->faker->dateTimeBetween('-3 months', 'now'),
            'updated_at' => function (array $attributes) {
                return $this->faker->dateTimeBetween($attributes['created_at'], 'now');
            },
        ];
    }

    /**
     * Stan: Lead ze statusem 'lost' (utracony)
     */
    public function lost(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'lost',
            'note' => 'Klient zrezygnował z powodu zbyt wysokiej ceny.',
        ]);
    }

    /**
     * Stan: Lead zakwalifikowany o wysokiej wartości
     */
    public function highValue(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'qualified',
            'cost' => $this->faker->randomFloat(2, 20000, 50000),
        ]);
    }
}
