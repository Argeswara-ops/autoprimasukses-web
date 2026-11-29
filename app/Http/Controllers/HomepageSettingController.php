<?php

namespace App\Http\Controllers;

use App\Models\HomepageSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class HomepageSettingController extends Controller
{
    public function edit(): View
    {
        $setting = HomepageSetting::current();

        return view('admin.homepage.edit', compact('setting'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'hero_badge' => 'required|string|max:150',
            'hero_title' => 'required|string|max:150',
            'hero_title_highlight' => 'required|string|max:150',
            'hero_description' => 'required|string|max:1000',
            'hero_primary_cta_text' => 'required|string|max:80',
            'hero_secondary_cta_text' => 'required|string|max:80',
            'hero_image' => 'nullable|image|max:2048',
            'contact_email' => 'required|email|max:150',
            'whatsapp_number' => 'nullable|string|max:30',

            'highlights' => 'required|array|size:3',
            'highlights.*.title' => 'required|string|max:100',
            'highlights.*.description' => 'required|string|max:300',

            'philosophy_label' => 'required|string|max:100',
            'philosophy_quote' => 'required|string|max:500',
            'philosophy_subquote' => 'nullable|string|max:500',
            'vision_label' => 'required|string|max:100',
            'vision_text' => 'required|string|max:600',

            'mission_label' => 'required|string|max:100',
            'mission_title' => 'required|string|max:150',
            'mission_subtitle' => 'nullable|string|max:300',
            'missions' => 'required|array|min:1|max:6',
            'missions.*.number' => 'required|string|max:10',
            'missions.*.title' => 'required|string|max:120',
            'missions.*.description' => 'required|string|max:350',

            'values_label' => 'required|string|max:100',
            'values_title' => 'required|string|max:150',
            'values_subtitle' => 'nullable|string|max:300',
            'core_values' => 'required|array|size:5',
            'core_values.*.title' => 'required|string|max:60',
            'core_values.*.description' => 'required|string|max:200',

            'cta_badge' => 'required|string|max:100',
            'cta_title' => 'required|string|max:150',
            'cta_description' => 'required|string|max:500',
            'cta_button_text' => 'required|string|max:80',

            'catalog_badge' => 'required|string|max:120',
            'catalog_title' => 'required|string|max:150',
            'catalog_description' => 'required|string|max:500',

            'company_name' => 'required|string|max:150',
            'company_tagline' => 'required|string|max:100',
            'footer_quote' => 'nullable|string|max:200',
            'website_domain' => 'required|string|max:120',
            'office_address' => 'required|string|max:200',
            'footer_copyright' => 'required|string|max:200',
        ]);

        $setting = HomepageSetting::current();

        if ($request->hasFile('hero_image')) {
            $disk = config('filesystems.media_disk', 'public');
            if ($setting->hero_image && ! str_starts_with($setting->hero_image, 'images/')) {
                Storage::disk($disk)->delete($setting->hero_image);
            }
            $validated['hero_image'] = $request->file('hero_image')->store('homepage', $disk);
        } else {
            unset($validated['hero_image']);
        }

        $validated['highlights'] = array_values($validated['highlights']);
        $validated['missions'] = array_values($validated['missions']);
        $validated['core_values'] = array_values($validated['core_values']);

        $setting->update($validated);

        return redirect()->route('homepage.edit')->with('success', 'Pengaturan beranda web berhasil diperbarui.');
    }
}
