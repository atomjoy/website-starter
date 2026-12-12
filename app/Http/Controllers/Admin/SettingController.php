<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSettingsRequest;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class SettingController extends Controller
{
    public function edit(): Response
    {
        return Inertia::render('admin/settings/Edit', [
            'settings' => Setting::allCached(),
        ]);
    }

    public function update(UpdateSettingsRequest $request): RedirectResponse
    {
        Setting::setMany($request->validatedPayload());

        return back();
    }

    public function destroyImage(string $key): RedirectResponse
    {
        abort_unless(in_array($key, UpdateSettingsRequest::IMAGE_KEYS), 403);

        Setting::removeImage($key);

        return back();
    }
}
