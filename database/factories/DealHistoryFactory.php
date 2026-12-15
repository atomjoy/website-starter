<?php

namespace Database\Factories;

use App\Models\DealHistory;
use App\Models\Deal;
use App\Models\User;
use App\Enums\DealStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

class DealHistoryFactory extends Factory
{
	protected $model = DealHistory::class;

	public function definition(): array
	{
		$type = fake()->randomElement([
			'status_change',
			'owner_change',
			'backup_owner_change'
		]);

		$oldStatus = null;
		$newStatus = DealStatus::PROPOSAL_PREPARATION->value;

		// Dynamiczne dopasowanie danych pod wylosowany typ akcji
		if ($type === 'status_change') {
			$oldStatus = fake()->randomElement([DealStatus::PROPOSAL_PREPARATION->value, 'NEGOTIATIONS']);
			$newStatus = fake()->randomElement([DealStatus::WON->value, DealStatus::LOST->value]);
		} elseif ($type === 'owner_change' || $type === 'backup_owner_change') {
			$oldStatus = 'User #' . fake()->numberBetween(1, 5);
			$newStatus = 'User #' . fake()->numberBetween(6, 10);
		}

		return [
			'deal_id' => Deal::factory(),
			'user_id' => User::factory(),

			'type' => $type,
			'old_status' => $oldStatus,
			'new_status' => $newStatus,

			'note' => fake()->sentence(6),
			'qualification_level' => fake()->numberBetween(0, 5),
		];
	}

	/**
	 * Wymuszenie wpisu o zmianie statusu transakcji
	 */
	public function statusChange(string $old, string $new): static
	{
		return $this->state(fn() => [
			'type' => 'status_change',
			'old_status' => $old,
			'new_status' => $new,
			'note' => "Status updated from {$old} to {$new}.",
		]);
	}
}
