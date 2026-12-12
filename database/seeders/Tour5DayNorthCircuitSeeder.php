<?php

namespace Database\Seeders;

use App\Models\Tour;
use App\Models\TourAccommodation;
use App\Models\TourExclusion;
use App\Models\TourInclusion;
use App\Models\TourItinerary;
use Illuminate\Database\Seeder;

class Tour5DayNorthCircuitSeeder extends Seeder
{
    public function run(): void
    {
        $tour = Tour::create([
            'category_id'        => 2,
            'title_de'           => '5 Tage Gruppenreise – Nordtansania Rundreise: Tarangire, Ngorongoro & Serengeti',
            'title'              => '5 Days Group Safari – Iconic North Tanzania Circuit: Tarangire, Ngorongoro & Serengeti',
            'slug'               => 'nordtansania-rundreise-5-tage-tarangire-ngorongoro-serengeti',
            'overview_de'        => 'Begeben Sie sich auf ein unvergessliches 5-tägiges Safari-Abenteuer, das sorgfältig gestaltet wurde, um Sie vollständig in die atemberaubende Wildnis und die vielfältigen Ökosysteme der bekanntesten Nationalparks Tansanias einzutauchen. Dieser professionell aufgestellte Reiseplan bietet eine reibungslose Reise vom Moment Ihrer Ankunft an – mit unvergleichlichen Wildtierbeobachtungen, komfortablen Unterkünften und fachkundiger Begleitung auf jeder Etappe.

Erleben Sie die Majestät der afrikanischen Tierwelt: von den gewaltigen Elefantenherden im Tarangire Nationalpark über die endlosen, raubtierreichen Ebenen der Serengeti bis hin zum einzigartigen Ökosystem des Ngorongoro-Kraters – einem der sieben Naturwunder Afrikas.

Diese 5-tägige Nordtansania-Rundreise verbindet drei der ikonischsten Wildschutzgebiete des Kontinents zu einem intensiven und bereichernden Erlebnis. Die Unterkünfte kombinieren komfortable Hotels in Arusha, Lodges in Karatu und Safari-Camps in der Serengeti – alles auf Vollpensionsbasis.

Die Preise variieren je nach Saison, Gruppengröße und Unterkunftskategorie (Silber / Gold / Platin). Bitte senden Sie uns eine Anfrage für ein individuelles Angebot – wir melden uns innerhalb von 24 Stunden.',
            'overview'           => '5-day group safari through North Tanzania\'s most iconic parks: Tarangire, Ngorongoro Crater and Serengeti. Prices vary by season, group size and accommodation tier.',
            'duration_de'        => '5 Tage / 4 Nächte',
            'duration'           => '5 Days / 4 Nights',
            'location_de'        => 'Tarangire, Ngorongoro-Krater & Serengeti, Nordtansania',
            'location'           => 'Tarangire, Ngorongoro Crater & Serengeti, Northern Tanzania',
            'min_pax'            => 2,
            'max_pax'            => 6,
            'adult_price'        => 1524.00,
            'child_price'        => 0.00,
            'price_hidden'       => true,
            'currency'           => 'USD',
            'is_active'          => true,
            'is_featured'        => true,
            'sort_order'         => 40,
            'highlights'         => json_encode([
                'Drei ikonische Parks in 5 Tagen: Tarangire, Ngorongoro & Serengeti',
                'Ngorongoro-Krater – höchste Wildtierkonzentration Afrikas',
                'Serengeti – Heimat von über 4.000 Löwen & 225 Geparden',
                'Elefantenherden & uralte Baobab-Bäume im Tarangire',
                'Chance auf Sichtung des seltenen Spitzmaulnashorns',
                'Vollpension in allen Unterkünften inklusive',
                'Professioneller mehrsprachiger Fahrer-Guide',
                'Individuelle Preise nach Saison & Gruppengröße',
            ]),
            'seo_title_de'       => '5 Tage Nordtansania Safari – Tarangire, Ngorongoro & Serengeti | Safari Mit Harry',
            'seo_description_de' => '5-tägige Rundreise durch Nordtansania: Tarangire, Ngorongoro-Krater und Serengeti. Drei ikonische Parks, Vollpension, professioneller Guide. Preise ab USD 1.524 p.P.',
            'seo_keywords'       => 'Nordtansania Safari, Tarangire Serengeti Ngorongoro, 5 Tage Safari, Tansania Rundreise, Gruppenreise',
        ]);

        // ── Itinerary ──────────────────────────────────────────────────────────
        $days = [
            [
                'day'     => 1,
                'title'   => 'Ankunft am Kilimanjaro International Airport → Arusha',
                'content' => 'Nach der Zoll- und Einreiseabfertigung am Kilimanjaro International Airport (JRO) oder Flughafen Arusha (ARK) werden Sie von Ihrem professionellen Safariführer herzlich empfangen und zu Ihrer Unterkunft gebracht. Der restliche Tag steht Ihnen zur freien Verfügung, um sich zu erholen und die afrikanische Atmosphäre zu genießen.

Ihr erfahrener Guide kennt nicht nur die tansanische Kultur sehr gut, sondern kann Ihnen auch viel über die Nationalparks und Sehenswürdigkeiten des Landes erzählen. Nutzen Sie die Gelegenheit, alle Ihre Fragen zu stellen – er beantwortet sie gerne.

Am Abend erhalten Sie ein ausführliches Safari-Briefing zur Vorbereitung auf das bevorstehende Abenteuer.

Abendessen und Übernachtung in Arusha. Alle Mahlzeiten inklusive.',
            ],
            [
                'day'     => 2,
                'title'   => 'Arusha → Tarangire Nationalpark → Karatu',
                'content' => 'Ihr aufregendes Safari-Abenteuer beginnt in Arusha, wo Ihr Guide Sie an Ihrer Unterkunft abholt. Von dort fahren Sie ca. 2 Stunden zum Tarangire Nationalpark – einem Juwel unter den tansanischen Parks, bekannt für seine fesselnden Landschaften und die reiche Tierwelt.

Bei Ihrer Ankunft starten Sie sofort mit einer aufregenden Pirschfahrt, um die vielfältigen Bewohner des Parks in ihrem natürlichen Lebensraum zu beobachten. Ihr Guide wählt einen malerischen Platz im Park für ein Picknick-Mittagessen aus – ein Moment der Stille inmitten der Wildnis.

Der Tarangire Nationalpark verdankt seinen Namen dem Tarangire-Fluss – der Lebensader der Tierwelt in der Trockenzeit. Entdecken Sie die charakteristischen Highlights des Parks: beeindruckende Elefantenherden, die ikonischen uralten Baobab-Bäume und sogar Afrikanische Pythons, die für ihre Kletterkünste bekannt sind.

Am Ende des Tages Weiterfahrt nach Karatu. Abendessen und Übernachtung auf Vollpensionsbasis.',
            ],
            [
                'day'     => 3,
                'title'   => 'Ngorongoro-Krater → Serengeti Nationalpark',
                'content' => 'Nach einem reichhaltigen Frühstück und der Vorbereitung Ihrer Picknick-Lunchboxen besuchen Sie eines der sieben Naturwunder Afrikas – den Ngorongoro-Krater. Entstanden durch einen massiven Vulkanausbruch vor zwei Millionen Jahren, beherbergt dieser außergewöhnliche Krater die höchste Tierkonzentration auf dem gesamten afrikanischen Kontinent.

Im Inneren des Kraters haben Sie die seltene Möglichkeit, zahlreiche Löwenfamilien, imposante Büffelherden, elegante Zebras, majestätische Gnus und viele weitere faszinierende Tierarten zu beobachten. Ein besonderes Highlight ist die Chance, das schwer zu sichtende Spitzmaulnashorn in seiner natürlichen Umgebung zu entdecken – ein wahrhaft unvergessliches Erlebnis.

Nach dem Mittagessen Weiterfahrt in den Serengeti Nationalpark (ca. 3 Stunden). Die Serengeti bietet eine außergewöhnliche Möglichkeit, eine erstaunliche Vielfalt an Wildtieren hautnah zu erleben: gewaltige Büffelherden, Elefanten und Giraffen sowie Tausende von Elands, Kongoni, Impalas und Grant\'s Gazellen.

Der Name „Serengeti" stammt aus der Maasai-Sprache und bedeutet „endlose Ebene" – eine passende Beschreibung für dieses weitläufige Grasland, das über 4.000 Löwen, 225 Geparden, 1.000 Leoparden, 3.500 Hyänen und Hunderte von Wildhunden beherbergt.

Übernachtung im Serengeti Nationalpark. Alle Mahlzeiten inklusive.',
            ],
            [
                'day'     => 4,
                'title'   => 'Ganztägige Pirschfahrt in der Serengeti → Karatu',
                'content' => 'Nach dem Frühstück in Ihrem Camp geht es weiter mit der Pirschfahrt in der Zentralen Serengeti. Anschließend erkunden Sie weitere Teile des Serengeti Nationalparks bei einer ganztägigen Pirschfahrt – mit Lunchboxen für unterwegs.

Der Fokus liegt heute auf der Suche nach den mächtigen Raubtieren und den anmutigen Pflanzenfressern, die dieses außergewöhnliche Ökosystem am Leben erhalten. Ihr erfahrener Guide hilft Ihnen dabei, diese majestätischen Tiere zu entdecken.

Am späten Nachmittag Rückkehr nach Karatu. Abendessen und Übernachtung auf Vollpensionsbasis.',
            ],
            [
                'day'     => 5,
                'title'   => 'Abreise – Karatu → Kilimanjaro International Airport',
                'content' => 'Nach dem Frühstück brechen Sie zur Heimreise auf. Die Fahrt zum Kilimanjaro International Airport dauert ca. 4 Stunden. Auf Wunsch kann Ihr Fahrer einen Stopp für ein leichtes Mittagessen und etwas Einkaufen einplanen.

Planen Sie, mindestens 2–3 Stunden vor Ihrem internationalen Abflug am JRO einzutreffen, um ausreichend Zeit für Check-in und Sicherheitskontrolle zu haben.

Diese 5-tägige Nordtansania-Safari ist vollständig flexibel und individuell anpassbar.',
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
            'Flughafentransfers gemäß Reiseplan (An- und Abreise)',
            'Unterkunft und alle Mahlzeiten auf Vollpensionsbasis (wie im Reiseplan beschrieben)',
            'Exklusive Nutzung eines 4x4 Toyota Land Cruisers mit Popup-Dach für optimale Wildtierbeobachtung',
            'Ngorongoro-Krater Servicegebühr (Eintritt in den Krater)',
            'Privater, erfahrener Fahrer-Guide (Deutsch/Englisch/Italienisch/Französisch/Spanisch)',
            'Kostenloses Mineralwasser während der gesamten Tour',
            'Nationalpark-Gebühren, Konzessions- und Campinggebühren',
            'Alle anfallenden Regierungssteuern und Abgaben',
        ];
        foreach ($inclusions as $item) {
            TourInclusion::create(['tour_id' => $tour->id, 'item_de' => $item, 'item' => $item]);
        }

        // ── Exclusions ─────────────────────────────────────────────────────────
        $exclusions = [
            'Internationale und Inlandsflüge',
            'Persönliche Ausgaben (Telefonate, Wäscheservice, alkoholische Getränke u. Ä.)',
            'Trinkgelder für den Fahrer-Guide (nach eigenem Ermessen)',
            'Persönliche Reiseversicherung',
            'Tansania-Visum (50 USD / 100 USD für US-Bürger)',
            'Flying Doctors (AMREF) Notfallevakuierungsversicherung',
            'Kinderpreise variieren je nach Alter und Zimmerkonfiguration',
        ];
        foreach ($exclusions as $item) {
            TourExclusion::create(['tour_id' => $tour->id, 'item_de' => $item, 'item' => $item]);
        }

        // ── Accommodations ─────────────────────────────────────────────────────
        // Base price = Silver, 6 pax, low season ($1,524). Upgrades as per-person add-ons.
        $accommodations = [
            [
                'name'        => 'Silber – Tulia Boutique Hotel & Spa / Karatu Villa / Harmony Safari Camp',
                'description' => 'Silber-Kategorie: Komfortable 3-Sterne-Unterkünfte in Arusha (Tulia Boutique Hotel & Spa), Karatu (Karatu Villa) und Serengeti (Harmony Safari Camp). Niedrigsaison: ab USD 1.524 p.P. | Hochsaison: ab USD 1.890 p.P. (Preise variieren je nach Gruppengröße – bitte Anfrage stellen).',
                'price'       => 0,
            ],
            [
                'name'        => 'Gold – Tumbili Lodge / Karatu Safari Lodge / Olea Serengeti Camp',
                'description' => 'Gold-Kategorie: Gehobene 4-Sterne-Unterkünfte in Arusha (Tumbili Lodge), Karatu (Karatu Safari Lodge) und Serengeti (Olea Serengeti Camp). Niedrigsaison: ab USD 1.620 p.P. | Hochsaison: ab USD 1.620 p.P. (Preise variieren je nach Gruppengröße – bitte Anfrage stellen).',
                'price'       => 96,
            ],
            [
                'name'        => 'Platin – Forest Hill Hotel / Kitela Lodge / Ang\'ata Serengeti Camp',
                'description' => 'Platin-Kategorie: Luxuriöse 5-Sterne-Unterkünfte in Arusha (Forest Hill Hotel), Karatu (Kitela Lodge) und Serengeti (Ang\'ata Serengeti Camp). Niedrigsaison: ab USD 1.935 p.P. | Hochsaison: ab USD 2.185 p.P. (Preise variieren je nach Gruppengröße – bitte Anfrage stellen).',
                'price'       => 411,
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
