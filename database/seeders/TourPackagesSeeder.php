<?php

namespace Database\Seeders;

use App\Models\Tour;
use App\Models\TourAccommodation;
use App\Models\TourExclusion;
use App\Models\TourInclusion;
use App\Models\TourItinerary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TourPackagesSeeder extends Seeder
{
    public function run(): void
    {
        $this->createSerengeti3Day();
        $this->createTarangireNgorongoro3Day();
        $this->createNgorongoroManyara4Day();
    }

    // ─────────────────────────────────────────────────────────────────────────
    // TOUR 1  3 Tage Sansibar → Serengeti
    // ─────────────────────────────────────────────────────────────────────────
    private function createSerengeti3Day(): void
    {
        $tour = Tour::create([
            'category_id'      => 2,
            'title_de'         => '3 Tage Sansibar & Serengeti – „Endlose Ebenen"',
            'title'            => '3 Days Zanzibar to Serengeti Adventure – Endless Plains',
            'slug'             => 'sansibar-serengeti-abenteuer-3-tage',
            'overview_de'      => 'Diese Reise nach Afrika führt Sie in den berühmtesten Park Nordtansanias: den Serengeti Nationalpark. Hier erleben Sie das wahre Wesen Tansanias an seinen ikonischen Schauplätzen. Die Safari bietet außergewöhnliche Wildtierbeobachtungen, atemberaubende Landschaften und unvergessliche Erlebnisse.

Dieser sorgfältig zusammengestellte 3-Tage-Reiseplan bietet ein intensives Erlebnis in den endlosen Weiten der Serengeti. Jeder Tag verspricht aufregende Pirschfahrten, komfortable Unterkünfte und fachkundige Führung für ein unvergessliches Safari-Abenteuer.

Das unvergessliche Highlight ist die Safari durch die endlosen Ebenen der Serengeti, bekannt als das „Herz Afrikas". Während des Abenteuers übernachten Sie in einer wunderschönen Unterkunft. Möchten Sie eine andere Unterkunft, teilen Sie uns dies gerne mit – wir passen das Paket nach Ihren Wünschen an.

Dieses Programm dient als Beispiel und kann wie beschrieben gebucht werden. Wie alle unsere Reisepakete kann es jedoch nach Ihrem Budget und Ihren Wünschen individuell gestaltet werden.',
            'overview'         => '3-day fly-in safari from Zanzibar to Serengeti National Park. Full game drives, all meals, and accommodation included.',
            'duration_de'      => '3 Tage / 2 Nächte',
            'duration'         => '3 Days / 2 Nights',
            'location_de'      => 'Serengeti Nationalpark, Tansania',
            'location'         => 'Serengeti National Park, Tanzania',
            'min_pax'          => 2,
            'max_pax'          => 6,
            'adult_price'      => 2767.00,
            'child_price'      => 0.00,
            'price_hidden'     => false,
            'currency'         => 'USD',
            'is_active'        => true,
            'is_featured'      => true,
            'sort_order'       => 10,
            'highlights'       => json_encode([
                'Direktflug von Sansibar in die Serengeti',
                'Pirschfahrten im Herzen des Serengeti Nationalparks',
                'Beobachtung der Großen Gnu-Migration',
                'Raubkatzen hautnah: Löwen, Leoparden & Geparden',
                'Ganztägige Pirschfahrt am 2. Tag',
                'Professioneller deutschsprachiger Fahrer-Guide',
                'Alle Mahlzeiten & Nationalpark-Gebühren inklusive',
            ]),
            'seo_title_de'     => '3 Tage Sansibar & Serengeti Safari – Endlose Ebenen | Safari Mit Harry',
            'seo_description_de' => 'Erleben Sie 3 unvergessliche Tage in der Serengeti mit Direktflug ab Sansibar. Pirschfahrten, Unterkunft & Mahlzeiten inklusive. Ab USD 2.767 p.P.',
            'seo_keywords'     => 'Serengeti Safari, Sansibar Serengeti, 3 Tage Safari, Tansania Safari, Gnu Migration',
        ]);

        // Itinerary
        $itinerary = [
            [
                'day'     => 1,
                'title'   => 'Sansibar → Flug zum Seronera Airstrip → Nachmittags-Pirschfahrt',
                'content' => 'Frühmorgens Transfer von Ihrem Hotel am Flughafen Sansibar (ZNZ). Bitte checken Sie mindestens 2 Stunden vor Abflug ein (Abflug 08:00 Uhr). Genießen Sie den malerischen Flug, während die Küstenlinie der weiten Savanne weicht.

Ankunft am Seronera Airstrip gegen 10:45 Uhr. Ihr Safariführer erwartet Sie mit einem 4x4-Geländewagen am Ausgang. Nach einer kurzen Einführung erkunden Sie die ikonischen Ebenen und Waldgebiete rund um den Seronera-Fluss – bekannt für Raubkatzen (Löwen, Leoparden, Geparden), Elefanten, Giraffen, Flusspferde sowie große Zebra-, Gnu- und Büffelherden.

Abends: Übernachtung in der gewählten Unterkunft (Vollpension). Alle Mahlzeiten inklusive.',
            ],
            [
                'day'     => 2,
                'title'   => 'Ganztägige Pirschfahrt in der Serengeti',
                'content' => 'Nach dem Frühstück setzen Sie Ihre Pirschfahrt fort. Der Serengeti Nationalpark erstreckt sich über fast 14.763 km² und ist weltweit bekannt für seine hohe Raubtierkonzentration und die alljährliche Gnuwanderung – die Große Migration.

Der Name „Serengeti" stammt aus der Maasai-Sprache „Siringet" und bedeutet „endlose Ebene". Er bezieht sich auf das ehemalige Heimatland der Maasai, die im 17. Jahrhundert die Datoga-Hirten verdrängten.

Den ganzen Tag verbringen Sie auf Pirschfahrt, mit einer Picknick-Mittagspause. Nach einer spätnachmittäglichen Pirschfahrt Rückkehr ins Camp.

Abendessen und Übernachtung in der gewählten Unterkunft. Alle Mahlzeiten inklusive.',
            ],
            [
                'day'     => 3,
                'title'   => 'Rückflug nach Sansibar',
                'content' => 'Genießen Sie ein letztes Frühstück in der Serengeti, bevor Sie ca. 2 Stunden vor dem Abflug (11:30 Uhr) zum Airstrip gebracht werden.

Der Rückflug bringt Sie rechtzeitig zurück nach Sansibar, sodass Sie sich noch am Nachmittag am Strand entspannen können.

Hinweis: Diese 3 Tage sind vollständig flexibel und individuell anpassbar.',
            ],
        ];

        foreach ($itinerary as $day) {
            TourItinerary::create([
                'tour_id'     => $tour->id,
                'day_number'  => $day['day'],
                'title'       => $day['title'],
                'title_de'    => $day['title'],
                'description' => $day['content'],
                'description_de' => $day['content'],
            ]);
        }

        // Inclusions
        $inclusions = [
            'Inlandsflug Sansibar–Serengeti (hin & zurück) inkl. Steuern',
            'Alle Abholungen und Transfers gemäß Reiseplan',
            '3 Tage private Safari im 4WD Land Cruiser (2–6 Personen)',
            'Pirschfahrten mit erfahrenem Fahrer-Guide (Deutsch/Englisch/Italienisch/Französisch/Spanisch)',
            'Unterkunft und alle Mahlzeiten wie oben beschrieben (Vollpension)',
            'Nationalpark-Gebühren, Konzessionsgebühren und Campinggebühren',
            'Kostenloses Mineralwasser während der Pirschfahrten (0,5 l × 3 pro Tag)',
            'Alle Steuern und Abgaben',
        ];
        foreach ($inclusions as $item) {
            TourInclusion::create(['tour_id' => $tour->id, 'item_de' => $item, 'item' => $item]);
        }

        // Exclusions
        $exclusions = [
            'Internationale Flüge',
            'Inlandsflüge bei An-/Abreise (außer dem genannten Flug)',
            'Trinkgelder für Safariführer und Hotelpersonal',
            'Reiseversicherung',
            'Getränke in Lodges und Camps',
            'Zusätzliche Ausflüge, die nicht im Programm erwähnt sind',
            'Tansania-Visum (50 USD / 100 USD für US-Bürger)',
            'Flying Doctors (AMREF) Notfallevakuierungsversicherung',
            'Persönliche Gegenstände und Toilettenartikel',
        ];
        foreach ($exclusions as $item) {
            TourExclusion::create(['tour_id' => $tour->id, 'item_de' => $item, 'item' => $item]);
        }

        // Accommodations (upgrade options  base price = Narudi Tented Camp)
        $accommodations = [
            [
                'name'        => 'Narudi Tented Camp',
                'description' => 'Komfortables Tented Camp inmitten der Serengeti. Im Basispreis enthalten.',
                'price'       => 0,
            ],
            [
                'name'        => 'Safari View Luxury Camp',
                'description' => 'Luxuriöses Camp mit atemberaubendem Blick auf die Serengeti-Ebenen.',
                'price'       => 80,
            ],
            [
                'name'        => 'Olea Serengeti Camp',
                'description' => 'Exklusives Tented Camp in ruhiger Lage mit hervorragendem Service.',
                'price'       => 62,
            ],
            [
                'name'        => 'Kubukubu Tented Lodge',
                'description' => 'Premium Tented Lodge mit großzügigen Zelten und erstklassiger Ausstattung.',
                'price'       => 544,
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

        echo "✓ Tour 1 created: " . $tour->title_de . " (ID: {$tour->id})\n";
    }

    // ─────────────────────────────────────────────────────────────────────────
    // TOUR 2  3 Tage Sansibar → Tarangire & Ngorongoro
    // ─────────────────────────────────────────────────────────────────────────
    private function createTarangireNgorongoro3Day(): void
    {
        $tour = Tour::create([
            'category_id'      => 2,
            'title_de'         => '3 Tage Sansibar ins Wilde – Tarangire & Ngorongoro Safari',
            'title'            => '3 Days Zanzibar to the Wild – Exclusive Tarangire & Ngorongoro Safari',
            'slug'             => 'sansibar-tarangire-ngorongoro-safari-3-tage',
            'overview_de'      => 'Diese außergewöhnliche Reise durch Nordtansania führt Sie zu zwei der bemerkenswertesten Wildtierdestinationen der Region: dem Tarangire Nationalpark und dem weltberühmten Ngorongoro-Krater. Sorgfältig konzipiert für herausragende Wildtierbeobachtungen, abwechslungsreiche Landschaften und unvergessliche Begegnungen.

Vom elefantenreichen Tarangire mit seinen uralten Baobab-Bäumen bis zum Ngorongoro-Krater – einem der größten Naturwunder Afrikas – verspricht jeder Tag aufregende Pirschfahrten und spektakuläre Aussichten.

Der Höhepunkt dieser Safari ist der Besuch des Ngorongoro-Kraters: Entstanden durch einen Vulkanausbruch vor über zwei Millionen Jahren, beherbergt dieser gewaltige Krater die höchste Wildtierkonzentration Afrikas. Hier haben Sie auch die einzigartige Möglichkeit, das seltene Spitzmaulnashorn in freier Wildbahn zu beobachten.

Die Preise variieren je nach Saison, Gruppengrößen und Unterkunftskategorie (Silber / Gold / Platin). Bitte senden Sie uns eine Anfrage für ein maßgeschneidertes Angebot – wir melden uns innerhalb von 24 Stunden.',
            'overview'         => '3-day safari from Zanzibar combining Tarangire National Park and the world-famous Ngorongoro Crater. Prices vary by season, group size and accommodation tier.',
            'duration_de'      => '3 Tage / 2 Nächte',
            'duration'         => '3 Days / 2 Nights',
            'location_de'      => 'Tarangire Nationalpark & Ngorongoro-Krater, Tansania',
            'location'         => 'Tarangire National Park & Ngorongoro Crater, Tanzania',
            'min_pax'          => 2,
            'max_pax'          => 6,
            'adult_price'      => 622.00,
            'child_price'      => 0.00,
            'price_hidden'     => true,
            'currency'         => 'USD',
            'is_active'        => true,
            'is_featured'      => true,
            'sort_order'       => 20,
            'highlights'       => json_encode([
                'Zwei ikonische Parks in nur 3 Tagen',
                'Elefantenherden & uralte Baobab-Bäume im Tarangire',
                'Ngorongoro-Krater – Naturwunder Afrikas',
                'Chance auf Sichtung des seltenen Spitzmaulnashorns',
                'Drei Unterkunftskategorien: Silber, Gold & Platin',
                'Preise variieren nach Saison & Gruppengröße',
                'Professioneller deutschsprachiger Fahrer-Guide',
            ]),
            'seo_title_de'     => '3 Tage Tarangire & Ngorongoro Safari ab Sansibar | Safari Mit Harry',
            'seo_description_de' => '3-tägige Exklusiv-Safari durch Tarangire Nationalpark und den Ngorongoro-Krater. Preis auf Anfrage – individuelle Angebote für 2 bis 6 Personen.',
            'seo_keywords'     => 'Tarangire Safari, Ngorongoro Krater, Sansibar Safari, 3 Tage Tansania, Spitzmaulnashorn',
        ]);

        // Itinerary
        $itinerary = [
            [
                'day'     => 1,
                'title'   => 'Sansibar → Arusha → Tarangire Nationalpark → Karatu',
                'content' => 'Frühmorgenlicher Transfer von Ihrem Hotel zum Flughafen Sansibar für Ihren Inlandsflug nach Arusha. Bitte checken Sie mindestens 2 Stunden vor Abflug ein.

Bei Ankunft in Arusha erwartet Sie Ihr professioneller Safariführer. Nach einer kurzen Einweisung brechen Sie mit dem 4x4-Safariwagen in Richtung Tarangire Nationalpark auf. Genießen Sie eine fesselnde Pirschfahrt durch die atemberaubenden Landschaften des Parks – mit einem Picknick-Mittagessen inmitten der Wildnis.

Der Tarangire Nationalpark verdankt seinen Namen dem gleichnamigen Fluss, der in der Trockenzeit als lebenswichtige Wasserquelle für die Tierwelt dient. Der Park ist bekannt für seine prächtigen Elefantenherden, uralte Baobab-Bäume und die faszinierenden Afrikanischen Pythons.

Nach der Pirschfahrt Weiterfahrt nach Karatu. Abendessen und Übernachtung in der gewählten Unterkunft.',
            ],
            [
                'day'     => 2,
                'title'   => 'Ngorongoro-Krater – Ganztägige Pirschfahrt',
                'content' => 'Nach einem reichhaltigen Frühstück und der Vorbereitung von Picknick-Lunchboxen machen Sie sich auf den Weg zu einem der größten Naturwunder der Welt – dem Ngorongoro-Krater.

Entstanden durch einen gewaltigen Vulkanausbruch vor über zwei Millionen Jahren, beherbergt dieser riesige Krater die höchste Wildtierkonzentration auf dem afrikanischen Kontinent. Im Krater beobachten Sie Löwenrudel, imposante Büffelherden, elegante Zebras, majestetisch ziehende Gnus und viele weitere Tierarten. Dieser außergewöhnliche Ort bietet auch eine der seltensten Chancen: die Sichtung des gefährdeten Spitzmaulnashorns in seiner natürlichen Umgebung.

Nach einem unvergesslichen Tag voller Wildtierbeobachtungen und atemberaubender Ausblicke bringt Sie Ihr Fahrer-Guide zurück nach Karatu.

Abendessen und Übernachtung in der gewählten Unterkunft.',
            ],
            [
                'day'     => 3,
                'title'   => 'Rückflug nach Sansibar',
                'content' => 'Nach dem Frühstück in Karatu starten Sie zur malerischen Fahrt zum Flughafen Arusha (ca. 3 Stunden). Die Strecke führt durch die wunderschönen Hochlande und Dörfer Nordtansanias.

Am Flughafen checken Sie für Ihren Inlandsflug nach Sansibar ein (Flugdauer ca. 1–1,5 Stunden). Bei Ankunft in Sansibar werden Sie abgeholt und zu Ihrem Hotel oder Resort gebracht.

Hinweis: Diese 3 Tage sind vollständig flexibel und individuell anpassbar.',
            ],
        ];

        foreach ($itinerary as $day) {
            TourItinerary::create([
                'tour_id'        => $tour->id,
                'day_number'     => $day['day'],
                'title'          => $day['title'],
                'title_de'       => $day['title'],
                'description'    => $day['content'],
                'description_de' => $day['content'],
            ]);
        }

        // Inclusions
        $inclusions = [
            'Alle Abholungen und Transfers gemäß Reiseplan',
            '3 Tage private Safari im 4WD Land Cruiser (2–6 Personen)',
            'Pirschfahrten mit erfahrenem Fahrer-Guide (Deutsch/Englisch/Italienisch/Französisch/Spanisch)',
            'Unterkunft und Mahlzeiten wie oben beschrieben',
            'Nationalpark-Gebühren, Konzessionsgebühren und Campinggebühren',
            'Kostenloses Mineralwasser während der Pirschfahrten (0,5 l × 3 pro Tag)',
            'Alle Steuern und Abgaben',
        ];
        foreach ($inclusions as $item) {
            TourInclusion::create(['tour_id' => $tour->id, 'item_de' => $item, 'item' => $item]);
        }

        // Exclusions
        $exclusions = [
            'Internationale Flüge',
            'Inlandsflüge bei An-/Abreise (nicht im Preis enthalten)',
            'Trinkgelder für Safariführer und Hotelpersonal',
            'Reiseversicherung',
            'Getränke in Lodges und Camps',
            'Zusätzliche Ausflüge, die nicht im Programm erwähnt sind',
            'Tansania-Visum (50 USD / 100 USD für US-Bürger)',
            'Flying Doctors (AMREF) Notfallevakuierungsversicherung',
            'Persönliche Gegenstände und Toilettenartikel',
        ];
        foreach ($exclusions as $item) {
            TourExclusion::create(['tour_id' => $tour->id, 'item_de' => $item, 'item' => $item]);
        }

        // Accommodations (Silver / Gold / Platinum tiers)
        $accommodations = [
            [
                'name'  => 'Silber – Karatu Villa Lodge',
                'description'  => 'Komfortable 3-Sterne-Lodge in Karatu. Niedrigsaison: ab USD 622 p.P. | Hochsaison: ab USD 656 p.P. (Preise variieren nach Gruppengrößen – bitte Anfrage stellen).',
                'price' => 0,
            ],
            [
                'name'  => 'Gold – Farm of Dreams',
                'description'  => 'Charmante 4-Sterne-Farm-Lodge im Hochland von Karatu. Niedrigsaison: ab USD 666 p.P. | Hochsaison: ab USD 701 p.P. (Preise variieren nach Gruppengrößen – bitte Anfrage stellen).',
                'price' => 44,
            ],
            [
                'name'  => 'Platin – Mama Dunia Safari Lodge',
                'description'  => 'Luxuriöse 5-Sterne Safari-Lodge mit Panoramablick. Niedrigsaison: ab USD 730 p.P. | Hochsaison: ab USD 730 p.P. (Preise variieren nach Gruppengrößen – bitte Anfrage stellen).',
                'price' => 108,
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

        echo "✓ Tour 2 created: " . $tour->title_de . " (ID: {$tour->id})\n";
    }

    // ─────────────────────────────────────────────────────────────────────────
    // TOUR 3  4 Tage Ngorongoro-Krater & Lake Manyara
    // ─────────────────────────────────────────────────────────────────────────
    private function createNgorongoroManyara4Day(): void
    {
        $tour = Tour::create([
            'category_id'      => 2,
            'title_de'         => '4 Tage Tansania Safari – Ngorongoro-Krater, Lake Manyara & Kulturerlebnis',
            'title'            => '4-Day Tanzania Safari – Ngorongoro Crater, Lake Manyara & Cultural Tour',
            'slug'             => 'tansania-safari-4-tage-ngorongoro-manyara',
            'overview_de'      => 'Beginnen Sie Ihr unvergessliches 4-tägiges Safari-Abenteuer – sorgfältig gestaltet, um Sie in die atemberaubende Wildnis und die vielfältigen Ökosysteme der bekanntesten Nationalparks Tansanias einzutauchen. Dieser professionell gestaltete Reiseplan verspricht unvergleichliche Wildtierbeobachtungen, komfortable Unterkünfte und fachkundige Begleitung auf jeder Etappe.

Erleben Sie die Majestät der afrikanischen Tierwelt: vom Ngorongoro-Krater – einem der sieben Naturwunder Afrikas – bis zum Lake Manyara Nationalpark mit seinen baum kletternden Löwen. Ergänzt wird das Programm durch ein einzigartiges Kulturerlebnis im lebhaften Dorf Mto wa Mbu.

Die Unterkünfte während dieser 4-Tage-Safari kombinieren komfortable Lodges und Tented Camps. Auf Wunsch passen wir das Paket gerne nach Ihren Vorlieben und Ihrem Budget an.

Die Preise variieren je nach Saison, Gruppengröße und Unterkunftskategorie (Silber / Gold / Platin). Bitte senden Sie uns eine Anfrage – wir erstellen Ihnen innerhalb von 24 Stunden ein persönliches Angebot.',
            'overview'         => '4-day safari to Ngorongoro Crater, Lake Manyara National Park and Mto wa Mbu cultural village. Prices vary by season, group size and accommodation tier.',
            'duration_de'      => '4 Tage / 3 Nächte',
            'duration'         => '4 Days / 3 Nights',
            'location_de'      => 'Ngorongoro-Krater, Lake Manyara & Karatu, Tansania',
            'location'         => 'Ngorongoro Crater, Lake Manyara & Karatu, Tanzania',
            'min_pax'          => 2,
            'max_pax'          => 6,
            'adult_price'      => 605.00,
            'child_price'      => 0.00,
            'price_hidden'     => true,
            'currency'         => 'USD',
            'is_active'        => true,
            'is_featured'      => false,
            'sort_order'       => 30,
            'highlights'       => json_encode([
                'Ngorongoro-Krater – höchste Wildtierkonzentration Afrikas',
                'Lake Manyara Nationalpark mit baumkletternden Löwen',
                'Kulturerlebnis im Dorf Mto wa Mbu',
                'Elefanten, Giraffen, Flusspferde & viele Vogelarten',
                'Chance auf Sichtung des seltenen Spitzmaulnashorns',
                'Drei Unterkunftskategorien: Silber, Gold & Platin',
                'Individuelle Angebote je nach Saison & Gruppengröße',
            ]),
            'seo_title_de'     => '4 Tage Tansania Safari – Ngorongoro & Lake Manyara | Safari Mit Harry',
            'seo_description_de' => '4-tägige Safari mit Ngorongoro-Krater, Lake Manyara Nationalpark und Kulturerlebnis in Mto wa Mbu. Individuelle Angebote ab USD 605 p.P.',
            'seo_keywords'     => 'Ngorongoro Krater Safari, Lake Manyara, 4 Tage Safari, Mto wa Mbu, Tansania Safari',
        ]);

        // Itinerary
        $itinerary = [
            [
                'day'     => 1,
                'title'   => 'Ankunft am Kilimanjaro International Airport → Karatu',
                'content' => 'Bei Ihrer Ankunft am Kilimanjaro International Airport (oder Flughafen Arusha) durchlaufen Sie die Zoll- und Einreiseformalitäten. Anschließend werden Sie herzlich von Ihrem professionellen Safariführer empfangen, der Ihnen bei Ihrem Gepäck hilft und Ihnen eine kurze Einführung in Ihre Safari gibt.

Sie starten die malerische Fahrt nach Karatu, vorbei an wunderschönen Landschaften, lokalen Dörfern und den Hochlanden Nordtansanias. Unterwegs sind kurze Pausen für Fotos möglich.

In Karatu angekommen checken Sie in Ihrer Lodge ein und genießen die ruhige Umgebung, die Gärten und die frische Luft des Ngorongoro-Hochlandes. Ihr Guide gibt Ihnen am Abend ein Safari-Briefing und erklärt den Ablauf der kommenden Tage.

Abendessen und Übernachtung in der gewählten Lodge.',
            ],
            [
                'day'     => 2,
                'title'   => 'Ngorongoro-Krater – Ganztägige Pirschfahrt',
                'content' => 'Nach einem köstlichen Frühstück und der Vorbereitung von Picknick-Lunchboxen besuchen Sie eines der sieben Naturwunder Afrikas – den Ngorongoro-Krater. Entstanden durch einen massiven Vulkanausbruch vor zwei Millionen Jahren, beherbergt dieser faszinierende Krater die höchste Tierkonzentration des gesamten afrikanischen Kontinents.

Im Krater beobachten Sie zahlreiche Löwenfamilien, imposante Büffelherden, elegante Zebras, majestetisch ziehende Gnus und viele weitere Tierarten. Dieser außergewöhnliche Ort bietet außerdem eine der seltensten Chancen: das schwer zu sichtende Spitzmaulnashorn in seinem natürlichen Lebensraum zu beobachten.

Nach diesem unvergesslichen Tag bringt Sie Ihr erfahrener Fahrer-Guide zurück nach Karatu.

Abendessen und Übernachtung in der gewählten Unterkunft.',
            ],
            [
                'day'     => 3,
                'title'   => 'Lake Manyara Nationalpark & Kulturerlebnis in Mto wa Mbu',
                'content' => 'Nach dem Frühstück in Karatu fahren Sie mit Ihrem Safariführer zum Lake Manyara Nationalpark – einem wunderschönen Park am Fuße der Ostafrikanischen Grabenbruchstufe. Dort erkunden Sie verschiedene Lebensräume: Regenwald, Grasland und den Seeufer. Unterwegs sehen Sie Elefanten, Giraffen, Paviane, Büffel, Flusspferde und zahlreiche Vogelarten. Der Park ist auch bekannt für seine baumkletternden Löwen, die manchmal auf Akazienzweigen ruhend beobachtet werden können.

Am Nachmittag, nach der Pirschfahrt, besuchen Sie das lebhafte Dorf Mto wa Mbu für ein unvergessliches Kulturerlebnis. Aktivitäten umfassen: Dorfspaziergang, Besuch von Bananen- und Reisplantagen, Erkundung lokaler Märkte sowie Begegnungen mit den verschiedenen Volksgruppen der Region. Sie erfahren Wissenswertes über traditionelle Speisen und Kultur.

Nach dem Kulturerlebnis Rückkehr nach Karatu. Abendessen und Übernachtung inklusive.',
            ],
            [
                'day'     => 4,
                'title'   => 'Abreise – Karatu → Kilimanjaro International Airport',
                'content' => 'Den letzten Morgen in Karatu genießen Sie entspannt – je nach Abflugzeit haben Sie die Möglichkeit, in der Lodge zu relaxen oder noch kurz die Umgebung zu erkunden.

Anschließend Transfer zum Kilimanjaro International Airport für Ihren Heimflug.

Diese 4-tägige Tansania-Erfahrung ist vollständig flexibel und individuell anpassbar.',
            ],
        ];

        foreach ($itinerary as $day) {
            TourItinerary::create([
                'tour_id'        => $tour->id,
                'day_number'     => $day['day'],
                'title'          => $day['title'],
                'title_de'       => $day['title'],
                'description'    => $day['content'],
                'description_de' => $day['content'],
            ]);
        }

        // Inclusions
        $inclusions = [
            'Alle Abholungen und Transfers gemäß Reiseplan',
            '4 Tage private Safari im 4WD Land Cruiser (2–6 Personen)',
            'Pirschfahrten mit erfahrenem Fahrer-Guide (Deutsch/Englisch/Italienisch/Französisch/Spanisch)',
            'Unterkunft und Mahlzeiten wie oben beschrieben',
            'Nationalpark-Gebühren, Konzessionsgebühren, Campinggebühren und Kraterdienstgebühren',
            'Inlandsflug Arusha–Sansibar inkl. Steuern (auf Anfrage buchbar)',
            'Kostenloses Mineralwasser während der Pirschfahrten (0,5 l × 3 pro Tag)',
            'Alle Steuern und Abgaben',
        ];
        foreach ($inclusions as $item) {
            TourInclusion::create(['tour_id' => $tour->id, 'item_de' => $item, 'item' => $item]);
        }

        // Exclusions
        $exclusions = [
            'Internationale Flüge',
            'Inlandsflüge bei An-/Abreise (sofern nicht im Angebot angegeben)',
            'Aktivitäten in Mto wa Mbu (optional buchbar)',
            'Trinkgelder für Safariführer und Hotelpersonal',
            'Reiseversicherung',
            'Getränke und Alkohol in Lodges und Camps',
            'Zusätzliche Ausflüge, die nicht im Programm erwähnt sind',
            'Tansania-Visum (50 USD / 100 USD für US-Bürger)',
            'Flying Doctors (AMREF) Notfallevakuierungsversicherung',
            'Persönliche Gegenstände und Toilettenartikel',
        ];
        foreach ($exclusions as $item) {
            TourExclusion::create(['tour_id' => $tour->id, 'item_de' => $item, 'item' => $item]);
        }

        // Accommodations (Silver / Gold / Platinum)
        $accommodations = [
            [
                'name'  => 'Silber – Crater Rim View',
                'description'  => 'Komfortable Lodge mit atemberaubendem Blick auf den Ngorongoro-Krater. Niedrigsaison: ab USD 605 p.P. | Hochsaison: ab USD 639 p.P. (variiert je nach Gruppengröße).',
                'price' => 0,
            ],
            [
                'name'  => 'Gold – Karatu Safari Lodge',
                'description'  => 'Gehobene Safari-Lodge im Herzen des Ngorongoro-Hochlandes. Niedrigsaison: ab USD 808 p.P. | Hochsaison: ab USD 808 p.P. (variiert je nach Gruppengröße).',
                'price' => 203,
            ],
            [
                'name'  => 'Platin – Mama Dunia Safari Lodge',
                'description'  => 'Exklusive Luxuslodge mit erstklassigem Service und eindrucksvollem Panoramablick. Niedrigsaison: ab USD 1.388 p.P. | Hochsaison: ab USD 887 p.P. (variiert je nach Gruppengröße).',
                'price' => 783,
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

        echo "✓ Tour 3 created: " . $tour->title_de . " (ID: {$tour->id})\n";
    }
}
