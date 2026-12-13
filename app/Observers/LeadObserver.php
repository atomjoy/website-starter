<?php

namespace App\Observers;

use App\Models\Lead;
use App\Models\LeadHistory;
use App\Enums\LeadStatus;
use App\Enums\LeadUtmSource;
use Illuminate\Support\Facades\Auth;

class LeadObserver
{
	public function created(Lead $lead): void
	{
		LeadHistory::create([
			'lead_id'    => $lead->id,
			'user_id'    => Auth::id(),
			'type'       => 'created',
			'note'       => "Lead created [" . $lead->status->value . "].",
			'old_status' => null,
			'new_status' => $lead->utm_source ?? LeadUtmSource::TRADER,
		]);
	}

	/**
	 * Wywoływane przed zapisem zmian w bazie danych.
	 */
	public function updating(Lead $lead): void
	{
		// Wyliczenie poziomu kwalifikacji BANT
		$bantFields = ['has_budget', 'has_authority', 'has_defined_need', 'has_timeline'];

		if ($lead->isDirty($bantFields)) {
			$level = 0;
			foreach ($bantFields as $field) {
				if ((bool) $lead->{$field} === true) {
					$level++;
				}
			}
			$lead->qualification_level = $level;
		}

		// Automatyczne ustawianie daty
		if ($lead->isDirty('status')) {
			match ($lead->status) {
				LeadStatus::LOST => $lead->lost_at = now(),
				LeadStatus::QUALIFIED => $lead->qualified_at = now(),
				LeadStatus::CONTACTED => $lead->contacted_at = now(),
				LeadStatus::DELAYED => $lead->delayed_at = now(),
				default => null,
			};
		}
	}

	/**
	 * Wywoływane po pomyślnym zapisie w bazie danych.
	 */
	public function updated(Lead $lead): void
	{
		$userId = Auth::id() ?? $lead->user_id;

		// Historia zmiany statusu
		if ($lead->isDirty('status')) {
			LeadHistory::create([
				'lead_id'    => $lead->id,
				'user_id'    => $userId,
				'type'       => 'status_change',
				'note'       => "Status updated [" . $lead->status->value . "].",
				'old_status' => $lead->getOriginal('status')->value ?? $lead->getOriginal('status'),
				'new_status' => $lead->status->value,
			]);
		}

		if ($lead->isDirty('note') && !empty($lead->note)) {
			$currentStatus = $lead->status->value ?? $lead->status;

			LeadHistory::create([
				'lead_id'    => $lead->id,
				'user_id'    => $userId,
				'type'       => 'note_change',
				'note'       => $lead->note,
				'old_status' => $currentStatus,
				'new_status' => $currentStatus,
			]);
		}

		// Historia zmiany kwalifikacji BANT
		if ($lead->isDirty(['has_budget', 'has_authority', 'has_defined_need', 'has_timeline', 'qualification_level'])) {
			LeadHistory::create([
				'lead_id'             => $lead->id,
				'user_id'             => $userId,
				'type'                => 'qualification_change',
				'note'                => 'Qualification level updated.',
				'old_status'          => $lead->getOriginal('qualification_level') ?? 0,
				'new_status'          => $lead->qualification_level,
				'has_budget'          => $lead->has_budget,
				'has_authority'       => $lead->has_authority,
				'has_defined_need'    => $lead->has_defined_need,
				'has_timeline'        => $lead->has_timeline,
				'qualification_level' => $lead->qualification_level,
			]);
		}

		// Historia zmiany kosztu
		if ($lead->isDirty('cost')) {
			LeadHistory::create([
				'lead_id'    => $lead->id,
				'user_id'    => $userId,
				'type'       => 'cost_change',
				'note'       => "Lead cost updated [" . $lead->cost . "].",
				'old_status' => $lead->getOriginal('cost') ?? 0,
				'new_status' => $lead->cost ?? 0,
			]);
		}

		// Historia zmiany głównego opiekuna
		if ($lead->isDirty('user_id')) {
			$lead->load('trader');

			LeadHistory::create([
				'lead_id'    => $lead->id,
				'user_id'    => $userId,
				'type'       => 'owner_change',
				'note'       => "Lead owner updated [" . ($lead->trader?->name ?: $lead->user_id) . "].",
				'old_status' => $lead->getOriginal('user_id'),
				'new_status' => $lead->user_id ?? 'owner_removed',
			]);
		}

		// Historia zmiany zapasowego opiekuna
		if ($lead->isDirty('backup_user_id')) {
			$lead->load('backupTrader');

			LeadHistory::create([
				'lead_id'    => $lead->id,
				'user_id'    => $userId,
				'type'       => 'backup_owner_change',
				'note'       => "Lead backup owner updated [" . ($lead->backupTrader?->name ?: $lead->backup_user_id) . "].",
				'old_status' => $lead->getOriginal('backup_user_id'),
				'new_status' => $lead->backup_user_id ?? 'backup_owner_removed',
			]);
		}
	}
}
