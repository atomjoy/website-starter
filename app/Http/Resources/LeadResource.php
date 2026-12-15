<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LeadResource extends JsonResource
{
	public static $wrap = null;

	public function toArray(Request $request): array
	{
		return [
			'id' => $this->id,
			'user_id' => $this->user_id,
			'backup_user_id' => $this->backup_user_id,

			// Relacje (załadowane opcjonalnie przez ->with())
			'trader' => new AdminUserResource($this->whenLoaded('trader')),
			'backup_trader' => new AdminUserResource($this->whenLoaded('backupTrader')),

			// Form
			'name' => $this->name,
			'email' => $this->email,
			'phone' => $this->phone,
			'company' => $this->company,
			'message' => $this->message,
			'note' => $this->note,

			// Optional
			'cost' => (float) $this->cost,
			'status' => $this->status,

			// Utm
			'utm_source' => $this->utm_source,
			'utm_campaign' => $this->utm_campaign,
			'utm_medium' => $this->utm_medium,
			'utm_term' => $this->utm_term,
			'utm_content' => $this->utm_content,
			'utm_id' => $this->utm_id,
			'utm_source_platform' => $this->utm_source_platform,
			'adsid' => $this->adsid,

			// Configurator
			'meta_data' => $this->meta_data,
			'browser' => $this->browser,
			'ip' => $this->ip,
			'url' => $this->url,

			// Kwalifikacja BANT i ocena
			'qualification_level' => (int) $this->qualification_level,
			'has_budget' => (bool) $this->has_budget,
			'has_authority' => (bool) $this->has_authority,
			'has_defined_need' => (bool) $this->has_defined_need,
			'has_timeline' => (bool) $this->has_timeline,
			'score' => (int) $this->score,

			// Notatki
			'note_has_budget' => $this->note_has_budget,
			'note_has_authority' => $this->note_has_authority,
			'note_has_defined_need' => $this->note_has_defined_need,
			'note_has_timeline' => $this->note_has_timeline,

			// Timestampy analityczne i systemowe
			'contacted_at' => $this->contacted_at?->toISOString(),
			'qualified_at' => $this->qualified_at?->toISOString(),
			'delayed_at' => $this->delayed_at?->toISOString(),
			'lost_at' => $this->lost_at?->toISOString(),
			'created_at' => $this->created_at?->toISOString(),
			'updated_at' => $this->updated_at?->toISOString(),
			'deleted_at' => $this->deleted_at?->toISOString(),
		];
	}
}
