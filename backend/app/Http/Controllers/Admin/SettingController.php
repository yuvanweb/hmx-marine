<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingsRequest;
use App\Models\GlobalSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SettingController extends Controller
{
    public const GROUPS = [
        'features' => 'Features & Navigation',
        'whatsapp' => 'Floating WhatsApp Widget',
        'company' => 'Company & Port Desk',
        'notifications' => 'RFQ Notifications',
        'seo' => 'SEO Defaults',
        'theme' => 'Brand & Theme Colours',
    ];

    public function edit(): View
    {
        return view('admin.settings.edit', [
            'groups' => GlobalSetting::orderBy('sort_order')->get()->groupBy('group'),
            'groupLabels' => self::GROUPS,
        ]);
    }

    public function update(SettingsRequest $request): RedirectResponse
    {
        $values = $request->validated()['settings'];

        DB::transaction(function () use ($values): void {
            foreach (GlobalSetting::all() as $setting) {
                if (array_key_exists($setting->key, $values)) {
                    $value = $values[$setting->key];
                    $setting->value = is_string($value) ? strip_tags($value) : $value;
                    $setting->save(); // fires cache flush + 'settings' revalidation if dirty
                }
            }
        });

        return back()->with('status', 'Settings saved — the website (incl. WhatsApp button) will refresh shortly.');
    }
}
