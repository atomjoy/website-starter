<?php

namespace App\Observers;

use App\Models\Deal;
use App\Models\DealHistory;
use App\Enums\DealStatus;
use Illuminate\Support\Facades\Auth;

class DealObserver
{
	/**
	 * Wywoływane przed każdym zapisem (create oraz update).
	 */
	public function saving(Deal $deal): void
	{
		// Jeśli deal został przegrany, wartość rzeczywista to zero
		if ($deal->status == DealStatus::LOST) {
			$deal->actual_value = 0;
		}

		// Ustaw procenty prawdopodobieństwa sukcesu
		if ($deal->status instanceof DealStatus) {
			$deal->probability = $deal->status->probability() ?? 10;
		}
	}

	/**
	 * Wywoływane przed zapisem zmian w bazie danych.
	 */
	public function updating(Deal $deal): void
	{
		// Obsługa resetowania daty zamknięcia
		if ($deal->isDirty('status')) {
			if (in_array($deal->status, [DealStatus::LOST->value, DealStatus::WON->value], true)) {
				$deal->closed_at = now();
			} else {
				$deal->closed_at = null;
				$deal->lost_reason = null;
			}
		}
	}

	/**
	 * Wywoływane po pomyślnym zapisie zmian w bazie danych.
	 */
	public function updated(Deal $deal): void
	{
		$userId = Auth::id() ?? $deal->user_id;
		$currentStatus = $deal->status->value ?? $deal->status;

		// Historia zmiany statusu transakcji
		if ($deal->isDirty('status')) {
			DealHistory::create([
				'deal_id'    => $deal->id,
				'user_id'    => $userId,
				'type'       => 'status_change',
				'note'       => "Deal status updated [" . $currentStatus . "].",
				'old_status' => $deal->getOriginal('status')->value ?? $deal->getOriginal('status'),
				'new_status' => $currentStatus,
			]);
		}

		if ($deal->isDirty('note') && !empty($deal->note)) {
			DealHistory::create([
				'deal_id'    => $deal->id,
				'user_id'    => $userId,
				'type'       => 'note_change',
				'note'       => $deal->note,
				'old_status' => $currentStatus,
				'new_status' => $currentStatus,
			]);
		}

		if ($deal->isDirty('title') && !empty($deal->title)) {
			DealHistory::create([
				'deal_id'    => $deal->id,
				'user_id'    => $userId,
				'type'       => 'title_change',
				'note'       => $deal->title,
				'old_status' => $currentStatus,
				'new_status' => $currentStatus,
			]);
		}

		// Historia zmiany szacowanej wartości
		if ($deal->isDirty('estimated_value')) {
			DealHistory::create([
				'deal_id'    => $deal->id,
				'user_id'    => $userId,
				'type'       => 'estimated_value_change',
				'note'       => "Estimated value updated [" . ($deal->estimated_value ?: 0) . "].",
				'old_status' => $deal->getOriginal('estimated_value'),
				'new_status' => $deal->estimated_value ?: 0,
				'estimated_value' => $deal->estimated_value ?: 0,
			]);
		}

		// Historia zmiany ostatecznej wartości z faktury
		if ($deal->isDirty('actual_value')) {
			DealHistory::create([
				'deal_id'    => $deal->id,
				'user_id'    => $userId,
				'type'       => 'actual_value_change',
				'note'       => "Actual value updated [" . ($deal->actual_value ?: 0) . "].",
				'old_status' => $deal->getOriginal('actual_value') ?: 0,
				'new_status' => $deal->actual_value ?: 0,
			]);
		}

		// Historia zmiany głównego opiekuna transakcji
		if ($deal->isDirty('user_id')) {
			$deal->load('trader');

			DealHistory::create([
				'deal_id'    => $deal->id,
				'user_id'    => $userId,
				'type'       => 'owner_change',
				'note'       => "Deal owner updated [" . ($deal->trader?->name ?: $deal->user_id) . "].",
				'old_status' => $deal->getOriginal('user_id'),
				'new_status' => $deal->user_id ?? 'owner_removed',
			]);
		}

		// Historia zmiany zapasowego opiekuna transakcji
		if ($deal->isDirty('backup_user_id')) {
			$deal->load('backupTrader'); // Odświeżenie relacji

			DealHistory::create([
				'deal_id'    => $deal->id,
				'user_id'    => $userId,
				'type'       => 'backup_owner_change',
				'note'       => "Deal backup owner updated [" . ($deal->backupTrader?->name ?: $deal->backup_user_id) . "].",
				'old_status' => $deal->getOriginal('backup_user_id'),
				'new_status' => $deal->backup_user_id ?? 'backup_owner_removed',
			]);
		}
	}
}
