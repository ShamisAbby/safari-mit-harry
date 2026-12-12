<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SiteContentSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // ── HOME: Hero Slides ──────────────────────────────────────────────
            ['key' => 'img_hero_1', 'value' => 'https://images.unsplash.com/photo-1612892483236-52d32a0e0ac1?w=1920&q=85', 'group' => 'images'],
            ['key' => 'img_hero_2', 'value' => 'https://images.unsplash.com/photo-1516426122078-c23e76319801?w=1920&q=85', 'group' => 'images'],
            ['key' => 'img_hero_3', 'value' => 'https://images.unsplash.com/photo-1599640842225-85d111c60e6b?w=1920&q=85', 'group' => 'images'],
            ['key' => 'img_hero_4', 'value' => 'https://images.unsplash.com/photo-1547471080-7cc2caa01a7e?w=1920&q=85', 'group' => 'images'],
            ['key' => 'img_hero_5', 'value' => 'https://images.unsplash.com/photo-1504432842672-1a79f78e4084?w=1920&q=85', 'group' => 'images'],

            // ── HOME: Destination Cards ────────────────────────────────────────
            ['key' => 'img_dest_serengeti',   'value' => 'https://images.unsplash.com/photo-1516426122078-c23e76319801?w=900&q=80', 'group' => 'images'],
            ['key' => 'img_dest_ngorongoro',  'value' => 'https://images.unsplash.com/photo-1547471080-7cc2caa01a7e?w=700&q=80', 'group' => 'images'],
            ['key' => 'img_dest_zanzibar',    'value' => 'https://images.unsplash.com/photo-1599640842225-85d111c60e6b?w=700&q=80', 'group' => 'images'],

            // ── HOME: Section Images ───────────────────────────────────────────
            ['key' => 'img_why_us',  'value' => 'https://images.unsplash.com/photo-1504432842672-1a79f78e4084?w=700&q=80', 'group' => 'images'],
            ['key' => 'img_cta_1',   'value' => 'https://images.unsplash.com/photo-1612892483236-52d32a0e0ac1?w=900&q=80', 'group' => 'images'],
            ['key' => 'img_cta_2',   'value' => 'https://images.unsplash.com/photo-1516426122078-c23e76319801?w=900&q=80', 'group' => 'images'],

            // ── ABOUT: Images ──────────────────────────────────────────────────
            ['key' => 'img_about_hero',  'value' => 'https://images.unsplash.com/photo-1534177616072-ef7dc120449d?w=1920&q=70', 'group' => 'images'],
            ['key' => 'img_about_story', 'value' => 'https://images.unsplash.com/photo-1516426122078-c23e76319801?w=700&q=80',  'group' => 'images'],
            ['key' => 'img_about_bg',    'value' => 'https://images.unsplash.com/photo-1547471080-7cc2caa01a7e?w=1920&q=40',   'group' => 'images'],

            // ── HOME: Hero Content ─────────────────────────────────────────────
            ['key' => 'home_hero_eyebrow',  'value' => 'Ihr deutschsprachiger Experte seit 2009', 'group' => 'home'],
            ['key' => 'home_hero_title',    'value' => 'Ihr Traumurlaub in Tansania & Sansibar',  'group' => 'home'],
            ['key' => 'home_hero_subtitle', 'value' => 'Keine Vorkasse. Keine Verpflichtung. Kostenlose persönliche Beratung.', 'group' => 'home'],

            // ── HOME: Destinations ─────────────────────────────────────────────
            ['key' => 'home_dest_serengeti_tag',      'value' => 'Nationalpark', 'group' => 'home'],
            ['key' => 'home_dest_serengeti_subtitle',  'value' => 'Die Große Migration · 1,5 Mio. Gnus · Big Five Safari', 'group' => 'home'],
            ['key' => 'home_dest_ngorongoro_tag',      'value' => 'UNESCO Welterbe', 'group' => 'home'],
            ['key' => 'home_dest_ngorongoro_subtitle', 'value' => 'Vulkankrater · Schwarzes Nashorn · Big Five', 'group' => 'home'],
            ['key' => 'home_dest_zanzibar_tag',        'value' => 'Inselparadies', 'group' => 'home'],
            ['key' => 'home_dest_zanzibar_subtitle',   'value' => 'Weiße Strände · Gewürzinsel · Kultur', 'group' => 'home'],

            // ── HOME: Intro Section ────────────────────────────────────────────
            ['key' => 'home_intro_badge', 'value' => 'Ihr Safari-Partner', 'group' => 'home'],
            ['key' => 'home_intro_title', 'value' => 'Ihr maßgeschneidertes Tansania-Abenteuer – persönlich geplant auf Deutsch', 'group' => 'home'],
            ['key' => 'home_intro_text',  'value' => 'Safari Mit Harry ist ein deutschsprachiger Anbieter für individuelle Safaris in Tansania und private Touren auf Sansibar. Harry ist auf Sansibar geboren und aufgewachsen – Ihre Reise planen wir persönlich, flexibel und in Ihrer Sprache.', 'group' => 'home'],
            // Empty on purpose. Only list a publication here once it has
            // genuinely featured Safari Mit Harry — the strip is hidden while
            // this is blank. The previous seeded value claimed coverage by
            // Der Spiegel, ADAC Reise, GEO Saison, Brigitte Reisen and National
            // Geographic, none of which was verifiable.
            ['key' => 'home_seen_in',     'value' => '', 'group' => 'home'],

            // ── HOME: Why Us ───────────────────────────────────────────────────
            ['key' => 'home_why_title', 'value' => 'Warum Safari Mit Harry?', 'group' => 'home'],
            ['key' => 'home_why_text',  'value' => 'Wir planen Ihre Reise persönlich und auf Deutsch. Harry ist auf Sansibar geboren und aufgewachsen – wir kennen Land, Leute und Kultur aus erster Hand und arbeiten mit erfahrenen lokalen Fahrern und Guides zusammen.', 'group' => 'home'],

            // ── HOME: Reviews ──────────────────────────────────────────────────
            // Rating/review totals are computed from real data at render time.
            // Only the public TripAdvisor figures are stored, and they must match
            // the live profile. Set the count to 0 to hide TripAdvisor entirely.
            ['key' => 'tripadvisor_url',    'value' => '', 'group' => 'home'],
            ['key' => 'tripadvisor_rating', 'value' => '', 'group' => 'home'],
            ['key' => 'tripadvisor_count',  'value' => '0', 'group' => 'home'],

            // ── ABOUT: Hero ────────────────────────────────────────────────────
            ['key' => 'about_hero_title', 'value' => 'Die Geschichte hinter Safari Mit Harry', 'group' => 'about'],

            // ── ABOUT: Story ───────────────────────────────────────────────────
            ['key' => 'about_story_badge',  'value' => 'Unsere Geschichte', 'group' => 'about'],
            ['key' => 'about_story_title',  'value' => 'Willkommen bei Safari Mit Harry', 'group' => 'about'],
            // Harry's real background, in his own words. The previous text
            // invented an origin story ("fell in love with the Serengeti on his
            // first trip") and an unverifiable "over 500 guests a year" figure.
            ['key' => 'about_story_p1', 'value' => 'Mein Name ist Harry. Ich bin auf Sansibar geboren und aufgewachsen und arbeite seit vielen Jahren im Tourismus. Meine Heimat kenne ich nicht nur als Reiseleiter, sondern als jemand, der hier lebt, die Menschen, die Kultur und den Alltag kennt.', 'group' => 'about'],
            ['key' => 'about_story_p2', 'value' => 'Durch meine Arbeit habe ich viele Gäste aus Deutschland, Österreich und der Schweiz kennengelernt. Dabei habe ich nicht nur Deutsch gelernt, sondern auch verstanden, was unseren Gästen bei einer Reise wichtig ist: gute Organisation, ehrliche Beratung, Zuverlässigkeit und persönliche Betreuung.', 'group' => 'about'],
            ['key' => 'about_story_p3', 'value' => 'Mit Safari Mit Harry organisieren wir private Touren auf Sansibar sowie individuell geplante Safaris auf dem tansanischen Festland. Dabei arbeiten wir mit erfahrenen Fahrern, lokalen Partnern und deutschsprachigen Safari-Guides zusammen.', 'group' => 'about'],
            ['key' => 'about_story_p4', 'value' => 'Uns ist wichtig, dass unsere Gäste Tansania nicht nur sehen, sondern auch Land und Leute kennenlernen. Deshalb nehmen wir uns Zeit, beantworten Ihre Fragen und planen unsere Touren möglichst persönlich und flexibel.', 'group' => 'about'],
            ['key' => 'about_story_p5', 'value' => 'Ob Sansibar, Serengeti, Ngorongoro, Tarangire, Nyerere oder andere wunderschöne Orte in Tansania – wir helfen Ihnen gerne dabei, eine Reise zusammenzustellen, die zu Ihren Wünschen passt.', 'group' => 'about'],
            ['key' => 'about_story_closing',   'value' => 'Wir freuen uns darauf, Ihnen unsere Heimat zu zeigen. Karibu Tanzania – Karibu Zanzibar!', 'group' => 'about'],
            ['key' => 'about_story_signature', 'value' => 'Harry & Team – Safari Mit Harry', 'group' => 'about'],

            // ── ABOUT: Mission & Vision ────────────────────────────────────────
            ['key' => 'about_mission_text', 'value' => 'Wir möchten deutschsprachigen Reisenden Tansania und Sansibar so zeigen, wie wir sie selbst kennen – persönlich geplant, ehrlich beraten und von Menschen begleitet, die hier zu Hause sind.', 'group' => 'about'],
            ['key' => 'about_vision_text',  'value' => 'Ein deutschsprachiger Anbieter für individuelle Safaris in Tansania und private Touren auf Sansibar – mit klaren Angeboten, verlässlicher Organisation und echter Ortskenntnis.', 'group' => 'about'],

            // ── ABOUT: CTA ─────────────────────────────────────────────────────
            ['key' => 'about_cta_title', 'value' => 'Bereit für Ihr Abenteuer?', 'group' => 'about'],
            ['key' => 'about_cta_text',  'value' => 'Kontaktieren Sie uns noch heute und lassen Sie uns gemeinsam Ihre perfekte Safari planen.', 'group' => 'about'],
        ];

        foreach ($settings as $s) {
            // Only insert if key doesn't already exist
            if (!\App\Models\Setting::where('key', $s['key'])->exists()) {
                \App\Models\Setting::create($s);
            }
        }

        echo "✓ Seeded " . count($settings) . " site content settings\n";
    }
}
