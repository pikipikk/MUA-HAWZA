<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class HomeSettingController extends Controller
{
    public function edit(): View
    {
        $setting = HomeSetting::current();

        return view('admin.home.edit', compact('setting'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'hero_pill' => ['required', 'string', 'max:180'],
            'hero_headline' => ['required', 'string', 'max:180'],
            'hero_subcopy' => ['nullable', 'string', 'max:1000'],
            'hero_main_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'hero_class_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'owner_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'owner_bio' => ['nullable', 'string', 'max:1000'],
            'perk_1_title' => ['required', 'string', 'max:100'],
            'perk_1_desc' => ['nullable', 'string', 'max:350'],
            'perk_2_title' => ['required', 'string', 'max:100'],
            'perk_2_desc' => ['nullable', 'string', 'max:350'],
            'perk_3_title' => ['required', 'string', 'max:100'],
            'perk_3_desc' => ['nullable', 'string', 'max:350'],
        ]);

        $setting = HomeSetting::current();

        foreach (['hero_main_image', 'hero_class_image', 'owner_image'] as $fileField) {
            if ($request->hasFile($fileField)) {
                if (!empty($setting->{$fileField}) && Storage::disk('public')->exists($setting->{$fileField})) {
                    Storage::disk('public')->delete($setting->{$fileField});
                }
                $validated[$fileField] = $request->file($fileField)->store('home', 'public');
            }
        }

        $setting->update($validated);

        return redirect()
            ->route('admin.home.edit')
            ->with('success', 'Konten beranda berhasil diubah.');
    }
}