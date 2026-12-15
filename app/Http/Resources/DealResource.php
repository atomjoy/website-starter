<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DealResource extends JsonResource
{
	public static $wrap = null;

	public function toArray(Request $request): array
	{
		return [
			'id' => $this->id,
			'lead_id' => $this->lead_id,
			'user_id' => $this->user_id,
			'backup_user_id' => $this->backup_user_id,

			// Relacje (załadowane opcjonalnie przez ->with())
			'lead' => new LeadResource($this->whenLoaded('lead')),
			'trader' => new AdminUserResource($this->whenLoaded('trader')),
			'backup_trader' => new AdminUserResource($this->whenLoaded('backupTrader')),

			// Podstawowe informacje o transakcji
			'title' => $this->title,
			'status' => $this->status,
			'note' => $this->note,
			'probability' => (int) $this->probability,

			// Finanse
			'estimated_value' => $this->estimated_value !== null ? (float) $this->estimated_value : null,
			'actual_value' => $this->actual_value !== null ? (float) $this->actual_value : null,

			// Analityka zamknięcia transakcji
			'closed_at' => $this->closed_at?->toISOString(),
			'lost_reason' => $this->lost_reason,

			// Default
			'created_at' => $this->created_at?->toISOString(),
			'updated_at' => $this->updated_at?->toISOString(),
			'deleted_at' => $this->deleted_at?->toISOString(),
		];
	}
}
