<?php

namespace Database\Factories;

use App\Models\Deal;
use App\Models\Lead;
use App\Models\User;
use App\Enums\DealStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

class DealFactory extends Factory
{
    protected $model = Deal::class;

    public function definition(): array
    {
        $status = fake()->randomElement(DealStatus::cases());
        $isWon = $status === DealStatus::WON;
        $isLost = $status === DealStatus::LOST;
        $isClosed = $isWon || $isLost;
        $estimatedValue = fake()->randomFloat(2, 1000, 50000);

        return [
            'lead_id' => Lead::factory(),
            'user_id' => User::factory(),
            'backup_user_id' => fake()->optional(0.5)->callback(fn() => User::factory()),
            'title' => fake()->company() . ' - ' . fake()->randomElement(['Wdrożenie CRM', 'Zakup licencji', 'Obsługa marketingowa']),
            'note' => fake()->optional(0.5)->sentence(),
            'status' => $status->value,
            'estimated_value' => $estimatedValue,
            'actual_value' => $isWon ? fake()->randomFloat(2, $estimatedValue * 0.9, $estimatedValue * 1.1) : null,
            'closed_at' => $isClosed ? fake()->dateTimeBetween('-6 months', 'now') : null,
            'lost_reason' => $isLost ? fake()->randomElement([
                'Brak budżetu u klienta',
                'Wybrali konkurencję',
                'Brak kontaktu',
                'Zrezygnowali z projektu'
            ]) : null,
        ];
    }

    /**
     * Stan: Wymuszenie statusu Wygrana (WON)
     */
    public function won(): static
    {
        return $this->state(function (array $attributes) {
            $estimated = $attributes['estimated_value'] ?? fake()->randomFloat(2, 1000, 50000);
            return [
                'status' => DealStatus::WON->value,
                'actual_value' => fake()->randomFloat(2, $estimated * 0.9, $estimated * 1.1),
                'closed_at' => fake()->dateTimeBetween('-3 months', 'now'),
                'lost_reason' => null,
            ];
        });
    }

    /**
     * Stan: Wymuszenie statusu Przegrana (LOST)
     */
    public function lost(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => DealStatus::LOST->value,
                'actual_value' => null,
                'closed_at' => fake()->dateTimeBetween('-3 months', 'now'),
                'lost_reason' => fake()->randomElement(['Cena za wysoka', 'Konkurencja', 'Kontakt urwany']),
            ];
        });
    }
}
