<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class SiteContentController extends Controller
{
    // ── Images ─────────────────────────────────────────────────────────────────
    public function images()
    {
        $images = Setting::whereIn('group', ['images', 'branding'])->pluck('value', 'key');
        return view('admin.content.images', compact('images'));
    }

    public function saveImages(Request $request)
    {
        $imageKeys = [
            'img_dest_serengeti','img_dest_ngorongoro','img_dest_zanzibar',
            'img_why_us','img_cta_1','img_cta_2',
            'img_about_hero','img_about_story','img_about_bg',
        ];

        foreach ($imageKeys as $key) {
            $fileKey = $key . '_file';
            $urlKey  = $key . '_url';

            if ($request->hasFile($fileKey)) {
                $request->validate([$fileKey => 'image|max:8192']);
                $old = Setting::get($key);
                if ($old && !str_starts_with($old, 'http')) {
                    Storage::disk('public')->delete($old);
                }
                $this->upsertImage($key, $request->file($fileKey)->store('site', 'public'));
            } elseif ($request->filled($urlKey)) {
                $this->upsertImage($key, $request->input($urlKey));
            }
            // If neither supplied, leave the existing value untouched
        }

        // ── Logo ───────────────────────────────────────────────────────────
        if ($request->boolean('site_logo_remove')) {
            $old = Setting::get('site_logo');
            if ($old && !str_starts_with($old, 'http')) Storage::disk('public')->delete($old);
            $this->upsertImage('site_logo', '', 'branding');
        } elseif ($request->hasFile('site_logo')) {
            $request->validate(['site_logo' => 'file|mimes:jpg,jpeg,png,gif,svg,webp|max:4096']);
            $old = Setting::get('site_logo');
            if ($old && !str_starts_with($old, 'http')) Storage::disk('public')->delete($old);
            $this->upsertImage('site_logo', $request->file('site_logo')->store('branding', 'public'), 'branding');
        } elseif ($request->filled('site_logo_url')) {
            $this->upsertImage('site_logo', $request->input('site_logo_url'), 'branding');
        }

        // ── Favicon ────────────────────────────────────────────────────────
        if ($request->boolean('site_favicon_remove')) {
            $old = Setting::get('site_favicon');
            if ($old && !str_starts_with($old, 'http')) Storage::disk('public')->delete($old);
            $this->upsertImage('site_favicon', '', 'branding');
        } elseif ($request->hasFile('site_favicon')) {
            $request->validate(['site_favicon' => 'file|mimes:ico,png,svg,jpg,jpeg,gif,webp|max:1024']);
            $old = Setting::get('site_favicon');
            if ($old && !str_starts_with($old, 'http')) Storage::disk('public')->delete($old);
            $this->upsertImage('site_favicon', $request->file('site_favicon')->store('branding', 'public'), 'branding');
        } elseif ($request->filled('site_favicon_url')) {
            $this->upsertImage('site_favicon', $request->input('site_favicon_url'), 'branding');
        }

        $this->clearPageCache();
        return redirect()->route('admin.content.images')->with('success', 'Images updated successfully!');
    }

    // ── Home Page ──────────────────────────────────────────────────────────────
    public function home()
    {
        $settings = Setting::whereIn('group', ['home', 'general', 'images'])
            ->pluck('value', 'key');
        return view('admin.content.home', compact('settings'));
    }

    public function saveHome(Request $request)
    {
        $keys = [
            'home_hero_eyebrow','home_hero_title','home_hero_subtitle',
            'home_dest_serengeti_tag','home_dest_serengeti_subtitle',
            'home_dest_ngorongoro_tag','home_dest_ngorongoro_subtitle',
            'home_dest_zanzibar_tag','home_dest_zanzibar_subtitle',
            'home_intro_badge','home_intro_title','home_intro_text','home_seen_in',
            'home_why_title','home_why_text',
            // Review figures are no longer free text. TripAdvisor is entered
            // from its public profile; Google is counted from imported reviews;
            // tours/years/totals are derived. `stats_clients` and
            // `stats_countries` were dropped as unverifiable.
            'tripadvisor_url','tripadvisor_rating','tripadvisor_count',
            'company_founded',
        ];

        foreach ($keys as $key) {
            if ($request->has($key)) {
                Setting::set($key, $request->input($key));
            }
        }

        $this->clearPageCache();
        return redirect()->route('admin.content.home')->with('success', 'Home page content updated!');
    }

    // ── About Page ─────────────────────────────────────────────────────────────
    public function about()
    {
        $settings = Setting::where('group', 'about')->pluck('value', 'key');
        return view('admin.content.about', compact('settings'));
    }

    public function saveAbout(Request $request)
    {
        $keys = [
            'about_hero_title',
            'about_story_badge','about_story_title',
            // p4/p5 + closing + signature were added when Harry's real story
            // replaced the invented one; the story is now five paragraphs plus
            // the "Karibu Tanzania" closing line and his signature.
            'about_story_p1','about_story_p2','about_story_p3','about_story_p4','about_story_p5',
            'about_story_closing','about_story_signature',
            'about_mission_text','about_vision_text',
            'about_cta_title','about_cta_text',
        ];

        foreach ($keys as $key) {
            if ($request->has($key)) {
                Setting::set($key, $request->input($key));
            }
        }

        $this->clearPageCache();
        return redirect()->route('admin.content.about')->with('success', 'About page content updated!');
    }

    // ── Legal Pages ────────────────────────────────────────────────────────
    // Impressum / Datenschutz / AGB / Widerrufsbelehrung.
    // Stored as raw HTML so the owner can paste text prepared by a lawyer or a
    // legal-text generator without it being mangled. Until a field is filled in,
    // the public page shows a "wird derzeit erstellt" notice and is noindexed —
    // we never fabricate legal or company details.
    private const LEGAL_KEYS = [
        'legal_impressum',
        'legal_datenschutz',
        'legal_agb',
        'legal_widerruf',
    ];

    public function legal()
    {
        $settings = Setting::whereIn('key', self::LEGAL_KEYS)->pluck('value', 'key');

        return view('admin.content.legal', compact('settings'));
    }

    public function saveLegal(Request $request)
    {
        foreach (self::LEGAL_KEYS as $key) {
            if (! $request->has($key)) {
                continue;
            }

            $value = trim((string) $request->input($key));
            Setting::set($key, $value);
            // Stamp the publication date so the public page can show "Stand: …".
            Setting::set($key.'_updated_at', $value === '' ? '' : now()->format('d.m.Y'));
        }

        $this->clearPageCache();

        return redirect()->route('admin.content.legal')->with('success', 'Legal pages updated!');
    }

    // ── Site Colors ────────────────────────────────────────────────────────
    public function colors()
    {
        $colors = Setting::where('group', 'colors')->pluck('value', 'key');
        return view('admin.content.colors', compact('colors'));
    }

    public function saveColors(Request $request)
    {
        $request->validate([
            'color_green'       => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
            'color_green_light' => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
            'color_gold'        => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
            'color_gold_light'  => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
            'color_sand'        => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
            'color_sand_dark'   => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
            'color_dark'        => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
            'color_white'       => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
        ]);

        $keys = ['color_green','color_green_light','color_gold','color_gold_light',
                 'color_sand','color_sand_dark','color_dark','color_white'];

        foreach ($keys as $key) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $request->input($key), 'group' => 'colors']
            );
            \Illuminate\Support\Facades\Cache::forget('setting_' . $key);
        }

        return redirect()->route('admin.content.colors')->with('success', 'Site colors updated successfully!');
    }

    private function upsertImage(string $key, string $value, string $group = 'images'): void
    {
        Setting::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group]
        );
        \Illuminate\Support\Facades\Cache::forget('setting_' . $key);
    }

    private function clearPageCache(): void
    {
        // Clear all setting caches so frontend picks up changes immediately
        $keys = Setting::pluck('key');
        foreach ($keys as $key) {
            Cache::forget('setting_' . $key);
        }
    }
}
