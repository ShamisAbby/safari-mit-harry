<?php

namespace Database\Seeders;

use App\Models\Tour;
use App\Models\TourAccommodation;
use App\Models\TourExclusion;
use App\Models\TourInclusion;
use App\Models\TourItinerary;
use Illuminate\Database\Seeder;

class Tour6DayCampingSeeder extends Seeder
{
    public function run(): void
    {
        $tour = Tour::create([
            'category_id'        => 2,
            'title_de'           => '6 Tage Camping-Safari Tansania – Tarangire, Serengeti & Ngorongoro',
            'title'              => '6 Days Camping Safari Tanzania – Tarangire, Serengeti & Ngorongoro',
            'slug'               => 'tansania-camping-safari-6-tage-tarangire-serengeti-ngorongoro',
            'overview_de'        => 'Dies ist eines der beliebtesten Budget-Abenteuer auf dem Nördlichen Schaltkreis Tansanias – eine authentische, intensive Safari-Erfahrung, die atemberaubende Wildtierbeobachtungen mit dem Erlebnis des Campens unter dem afrikanischen Sternenhimmel kombiniert.

Diese klassische Route verbindet die drei ikonischsten Wildschutzgebiete Nordtansanias, jedes mit seinem einzigartigen Charakter: den Tarangire Nationalpark – bekannt für seine riesigen Elefantenherden und uralten Baobab-Bäume – den Serengeti Nationalpark, das Herzstück des Nördlichen Schaltkreises mit seinen endlosen Ebenen, sowie das Ngorongoro-Schutzgebiet, ein UNESCO-Welterbe und eines der Naturwunder der Welt.

Tansanias beliebteste Safari-Route beginnt in Arusha und bietet in nur sechs Tagen eine unglaubliche Vielfalt an Wildtieren und unvergessliche Erlebnisse. Das Programm ist vollständig flexibel und kann nach Ihren Wünschen und Ihrem Budget angepasst werden.

Die Preise variieren je nach Saison, Gruppengröße und Unterkunftskategorie (Silber / Gold / Platin). Bitte senden Sie uns eine Anfrage für ein individuelles Angebot.',
            'overview'           => '6-day camping safari through North Tanzania\'s iconic Northern Circuit: Tarangire, Serengeti and Ngorongoro. Budget-friendly adventure with Silver/Gold/Platinum accommodation tiers.',
            'duration_de'        => '6 Tage / 5 Nächte',
            'duration'           => '6 Days / 5 Nights',
            'location_de'        => 'Tarangire, Serengeti & Ngorongoro-Schutzgebiet, Nordtansania',
            'location'           => 'Tarangire, Serengeti & Ngorongoro Conservation Area, Northern Tanzania',
            'min_pax'            => 2,
            'max_pax'            => 6,
            'adult_price'        => 1467.00,
            'child_price'        => 0.00,
            'price_hidden'       => true,
            'currency'           => 'USD',
            'is_active'          => true,
            'is_featured'        => true,
            'sort_order'         => 50,
            'highlights'         => json_encode([
                'Drei UNESCO-Schutzgebiete in 6 Tagen',
                'Tarangire – riesige Elefantenherden & uralte Baobab-Bäume',
                'Serengeti – „Raubtierhauptstadt" mit 4.000+ Löwen',
                'Ganztägige Pirschfahrt zur Verfolgung der Großen Migration',
                'Ngorongoro-Krater – größte intakte Vulkankaldera der Welt',
                'Vollpension in allen Unterkünften inklusive',
                'Silber-, Gold- & Platin-Kategorie verfügbar',
                'Kinderpreise auf Anfrage (je nach Alter)',
            ]),
            'seo_title_de'       => '6 Tage Camping-Safari Tansania – Tarangire, Serengeti & Ngorongoro | Safari Mit Harry',
            'seo_description_de' => '6-tägige Camping-Safari durch Nordtansania: Tarangire, Serengeti und Ngorongoro-Krater. Drei ikonische Parks auf einer Route – ab USD 1.467 p.P. Preise auf Anfrage.',
            'seo_keywords'       => '6 Tage Safari Tansania, Camping Safari, Tarangire Serengeti Ngorongoro, Nordtansania Safari, Budget Safari',
        ]);

        // ── Itinerary ──────────────────────────────────────────────────────────
        $days = [
            [
                'day'     => 1,
                'title'   => 'Ankunft am Kilimanjaro International Airport → Arusha',
                'content' => 'Nach der Zoll- und Einreiseabfertigung am Kilimanjaro International Airport (JRO) oder Flughafen Arusha (ARK) werden Sie von Ihrem persönlichen Safariführer empfangen und zu Ihrer Unterkunft gebracht.

Der restliche Tag steht Ihnen zur Erholung zur Verfügung – genießen Sie die einzigartige Atmosphäre Afrikas. Ihr erfahrener Guide kennt die tansanische Kultur und die Nationalparks bestens und beantwortet gerne all Ihre Fragen.

Am Abend erhalten Sie ein ausführliches Safari-Briefing zur Vorbereitung auf das bevorstehende Abenteuer.

Abendessen und Übernachtung in Arusha. Alle Mahlzeiten inklusive.',
            ],
            [
                'day'     => 2,
                'title'   => 'Arusha → Tarangire Nationalpark → Karatu',
                'content' => 'Nach dem Frühstück fahren Sie zum Tarangire Nationalpark für eine aufregende Pirschfahrt. Der Park erstreckt sich entlang der Ufer des Tarangire-Flusses und liegt größtenteils auf den niedrigen Hügeln des Ostafrikanischen Grabenbruchs. Die natürliche Vegetation wird von Akazienwäldern und mächtigen Baobab-Bäumen geprägt, mit ausgedehnten Sumpfgebieten im Süden.

Fluss und Sümpfe ziehen besonders in der Trockenzeit zahlreiche Wildtiere an. Der Tarangire Nationalpark ist zweifellos für seine riesigen Elefantenherden – eine der größten Afrikas – berühmt. Erleben Sie eine aufregende Vormittags- und Nachmittags-Pirschfahrt.

Spätnachmittags Rückkehr nach Karatu. Abendessen und Übernachtung. Alle Mahlzeiten inklusive.',
            ],
            [
                'day'     => 3,
                'title'   => 'Karatu → Serengeti Nationalpark (Einfahrt & Nachmittags-Pirschfahrt)',
                'content' => 'Nach dem Frühstück in Karatu brechen Sie in Richtung Serengeti Nationalpark auf. Die malerische Fahrt dauert ca. 4 Stunden und führt durch das Ngorongoro-Schutzgebiet – mit atemberaubenden Ausblicken von den Hochlanden auf die Ebenen. Genießen Sie Ihr Picknick-Mittagessen unterwegs.

Bei Einfahrt in die Serengeti beginnen Sie sofort mit einer Nachmittags-Pirschfahrt durch die endlosen Ebenen. Dies ist eine großartige Gelegenheit, Löwen, Geparden, Gnus und viele weitere Wildtiere zu beobachten.

Die Serengeti ist die Heimat von über 4.000 Löwen, 225 Geparden, 1.000 Leoparden, 3.500 Hyänen und Hunderten von Wildhunden. Ihr erfahrener Guide hilft Ihnen beim Aufspüren dieser majestätischen Tiere.

Abendessen und Übernachtung in der Serengeti. Alle Mahlzeiten inklusive.',
            ],
            [
                'day'     => 4,
                'title'   => 'Ganztägige Pirschfahrt im Serengeti Nationalpark',
                'content' => 'Nach dem Frühstück im Camp starten Sie Ihre ganztägige Pirschfahrt in der Zentralen Serengeti. Im Laufe des Tages erkunden Sie verschiedene Teile des Parks – mit Lunchboxen für unterwegs.

Der Fokus liegt heute auf der Verfolgung der Großen Gnu-Migration sowie der Beobachtung von Raubkatzen und Großwild: Löwen, Leoparden, Geparden und Büffelherden. Erleben Sie den gesamten Reichtum dieses außergewöhnlichen Ökosystems.

Abendessen und Übernachtung in der Serengeti. Alle Mahlzeiten inklusive.',
            ],
            [
                'day'     => 5,
                'title'   => 'Serengeti → Ngorongoro-Krater → Karatu',
                'content' => 'Nach dem Frühstück verlassen Sie die Serengeti in Richtung Ngorongoro-Schutzgebiet – nehmen Sie Ihre Lunchboxen vom Camp mit.

Das Ngorongoro-Schutzgebiet erstreckt sich über 8.300 km² und wurde von der UNESCO zum Weltnaturerbe ernannt. Der Ngorongoro-Krater – die größte intakte Vulkankaldera der Welt – bedeckt eine Fläche von 260 km² mit einem Durchmesser von etwa 20 km.

Der gesamte Tag ist der Pirschfahrt im Inneren des Kraters gewidmet. Diese außergewöhnliche natürliche Zufluchtsstätte beherbergt eine der dichtesten Wildtierpopulationen der Welt: Löwen, Büffel, Zebras, Gnus, Flusspferde und – als besonderes Highlight – das seltene Spitzmaulnashorn.

Später Rückfahrt nach Karatu. Abendessen und Übernachtung. Alle Mahlzeiten inklusive.',
            ],
            [
                'day'     => 6,
                'title'   => 'Abreise – Karatu → Kilimanjaro International Airport',
                'content' => 'Nach dem Frühstück Abreise zum Kilimanjaro International Airport (ca. 4 Stunden Fahrt). Auf Wunsch kann Ihr Fahrer einen optionalen Stopp für ein leichtes Mittagessen und etwas Einkaufen einplanen.

Planen Sie, mindestens 2–3 Stunden vor Ihrem internationalen Abflug am JRO einzutreffen.

Diese 6-tägige Tansania-Camping-Safari ist vollständig flexibel und individuell anpassbar.',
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
            'Pirschfahrten mit erfahrenem Fahrer-Guide (Deutsch/Englisch/Italienisch/Französisch/Spanisch)',
            'Unterkunft und alle Mahlzeiten auf Vollpensionsbasis (wie im Reiseplan beschrieben)',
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
        // Base = Silver 6 pax low season ($1,467). Gold & Platinum as per-person upgrades.
        $accommodations = [
            [
                'name'        => 'Silber – Mrimba Palm Hotel / Sumuwi Suite Lodge / Narudi Tented Camp',
                'description' => 'Silber-Kategorie: Komfortable Unterkünfte in Arusha (Mrimba Palm Hotel), Karatu (Sumuwi Suite Lodge) und Serengeti (Narudi Tented Camp). Niedrigsaison: ab USD 1.467 p.P. | Hochsaison: ab USD 1.505 p.P. (Preise variieren je nach Gruppengröße – bitte Anfrage stellen).',
                'price'       => 0,
            ],
            [
                'name'        => 'Gold – Tumbili Lodge / Endoro Lodge / Serengeti Baobab Camp',
                'description' => 'Gold-Kategorie: Gehobene Unterkünfte in Arusha (Tumbili Lodge), Karatu (Endoro Lodge) und Serengeti (Serengeti Baobab Camp). Niedrigsaison: ab USD 1.569 p.P. | Hochsaison: ab USD 1.669 p.P. (Preise variieren je nach Gruppengröße – bitte Anfrage stellen).',
                'price'       => 102,
            ],
            [
                'name'        => 'Platin – Masai Land Safari Lodge / Ngorongoro Farm of Dreams / Safari View Luxury Camp',
                'description' => 'Platin-Kategorie: Luxuriöse Unterkünfte in Arusha (Masai Land Safari Lodge), Karatu (Ngorongoro Farm of Dreams) und Serengeti (Safari View Luxury Camp). Niedrigsaison: ab USD 1.658 p.P. | Hochsaison: ab USD 1.926 p.P. (Preise variieren je nach Gruppengröße – bitte Anfrage stellen).',
                'price'       => 423,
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
