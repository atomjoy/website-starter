<?php

namespace App\Http\Controllers\Public;

use App\Enums\UtmParams;
use App\Http\Controllers\Controller;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class LeadController extends Controller
{
	public function store(Request $request): RedirectResponse
	{
		$validated = $request->validate([
			'name' => ['required', 'string', 'max:255'],
			'email' => ['required', 'string', 'email', 'max:255'],
			'phone' => ['nullable', 'string', 'max:50'],
			'message' => ['required', 'string', 'max:1000'],
			'url' => ['nullable', 'string', 'max:1000'],
			'meta_data' => ['nullable', 'array'],
		]);

		// Default
		$validated['status'] = 'pending';
		$validated['browser'] = $request->userAgent();
		$validated['ip'] = $request->ip();

		// Utm
		foreach (UtmParams::values() as $param) {
			if ($param == UtmParams::SOURCE->value) {
				$validated[$param] = session($param) ?: request()->cookie($param) ?: 'website';
			} else {
				$validated[$param] = session($param) ?: request()->cookie($param) ?: null;
			}
		}

		// Website form
		if ($request->has('form_type')) {
			$validated['utm_medium'] =  substr($request->input('form_type'), 0, 50) ?: 'contact_form';
		}

		$ads = [
			'gclid'     => 'google',
			'fbclid'    => 'facebook',
			'msclkid'   => 'microsoft',
			'li_fat_id' => 'linkedin',
			'epik'      => 'pinterest',
			'ttclid'    => 'tiktok',
		];

		foreach ($ads as $param => $platform) {
			if ($request->filled($param)) {
				$validated['adsid'] = $platform . '#' . $request->query($param) ?? null;
				break;
			}
		}

		if (empty($validated['utm_source'])) {
			$validated['utm_source'] = 'website';
		}

		Lead::create($validated);

		return redirect()->back();
	}
}
