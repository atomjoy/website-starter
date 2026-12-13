<?php

namespace Database\Factories;

use App\Models\LeadHistory;
use App\Models\Lead;
use App\Models\User;
use App\Enums\DealStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

class LeadHistoryFactory extends Factory
{
	protected $model = LeadHistory::class;

	public function definition(): array
	{
		$type = fake()->randomElement([
			'status_change',
			'owner_change',
			'bant_update'
		]);

		$oldStatus = null;
		$newStatus = 'pending';

		if ($type === 'status_change') {
			$oldStatus = fake()->randomElement(['pending', 'contacted', 'qualified']);
			$newStatus = fake()->randomElement(['contacted', 'qualified', 'lost']);
		} elseif ($type === 'deal_status_change') {
			$oldStatus = DealStatus::PROPOSAL_PREPARATION->value;
			$newStatus = fake()->randomElement([DealStatus::WON->value, DealStatus::LOST->value]);
		} elseif ($type === 'owner_change') {
			$oldStatus = 'User #' . fake()->numberBetween(1, 10);
			$newStatus = 'User #' . fake()->numberBetween(11, 20);
		}

		$hasBudget = fake()->boolean(80);
		$hasAuthority = fake()->boolean(80);
		$hasDefinedNeed = fake()->boolean(80);
		$hasTimeline = fake()->boolean(30);

		return [
			'lead_id' => Lead::factory(),
			'user_id' => User::factory(),
			'type' => $type,
			'old_status' => $oldStatus,
			'new_status' => $newStatus,
			'note' => fake()->sentence(8),
			'qualification_level' => fake()->numberBetween(0, 5),
			'has_budget' => $hasBudget,
			'has_authority' => $hasAuthority,
			'has_defined_need' => $hasDefinedNeed,
			'has_timeline' => $hasTimeline,
			'note_has_budget' => $hasBudget ? 'Budżet potwierdzony: ' . fake()->randomElement(['Ok. 20k PLN', 'Weryfikacja pozytywna']) : null,
			'note_has_authority' => $hasAuthority ? 'Rozmowa z CEO / Decydentem' : null,
			'note_has_defined_need' => $hasDefinedNeed ? 'Klient szuka nowego rozwiązania CRM' : null,
			'note_has_timeline' => $hasTimeline ? 'Wdrożenie planowane na Q3' : null,
		];
	}

	/**
	 * Pełny BANT
	 */
	public function fullyQualified(): static
	{
		return $this->state(function (array $attributes) {
			return [
				'type' => 'bant_update',
				'qualification_level' => 4,
				'has_budget' => true,
				'has_authority' => true,
				'has_defined_need' => true,
				'has_timeline' => true,
				'note_has_budget' => 'Klient posiada zabezpieczone środki.',
				'note_has_authority' => 'Bezpośredni kontakt z zarządem.',
				'note_has_defined_need' => 'Dokładnie sprecyzowane wymagania techniczne.',
				'note_has_timeline' => 'Decyzja zakupowa w tym miesiącu.',
				'note' => 'Lead w pełni zweryfikowany i gotowy do przekazania handlowcowi.',
			];
		});
	}

	/**
	 * Zmiana statusu
	 */
	public function statusChange(string $old, string $new): static
	{
		return $this->state(fn() => [
			'type' => 'status_change',
			'old_status' => $old,
			'new_status' => $new,
			'note' => "Zmiana statusu leda z {$old} na {$new}.",
		]);
	}
}
