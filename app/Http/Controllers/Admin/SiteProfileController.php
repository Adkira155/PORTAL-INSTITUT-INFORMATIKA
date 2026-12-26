<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SiteProfileRequest;
use App\Models\SiteProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SiteProfileController extends Controller
{
    public function edit(): View
    {
        $profile = SiteProfile::query()->first() ?? new SiteProfile;

        return view('admin.profile.edit', [
            'profile' => $profile,
        ]);
    }

    public function update(SiteProfileRequest $request): RedirectResponse
    {
        $profile = SiteProfile::query()->first() ?? new SiteProfile;

        $profile->fill($request->validated());
        $profile->save();

        return redirect()
            ->route('admin.profil.edit')
            ->with('status', 'Profil institut berhasil diperbarui.');
    }
}
