<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LeadResourceGrouped extends JsonResource
{
	public function toArray(Request $request): array
	{
		return [
			'id' => $this->id,
			'user_id' => $this->user_id,
			'backup_user_id' => $this->backup_user_id,

			'user' => new AdminUserResource($this->whenLoaded('user')),
			'backup_user' => new AdminUserResource($this->whenLoaded('backupUser')),

			// Dane kontaktowe / formularz
			'name' => $this->name,
			'email' => $this->email,
			'phone' => $this->phone,
			'company' => $this->company,
			'message' => $this->message,
			'note' => $this->note,

			// Status i finanse
			'cost' => (float) $this->cost,
			'status' => $this->status,

			// Kwalifikacja BANT i ocena
			'qualification' => [
				'level' => (int) $this->qualification_level,
				'score' => (int) $this->score,
				'has_budget' => (bool) $this->has_budget,
				'has_authority' => (bool) $this->has_authority,
				'has_defined_need' => (bool) $this->has_defined_need,
				'has_timeline' => (bool) $this->has_timeline,
				'notes' => [
					'budget' => $this->note_has_budget,
					'authority' => $this->note_has_authority,
					'defined_need' => $this->note_has_defined_need,
					'timeline' => $this->note_has_timeline,
				],
			],

			// Marketing / UTM
			'utm' => [
				'source' => $this->utm_source,
				'campaign' => $this->utm_campaign,
				'medium' => $this->utm_medium,
				'term' => $this->utm_term,
				'content' => $this->utm_content,
				'id' => $this->utm_id,
				'source_platform' => $this->utm_source_platform,
				'adsid' => $this->adsid,
			],

			// Dane techniczne i konfigurator
			'technical' => [
				'meta_data' => $this->meta_data,
				'browser' => $this->browser,
				'ip' => $this->ip,
				'url' => $this->url,
			],

			// Daty analityczne i systemowe (ISO 8601)
			'timestamps' => [
				'contacted_at' => $this->contacted_at?->toISOString(),
				'qualified_at' => $this->qualified_at?->toISOString(),
				'delayed_at' => $this->delayed_at?->toISOString(),
				'lost_at' => $this->lost_at?->toISOString(),
				'created_at' => $this->created_at?->toISOString(),
				'updated_at' => $this->updated_at?->toISOString(),
				'deleted_at' => $this->deleted_at?->toISOString(),
			],
		];
	}
}
