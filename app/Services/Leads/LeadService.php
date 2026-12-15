<?php

namespace App\Services\Leads;

use App\Models\Deal;
use App\Models\Lead;
use App\Enums\LeadStatus;
use App\Enums\DealStatus;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LeadService
{
	/**
	 * Główna metoda aktualizacji leada.
	 */
	public function updateLead(Lead $lead, array $validated): ?Deal
	{
		$lead->fill($validated);

		$this->calculateQualificationLevel($lead);

		$this->updateStatusTimestamps($lead);

		if ($lead->status === LeadStatus::QUALIFIED && $lead->qualification_level < 4) {
			throw ValidationException::withMessages([
				'status' => ['The qualified status requires a qualification level of at least 4!'],
			]);
		}

		$deal = null;

		DB::transaction(function () use ($lead, &$deal) {
			$lead->save();

			if ($lead->status === LeadStatus::QUALIFIED) {
				$deal = $this->convertToDeal($lead);
			}
		});

		return $deal;
	}

	/**
	 * Oblicza poziom kwalifikacji BANT (0-4).
	 */
	private function calculateQualificationLevel(Lead $lead): void
	{
		$fields = ['has_budget', 'has_authority', 'has_defined_need', 'has_timeline'];
		$level = 0;

		foreach ($fields as $field) {
			if ($lead->$field) {
				$level++;
			}
		}

		$lead->qualification_level = $level;
	}

	/**
	 * Ustawia odpowiednie daty przy zmianie statusu.
	 */
	private function updateStatusTimestamps(Lead $lead): void
	{
		if ($lead->isDirty('status')) {
			match ($lead->status) {
				LeadStatus::CONTACTED => $lead->contacted_at = now(),
				LeadStatus::QUALIFIED => $lead->qualified_at = now(),
				LeadStatus::DELAYED => $lead->delayed_at = now(),
				LeadStatus::LOST => $lead->lost_at = now(),
				default => null,
			};
		}
	}

	/**
	 * Tworzy nowy Deal na podstawie danych z Leada.
	 */
	private function convertToDeal(Lead $lead): ?Deal
	{
		if ($lead->deal()->exists()) {
			return $lead->deal;
		}

		return Deal::create([
			'lead_id' => $lead->id,
			'user_id' => $lead->user_id,
			'title' => rtrim($lead->name . '(' . $lead->id . ") " . $lead->company, " ") ?: 'Lead-' . $lead->id,
			'status' => DealStatus::PROPOSAL_PREPARATION,
			'estimated_value' => $lead->cost ?? 0,
		]);
	}
}
