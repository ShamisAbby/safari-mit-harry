<?php

namespace Database\Seeders;

use App\Models\Tour;
use App\Models\TourAccommodation;
use App\Models\TourExclusion;
use App\Models\TourInclusion;
use App\Models\TourItinerary;
use Illuminate\Database\Seeder;

class Tour6DayPackageSeeder extends Seeder
{
    public function run(): void
    {
        $tour = Tour::create([
            'category_id'        => 2,
            'title_de'           => '6 Tage Tansania Safari – Arusha NP, Tarangire, Ngorongoro & Mto wa Mbu',
            'title'              => '6 Days Tanzania Safari Package – Arusha NP, Tarangire, Ngorongoro & Mto wa Mbu',
            'slug'               => 'tansania-safari-6-tage-arusha-tarangire-ngorongoro-mto-wa-mbu',
            'overview_de'        => 'Begeben Sie sich auf ein unvergessliches 6-tägiges Safari-Abenteuer – sorgfältig gestaltet, um Sie in die atemberaubende Wildnis und die vielfältigen Ökosysteme der bekanntesten Nationalparks Tansanias einzutauchen. Dieser professionell aufgestellte Reiseplan bietet eine reibungslose Reise vom Moment Ihrer Ankunft an – mit unvergleichlichen Wildtierbeobachtungen, komfortablen Unterkünften und fachkundiger Begleitung auf jeder Etappe.

Erleben Sie die einzigartige Vielfalt Nordtansanias: von der Walk-Safari im Arusha Nationalpark am Fuße des Kilimandscharo über die elefantenreichen Ebenen des Tarangire bis zum Ngorongoro-Krater, einem der sieben Naturwunder Afrikas. Den krönenden Abschluss bildet ein lebendiges Kulturerlebnis im Dorf Mto wa Mbu – mit Bananenplantagen, Reisfeldern und Begegnungen mit verschiedenen Volksgruppen.

Die Unterkünfte kombinieren komfortable Hotels in Arusha und Lodges in Karatu auf Vollpensionsbasis. Das Programm ist vollständig flexibel und kann nach Ihren Wünschen und Ihrem Budget angepasst werden.

Die Preise variieren je nach Saison, Gruppengröße und Unterkunftskategorie (Silber / Gold / Platin). Bitte senden Sie uns eine Anfrage für ein individuelles Angebot.',
            'overview'           => '6-day Tanzania safari featuring Arusha National Park walking safari, Tarangire, Ngorongoro Crater and Mto wa Mbu cultural tour. Prices vary by season, group size and accommodation tier.',
            'duration_de'        => '6 Tage / 5 Nächte',
            'duration'           => '6 Days / 5 Nights',
            'location_de'        => 'Arusha NP, Tarangire, Ngorongoro-Krater & Mto wa Mbu, Tansania',
            'location'           => 'Arusha NP, Tarangire, Ngorongoro Crater & Mto wa Mbu, Tanzania',
            'min_pax'            => 2,
            'max_pax'            => 6,
            'adult_price'        => 1113.00,
            'child_price'        => 0.00,
            'price_hidden'       => true,
            'currency'           => 'USD',
            'is_active'          => true,
            'is_featured'        => false,
            'sort_order'         => 60,
            'highlights'         => json_encode([
                'Einzigartiger Arusha Nationalpark mit Walk-Safari',
                'Tarangire – riesige Elefantenherden & Baobab-Bäume',
                'Ngorongoro-Krater – Naturwunder & UNESCO-Welterbe',
                'Kulturerlebnis im lebendigen Dorf Mto wa Mbu',
                'Vier verschiedene Parks & Erlebnisse in 6 Tagen',
                'Vollpension in allen Unterkünften inklusive',
                'Silber-, Gold- & Platin-Kategorie verfügbar',
            ]),
            'seo_title_de'       => '6 Tage Safari Tansania – Arusha, Tarangire, Ngorongoro & Mto wa Mbu | Safari Mit Harry',
            'seo_description_de' => '6-tägige Tansania Safari: Arusha Nationalpark Walk-Safari, Tarangire Elefanten, Ngorongoro-Krater und Kulturerlebnis Mto wa Mbu. Ab USD 1.113 p.P. – Preise auf Anfrage.',
            'seo_keywords'       => '6 Tage Safari Tansania, Arusha Nationalpark, Tarangire, Ngorongoro, Mto wa Mbu, Walk Safari',
        ]);

        // ── Itinerary ──────────────────────────────────────────────────────────
        $days = [
            [
                'day'     => 1,
                'title'   => 'Ankunft am Kilimanjaro International Airport → Arusha',
                'content' => 'Nach der Zoll- und Einreiseabfertigung am Kilimanjaro International Airport (JRO) oder Flughafen Arusha (ARK) werden Sie von Ihrem persönlichen Safariführer herzlich empfangen und zu Ihrer Unterkunft gebracht.

Der restliche Tag steht Ihnen zur Erholung zur Verfügung – genießen Sie die besondere Atmosphäre Afrikas. Ihr erfahrener Guide kennt die tansanische Kultur sowie die Nationalparks des Landes bestens und beantwortet gerne alle Ihre Fragen.

Am Abend erhalten Sie ein ausführliches Safari-Briefing und bereiten sich auf die bevorstehenden Abenteuer vor.

Abendessen und Übernachtung in Arusha. Alle Mahlzeiten inklusive.',
            ],
            [
                'day'     => 2,
                'title'   => 'Arusha → Arusha Nationalpark (Pirschfahrt & Walk-Safari) → Arusha',
                'content' => 'Nach dem Frühstück fahren Sie zum Arusha Nationalpark – einem Park mit einer außergewöhnlichen Vielfalt an Flora und Fauna. Bereits wenige Meter vom Haupteingang entfernt starten Sie eine aufregende Pirschfahrt und beobachten Wasserböcke, Giraffen, Warzenschweine, Zebras und Paviane.

Anschließend begleitet Sie ein lokaler Rangerführer auf einer exklusiven Walk-Safari – ein einzigartiges Erlebnis, das Ihnen eine völlig neue Perspektive auf den Nationalpark bietet. Zu Fuß durch die afrikanische Wildnis zu wandern, umgeben von frei lebenden Tieren in ihrem natürlichen Lebensraum, ist unvergesslich. Der Duft und die Geräusche des afrikanischen Busches werden Sie auf ganz besondere Weise berühren. Ihr erfahrener Ranger weiß genau, wie man sich in der Nähe wilder Tiere verhält, und erklärt Ihnen die einzigartige Flora und Fauna des Parks.

Nach einem Picknick-Mittagessen setzen Sie Ihre Tour am Nachmittag im Safariwagen fort.

Rückkehr nach Arusha. Abendessen und Übernachtung. Alle Mahlzeiten inklusive.',
            ],
            [
                'day'     => 3,
                'title'   => 'Arusha → Tarangire Nationalpark → Karatu',
                'content' => 'Nach dem Frühstück fahren Sie zum Tarangire Nationalpark für eine ganztägige Pirschfahrt. Der Park erstreckt sich entlang der Ufer des Tarangire-Flusses auf den niedrigen Hügeln des Ostafrikanischen Grabenbruchs. Die natürliche Vegetation wird von Akazienwäldern und mächtigen Baobab-Bäumen dominiert, mit ausgedehnten Sumpfgebieten im Süden.

Fluss und Sümpfe ziehen besonders in der Trockenzeit eine Vielzahl von Wildtieren an. Der Tarangire Nationalpark ist berühmt für seine gewaltigen Elefantenherden – eine der größten ganz Afrikas. Erleben Sie eine aufregende Vormittags- und Nachmittags-Pirschfahrt.

Spätnachmittags Weiterfahrt nach Karatu. Abendessen und Übernachtung. Alle Mahlzeiten inklusive.',
            ],
            [
                'day'     => 4,
                'title'   => 'Karatu → Ngorongoro-Krater → Karatu',
                'content' => 'Nach dem Frühstück brechen Sie zum Ngorongoro-Schutzgebiet auf – nehmen Sie Ihre Lunchboxen vom Camp mit. Das Ngorongoro-Schutzgebiet erstreckt sich über 8.300 km² und wurde von der UNESCO zum Weltnaturerbe ernannt.

Der Ngorongoro-Krater ist die größte intakte Vulkankaldera der Welt (260 km², ca. 20 km Durchmesser) und beherbergt eine der dichtesten Wildtierpopulationen unseres Planeten. Der gesamte Tag ist der Pirschfahrt im Inneren des Kraters gewidmet. Erleben Sie Löwen, Büffel, Zebras, Gnus, Flusspferde und – als besonderes Highlight – das seltene Spitzmaulnashorn in seiner natürlichen Umgebung.

Rückkehr nach Karatu. Abendessen und Übernachtung. Alle Mahlzeiten inklusive.',
            ],
            [
                'day'     => 5,
                'title'   => 'Mto wa Mbu – Kulturerlebnis & Aktivitäten',
                'content' => 'Nach dem Frühstück erkunden Sie das lebhafte Dorf Mto wa Mbu – bekannt für seine Bananenplantagen, Reisfelder, lokale Märkte und handwerkliche Betriebe. Erfahren Sie Wissenswertes über den Alltag, die Anbaumethoden und die kulturelle Vielfalt der hier lebenden Volksgruppen.

Die Walking-Tour dauert ca. 2–3 Stunden und ist flexibel gestaltbar. Ihr Guide stammt sehr wahrscheinlich selbst aus dem Dorf und bietet Ihnen eine einzigartige, authentische Perspektive auf das Leben der Gemeinschaft. Sie besuchen Farmen und Getreidemühlen, Schulen, Märkte und lokale Kirchen. Der Guide beantwortet gerne alle Ihre Fragen und hilft Ihnen, die inneren Abläufe dieser typischen tansanischen Gemeinschaft zu verstehen.

Abendessen und Übernachtung in Karatu. Alle Mahlzeiten inklusive.',
            ],
            [
                'day'     => 6,
                'title'   => 'Abreise – Karatu → Kilimanjaro International Airport',
                'content' => 'Den letzten Morgen genießen Sie nach dem Frühstück entspannt – je nach Abflugzeit können Sie in der Lodge relaxen oder noch kurz die Umgebung erkunden.

Anschließend Transfer zum Kilimanjaro International Airport für Ihren Heimflug.

Diese 6-tägige Tansania-Erfahrung ist vollständig flexibel und individuell anpassbar.',
            ],
        ];

        foreach ($days as $day) {
            TourItinerary::create([
                'tour_id'        => $tour->id,
                'day_number'     => $day['day'],
                'title'          => $day['title'],
                'title_de'       => $day['title'],
                'description'    => $day['content'],
                'description_de' => $day['content'],
            ]);
        }

        // ── Inclusions ─────────────────────────────────────────────────────────
        $inclusions = [
            'Alle Abholungen und Transfers gemäß Reiseplan',
            '6 Tage private Safari im 4WD Toyota Land Cruiser (2–6 Personen)',
            'Walk-Safari im Arusha Nationalpark mit lokalem Ranger',
            'Pirschfahrten mit erfahrenem Fahrer-Guide (Deutsch/Englisch/Italienisch/Französisch/Spanisch)',
            'Unterkunft und alle Mahlzeiten auf Vollpensionsbasis',
            'Nationalpark-Gebühren, Konzessionsgebühren, Campinggebühren und Ngorongoro-Krater Servicegebühr',
            'Kostenloses Mineralwasser während der Pirschfahrten (0,5 l × 3 pro Tag)',
            'Alle anfallenden Regierungssteuern und Abgaben',
        ];
        foreach ($inclusions as $item) {
            TourInclusion::create(['tour_id' => $tour->id, 'item_de' => $item, 'item' => $item]);
        }

        // ── Exclusions ─────────────────────────────────────────────────────────
        $exclusions = [
            'Internationale Flüge',
            'Inlandsflüge bei An-/Abreise (sofern nicht im Angebot angegeben)',
            'Aktivitäten in Mto wa Mbu (optional, gegen Aufpreis buchbar)',
            'Trinkgelder für Safariführer und Hotelpersonal (nach eigenem Ermessen)',
            'Reiseversicherung',
            'Getränke und Alkohol in Lodges und Camps',
            'Zusätzliche Ausflüge, die nicht im Programm erwähnt sind',
            'Tansania-Visum (50 USD / 100 USD für US-Bürger)',
            'Flying Doctors (AMREF) Notfallevakuierungsversicherung',
            'Persönliche Gegenstände und Toilettenartikel',
            'Kinderpreise variieren je nach Alter und Zimmerkonfiguration',
        ];
        foreach ($exclusions as $item) {
            TourExclusion::create(['tour_id' => $tour->id, 'item_de' => $item, 'item' => $item]);
        }

        // ── Accommodations ─────────────────────────────────────────────────────
        // Base = Silver 6 pax low season ($1,113). Gold & Platinum as per-person upgrades.
        $accommodations = [
            [
                'name'        => 'Silber – Pazuri Inn Hotel (Arusha) / Eileen\'s Tree Lodge (Karatu)',
                'description' => 'Silber-Kategorie: Komfortable Unterkunft in Arusha (Pazuri Inn Hotel) und Karatu (Eileen\'s Tree Lodge). Niedrigsaison: ab USD 1.113 p.P. | Hochsaison: ab USD 1.161 p.P. (Preise variieren je nach Gruppengröße – bitte Anfrage stellen).',
                'price'       => 0,
            ],
            [
                'name'        => 'Gold – Tumbili Lodge (Arusha) / Enyati Lodge (Karatu)',
                'description' => 'Gold-Kategorie: Gehobene Unterkünfte in Arusha (Tumbili Lodge) und Karatu (Enyati Lodge). Niedrigsaison: ab USD 1.208 p.P. | Hochsaison: ab USD 1.299 p.P. (Preise variieren je nach Gruppengröße – bitte Anfrage stellen).',
                'price'       => 95,
            ],
            [
                'name'        => 'Platin – Moivaro Coffee Plantation Lodge (Arusha) / Mama Dunia Safari Lodge (Karatu)',
                'description' => 'Platin-Kategorie: Luxuriöse Unterkünfte in Arusha (Moivaro Coffee Plantation Lodge) und Karatu (Mama Dunia Safari Lodge). Niedrigsaison: ab USD 1.388 p.P. | Hochsaison: ab USD 1.414 p.P. (Preise variieren je nach Gruppengröße – bitte Anfrage stellen).',
                'price'       => 275,
            ],
        ];
        foreach ($accommodations as $acc) {
            TourAccommodation::create([
                'tour_id'          => $tour->id,
                'name'             => $acc['name'],
                'description'      => $acc['description'],
                'description_de'   => $acc['description'],
                'price_per_person' => $acc['price'],
            ]);
        }

        echo "✓ Tour created: " . $tour->title_de . " (ID: {$tour->id})\n";
    }
}
