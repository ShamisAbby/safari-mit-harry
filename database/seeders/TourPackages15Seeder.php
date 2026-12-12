<?php

namespace Database\Seeders;

use App\Models\Tour;
use App\Models\TourAccommodation;
use App\Models\TourCategory;
use App\Models\TourExclusion;
use App\Models\TourFaq;
use App\Models\TourInclusion;
use App\Models\TourItinerary;
use Illuminate\Database\Seeder;

class TourPackages15Seeder extends Seeder
{
    private array $commonInclusions;
    private array $commonExclusions;
    private array $commonFaqs;
    private string $zanzibarFlight;

    public function run(): void
    {
        $multiDay = TourCategory::where('slug', 'mehrtaegige-safaris')->firstOrFail();

        $this->commonInclusions = [
            'Flughafentransfers gemäß Reiseroute',
            'Private Safari im 4WD Toyota Land Cruiser (2–6 Personen)',
            'Mehrsprachiger Fahrer-Guide (Englisch/Deutsch/Französisch/Spanisch/Italienisch)',
            'Alle Unterkünfte und Mahlzeiten (Vollpension)',
            'Nationalparkgebühren, Konzessionsgebühren und Kraterservicegebühren',
            'Pirschfahrten gemäß Reiseroute',
            'Mineralwasser (3 × 0,5 Liter pro Tag, kostenlos)',
            'Alle gesetzlichen Steuern und Abgaben',
        ];

        $this->zanzibarFlight = 'Inlandsflug Arusha–Sansibar inklusive aller Flughafensteuern';

        $this->commonExclusions = [
            'Internationale Flüge',
            'Inlandsanschlussflüge bei An- und Abreise',
            'Trinkgeld für Safariguide und Lodge-Personal',
            'Reiseversicherung',
            'Getränke und Alkohol in den Lodges',
            'Nicht im Programm erwähnte Ausflüge und Aktivitäten',
            'Einreisevisum nach Tansania (50 USD / 100 USD für US-Bürger)',
            'Fliegende Ärzte (AMREF Notfallversicherung)',
            'Persönliche Hygieneartikel und Reisegepäck',
        ];

        $this->commonFaqs = [
            [
                'question_de' => 'Wann ist die beste Reisezeit für eine Tansania-Safari?',
                'answer_de'   => 'Die beste Reisezeit ist die Trockenzeit von Juni bis Oktober, wenn die Vegetation dünner ist und Wildtiere leichter zu beobachten sind. Januar bis März bietet die spektakuläre Kalbungszeit der Gnus in der südlichen Serengeti.',
            ],
            [
                'question_de' => 'Was ist im Reisepreis inbegriffen?',
                'answer_de'   => 'Im Preis enthalten sind alle Unterkünfte (Vollpension), private Safari im Land Cruiser mit professionellem Guide, alle Nationalparkgebühren, Transfers und täglich Mineralwasser.',
            ],
            [
                'question_de' => 'Ist die Safari auch für Kinder geeignet?',
                'answer_de'   => 'Ja, Kinder ab 5 Jahren sind herzlich willkommen. Wir bieten familienfreundliche Routen und kinderfreundliche Unterkünfte. Bitte teilen Sie uns bei der Buchung das Alter Ihrer Kinder mit.',
            ],
            [
                'question_de' => 'Welche Impfungen werden empfohlen?',
                'answer_de'   => 'Empfohlen werden Impfungen gegen Typhus, Hepatitis A & B sowie Tetanus. Je nach Herkunftsland kann ein Gelbfiebernachweis erforderlich sein. Malariaprophylaxe wird dringend empfohlen.',
            ],
        ];

        $tours = array_merge(
            $this->toursGroup1(),
            $this->toursGroup2(),
            $this->toursGroup3()
        );

        foreach ($tours as $def) {
            $tour = Tour::firstOrCreate(
                ['slug' => $def['slug']],
                array_merge([
                    'category_id'  => $multiDay->id,
                    'slug'         => $def['slug'],
                    'currency'     => 'USD',
                    'is_active'    => true,
                    'price_hidden' => false,
                    'child_price'  => 0,
                ], $def['tour'])
            );

            TourInclusion::where('tour_id', $tour->id)->delete();
            foreach ($def['inclusions'] as $item) {
                TourInclusion::create(['tour_id' => $tour->id, 'item' => $item, 'item_de' => $item]);
            }

            TourExclusion::where('tour_id', $tour->id)->delete();
            foreach ($def['exclusions'] as $item) {
                TourExclusion::create(['tour_id' => $tour->id, 'item' => $item, 'item_de' => $item]);
            }

            TourItinerary::where('tour_id', $tour->id)->delete();
            foreach ($def['itineraries'] as $i => $day) {
                TourItinerary::create([
                    'tour_id'        => $tour->id,
                    'day_number'     => $i + 1,
                    'title'          => $day['title_de'],
                    'title_de'       => $day['title_de'],
                    'description'    => $day['description_de'],
                    'description_de' => $day['description_de'],
                    'meals'          => $day['meals'] ?? '',
                    'accommodation'  => $day['accommodation'] ?? '',
                ]);
            }

            TourAccommodation::where('tour_id', $tour->id)->delete();
            foreach ($def['accommodations'] as $acc) {
                TourAccommodation::create(array_merge(['tour_id' => $tour->id], $acc));
            }

            TourFaq::where('tour_id', $tour->id)->delete();
            foreach ($def['faqs'] as $i => $faq) {
                TourFaq::create([
                    'tour_id'     => $tour->id,
                    'question'    => $faq['question_de'],
                    'question_de' => $faq['question_de'],
                    'answer'      => $faq['answer_de'],
                    'answer_de'   => $faq['answer_de'],
                    'sort_order'  => $i,
                ]);
            }
        }
    }

    // ─── Tours 1–5 ───────────────────────────────────────────────────────────

    private function toursGroup1(): array
    {
        return [

            // ── Tour 1: 10 Tage Romantische Flitterwochen Safari ─────────────
            [
                'slug' => '10-tage-romantische-flitterwochen-safari-tansania',
                'tour' => [
                    'title'           => '10 Days Romantic Honeymoon Safari Tanzania',
                    'title_de'        => '10 Tage Romantische Flitterwochen Safari Tansania',
                    'overview'        => 'A perfect 10-day romantic safari combining Tanzania wildlife and Zanzibar beaches.',
                    'overview_de'     => 'Diese romantische 10-Tage-Safari wurde exklusiv für Paare und Frischvermählte gestaltet, die das Beste aus Tansanias Wildtierparadiesen und Sansibars traumhaften Stränden erleben möchten. Tauchen Sie ein in die faszinierende Tierwelt des Tarangire-Nationalparks, des majestätischen Ngorongoro-Kraters und der legendären Serengeti. Ein unvergesslicher Höhepunkt ist der romantische Heißluftballonflug bei Sonnenaufgang über der Serengeti. Anschließend erwarten Sie 4 Nächte purer Entspannung auf den weißen Sandstränden Sansibars – das perfekte Flitterwochen-Erlebnis!',
                    'duration'        => '10 Days / 9 Nights',
                    'duration_de'     => '10 Tage / 9 Nächte',
                    'location'        => 'Northern Tanzania & Zanzibar',
                    'location_de'     => 'Nordtansania & Sansibar',
                    'adult_price'     => 3920,
                    'min_pax'         => 2,
                    'max_pax'         => 6,
                    'is_featured'     => true,
                    'sort_order'      => 10,
                    'highlights'      => 'Tarangire Nationalpark | Ngorongoro Krater | Serengeti Nationalpark | Romantischer Heißluftballon | 4 Nächte Sansibar Strand',
                    'seo_title_de'    => '10 Tage Romantische Flitterwochen Safari Tansania & Sansibar | Safari Mit Harry',
                    'seo_description_de' => 'Unvergessliche Flitterwochen-Safari in Tansania mit 4 Tagen Sansibar. Tarangire, Ngorongoro, Serengeti & Heißluftballon ab $3.920.',
                ],
                'inclusions' => array_merge($this->commonInclusions, [$this->zanzibarFlight, 'Heißluftballonfahrt über der Serengeti (inklusive Champagner-Frühstück)']),
                'exclusions' => $this->commonExclusions,
                'itineraries' => [
                    [
                        'title_de'       => 'Tag 1: Ankunft in Arusha',
                        'description_de' => 'Willkommen in Tansania! Unser Vertreter empfängt Sie am Kilimanjaro International Airport (JRO) und bringt Sie zu Ihrer Lodge in Arusha. Nach dem Einrichten erhalten Sie ein Briefing für Ihre Safari. Romantisches Abendessen in Ihrer Unterkunft.',
                        'meals'          => 'Abendessen',
                        'accommodation'  => 'Tulia Boutique Hotel (Silber) / Under the Shade (Gold) / Forest Hill Hotel (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 2: Tarangire Nationalpark',
                        'description_de' => 'Nach dem Frühstück Aufbruch zum Tarangire-Nationalpark – Heimat der größten Elefantenherden Tansanias und der majestätischen Baobab-Bäume. Ganztägige Pirschfahrten mit Picknick-Mittagessen in der Savanne.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Karatu Villa (Silber) / Farm of Dreams (Gold) / Lake Manyara Serena (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 3: Lake Manyara & Fahrt nach Karatu',
                        'description_de' => 'Morgens Pirschfahrt im Lake-Manyara-Nationalpark, bekannt für seine baumkletternden Löwen und riesigen Flamingoschwärme am rosafarbenen See. Nachmittags Fahrt nach Karatu, dem Tor zum Ngorongoro-Krater.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Mbuni Tented Camp (Silber) / Kirishe Luxury Tented (Gold) / Lake Manyara Serena (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 4: Ngorongoro Kraterpirschfahrt',
                        'description_de' => 'Abstieg in den Ngorongoro-Krater – das achte Weltwunder und UNESCO-Weltnaturerbe. Der erloschene Vulkankrater (260 km²) beherbergt über 25.000 Tiere, darunter das seltene Schwarze Nashorn. Erleben Sie die Big Five in einem einzigartigen natürlichen Amphitheater.',
                        'meals'          => 'Frühstück, Picknick-Mittagessen, Abendessen',
                        'accommodation'  => 'Mbuni Tented Camp (Silber) / Kirishe Luxury Tented (Gold) / Lake Manyara Serena (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 5: Fahrt in die Serengeti',
                        'description_de' => 'Früh morgens Aufbruch in die legendäre Serengeti – Schauplatz der Großen Migration. Auf dem Weg Blick auf den aktiven Vulkan Ol Doinyo Lengai. Einreise in den Park am Nachmittag mit erster Pirschfahrt.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Canary Golden Hotel Zanzibar (Silber) / Villa Kiva Boutique (Gold) / Essque Zalu Zanzibar (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 6: Serengeti & Romantischer Ballonflug → Sansibar',
                        'description_de' => 'Vor Sonnenaufgang starten Sie Ihren romantischen Heißluftballonflug über die endlose Serengeti. Nach dem Landung genießen Sie ein exklusives Champagner-Buschfrühstück. Anschließend Inlandsflug nach Sansibar – Herzlich willkommen im Inselparadies!',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Canary Golden Hotel (Silber) / Villa Kiva Boutique (Gold) / Essque Zalu Zanzibar (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 7: Sansibar – Ankunft & erster Strandtag',
                        'description_de' => 'Willkommen im Paradies! Einchecken in Ihr Strandresort an der Nordküste Sansibars. Genießen Sie den Nachmittag am türkisblauen Indischen Ozean mit dem weißen Pulversand unter Ihren Füßen.',
                        'meals'          => 'Frühstück, Abendessen',
                        'accommodation'  => 'Canary Golden Hotel (Silber) / Villa Kiva Boutique (Gold) / Essque Zalu Zanzibar (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 8: Sansibar – Freier Strandtag',
                        'description_de' => 'Ein vollkommen freier Tag zum Entspannen und Genießen. Optional können Sie schnorcheln, tauchen, kitesurfen oder eine Gewürzfarm besichtigen. Romantisches Abendessen am Strand bei Sonnenuntergang.',
                        'meals'          => 'Frühstück',
                        'accommodation'  => 'Canary Golden Hotel (Silber) / Villa Kiva Boutique (Gold) / Essque Zalu Zanzibar (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 9: Sansibar – Inselausflug oder Relaxen',
                        'description_de' => 'Verbringen Sie den Tag nach Ihren Wünschen. Empfehlung: Besuch von Stone Town (UNESCO-Weltkulturerbe), Prison Island mit den Riesenschildkröten oder Schnorchelausflug zum Mnemba-Atoll mit seinen Korallenriffen.',
                        'meals'          => 'Frühstück',
                        'accommodation'  => 'Canary Golden Hotel (Silber) / Villa Kiva Boutique (Gold) / Essque Zalu Zanzibar (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 10: Abreise aus Sansibar',
                        'description_de' => 'Letztes Frühstück im Strandparadies. Transfer zum Flughafen Sansibar (ZNZ) für Ihren internationalen Heimflug. Auf Wiedersehen und herzlichen Dank – wir hoffen, Sie bald wieder bei Safari Mit Harry begrüßen zu dürfen!',
                        'meals'          => 'Frühstück',
                        'accommodation'  => '',
                    ],
                ],
                'accommodations' => [
                    [
                        'name'           => 'Silber Paket',
                        'category'       => 'standard',
                        'price_per_person' => 0,
                        'min_pax'        => 2,
                        'max_pax'        => 6,
                        'room_type'      => 'Standard-Zimmer / Tented Camp',
                        'description_de' => 'Tulia Boutique Hotel (Arusha) · Karatu Villa (Karatu) · Mbuni Tented Camp (Serengeti) · Canary Golden Hotel (Sansibar)',
                    ],
                    [
                        'name'           => 'Gold Paket',
                        'category'       => 'deluxe',
                        'price_per_person' => 530,
                        'min_pax'        => 2,
                        'max_pax'        => 6,
                        'room_type'      => 'Deluxe-Zimmer / Luxury Tent',
                        'description_de' => 'Under the Shade (Arusha) · Farm of Dreams (Karatu) · Kirishe Luxury Tented (Serengeti) · Villa Kiva Boutique (Sansibar)',
                    ],
                    [
                        'name'           => 'Platin Paket',
                        'category'       => 'luxury',
                        'price_per_person' => 1310,
                        'min_pax'        => 2,
                        'max_pax'        => 4,
                        'room_type'      => 'Luxus-Suite / Luxus-Lodge',
                        'description_de' => 'Forest Hill Hotel (Arusha) · Lake Manyara Serena (Karatu) · Kubukubu Tented Lodge (Serengeti) · Essque Zalu Zanzibar (Sansibar)',
                    ],
                ],
                'faqs' => $this->commonFaqs,
            ],

            // ── Tour 2: 12 Tage Flitterwochen Tansania & Sansibar ────────────
            [
                'slug' => '12-tage-flitterwochen-tansania-sansibar-strand',
                'tour' => [
                    'title'           => '12 Days Honeymoon Tanzania Holiday & Zanzibar Beach',
                    'title_de'        => '12 Tage Flitterwochen Tansania & Sansibar Strand',
                    'overview'        => 'The ultimate honeymoon: 6 days of Tanzania safari followed by 6 relaxing days on Zanzibar.',
                    'overview_de'     => 'Das ultimative Flitterwochen-Erlebnis für verliebte Paare: 6 aufregende Safari-Tage durch die Naturwunder Nordtansanias, gefolgt von 6 traumhaften Tagen am türkisblauen Indischen Ozean auf Sansibar. Von den gewaltigen Elefantenherden im Tarangire über die weite Serengeti und den beeindruckenden Ngorongoro-Krater bis hin zu den paradiesischen Stränden Sansibars – diese Reise vereint Afrika-Abenteuer mit karibischem Flair. Das perfekte Hochzeitsgeschenk!',
                    'duration'        => '12 Days / 11 Nights',
                    'duration_de'     => '12 Tage / 11 Nächte',
                    'location'        => 'Northern Tanzania & Zanzibar',
                    'location_de'     => 'Nordtansania & Sansibar',
                    'adult_price'     => 3899,
                    'min_pax'         => 2,
                    'max_pax'         => 6,
                    'is_featured'     => true,
                    'sort_order'      => 12,
                    'highlights'      => 'Tarangire Nationalpark | Serengeti (2 Nächte) | Ngorongoro Krater | 6 Nächte Sansibar Strand',
                    'seo_title_de'    => '12 Tage Flitterwochen Tansania & Sansibar | Safari Mit Harry',
                    'seo_description_de' => 'Romantische 12-Tage-Flitterwochen: 6 Tage Tansania-Safari & 6 Tage Sansibar-Strand. Tarangire, Serengeti, Ngorongoro ab $3.899.',
                ],
                'inclusions' => array_merge($this->commonInclusions, [$this->zanzibarFlight]),
                'exclusions' => $this->commonExclusions,
                'itineraries' => [
                    [
                        'title_de'       => 'Tag 1: Ankunft in Arusha',
                        'description_de' => 'Ankunft am Kilimanjaro International Airport. Transfer zu Ihrer Unterkunft in Arusha. Willkommensdinner und Vorbereitungs-Briefing für die bevorstehende Safari.',
                        'meals'          => 'Abendessen',
                        'accommodation'  => 'Pazuri Inn (Silber) / Tumbilli Lodge (Gold) / Forest Hill Hotel (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 2: Tarangire Nationalpark',
                        'description_de' => 'Frühmorgens Abfahrt zum Tarangire-Nationalpark. Der Park ist berühmt für seine riesigen Elefantenherden (über 3.000 Tiere), die alten Baobab-Bäume und die große Artenvielfalt. Ganztägige Pirschfahrten mit Picknick-Mittagessen.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Heart and Soul Lodge (Silber) / Endoro Lodge (Gold) / Tiloma Lodge (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 3: Fahrt in die Serengeti',
                        'description_de' => 'Fahrt durch das Ngorongoro-Schutzgebiet in die Serengeti – das Herz Afrikas. Unterwegs Stopp am Nabi-Hill-Tor mit Panoramablick. Erste Nachmittags-Pirschfahrt in der zentralen Serengeti.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Mberesero Serengeti Camp (Silber) / Serengeti Classic View (Gold) / Kubukubu Tented (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 4: Ganztag in der Serengeti',
                        'description_de' => 'Ein vollständiger Tag in der Serengeti – Heimat der Großen Migration mit 1,5 Millionen Gnus, 500.000 Zebras und 250.000 Gazellen. Morgen- und Nachmittags-Pirschfahrten mit Ruhepause in der Mittagshitze.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Mberesero Serengeti Camp (Silber) / Serengeti Classic View (Gold) / Kubukubu Tented (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 5: Serengeti → Ngorongoro / Karatu',
                        'description_de' => 'Letzte Morgen-Pirschfahrt in der Serengeti, dann Fahrt nach Karatu am Rande des Ngorongoro-Kraters. Entspannter Nachmittag mit Blick auf den Kraterhang. Vorbereitung für den Kraterbesuch am nächsten Morgen.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Canary Golden Hotel (Silber) / Villa Kiva Lodge (Gold) / Essque Zalu Zanzibar (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 6: Karatu → Arusha → Flug nach Sansibar',
                        'description_de' => 'Morgens entspannter Tag in Karatu oder optionaler Besuch eines lokalen Kaffee-Bauernhofs. Mittags Transfer nach Arusha Airport für den Inlandsflug nach Sansibar. Abends Ankunft im Strandresort.',
                        'meals'          => 'Frühstück, Abendessen',
                        'accommodation'  => 'Canary Golden Hotel (Silber) / Villa Kiva Lodge (Gold) / Essque Zalu Zanzibar (Platin)',
                    ],
                    [
                        'title_de'       => 'Tage 7–11: Sansibar – Strandurlaub & Erholung',
                        'description_de' => 'Fünf traumhafte Tage auf Sansibar: Weißer Sandstrand, türkisblaues Wasser und absolute Erholung. Optionale Aktivitäten: Stone Town Führung (UNESCO-Weltkulturerbe), Gewürzfarm-Tour, Schnorcheln am Mnemba-Atoll, Sonnenuntergangs-Dhau-Kreuzfahrt, Prison Island mit Riesenschildkröten.',
                        'meals'          => 'Frühstück täglich',
                        'accommodation'  => 'Canary Golden Hotel (Silber) / Villa Kiva Lodge (Gold) / Essque Zalu Zanzibar (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 12: Abreise von Sansibar',
                        'description_de' => 'Letztes Frühstück am Strand. Transfer zum Flughafen Sansibar für Ihren internationalen Heimflug. Wir wünschen Ihnen eine gute Heimreise und freuen uns auf Ihren nächsten Besuch!',
                        'meals'          => 'Frühstück',
                        'accommodation'  => '',
                    ],
                ],
                'accommodations' => [
                    [
                        'name'           => 'Silber Paket',
                        'category'       => 'standard',
                        'price_per_person' => 0,
                        'min_pax'        => 2,
                        'max_pax'        => 6,
                        'room_type'      => 'Standard-Zimmer / Tented Camp',
                        'description_de' => 'Pazuri Inn (Arusha) · Heart and Soul Lodge (Karatu) · Mberesero Serengeti Camp · Canary Golden Hotel (Sansibar)',
                    ],
                    [
                        'name'           => 'Gold Paket',
                        'category'       => 'deluxe',
                        'price_per_person' => 725,
                        'min_pax'        => 2,
                        'max_pax'        => 6,
                        'room_type'      => 'Deluxe-Zimmer / Luxury Tent',
                        'description_de' => 'Tumbilli Lodge (Arusha) · Endoro Lodge (Karatu) · Serengeti Classic View Camp · Villa Kiva Lodge (Sansibar)',
                    ],
                    [
                        'name'           => 'Platin Paket',
                        'category'       => 'luxury',
                        'price_per_person' => 1600,
                        'min_pax'        => 2,
                        'max_pax'        => 4,
                        'room_type'      => 'Luxus-Suite / Luxus-Lodge',
                        'description_de' => 'Forest Hill Hotel (Arusha) · Tiloma Lodge (Karatu) · Kubukubu Tented Lodge (Serengeti) · Essque Zalu Zanzibar',
                    ],
                ],
                'faqs' => $this->commonFaqs,
            ],

            // ── Tour 3: 15 Tage Tansania Safari & Usambara Gebirge ───────────
            [
                'slug' => '15-tage-tansania-safari-usambara-gebirge',
                'tour' => [
                    'title'           => '15 Days Tanzania Safari & Usambara Mountain',
                    'title_de'        => '15 Tage Tansania Safari & Usambara Gebirge',
                    'overview'        => 'A unique 15-day journey combining classic safari with Usambara mountain hiking and Pangani coast.',
                    'overview_de'     => 'Diese einzigartige 15-Tage-Reise verbindet klassische Safaripirschfahrten mit Natur- und Kulturentdeckungen abseits der üblichen Touristenpfade. Erleben Sie die legendäre Serengeti und den Ngorongoro-Krater, wandern Sie durch die üppigen Usambara-Berge mit ihren Teeplantagen, Wasserfällen und Aussichtspunkten, und erholen Sie sich schließlich an der malerischen Küste von Pangani am Indischen Ozean. Eine perfekte Kombination aus Wildtier-Safari, Bergwandern und Küstenerholung für Abenteurer und Naturliebhaber.',
                    'duration'        => '15 Days',
                    'duration_de'     => '15 Tage',
                    'location'        => 'Northern Tanzania, Usambara Mountains & Pangani Coast',
                    'location_de'     => 'Nordtansania, Usambara-Gebirge & Pangani-Küste',
                    'adult_price'     => 3059,
                    'min_pax'         => 2,
                    'max_pax'         => 6,
                    'is_featured'     => false,
                    'sort_order'      => 15,
                    'highlights'      => 'Tarangire | Serengeti (2 Nächte) | Ngorongoro | Usambara-Gebirge Wanderung | Pangani Küste (4 Nächte)',
                    'seo_title_de'    => '15 Tage Tansania Safari & Usambara Gebirge | Safari Mit Harry',
                    'seo_description_de' => 'Entdecken Sie Tansania von seiner unbekannten Seite: Safari, Bergwandern in den Usambara-Bergen und Strandurlaub in Pangani. Ab $3.059.',
                ],
                'inclusions' => array_merge($this->commonInclusions, [$this->zanzibarFlight]),
                'exclusions' => $this->commonExclusions,
                'itineraries' => [
                    [
                        'title_de'       => 'Tag 1: Ankunft in Arusha',
                        'description_de' => 'Ankunft am Kilimanjaro International Airport, Transfer nach Arusha. Briefing und Willkommensabendessen in Ihrer Lodge.',
                        'meals'          => 'Abendessen',
                        'accommodation'  => 'Mrimba Palm Hotel (Silber) / Arusha Planet Lodge (Gold) / Masail Land Lodge (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 2: Tarangire Nationalpark',
                        'description_de' => 'Fahrt zum Tarangire-Nationalpark mit seinen gewaltigen Elefantenherden und charakteristischen Baobab-Bäumen. Ganztägige Pirschfahrten mit Picknick-Mittagessen in der Wildnis.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Heart & Soul Lodge (Silber) / Enyati Lodge (Gold) / Acacia Farm Lodge (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 3: Fahrt in die Serengeti',
                        'description_de' => 'Fahrt durch das Ngorongoro-Schutzgebiet in die zentrale Serengeti. Vorbei an der Olduvai-Schlucht, wo die ersten menschlichen Fossilien gefunden wurden. Erste Nachmittags-Pirschfahrt.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Lake Natron Tented Camp (Silber) / Lake Natron Tented (Gold) / Lake Natron Tented (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 4: Ganztag Serengeti',
                        'description_de' => 'Voller Pirschfahrttag in der Serengeti. Morgen- und Abend-Pirschfahrten bieten die besten Chancen, Löwen, Geparden, Elefanten und die Große Gnu-Migration zu beobachten.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Lake Natron Tented Camp (Silber) / Lake Natron Tented (Gold) / Lake Natron Tented (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 5: Serengeti → Karatu',
                        'description_de' => 'Letzte Morgen-Pirschfahrt, dann Fahrt nach Karatu am Rand des Ngorongoro-Kraters. Entspannter Abend in den kühlen Bergwäldern.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Mbuni Tented Camp (Silber) / Sero Tented Camp (Gold) / Safari View Luxury Camp (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 6: Ngorongoro Krater',
                        'description_de' => 'Abstieg in den Ngorongoro-Krater (2.300 m tief, 260 km²). UNESCO-Weltnaturerbe und Heimat der Big Five inklusive des seltenen Schwarzen Nashorns. Ganztags-Pirschfahrt mit Picknick am Hippo-Pool.',
                        'meals'          => 'Frühstück, Picknick-Mittagessen, Abendessen',
                        'accommodation'  => 'Mbuni Tented Camp (Silber) / Sero Tented Camp (Gold) / Safari View Luxury Camp (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 7: Mto wa Mbu → Moshi',
                        'description_de' => 'Fahrt durch das bunte Dorf Mto wa Mbu ("Fluss der Mücken"), bekannt für seine Bananenplantagen und Handwerker. Weiterfahrt nach Moshi am Fuße des Kilimanjaro.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Hotel in Moshi (Silber/Gold/Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 8: Moshi → Lushoto (Usambara-Gebirge)',
                        'description_de' => 'Fahrt in die Usambara-Berge nach Lushoto auf 1.600 m Höhe. Die "blauen Berge" sind bekannt für ihr kühles Klima, deutsche Kolonialarchitektur, Teeplantagen und reiche Biodiversität.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Mullers Mountain Lodge (Silber/Gold/Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 9: Lushoto – Wanderung & Wasserfälle',
                        'description_de' => 'Geführte Wanderung durch die Usambara-Berge zu versteckten Wasserfällen, Aussichtspunkten und traditionellen Dörfern. Begegnung mit der Sambaa-Kultur und lokalen Handwerkern.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Mullers Mountain Lodge (Silber/Gold/Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 10: Lushoto → Pangani Küste',
                        'description_de' => 'Fahrt hinab an die Küste des Indischen Ozeans zur historischen Stadt Pangani. Das ehemalige Handelszentrum der Araber und Deutschen hat seinen kolonialen Charme bewahrt. Einchecken in das Küstenresort.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Pangani Beach Resort (Silber/Gold/Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 11: Pangani – Küstenspaziergang & Kulturerbe',
                        'description_de' => 'Geführter Rundgang durch Pangani-Stadt mit arabischen Handelshäusern, der alten deutschen Boma und dem Sklavenmarkt-Denkmal. Nachmittags Spaziergang am Strand und Bootfahrt auf dem Pangani-Fluss.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Pangani Beach Resort (Silber/Gold/Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 12: Schnorcheln & Sandbank-Besuch',
                        'description_de' => 'Ganztags-Bootsausflug: Schnorcheln an lebendigen Korallenriffen, Besuch einer einsamen Sandbank im offenen Meer und Picknick am Strand. Beobachtung von Delfinen und tropischen Fischen möglich.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Pangani Beach Resort (Silber/Gold/Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 13: Mangroven-Bootsfahrt & Flusserkundung',
                        'description_de' => 'Morgendliche Bootsfahrt durch die üppigen Mangrovenwälder des Pangani-Flusses. Beobachtung von Krokodilen, Wasservögeln und Flussotter. Nachmittags freie Zeit am Strand.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Pangani Beach Resort (Silber/Gold/Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 14: Pangani → Same',
                        'description_de' => 'Fahrt in die Bergstadt Same am Fuße der Pare-Berge. Entspannter Nachmittag, optionaler Spaziergang durch die lokale Berglandschaft.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Elephant Hotel Same (Silber/Gold/Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 15: Same → Kilimanjaro Airport – Abreise',
                        'description_de' => 'Frühstück und Transfer zum Kilimanjaro International Airport (JRO) für Ihren Heimflug. Eine unvergessliche Reise geht zu Ende – mit Erinnerungen, die ein Leben lang bleiben.',
                        'meals'          => 'Frühstück',
                        'accommodation'  => '',
                    ],
                ],
                'accommodations' => [
                    [
                        'name'           => 'Silber Paket',
                        'category'       => 'standard',
                        'price_per_person' => 0,
                        'min_pax'        => 2,
                        'max_pax'        => 6,
                        'room_type'      => 'Standard-Zimmer / Tented Camp',
                        'description_de' => 'Mrimba Palm Hotel (Arusha) · Heart & Soul (Karatu) · Lake Natron Tented Camp · Mbuni Tented Camp (Serengeti)',
                    ],
                    [
                        'name'           => 'Gold Paket',
                        'category'       => 'deluxe',
                        'price_per_person' => 740,
                        'min_pax'        => 2,
                        'max_pax'        => 6,
                        'room_type'      => 'Deluxe-Zimmer / Luxury Tent',
                        'description_de' => 'Arusha Planet Lodge · Enyati Lodge (Karatu) · Lake Natron Tented · Sero Tented Camp',
                    ],
                    [
                        'name'           => 'Platin Paket',
                        'category'       => 'luxury',
                        'price_per_person' => 1760,
                        'min_pax'        => 2,
                        'max_pax'        => 4,
                        'room_type'      => 'Luxus-Suite / Luxus-Lodge',
                        'description_de' => 'Masail Land Lodge (Arusha) · Acacia Farm Lodge (Karatu) · Lake Natron Tented · Safari View Luxury Camp',
                    ],
                ],
                'faqs' => $this->commonFaqs,
            ],

            // ── Tour 4: 15 Tage Tansania Safari + Sansibar Strand ────────────
            [
                'slug' => '15-tage-tansania-safari-sansibar-strand',
                'tour' => [
                    'title'           => '15 Days Tanzania Safari & Zanzibar Beach',
                    'title_de'        => '15 Tage Tansania Safari & Sansibar Strand',
                    'overview'        => 'The complete Tanzania experience: safari, Arusha NP walking safari, and 6 nights on Zanzibar.',
                    'overview_de'     => 'Diese großzügige 15-Tage-Reise bietet die vollständige Tansania-Erfahrung für alle, die das Land in seiner ganzen Vielfalt genießen möchten. Beginnen Sie mit einem entspannten Start in Arusha, erkunden Sie den Arusha-Nationalpark auf einer exklusiven Fußsafari mit Blick auf Kilimanjaro und Mount Meru, fahren Sie durch Tarangire, die riesige Serengeti und besuchen Sie den berühmten Ngorongoro-Krater. Den krönenden Abschluss bilden 6 traumhafte Tage auf Sansibar – Zeit für Strand, Schnorcheln, Stone Town und puren Luxus am Indischen Ozean.',
                    'duration'        => '15 Days',
                    'duration_de'     => '15 Tage',
                    'location'        => 'Arusha NP, Tarangire, Serengeti, Ngorongoro & Zanzibar',
                    'location_de'     => 'Arusha NP, Tarangire, Serengeti, Ngorongoro & Sansibar',
                    'adult_price'     => 4781,
                    'min_pax'         => 2,
                    'max_pax'         => 6,
                    'is_featured'     => true,
                    'sort_order'      => 14,
                    'highlights'      => 'Arusha NP Fußsafari | Tarangire | Serengeti (3 Nächte) | Ngorongoro | 6 Nächte Sansibar',
                    'seo_title_de'    => '15 Tage Tansania Komplett-Safari & Sansibar | Safari Mit Harry',
                    'seo_description_de' => 'Die komplette Tansania-Erfahrung: Arusha NP, Tarangire, Serengeti, Ngorongoro & 6 Nächte Sansibar-Strand. Ab $4.781 pro Person.',
                ],
                'inclusions' => array_merge($this->commonInclusions, [$this->zanzibarFlight]),
                'exclusions' => $this->commonExclusions,
                'itineraries' => [
                    [
                        'title_de'       => 'Tag 1: Ankunft in Arusha',
                        'description_de' => 'Willkommen in Tansania! Transfer vom Kilimanjaro Airport zu Ihrer Lodge in Arusha. Willkommens-Briefing und Abendessen.',
                        'meals'          => 'Abendessen',
                        'accommodation'  => 'Tulia Boutique Hotel (Silber) / Arusha Planet Lodge (Gold) / Forest Hill Hotel (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 2: Freier Erholungstag in Arusha',
                        'description_de' => 'Erholung nach der langen Reise. Optional: Besuch des Arusha-Nationalmuseums, Stadtbummel im bunten Markt oder Besuch einer lokalen Kaffeeplantage. Abendessen in einem der besten Restaurants der Stadt.',
                        'meals'          => 'Frühstück, Abendessen',
                        'accommodation'  => 'Tulia Boutique Hotel (Silber) / Arusha Planet Lodge (Gold) / Forest Hill Hotel (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 3: Arusha Nationalpark – Fußsafari',
                        'description_de' => 'Geführte Fußsafari im Arusha-Nationalpark mit Blick auf den Kilimanjaro (5.895 m) und Mount Meru (4.562 m). Beobachtung von Giraffen, Büffeln, Zebras und über 400 Vogelarten zu Fuß – ein intensives Naturerlebnis.',
                        'meals'          => 'Frühstück, Picknick-Mittagessen, Abendessen',
                        'accommodation'  => 'Tulia Boutique Hotel (Silber) / Arusha Planet Lodge (Gold) / Forest Hill Hotel (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 4: Zweiter freier Tag in Arusha',
                        'description_de' => 'Freier Tag zur persönlichen Gestaltung. Empfehlung: Besuch des Meserani Snake Parks, Masai-Dorf-Ausflug oder Entspannung am Pool. Abschluss-Briefing für die Safari morgen.',
                        'meals'          => 'Frühstück, Abendessen',
                        'accommodation'  => 'Tulia Boutique Hotel (Silber) / Arusha Planet Lodge (Gold) / Forest Hill Hotel (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 5: Tarangire Nationalpark',
                        'description_de' => 'Aufbruch zum Tarangire-Nationalpark mit seinen legendären Elefantenherden. Ganztägige Pirschfahrt mit Mittagessen in der Savanne. Übernachtung an der Grenze des Parks.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Karatu Villa (Silber) / Farm of Dreams (Gold) / Mama Dunia Safari Lodge (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 6: Fahrt in die Serengeti',
                        'description_de' => 'Früh morgens Fahrt durch das Ngorongoro-Gebiet in die Serengeti. Nachmittags erste Pirschfahrt in der zentralen Serengeti – Begegnung mit Löwen, Geparden und Elefanten möglich.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Narudi Tented Camp (Silber) / Serengeti Baobab Camp (Gold) / Into View Luxury Camp (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 7: Ganztag Serengeti',
                        'description_de' => 'Ganztägige Pirschfahrten in der Serengeti. Morgen-Pirschfahrt (beste Raubtiersichtungen) und Nachmittags-Pirschfahrt (goldenes Licht, Sundowner). Mittagsruhe im Camp.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Narudi Tented Camp (Silber) / Serengeti Baobab Camp (Gold) / Into View Luxury Camp (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 8: Ganztag Serengeti',
                        'description_de' => 'Weiterer voller Pirschfahrttag in der Serengeti. Je nach Saison: Beobachtung der Großen Migration, Flussdurchquerungen am Mara-Fluss oder Kalbungszeit in der südlichen Serengeti.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Narudi Tented Camp (Silber) / Serengeti Baobab Camp (Gold) / Into View Luxury Camp (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 9: Serengeti → Ngorongoro / Karatu',
                        'description_de' => 'Letzte Serengeti-Pirschfahrt am Morgen, dann Fahrt zum Ngorongoro-Kratergebiet. Abendessen mit Blick auf die Kraterrand-Wälder.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Langilangi Beach Bungalow (Silber) / Langilangi Beach (Gold) / Zanzibar Boutique Hotel (Platin)',
                    ],
                    [
                        'title_de'       => 'Tage 10–14: Sansibar – Strand & Erholung',
                        'description_de' => 'Fünf unvergessliche Tage auf dem Inselparadies Sansibar. Weißer Sandstrand, türkisblaues Wasser und traumhafte Sonnenuntergänge. Optionale Ausflüge: Stone Town (UNESCO-Erbe), Gewürzfarm, Schnorcheln am Mnemba-Atoll, Dhau-Sunset-Cruise, Prison Island.',
                        'meals'          => 'Frühstück täglich',
                        'accommodation'  => 'Langilangi Beach Bungalow (Silber) / Langilangi Beach (Gold) / Zanzibar Boutique Hotel (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 15: Abreise von Sansibar',
                        'description_de' => 'Letztes Frühstück im Strandresort, dann Transfer zum Flughafen Sansibar. Auf Wiedersehen und gute Heimreise!',
                        'meals'          => 'Frühstück',
                        'accommodation'  => '',
                    ],
                ],
                'accommodations' => [
                    [
                        'name'           => 'Silber Paket',
                        'category'       => 'standard',
                        'price_per_person' => 0,
                        'min_pax'        => 2,
                        'max_pax'        => 6,
                        'room_type'      => 'Standard-Zimmer / Tented Camp',
                        'description_de' => 'Tulia Boutique Hotel (Arusha) · Karatu Villa · Narudi Tented Camp (Serengeti) · Langilangi Beach Bungalow (Sansibar)',
                    ],
                    [
                        'name'           => 'Gold Paket',
                        'category'       => 'deluxe',
                        'price_per_person' => 760,
                        'min_pax'        => 2,
                        'max_pax'        => 6,
                        'room_type'      => 'Deluxe-Zimmer / Luxury Tent',
                        'description_de' => 'Arusha Planet Lodge · Farm of Dreams · Serengeti Baobab Camp · Langilangi Beach Resort (Sansibar)',
                    ],
                    [
                        'name'           => 'Platin Paket',
                        'category'       => 'luxury',
                        'price_per_person' => 1860,
                        'min_pax'        => 2,
                        'max_pax'        => 4,
                        'room_type'      => 'Luxus-Suite / Luxus-Lodge',
                        'description_de' => 'Forest Hill Hotel (Arusha) · Mama Dunia Safari Lodge · Into View Luxury Camp (Serengeti) · Zanzibar Boutique Hotel (Sansibar)',
                    ],
                ],
                'faqs' => $this->commonFaqs,
            ],

            // ── Tour 5: 7 Tage Bestes Tansania Safari Abenteuer ──────────────
            [
                'slug' => '7-tage-bestes-tansania-safari-abenteuer',
                'tour' => [
                    'title'           => '7 Days Best Tanzania Safari Adventure',
                    'title_de'        => '7 Tage Bestes Tansania Safari Abenteuer',
                    'overview'        => 'The best of Tanzania wildlife in 7 days: Tarangire, Serengeti North, Ngorongoro and Lake Manyara.',
                    'overview_de'     => 'Das Beste aus Tansanias Wildtierwelt in nur 7 Tagen! Diese sorgfältig zusammengestellte Safari führt Sie durch vier der spektakulärsten Nationalparks Nordtansanias: Tarangire, Serengeti (inklusive des Nordsektors mit der Großen Migration), Ngorongoro-Krater und Lake Manyara. Erleben Sie die Überquerung des Mara-Flusses durch Millionen von Gnus, die baumkletternden Löwen am Lake Manyara und das seltene Schwarze Nashorn im Ngorongoro-Krater. Das ideale Paket für Safari-Erstbesucher!',
                    'duration'        => '7 Days',
                    'duration_de'     => '7 Tage',
                    'location'        => 'Lake Manyara, Serengeti North, Ngorongoro & Tarangire',
                    'location_de'     => 'Lake Manyara, Serengeti Nord, Ngorongoro & Tarangire',
                    'adult_price'     => 3413,
                    'min_pax'         => 2,
                    'max_pax'         => 6,
                    'is_featured'     => true,
                    'sort_order'      => 7,
                    'highlights'      => 'Tarangire Elefanten | Serengeti Große Migration (Nordsektor) | Ngorongoro Krater | Lake Manyara Baumkletternde Löwen',
                    'seo_title_de'    => '7 Tage Bestes Tansania Safari Abenteuer | Safari Mit Harry',
                    'seo_description_de' => 'Die beste 7-Tage-Safari durch Nordtansania: Tarangire, Serengeti Nord, Ngorongoro & Lake Manyara. Big Five garantiert. Ab $3.413.',
                ],
                'inclusions' => $this->commonInclusions,
                'exclusions' => $this->commonExclusions,
                'itineraries' => [
                    [
                        'title_de'       => 'Tag 1: Ankunft am Kilimanjaro Airport → Arusha',
                        'description_de' => 'Ankunft am Kilimanjaro International Airport, Transfer nach Arusha. Einführungs-Briefing, Abendessen und Vorbereitung auf das Safari-Abenteuer.',
                        'meals'          => 'Abendessen',
                        'accommodation'  => 'Outpost Lodge (Silber) / Under the Shade (Gold) / Forest Hill Hotel (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 2: Tarangire Nationalpark → Karatu',
                        'description_de' => 'Fahrt zum Tarangire-Nationalpark – einem der wildreichsten Parks Tansanias. Riesige Elefantenherden, Baobab-Bäume, Löwen und über 550 Vogelarten. Ganztägige Pirschfahrt, dann Fahrt nach Karatu.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Omega View Lodge (Silber) / Crater Forest Tented (Gold) / Ngorongoro Farm House (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 3: Karatu → Serengeti Nationalpark',
                        'description_de' => 'Fahrt durch das Ngorongoro-Hochland in die Serengeti. Einreise durch das Naabi-Hill-Tor. Erste Pirschfahrt in der zentralen Serengeti auf der Suche nach Großkatzen und Elefanten.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Mawe Tented Camp (Silber) / Olea Farm Lodge (Gold) / Serengeti Serena Safari Lodge (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 4–5: Serengeti Zentral → Nordsektor (Große Migration)',
                        'description_de' => 'Fahrt in den nördlichen Serengeti-Sektor, das epizentrum der Großen Migration zwischen Juli und Oktober. Beobachtung der dramatischen Mara-Fluss-Überquerungen durch Tausende von Gnus und Zebras, gejagt von Nilkrokodilen. Ganztägige Pirschfahrten.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Mawe Tented Camp (Silber) / Malaika Seronera Luxury Camp (Gold) / Ang\'ata Ngorongoro (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 6: Ngorongoro Krater',
                        'description_de' => 'Fahrt zum Ngorongoro-Kraterrand (2.400 m) mit atemberaubendem Panoramablick. Abstieg in den Krater für eine ganztägige Pirschfahrt. Beobachtung der Big Five in einer einzigartigen Kraterlandschaft.',
                        'meals'          => 'Frühstück, Picknick-Mittagessen, Abendessen',
                        'accommodation'  => 'Ngorongoro Serena Safari Lodge (Silber) / Olea Farm Lodge (Gold) / Ang\'ata Ngorongoro Camp (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 7: Ngorongoro → Lake Manyara → Abreise',
                        'description_de' => 'Früh morgens Pirschfahrt im Lake-Manyara-Nationalpark – Heimat der weltweit einzigartigen baumkletternden Löwen. Beobachtung von Flamingos, Pelikanen und Hippos. Nachmittags Transfer zum Kilimanjaro Airport für die Heimreise.',
                        'meals'          => 'Frühstück, Mittagessen',
                        'accommodation'  => '',
                    ],
                ],
                'accommodations' => [
                    [
                        'name'           => 'Silber Paket',
                        'category'       => 'standard',
                        'price_per_person' => 0,
                        'min_pax'        => 2,
                        'max_pax'        => 6,
                        'room_type'      => 'Standard-Zimmer / Tented Camp',
                        'description_de' => 'Outpost Lodge (Arusha) · Omega View Lodge (Karatu) · Mawe Tented Camp (Serengeti) · Ngorongoro Serena Lodge',
                    ],
                    [
                        'name'           => 'Gold Paket',
                        'category'       => 'deluxe',
                        'price_per_person' => 500,
                        'min_pax'        => 2,
                        'max_pax'        => 6,
                        'room_type'      => 'Deluxe-Zimmer / Luxury Tent',
                        'description_de' => 'Under the Shade (Arusha) · Crater Forest Tented · Olea Farm Lodge · Malaika Seronera Luxury Camp',
                    ],
                    [
                        'name'           => 'Platin Paket',
                        'category'       => 'luxury',
                        'price_per_person' => 1200,
                        'min_pax'        => 2,
                        'max_pax'        => 4,
                        'room_type'      => 'Luxus-Suite / Luxus-Lodge',
                        'description_de' => 'Forest Hill Hotel (Arusha) · Ngorongoro Farm House · Serengeti Serena Safari Lodge · Ang\'ata Ngorongoro Camp',
                    ],
                ],
                'faqs' => $this->commonFaqs,
            ],
        ];
    }

    // ─── Tours 6–10 ──────────────────────────────────────────────────────────

    private function toursGroup2(): array
    {
        return [

            // ── Tour 6: 7 Tage Familien-Safari Tour Tansania ─────────────────
            [
                'slug' => '7-tage-familien-safari-tour-tansania',
                'tour' => [
                    'title'           => '7 Days Family Safari Tour Tanzania',
                    'title_de'        => '7 Tage Familien-Safari Tour Tansania',
                    'overview'        => 'The perfect family safari combining wildlife with a Maasai village visit and family-friendly lodges.',
                    'overview_de'     => 'Die perfekte Familien-Safari für unvergessliche gemeinsame Abenteuer! Speziell für Familien mit Kindern konzipiert, kombiniert diese 7-Tage-Tour aufregende Tierbeobachtungen in Tarangire und am Lake Manyara mit einem faszinierenden Abstieg in den Ngorongoro-Krater und einem authentischen Besuch in einem traditionellen Masai-Dorf. Alle Unterkünfte, Aktivitäten und Fahrzeuge sind familienfreundlich ausgewählt. Ein Abenteuer, das Kinder und Erwachsene gleichermaßen begeistert!',
                    'duration'        => '7 Days',
                    'duration_de'     => '7 Tage',
                    'location'        => 'Tarangire, Lake Manyara, Ngorongoro & Maasai Village',
                    'location_de'     => 'Tarangire, Lake Manyara, Ngorongoro & Masai-Dorf',
                    'adult_price'     => 4575,
                    'min_pax'         => 2,
                    'max_pax'         => 8,
                    'is_featured'     => false,
                    'sort_order'      => 6,
                    'highlights'      => 'Tarangire Elefanten | Lake Manyara Flamingos | Ngorongoro Krater Big Five | Authentisches Masai-Dorf',
                    'seo_title_de'    => '7 Tage Familien-Safari Tansania | Safari Mit Harry',
                    'seo_description_de' => 'Die ideale Familien-Safari in Tansania: Tarangire, Lake Manyara, Ngorongoro & Masai-Dorf. Kinderfreundlich und unvergesslich. Ab $4.575.',
                ],
                'inclusions' => array_merge($this->commonInclusions, [
                    'Masai-Dorf Besuchsgebühr',
                    'Familienfreundliche Unterkünfte mit Kinderbetten auf Anfrage',
                ]),
                'exclusions' => $this->commonExclusions,
                'itineraries' => [
                    [
                        'title_de'       => 'Tag 1: Ankunft am Kilimanjaro Airport → Arusha',
                        'description_de' => 'Herzlich willkommen in Tansania! Unser Fahrer empfängt Sie am Kilimanjaro International Airport und bringt Sie zu Ihrer familienfreundlichen Lodge in Arusha. Safari-Briefing und entspanntes Abendessen.',
                        'meals'          => 'Abendessen',
                        'accommodation'  => 'Ilboru Safari Lodge (Silber) / Arusha Planet Lodge (Gold) / Masai Land Safari Lodge (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 2: Tarangire Nationalpark',
                        'description_de' => 'Fahrt zum Tarangire-Nationalpark – eines der schönsten Erlebnisse für Familien! Riesige Elefantenherden (auch Babyelefanten!), bunte Vögel und die ikonischen Baobab-Bäume begeistern Jung und Alt. Ganztägige Pirschfahrt mit Picknick.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Tarangire Baobab Lodge (Silber) / Tarangire Roika Tented (Gold) / Maramboi Tented Lodge (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 3: Lake Manyara → Karatu',
                        'description_de' => 'Pirschfahrt im Lake-Manyara-Nationalpark. Kinder lieben die baumkletternden Löwen, riesigen Flamingoschwärme und die spielenden Affen. Nachmittags Fahrt nach Karatu am Ngorongoro-Kraterrand.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Octagon Lodge (Silber) / Farm of Dreams (Gold) / Kitela Lodge (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 4: Ngorongoro Krater → Karatu',
                        'description_de' => 'Familien-Highlight: Abstieg in den Ngorongoro-Krater! Das natürliche Amphitheater beherbergt Löwen, Elefanten, Büffel, Zebras, Gnus und das seltene Schwarze Nashorn – ein lebendiges Klassenzimmer der Natur für die Kinder.',
                        'meals'          => 'Frühstück, Picknick-Mittagessen, Abendessen',
                        'accommodation'  => 'Octagon Lodge (Silber) / Farm of Dreams (Gold) / Kitela Lodge (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 5: Masai-Dorf Besuch',
                        'description_de' => 'Ein einzigartiges Kulturerlebnis: Besuch eines traditionellen Masai-Dorfes (Boma). Lernen Sie den Alltag der Masai kennen, beobachten Sie traditionelle Tänze und erfahren Sie mehr über das Leben dieses stolzen Nomadenvolks. Die Kinder werden von den Masai-Kriegern begeistert sein!',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Octagon Lodge (Silber) / Farm of Dreams (Gold) / Kitela Lodge (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 6: Karatu → Aya Sophia Wildlife Villas',
                        'description_de' => 'Fahrt zu den Aya Sophia Wildlife Villas, einer exklusiven Unterkunft umgeben von Wildtieren. Abendliche Pirschfahrt und Entspannung in den komfortablen Familien-Villen.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Ilboru Safari Lodge (Silber) / Arusha Planet Lodge (Gold) / Masai Land Safari Lodge (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 7: Abreise am Kilimanjaro Airport',
                        'description_de' => 'Letztes Frühstück und Transfer zum Kilimanjaro Airport. Die Kinder reisen mit unvergesslichen Erinnerungen und vielleicht einem kleinen Masai-Souvenir nach Hause!',
                        'meals'          => 'Frühstück',
                        'accommodation'  => '',
                    ],
                ],
                'accommodations' => [
                    [
                        'name'           => 'Silber Paket',
                        'category'       => 'standard',
                        'price_per_person' => 0,
                        'min_pax'        => 2,
                        'max_pax'        => 8,
                        'room_type'      => 'Standard-Familienzimmer',
                        'description_de' => 'Ilboru Safari Lodge (Arusha) · Tarangire Baobab Lodge · Octagon Lodge (Karatu)',
                    ],
                    [
                        'name'           => 'Gold Paket',
                        'category'       => 'deluxe',
                        'price_per_person' => 500,
                        'min_pax'        => 2,
                        'max_pax'        => 8,
                        'room_type'      => 'Deluxe-Familienzimmer',
                        'description_de' => 'Arusha Planet Lodge · Tarangire Roika Tented Camp · Farm of Dreams (Karatu)',
                    ],
                    [
                        'name'           => 'Platin Paket',
                        'category'       => 'luxury',
                        'price_per_person' => 1200,
                        'min_pax'        => 2,
                        'max_pax'        => 6,
                        'room_type'      => 'Luxus-Familien-Suite',
                        'description_de' => 'Masai Land Safari Lodge (Arusha) · Maramboi Tented Lodge · Kitela Lodge (Karatu)',
                    ],
                ],
                'faqs' => array_merge($this->commonFaqs, [
                    [
                        'question_de' => 'Ab welchem Alter können Kinder an der Safari teilnehmen?',
                        'answer_de'   => 'Kinder ab 5 Jahren sind herzlich willkommen. Für Kinder unter 5 Jahren empfehlen wir eine individuelle Beratung. Die meisten Lodges bieten Kindermenüs und Kinderbetten an.',
                    ],
                ]),
            ],

            // ── Tour 7: 7 Tage Tansania Gruppen-Joining Safari ────────────────
            [
                'slug' => '7-tage-tansania-gruppen-joining-safari',
                'tour' => [
                    'title'           => '7 Days Tanzania Group Joining Safari',
                    'title_de'        => '7 Tage Tansania Gruppen-Joining Safari',
                    'overview'        => 'Discover Tanzania\'s best parks in a small group – the best value safari option.',
                    'overview_de'     => 'Die ideale Möglichkeit, Tansanias Wildtierparadiese in einer kleinen internationalen Gruppe zu entdecken – zum besten Preis-Leistungs-Verhältnis! Diese 7-Tage-Gruppenrundfahrt führt Sie durch den Tarangire-Nationalpark, die Serengeti (vom zentralen bis zum nördlichen Sektor mit der Großen Migration) und den Ngorongoro-Krater. Lernen Sie Gleichgesinnte aus aller Welt kennen, teilen Sie unvergessliche Safari-Erlebnisse und sparen Sie gegenüber einer privaten Tour. Maximale 6 Personen pro Fahrzeug.',
                    'duration'        => '7 Days',
                    'duration_de'     => '7 Tage',
                    'location'        => 'Tarangire, Serengeti (Central & North) & Ngorongoro',
                    'location_de'     => 'Tarangire, Serengeti (Zentral & Nord) & Ngorongoro',
                    'adult_price'     => 2775,
                    'min_pax'         => 2,
                    'max_pax'         => 6,
                    'is_featured'     => false,
                    'sort_order'      => 5,
                    'highlights'      => 'Bestes Preis-Leistungs-Verhältnis | Tarangire | Serengeti Große Migration | Ngorongoro Krater | Internationale Reisegruppe',
                    'seo_title_de'    => '7 Tage Tansania Gruppen-Safari | Safari Mit Harry',
                    'seo_description_de' => 'Günstige 7-Tage-Gruppenrundfahrt: Tarangire, Serengeti & Ngorongoro. Kleine internationale Gruppe, maximale Tiererlebnisse. Ab $2.775.',
                ],
                'inclusions' => $this->commonInclusions,
                'exclusions' => $this->commonExclusions,
                'itineraries' => [
                    [
                        'title_de'       => 'Tag 1: Ankunft am Kilimanjaro Airport → Arusha',
                        'description_de' => 'Ankunft am Kilimanjaro International Airport, Transfer nach Arusha. Erste Begegnung mit Ihrer Reisegruppe. Gruppen-Briefing, Abendessen und Kennenlernen.',
                        'meals'          => 'Abendessen',
                        'accommodation'  => 'Pazuri Inn (Silber) / Under the Shade (Gold) / Forest Hill Hotel (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 2: Tarangire Nationalpark',
                        'description_de' => 'Gemeinsame Fahrt zum Tarangire-Nationalpark. Die Gruppe erkundet die Elefantenpfade, Baobab-Wälder und Flussufer. Geteilte Pirschfahrt-Erlebnisse und Geschichten beim Abendessen.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Eileen\'s Tree Inn (Silber) / Crater Rim View Inn (Gold) / Mama Dunia Lodge (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 3: Karatu → Serengeti Nationalpark',
                        'description_de' => 'Fahrt durch das Ngorongoro-Hochland in die zentrale Serengeti. Erste Pirschfahrt auf der Suche nach Löwen, Geparden und den Gnus der Großen Migration.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Friends Camp (Silber) / Serengeti Baobab Camp (Gold) / Safari View Luxury Camp (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 4: Serengeti Zentral → Nordsektor',
                        'description_de' => 'Fahrt in den nördlichen Serengeti-Sektor entlang des Mara-Flusses. Chance auf die dramatische Flussüberquerung der Großen Migration (Juli–Oktober). Ganztägige Pirschfahrten mit allen Gruppenfahrzeugen.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Mbuni Migration Camp (Silber) / Tanzania Bush Camp (Gold) / Ang\'ata Migration Camp (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 5: Serengeti Nord → Zentral',
                        'description_de' => 'Rückfahrt in die zentrale Serengeti mit Pirschfahrten unterwegs. Beobachtung der Five Big und der kleineren Wildtierarten in den offenen Ebenen.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Friends Camp (Silber) / Serengeti Baobab Camp (Gold) / Safari View Luxury Camp (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 6: Serengeti → Ngorongoro / Karatu',
                        'description_de' => 'Letzte Serengeti-Pirschfahrt am Morgen, dann Fahrt zum Ngorongoro-Kraterrand. Abendessen mit Blick auf die Kraterwälder.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Eileen\'s Tree Inn (Silber) / Crater Rim View Inn (Gold) / Mama Dunia Lodge (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 7: Abreise am Kilimanjaro Airport',
                        'description_de' => 'Frühstück, Abschied von der Gruppe und Transfer zum Kilimanjaro Airport. Tauschen Sie Kontakte aus – Safari-Freundschaften halten ein Leben lang!',
                        'meals'          => 'Frühstück',
                        'accommodation'  => '',
                    ],
                ],
                'accommodations' => [
                    [
                        'name'           => 'Silber Paket',
                        'category'       => 'standard',
                        'price_per_person' => 0,
                        'min_pax'        => 2,
                        'max_pax'        => 6,
                        'room_type'      => 'Standard-Zimmer / Tented Camp',
                        'description_de' => 'Pazuri Inn (Arusha) · Eileen\'s Tree Inn (Tarangire) · Friends Camp (Serengeti) · Mbuni Migration Camp',
                    ],
                    [
                        'name'           => 'Gold Paket',
                        'category'       => 'deluxe',
                        'price_per_person' => 500,
                        'min_pax'        => 2,
                        'max_pax'        => 6,
                        'room_type'      => 'Deluxe-Zimmer / Luxury Tent',
                        'description_de' => 'Under the Shade (Arusha) · Crater Rim View Inn · Serengeti Baobab Camp · Tanzania Bush Camp',
                    ],
                    [
                        'name'           => 'Platin Paket',
                        'category'       => 'luxury',
                        'price_per_person' => 1200,
                        'min_pax'        => 2,
                        'max_pax'        => 4,
                        'room_type'      => 'Luxus-Suite / Luxus-Lodge',
                        'description_de' => 'Forest Hill Hotel (Arusha) · Mama Dunia Lodge · Safari View Luxury Camp · Ang\'ata Migration Camp',
                    ],
                ],
                'faqs' => $this->commonFaqs,
            ],

            // ── Tour 8: 7 Tage Tansania Luxus-Safari Tour ────────────────────
            [
                'slug' => '7-tage-tansania-luxus-safari-tour',
                'tour' => [
                    'title'           => '7 Days Tanzania Luxury Safari Tour',
                    'title_de'        => '7 Tage Tansania Luxus-Safari Tour',
                    'overview'        => 'Tanzania\'s finest wildlife in absolute luxury with a hot air balloon highlight on day 5.',
                    'overview_de'     => 'Erleben Sie Tansanias Wildtierparadiese in absolutem Luxus! Diese exklusive 7-Tage-Luxussafari führt Sie durch Tarangire, Lake Manyara, die Serengeti und den Ngorongoro-Krater – übernachtet wird ausschließlich in den feinsten Lodges und Luxuscamps des Landes. Am fünften Tag erwartet Sie das absolute Highlight: Eine romantische Heißluftballonfahrt bei Sonnenaufgang über der Serengeti mit anschließendem Champagner-Buschfrühstück in der weiten Savanne.',
                    'duration'        => '7 Days',
                    'duration_de'     => '7 Tage',
                    'location'        => 'Tarangire, Lake Manyara, Serengeti & Ngorongoro',
                    'location_de'     => 'Tarangire, Lake Manyara, Serengeti & Ngorongoro',
                    'adult_price'     => 3773,
                    'min_pax'         => 2,
                    'max_pax'         => 6,
                    'is_featured'     => true,
                    'sort_order'      => 8,
                    'highlights'      => 'Tarangire | Lake Manyara | Serengeti Ballonfahrt | Ngorongoro | Exklusive Luxus-Lodges',
                    'seo_title_de'    => '7 Tage Luxus-Safari Tansania mit Ballonfahrt | Safari Mit Harry',
                    'seo_description_de' => 'Exklusive 7-Tage-Luxussafari durch Tansanias schönste Parks mit Heißluftballon über der Serengeti. Tarangire, Manyara, Serengeti, Ngorongoro. Ab $3.773.',
                ],
                'inclusions' => array_merge($this->commonInclusions, [
                    'Heißluftballonfahrt über der Serengeti mit Champagner-Buschfrühstück',
                ]),
                'exclusions' => $this->commonExclusions,
                'itineraries' => [
                    [
                        'title_de'       => 'Tag 1: Ankunft am Kilimanjaro Airport → Arusha',
                        'description_de' => 'Empfang am Kilimanjaro Airport und Transfer zu Ihrer Luxuslodge in Arusha. Willkommensdrink, Briefing und Gala-Abendessen.',
                        'meals'          => 'Abendessen',
                        'accommodation'  => 'Ilboru Safari Lodge (Silber) / Arusha Planet Hotel (Gold) / Moivaro Coffee Plantation (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 2: Tarangire Nationalpark',
                        'description_de' => 'Fahrt zum Tarangire-Nationalpark – einem der wildreichsten Parks Tansanias im Hochland. Riesige Elefantenherden, alte Baobab-Bäume, Großkatzen und über 550 Vogelarten. Ganztägige Pirschfahrt.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Karatu Tented Lodge (Silber) / Kirurumu Tented Lodge (Gold) / Lake Manyara Serena (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 3: Tarangire → Lake Manyara Nationalpark',
                        'description_de' => 'Pirschfahrt im Lake-Manyara-Nationalpark. Der Park ist weltberühmt für seine einzigartigen baumkletternden Löwen und Tausende von Flamingos, die den Alkalisee rosa färben. Beobachtung von Hippos, Krokodilen und Wasservögeln.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Karatu Tented Lodge (Silber) / Kirurumu Tented Lodge (Gold) / Lake Manyara Serena (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 4: Karatu → Serengeti Nationalpark',
                        'description_de' => 'Fahrt durch das Ngorongoro-Hochland in die Serengeti. Einreise ins Herz Afrikas. Nachmittags Pirschfahrt in der zentralen Serengeti – Abendbriefing für den morgigen Ballonflug.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Mawe Tented Lodge (Silber) / Kirishe Luxury Tented (Gold) / Serengeti Serena Safari Lodge (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 5: Serengeti – Heißluftballon-Safari',
                        'description_de' => 'Um 5:30 Uhr Weckruf für das Erlebnis Ihres Lebens: Heißluftballonfahrt bei Sonnenaufgang über der unendlichen Serengeti. Blick auf Gnus, Zebras, Elefanten und Löwen aus der Vogelperspektive. Nach der Landung exklusives Champagner-Buschfrühstück mitten in der Savanne. Nachmittags weitere Pirschfahrt.',
                        'meals'          => 'Frühstück (Ballon-Champagner-Frühstück), Mittagessen, Abendessen',
                        'accommodation'  => 'Mawe Tented Lodge (Silber) / Kirishe Luxury Tented (Gold) / Serengeti Serena Safari Lodge (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 6: Serengeti → Ngorongoro / Karatu',
                        'description_de' => 'Letzte Morgen-Pirschfahrt in der Serengeti, dann Fahrt zum Ngorongoro-Kraterrand. Entspannter Abend mit Blick auf den Kraterhang und Abendessen.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Karatu Tented Lodge (Silber) / Kirurumu Luxury Camp (Gold) / Lake Manyara Serena (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 7: Karatu → Kilimanjaro Airport – Abreise',
                        'description_de' => 'Letztes Frühstück in den kühlen Ngorongoro-Bergen, dann Transfer zum Kilimanjaro Airport. Eine Luxusreise der Extraklasse geht zu Ende – wir freuen uns auf Ihren nächsten Besuch!',
                        'meals'          => 'Frühstück',
                        'accommodation'  => '',
                    ],
                ],
                'accommodations' => [
                    [
                        'name'           => 'Silber Paket',
                        'category'       => 'standard',
                        'price_per_person' => 0,
                        'min_pax'        => 2,
                        'max_pax'        => 6,
                        'room_type'      => 'Standard-Zimmer / Tented Camp',
                        'description_de' => 'Ilboru Safari Lodge (Arusha) · Karatu Tented Lodge · Mawe Tented Lodge (Serengeti)',
                    ],
                    [
                        'name'           => 'Gold Paket',
                        'category'       => 'deluxe',
                        'price_per_person' => 500,
                        'min_pax'        => 2,
                        'max_pax'        => 6,
                        'room_type'      => 'Deluxe-Zimmer / Luxury Tent',
                        'description_de' => 'Arusha Planet Hotel · Kirurumu Tented Lodge · Kirishe Luxury Tented Camp (Serengeti)',
                    ],
                    [
                        'name'           => 'Platin Paket',
                        'category'       => 'luxury',
                        'price_per_person' => 1200,
                        'min_pax'        => 2,
                        'max_pax'        => 4,
                        'room_type'      => 'Luxus-Suite / Luxus-Lodge',
                        'description_de' => 'Moivaro Coffee Plantation (Arusha) · Lake Manyara Serena Safari Lodge · Serengeti Serena Safari Lodge',
                    ],
                ],
                'faqs' => $this->commonFaqs,
            ],

            // ── Tour 9: 7 Tage Tansania Ultimative Ballonsafari ──────────────
            [
                'slug' => '7-tage-tansania-ultimative-ballonsafari',
                'tour' => [
                    'title'           => '7 Days Tanzania Ultimate Balloon Safari',
                    'title_de'        => '7 Tage Tansania Ultimative Ballonsafari',
                    'overview'        => '7-day safari through four parks with a bucket-list hot air balloon flight on day 6.',
                    'overview_de'     => 'Die ultimative Kombination für Abenteuerliebhaber: Vier der schönsten Nationalparks Nordtansanias und die weltberühmte Heißluftballon-Safari über der Serengeti! Diese 7-Tage-Tour führt Sie durch Tarangire, Lake Manyara, Ngorongoro und die Serengeti, wobei der absolute Höhepunkt der Ballonflug am sechsten Tag ist. Aus der Vogelperspektive erleben Sie die unendliche afrikanische Savanne, Elefantenherden und die Silhouette des Kilimanjaro am Horizont – ein Erlebnis, das man nie vergisst.',
                    'duration'        => '7 Days',
                    'duration_de'     => '7 Tage',
                    'location'        => 'Tarangire, Lake Manyara, Ngorongoro & Serengeti',
                    'location_de'     => 'Tarangire, Lake Manyara, Ngorongoro & Serengeti',
                    'adult_price'     => 3773,
                    'min_pax'         => 2,
                    'max_pax'         => 6,
                    'is_featured'     => true,
                    'sort_order'      => 9,
                    'highlights'      => 'Tarangire | Lake Manyara | Ngorongoro Krater | Serengeti Heißluftballon | Big Five',
                    'seo_title_de'    => '7 Tage Ultimative Ballonsafari Tansania | Safari Mit Harry',
                    'seo_description_de' => '7-Tage-Safari durch 4 Nationalparks mit Heißluftballon über der Serengeti. Tarangire, Manyara, Ngorongoro & Serengeti. Ab $3.773.',
                ],
                'inclusions' => array_merge($this->commonInclusions, [
                    'Heißluftballonfahrt über der Serengeti mit Champagner-Buschfrühstück',
                ]),
                'exclusions' => $this->commonExclusions,
                'itineraries' => [
                    [
                        'title_de'       => 'Tag 1: Ankunft in Arusha',
                        'description_de' => 'Ankunft am Kilimanjaro Airport, Transfer nach Arusha. Willkommens-Briefing, Abendessen und Vorbereitung für das ultimative Safari-Abenteuer.',
                        'meals'          => 'Abendessen',
                        'accommodation'  => 'Ilboru Safari Lodge (Silber) / Arusha Planet Hotel (Gold) / Moivaro Coffee Plantation (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 2: Tarangire Nationalpark',
                        'description_de' => 'Fahrt zum Tarangire-Nationalpark. Beobachtung riesiger Elefantenherden, Büffelherden, Löwen, Leoparden und hunderte Vogelarten. Ganztägige Pirschfahrt mit Busch-Picknick.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Karatu Tented Lodge (Silber) / Kirurumu Tented Lodge (Gold) / Lake Manyara Serena (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 3: Lake Manyara → Ngorongoro / Karatu',
                        'description_de' => 'Pirschfahrt im Lake-Manyara-Nationalpark. Die baumkletternden Löwen, Flamingos und Hippos sind die Stars des Parks. Anschließend Fahrt nach Karatu am Ngorongoro-Kraterrand.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Karatu Tented Lodge (Silber) / Kirurumu Tented Lodge (Gold) / Lake Manyara Serena (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 4: Ngorongoro Krater',
                        'description_de' => 'Ganztägige Pirschfahrt im Ngorongoro-Krater – dem natürlichen Zoo ohne Käfige. Big Five, Flamingos, Hyänen und über 500 Vogelarten auf 260 km² Kraterfläche.',
                        'meals'          => 'Frühstück, Picknick-Mittagessen, Abendessen',
                        'accommodation'  => 'Karatu Tented Lodge (Silber) / Kirurumu Tented Lodge (Gold) / Lake Manyara Serena (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 5: Ngorongoro → Serengeti Nationalpark',
                        'description_de' => 'Fahrt in die Serengeti. Unterwegs Blick auf die Olduvai-Schlucht (Wiege der Menschheit). Abend-Briefing für den morgigen Ballonflug – Aufregung liegt in der Luft!',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Mawe Tented Camp (Silber) / Kirishe Luxury Tented (Gold) / Serengeti Serena (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 6: Serengeti Heißluftballon → Karatu',
                        'description_de' => 'Das ultimative Erlebnis: Vor Sonnenaufgang Ballonstart über der Serengeti. Schwebendes Staunen über der Savanne, Wildtiere von oben, Sonnenaufgang über Afrika. Champagner-Frühstück nach der Landung. Nachmittags Fahrt zurück nach Karatu.',
                        'meals'          => 'Frühstück (Champagner-Buschfrühstück), Mittagessen, Abendessen',
                        'accommodation'  => 'Karatu Tented Lodge (Silber) / Kirurumu Tented Lodge (Gold) / Lake Manyara Serena (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 7: Abreise am Kilimanjaro Airport',
                        'description_de' => 'Letztes Frühstück in den Ngorongoro-Bergen, Transfer zum Kilimanjaro Airport. Das ultimative Tansania-Erlebnis geht zu Ende – mit Fotos und Erinnerungen für die Ewigkeit.',
                        'meals'          => 'Frühstück',
                        'accommodation'  => '',
                    ],
                ],
                'accommodations' => [
                    [
                        'name'           => 'Silber Paket',
                        'category'       => 'standard',
                        'price_per_person' => 0,
                        'min_pax'        => 2,
                        'max_pax'        => 6,
                        'room_type'      => 'Standard-Zimmer / Tented Camp',
                        'description_de' => 'Ilboru Safari Lodge (Arusha) · Karatu Tented Lodge · Mawe Tented Camp (Serengeti)',
                    ],
                    [
                        'name'           => 'Gold Paket',
                        'category'       => 'deluxe',
                        'price_per_person' => 500,
                        'min_pax'        => 2,
                        'max_pax'        => 6,
                        'room_type'      => 'Deluxe-Zimmer / Luxury Tent',
                        'description_de' => 'Arusha Planet Hotel · Kirurumu Tented Lodge · Kirishe Luxury Tented Camp',
                    ],
                    [
                        'name'           => 'Platin Paket',
                        'category'       => 'luxury',
                        'price_per_person' => 1200,
                        'min_pax'        => 2,
                        'max_pax'        => 4,
                        'room_type'      => 'Luxus-Suite / Luxus-Lodge',
                        'description_de' => 'Moivaro Coffee Plantation (Arusha) · Lake Manyara Serena Safari Lodge · Serengeti Serena Safari Lodge',
                    ],
                ],
                'faqs' => $this->commonFaqs,
            ],

            // ── Tour 10: 8 Tage Große Migration Mara-Fluss-Überquerung ────────
            [
                'slug' => '8-tage-grosse-migration-mara-fluss-ueberquerung',
                'tour' => [
                    'title'           => '8 Days Great Migration Mara River Crossing',
                    'title_de'        => '8 Tage Große Migration – Mara-Fluss-Überquerung',
                    'overview'        => 'Witness the most spectacular wildlife event on Earth: the Great Migration Mara River crossing.',
                    'overview_de'     => 'Erleben Sie eines der spektakulärsten Naturschauspiele unserer Erde: Die Überquerung des Mara-Flusses während der Großen Migration! Diese 8-Tage-Safari führt Sie von Tarangire in den zentralen und nördlichen Serengeti-Sektor, wo zwischen Juli und Oktober Millionen von Gnus und Zebras unter dem Beobachten wartender Nilkrokodile in dramatischen Sprüngen den gefährlichen Fluss überqueren. Ein einmaliges Erlebnis, das Naturliebhaber und Fotografen aus aller Welt anzieht.',
                    'duration'        => '8 Days',
                    'duration_de'     => '8 Tage',
                    'location'        => 'Tarangire, Serengeti (Central & Mara North) & Ngorongoro',
                    'location_de'     => 'Tarangire, Serengeti (Zentral & Mara Nord) & Ngorongoro',
                    'adult_price'     => 3650,
                    'min_pax'         => 2,
                    'max_pax'         => 6,
                    'is_featured'     => true,
                    'sort_order'      => 11,
                    'highlights'      => 'Mara-Fluss-Überquerung | Große Migration (1,5 Mio. Gnus) | Tarangire | Ngorongoro Krater | Nordserengeti',
                    'seo_title_de'    => '8 Tage Große Migration Mara-Fluss-Überquerung | Safari Mit Harry',
                    'seo_description_de' => 'Zeuge der dramatischen Mara-Fluss-Überquerung der Großen Migration. 8 Tage Serengeti Nord, Tarangire & Ngorongoro. Ab $3.650.',
                ],
                'inclusions' => $this->commonInclusions,
                'exclusions' => $this->commonExclusions,
                'itineraries' => [
                    [
                        'title_de'       => 'Tag 1: Ankunft am Kilimanjaro Airport → Arusha',
                        'description_de' => 'Ankunft und Transfer nach Arusha. Briefing über die Große Migration und Ihre bevorstehende Safari. Abendessen in Ihrer Lodge.',
                        'meals'          => 'Abendessen',
                        'accommodation'  => 'Tulia Boutique Hotel (Silber) / Tumbili Lodge (Gold) / Moivaro Coffee Plantation (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 2: Tarangire Nationalpark',
                        'description_de' => 'Fahrt zum Tarangire-Nationalpark. Die größten Elefantenherden Tansanias, Baobab-Riesen, Löwen und Geparden erwarten Sie. Ganztägige Pirschfahrt als perfekte Einführung in Tansanias Wildtiervielfalt.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Heart and Soul Lodge (Silber) / Olea Farm Lodge (Gold) / Ngorongoro Farm House (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 3: Karatu → Serengeti Nationalpark',
                        'description_de' => 'Fahrt in die Serengeti. Erste Pirschfahrt in der zentralen Serengeti – Begegnung mit Löwen, Geparden, Elefanten und den ersten Gnus der Migration.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Harmony Safari Camp (Silber) / Olea Serengeti Camp (Gold) / Safari View Luxury Camp (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 4: Serengeti Zentral → Nordsektor (Mara-Fluss)',
                        'description_de' => 'Fahrt in den nördlichen Serengeti-Sektor am Mara-Fluss. Positionierung an den besten Überquerungspunkten. Spannendes Warten auf die dramatische Flussüberquerung der Gnus – ein Naturspektakel ohnegleichen.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Mara Bush Camp (Silber) / Malaika Mara River Luxury (Gold) / Angata Migration Camp (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 5: Ganztag Serengeti Nord – Mara-Fluss',
                        'description_de' => 'Voller Tag am Mara-Fluss. Mehrfache Flussüberquerungen möglich. Beobachtung des dramatischen Kampfes zwischen Gnus und Nilkrokodilen. Fotografen-Paradies! Abends Sundowner in der Savanne.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Mara Bush Camp (Silber) / Malaika Mara River Luxury (Gold) / Angata Migration Camp (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 6: Serengeti Nord → Zentral',
                        'description_de' => 'Rückfahrt durch die zentrale Serengeti mit Pirschfahrten unterwegs. Begegnung mit den Big Five und den typischen Savannenbewohnern.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Harmony Safari Camp (Silber) / Olea Farm Lodge (Gold) / Ngorongoro Farm House (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 7: Serengeti → Ngorongoro / Karatu',
                        'description_de' => 'Letzte Serengeti-Pirschfahrt, dann Fahrt zum Ngorongoro-Kraterrand. Entspannter Abend mit Panoramablick auf den Krater.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Heart and Soul Lodge (Silber) / Olea Farm Lodge (Gold) / Ngorongoro Farm House (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 8: Abreise am Kilimanjaro Airport',
                        'description_de' => 'Frühstück und Transfer zum Kilimanjaro Airport. Das Brüllen der Löwen und das Donnern der Gnuherden werden noch lange in Ihrer Erinnerung bleiben!',
                        'meals'          => 'Frühstück',
                        'accommodation'  => '',
                    ],
                ],
                'accommodations' => [
                    [
                        'name'           => 'Silber Paket',
                        'category'       => 'standard',
                        'price_per_person' => 0,
                        'min_pax'        => 2,
                        'max_pax'        => 6,
                        'room_type'      => 'Standard-Zimmer / Tented Camp',
                        'description_de' => 'Tulia Boutique Hotel (Arusha) · Heart and Soul Lodge (Karatu) · Harmony Safari Camp · Mara Bush Camp (Nord-Serengeti)',
                    ],
                    [
                        'name'           => 'Gold Paket',
                        'category'       => 'deluxe',
                        'price_per_person' => 600,
                        'min_pax'        => 2,
                        'max_pax'        => 6,
                        'room_type'      => 'Deluxe-Zimmer / Luxury Tent',
                        'description_de' => 'Tumbili Lodge (Arusha) · Olea Farm Lodge · Olea Serengeti Camp · Malaika Mara River Luxury Camp',
                    ],
                    [
                        'name'           => 'Platin Paket',
                        'category'       => 'luxury',
                        'price_per_person' => 1400,
                        'min_pax'        => 2,
                        'max_pax'        => 4,
                        'room_type'      => 'Luxus-Suite / Luxus-Lodge',
                        'description_de' => 'Moivaro Coffee Plantation (Arusha) · Ngorongoro Farm House · Safari View Luxury Camp · Angata Migration Camp',
                    ],
                ],
                'faqs' => array_merge($this->commonFaqs, [
                    [
                        'question_de' => 'Wann findet die Mara-Fluss-Überquerung statt?',
                        'answer_de'   => 'Die Flussüberquerungen finden typischerweise zwischen Juli und Oktober statt, wenn die Gnuherden vom Süden der Serengeti in den Norden zur Masai Mara in Kenia ziehen. Die genaue Zeit variiert je nach Regenfällen.',
                    ],
                ]),
            ],
        ];
    }

    // ─── Tours 11–15 ─────────────────────────────────────────────────────────

    private function toursGroup3(): array
    {
        return [

            // ── Tour 11: 8 Tage Geführte Fotografie-Safari Tansania ──────────
            [
                'slug' => '8-tage-gefuehrte-fotografie-safari-tansania',
                'tour' => [
                    'title'           => '8 Days Guided Photography Tanzania Safari',
                    'title_de'        => '8 Tage Geführte Fotografie-Safari Tansania',
                    'overview'        => 'Designed for photography enthusiasts: 2 full days in Tarangire and 2 full days in the Serengeti.',
                    'overview_de'     => 'Speziell für Fotografie-Enthusiasten und Naturkünstler entwickelt! Diese 8-Tage-Fotosafari bietet ideale Bedingungen für spektakuläre Tieraufnahmen: 2 volle Tage in Tarangire (Elefanten, Baobabs, Kleinkatzen), 2 volle Tage in der Serengeti (Löwen, Geparden, Elefanten, Große Migration) und ein Besuch im Ngorongoro-Krater. Der Fokus liegt auf langen Standzeiten an besten Beobachtungsplätzen, perfektem goldenen Licht am Morgen und Abend sowie exklusiven Positionen abseits der Hauptpisten.',
                    'duration'        => '8 Days',
                    'duration_de'     => '8 Tage',
                    'location'        => 'Tarangire (2 days), Serengeti (2 days) & Ngorongoro',
                    'location_de'     => 'Tarangire (2 Tage), Serengeti (2 Tage) & Ngorongoro',
                    'adult_price'     => 3708,
                    'min_pax'         => 2,
                    'max_pax'         => 4,
                    'is_featured'     => false,
                    'sort_order'      => 13,
                    'highlights'      => '2 Tage Tarangire Fotografie | 2 Tage Serengeti Fotografie | Ngorongoro | Goldenes Licht Morgen & Abend | Kleine Gruppen',
                    'seo_title_de'    => '8 Tage Geführte Fotografie-Safari Tansania | Safari Mit Harry',
                    'seo_description_de' => 'Professionelle Fotografie-Safari durch Tansania: 2 Tage Tarangire + 2 Tage Serengeti + Ngorongoro. Maximale Fotoerlebnisse. Ab $3.708.',
                ],
                'inclusions' => $this->commonInclusions,
                'exclusions' => $this->commonExclusions,
                'itineraries' => [
                    [
                        'title_de'       => 'Tag 1: Ankunft in Arusha',
                        'description_de' => 'Ankunft am Kilimanjaro Airport, Transfer nach Arusha. Fotografie-Briefing: optimale Kameraeinstellungen für Wildtierfotos, beste Lichtverhältnisse und Tierverhalten. Abendessen in Ihrer Lodge.',
                        'meals'          => 'Abendessen',
                        'accommodation'  => 'Tulia Boutique Hotel (Silber) / Under the Shade (Gold) / Maasai Land Lodge (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 2: Tarangire Nationalpark – Fotografie-Tag 1',
                        'description_de' => 'Voller Fototag im Tarangire. Frühmorgens golden hour Fotografie: Elefanten am Tarangire-Fluss im Morgennebel. Nachmittags Fokus auf Baobab-Landschaften und Raubvögel im Abendlicht. Kleine Fahrzeuggruppe für beste Foto-Positionen.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Karatu Villas (Silber) / Farm of Dreams (Gold) / Tiloma Lodge (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 3: Tarangire – Fotografie-Tag 2 (Ganztag)',
                        'description_de' => 'Zweiter voller Tag im Tarangire für intensive Tierbeobachtung und Fotografie. Morgendliche Pirschfahrt zu den Sumpfgebieten (Löwen, Geparden, Leoparden). Mittags Ruhe im Camp. Nachmittags goldenes Stundenlicht an den Wasserquellen.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Karatu Villas (Silber) / Farm of Dreams (Gold) / Tiloma Lodge (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 4: Tarangire → Zentrale Serengeti',
                        'description_de' => 'Fahrt in die Serengeti mit Fotostopps unterwegs. Einreise durch das Naabi-Hill-Tor mit Panoramablick über die endlose Savanne. Erste Nachmittags-Pirschfahrt in der zentralen Serengeti.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Baobab Tented Camp (Silber) / Tarangire Katikati Camp (Gold) / Into World Luxury Camp (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 5: Serengeti – Fotografie-Tag 1',
                        'description_de' => 'Voller Fototag in der zentralen Serengeti. Morgendliche Pirschfahrt zu Löwenrudeln und Geparden. Mittagsruhe. Nachmittags Fokus auf Elefantenfamilien im goldenen Abendlicht und Sonnenuntergang über der Serengeti-Ebene.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Sero Tented Camp (Silber) / Serengeti Baobab Camp (Gold) / Maramboi Tented Lodge (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 6: Serengeti – Fotografie-Tag 2 (Ganztag)',
                        'description_de' => 'Zweiter voller Fototag in der Serengeti. Exklusives Frühmorgens-Shooting bei Sonnenaufgang. Fokus auf Aktionsszenen: Gepardenjagd, Löwenfütterung, Nilpferdbaden. Intensive Dokumentation des Serengeti-Lebens von Sonnenaufgang bis Sonnenuntergang.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Sero Tented Camp (Silber) / Serengeti Baobab Camp (Gold) / Maramboi Tented Lodge (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 7: Serengeti → Ngorongoro / Karatu',
                        'description_de' => 'Letzte Serengeti-Pirschfahrt am Morgen mit besonderen Fotostopps. Fahrt zum Ngorongoro-Kraterrand mit Panorama-Fotografie des Kraters im Abendlicht.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Karatu Villas (Silber) / Farm of Dreams (Gold) / Tiloma Lodge (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 8: Abreise am Kilimanjaro Airport',
                        'description_de' => 'Frühstück und Transfer zum Kilimanjaro Airport. Ihre Speicherkarten sind voll mit unvergesslichen Bildern – das beste Souvenir aus Tansania!',
                        'meals'          => 'Frühstück',
                        'accommodation'  => '',
                    ],
                ],
                'accommodations' => [
                    [
                        'name'           => 'Silber Paket',
                        'category'       => 'standard',
                        'price_per_person' => 0,
                        'min_pax'        => 2,
                        'max_pax'        => 4,
                        'room_type'      => 'Standard-Zimmer / Tented Camp',
                        'description_de' => 'Tulia Boutique Hotel (Arusha) · Karatu Villas · Baobab Tented Camp / Sero Tented Camp (Serengeti)',
                    ],
                    [
                        'name'           => 'Gold Paket',
                        'category'       => 'deluxe',
                        'price_per_person' => 600,
                        'min_pax'        => 2,
                        'max_pax'        => 4,
                        'room_type'      => 'Deluxe-Zimmer / Luxury Tent',
                        'description_de' => 'Under the Shade (Arusha) · Farm of Dreams · Tarangire Katikati Camp · Serengeti Baobab Camp',
                    ],
                    [
                        'name'           => 'Platin Paket',
                        'category'       => 'luxury',
                        'price_per_person' => 1400,
                        'min_pax'        => 2,
                        'max_pax'        => 4,
                        'room_type'      => 'Luxus-Suite / Luxus-Lodge',
                        'description_de' => 'Maasai Land Lodge (Arusha) · Tiloma Lodge · Into World Luxury Camp · Maramboi Tented Lodge',
                    ],
                ],
                'faqs' => array_merge($this->commonFaqs, [
                    [
                        'question_de' => 'Welche Kameraausrüstung wird empfohlen?',
                        'answer_de'   => 'Empfohlen werden ein Teleobjektiv (400–600 mm) für Tele-Tieraufnahmen sowie ein Weitwinkel für Landschaften. Bringen Sie genug Speicherkarten und Ersatzbatterien mit. Wir sorgen für optimale Positionierung im Fahrzeug.',
                    ],
                ]),
            ],

            // ── Tour 12: 8 Tage Romantische Paar-Tour in Tansania ────────────
            [
                'slug' => '8-tage-romantische-paar-tour-tansania',
                'tour' => [
                    'title'           => '8 Days Romantic Couple Tour in Tanzania',
                    'title_de'        => '8 Tage Romantische Paar-Tour in Tansania',
                    'overview'        => 'A romantic 8-day tour for couples with a balloon safari highlight and exclusive wildlife villas.',
                    'overview_de'     => 'Eine unvergessliche Liebesreise durch Tansanias schönste Wildtierparadiese! Speziell für Paare konzipiert, kombiniert diese 8-Tage-Tour aufregende Pirschfahrten in Tarangire, dem Ngorongoro-Krater und der Serengeti mit romantischen Momenten. Höhepunkt der Reise ist der Heißluftballonflug am 5. Tag – der schönste Weg, die Serengeti zu erleben. Den romantischen Abschluss bilden die exklusiven Aya Sophia Wildlife Villas, umgeben von der atemberaubenden Natur Tansanias.',
                    'duration'        => '8 Days',
                    'duration_de'     => '8 Tage',
                    'location'        => 'Tarangire, Ngorongoro, Serengeti & Aya Sophia Wildlife Villas',
                    'location_de'     => 'Tarangire, Ngorongoro, Serengeti & Aya Sophia Wildlife Villas',
                    'adult_price'     => 2938,
                    'min_pax'         => 2,
                    'max_pax'         => 2,
                    'is_featured'     => false,
                    'sort_order'      => 12,
                    'highlights'      => 'Exklusiv für Paare | Tarangire | Ngorongoro Krater | Serengeti Ballonfahrt | Romantische Aya Sophia Villas',
                    'seo_title_de'    => '8 Tage Romantische Paar-Tour Tansania | Safari Mit Harry',
                    'seo_description_de' => 'Romantische 8-Tage-Safari für Paare: Tarangire, Ngorongoro, Serengeti Ballonfahrt & exklusive Wildlife Villas. Ab $2.938.',
                ],
                'inclusions' => array_merge($this->commonInclusions, [
                    'Heißluftballonfahrt über der Serengeti mit Champagner-Buschfrühstück',
                    'Romantisches Abendessen unter freiem Sternenhimmel (auf Anfrage)',
                ]),
                'exclusions' => $this->commonExclusions,
                'itineraries' => [
                    [
                        'title_de'       => 'Tag 1: Ankunft in Arusha',
                        'description_de' => 'Herzlich willkommen! Empfang am Kilimanjaro Airport und romantischer Transfer zu Ihrer Unterkunft in Arusha. Willkommensdrink und Candlelight-Abendessen.',
                        'meals'          => 'Abendessen',
                        'accommodation'  => 'Ilboru Safari Lodge (Silber) / Arusha Planet Lodge (Gold) / Forest Hill Hotel (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 2: Tarangire Nationalpark',
                        'description_de' => 'Gemeinsame Pirschfahrt durch den Tarangire-Nationalpark. Elefanten-Babys, tanzende Giraffen und farbenprächtige Vögel begleiten Ihren romantischen Safari-Tag. Picknick-Mittagessen zu zweit in der Savanne.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Heart and Soul Lodge (Silber) / Farm of Dreams (Gold) / Tilloma Lodge (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 3: Ngorongoro Krater',
                        'description_de' => 'Romantischer Abstieg in den Ngorongoro-Krater. Die Big Five in einem natürlichen Amphitheater – perfekte Kulisse für unvergessliche Paarfotos. Picknick am Hippo-Pool.',
                        'meals'          => 'Frühstück, Picknick-Mittagessen, Abendessen',
                        'accommodation'  => 'Heart and Soul Lodge (Silber) / Farm of Dreams (Gold) / Tiloma Lodge (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 4: Karatu → Serengeti Nationalpark',
                        'description_de' => 'Fahrt in die romantische Serengeti. Sonnenschein, endlose Ebenen und wilde Tiere. Nachmittags Pirschfahrt und Abendbriefing für den morgigen Ballonflug.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Friends Camp (Silber) / Serengeti Classic View (Gold) / Into World Luxury Camp (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 5: Serengeti – Romantischer Heißluftballon',
                        'description_de' => 'Der romantischste Morgen Ihres Lebens: Zusammen in einem Heißluftballon bei Sonnenaufgang über der Serengeti. Wildtiere von oben, die Stille des Himmels und die Weite Afrikas. Nach der Landung: Champagner-Frühstück für zwei in der Savanne. Nachmittags entspannte Pirschfahrt.',
                        'meals'          => 'Champagner-Buschfrühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Friends Camp (Silber) / Serengeti Classic View (Gold) / Into World Luxury Camp (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 6: Serengeti → Karatu',
                        'description_de' => 'Letzte Morgen-Pirschfahrt in der Serengeti. Fahrt nach Karatu mit Stopp an der Olduvai-Schlucht – der Wiege der Menschheit. Abendessen bei Sonnenuntergang in den Ngorongoro-Bergen.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Heart and Soul Lodge (Silber) / Farm of Dreams (Gold) / Tiloma Lodge (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 7: Karatu → Aya Sophia Wildlife Villas',
                        'description_de' => 'Fahrt zu den exklusiven Aya Sophia Wildlife Villas – einer einzigartigen Unterkunft, wo Wildtiere buchstäblich bis an Ihre Terrasse kommen. Romantisches Abendessen unter dem Sternenhimmel Afrikas.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Ilboru Safari Lodge (Silber) / Arusha Planet Lodge (Gold) / Forest Hill Hotel (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 8: Abreise am Kilimanjaro Airport',
                        'description_de' => 'Letztes gemeinsames Frühstück in Tansania. Transfer zum Kilimanjaro Airport. Auf Wiedersehen – und danke für Ihre Liebe, die Sie mit uns geteilt haben!',
                        'meals'          => 'Frühstück',
                        'accommodation'  => '',
                    ],
                ],
                'accommodations' => [
                    [
                        'name'           => 'Silber Paket',
                        'category'       => 'standard',
                        'price_per_person' => 0,
                        'min_pax'        => 2,
                        'max_pax'        => 2,
                        'room_type'      => 'Doppelzimmer / Paar-Tent',
                        'description_de' => 'Ilboru Safari Lodge (Arusha) · Heart and Soul Lodge · Friends Camp (Serengeti)',
                    ],
                    [
                        'name'           => 'Gold Paket',
                        'category'       => 'deluxe',
                        'price_per_person' => 600,
                        'min_pax'        => 2,
                        'max_pax'        => 2,
                        'room_type'      => 'Deluxe-Doppelzimmer / Luxury Tent',
                        'description_de' => 'Arusha Planet Lodge · Farm of Dreams · Serengeti Classic View Camp',
                    ],
                    [
                        'name'           => 'Platin Paket',
                        'category'       => 'luxury',
                        'price_per_person' => 1400,
                        'min_pax'        => 2,
                        'max_pax'        => 2,
                        'room_type'      => 'Luxus-Suite / Luxus-Villa',
                        'description_de' => 'Forest Hill Hotel (Arusha) · Tiloma Lodge · Into World Luxury Camp (Serengeti)',
                    ],
                ],
                'faqs' => $this->commonFaqs,
            ],

            // ── Tour 13: 8 Tage Serengeti Kalbungssaison Fotografie ──────────
            [
                'slug' => '8-tage-serengeti-kalbungssaison-fotografie-safari',
                'tour' => [
                    'title'           => '8 Days Serengeti Calving Season Photography Safari',
                    'title_de'        => '8 Tage Serengeti Kalbungssaison Fotografie-Safari',
                    'overview'        => 'January–March: witness 500,000 wildebeest calves born in the Ndutu southern Serengeti plains.',
                    'overview_de'     => 'Das spektakulärste Naturereignis des Jahres für Fotografen: Von Januar bis März verwandelt sich die südliche Serengeti im Ndutu-Gebiet in eine gigantische Geburtsstation. Über 500.000 Gnu-Kälber erblicken das Licht der Welt – gefolgt von hungrigen Löwen, Geparden, Hyänen und Adlern. Diese 8-Tage-Fotosafari ist speziell auf die Kalbungssaison ausgerichtet und bietet unvergleichliche Möglichkeiten für dramatische Tier-Action-Fotos. Das absolute Muss für jeden Wildlife-Fotografen!',
                    'duration'        => '8 Days',
                    'duration_de'     => '8 Tage',
                    'location'        => 'Tarangire, Ndutu/Southern Serengeti & Ngorongoro',
                    'location_de'     => 'Tarangire, Ndutu / Südliche Serengeti & Ngorongoro',
                    'adult_price'     => 3491,
                    'min_pax'         => 2,
                    'max_pax'         => 4,
                    'is_featured'     => false,
                    'sort_order'      => 16,
                    'highlights'      => 'Kalbungssaison Jan–März | Ndutu 500.000 Gnu-Kälber | Tarangire | Geparden & Löwenjagd | Ngorongoro',
                    'seo_title_de'    => '8 Tage Kalbungssaison Fotografie-Safari Serengeti | Safari Mit Harry',
                    'seo_description_de' => 'Kalbungssaison Jan–März: 500.000 Gnu-Kälber in Ndutu fotografieren. 8 Tage Tarangire, Ndutu & Ngorongoro. Ab $3.491.',
                ],
                'inclusions' => $this->commonInclusions,
                'exclusions' => $this->commonExclusions,
                'itineraries' => [
                    [
                        'title_de'       => 'Tag 1: Ankunft am Kilimanjaro Airport → Arusha',
                        'description_de' => 'Ankunft und Transfer nach Arusha. Fotografie-Briefing für die Kalbungssaison: beste Kameraeinstellungen für Geburtsszenen, Raubtier-Aktionen und Weitwinkel-Landschaften.',
                        'meals'          => 'Abendessen',
                        'accommodation'  => 'Pazuri Inn (Silber) / Tumbili Lodge (Gold) / Forest Hill Hotel (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 2: Tarangire Nationalpark',
                        'description_de' => 'Fahrt zum Tarangire-Nationalpark für erste Wildtierfotos. Elefanten im Tarangire-Fluss, Baobab-Bäume im Morgennebel, Raubvögel auf den Ästen. Ganztägige Fotopirschfahrt.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Tarangire Simba Lodge (Silber) / Olea Farm Lodge (Gold) / Acacia Farm Lodge (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 3: Tarangire – Ganztags Fotografie',
                        'description_de' => 'Zweiter voller Fototag in Tarangire. Fokus auf Familiengruppen der Elefanten, Geburtsszenen (auch Tarangire hat Kalbungsperioden), Löwenrudel und die typische Baobab-Savanne im weichen Morgenlicht.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Tarangire Simba Lodge (Silber) / Olea Farm Lodge (Gold) / Acacia Farm Lodge (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 4: Tarangire → Ndutu (Südliche Serengeti)',
                        'description_de' => 'Fahrt in das Ndutu-Gebiet der südlichen Serengeti – Epizentrum der Gnu-Kalbung. Erste Sichtungen von Gnus mit Neugeborenen, Geparden und Löwenrudeln. Das Herz beginnt schneller zu schlagen!',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Ndutu Bush Camp (Silber) / Malaika Ndutu Luxury (Gold) / Lake Masek Tented (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 5: Ndutu – Kalbungssaison Fotografie (Ganztag)',
                        'description_de' => 'Voller Fototag in Ndutu. Beobachtung von Gnu-Geburten (ein Kalb wird in 6 Minuten geboren und läuft innerhalb von Stunden!), Gepardenjagden auf Kälber, Löwen und Hyänen bei der Jagd. Intensivste Wildlife-Fotografie des gesamten Jahres.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Ndutu Bush Camp (Silber) / Malaika Ndutu Luxury (Gold) / Lake Masek Tented (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 6: Ndutu – Weitere Kalbungssaison Fotografie',
                        'description_de' => 'Zweiter voller Tag in Ndutu. Fokus auf dramatische Aktion: Krokodile im Fluss, Adler im Sturzflug, Mutterliebe der Gnukühe. Abends Sonnenuntergang über den Ndutu-Seen mit Flamingos.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Ndutu Bush Camp (Silber) / Malaika Ndutu Luxury (Gold) / Lake Masek Tented (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 7: Südliche Serengeti → Ngorongoro / Karatu',
                        'description_de' => 'Letzte Morgenpirschfahrt in der südlichen Serengeti, dann Fahrt zum Ngorongoro-Kraterrand. Abendessen mit Blick auf den Kraterhang.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Crater Rim View Inn (Silber) / Olea Farm Lodge (Gold) / Acacia Farm Lodge (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 8: Abreise am Kilimanjaro Airport',
                        'description_de' => 'Frühstück und Transfer zum Kilimanjaro Airport. Mit tausenden unvergesslichen Fotos und dem einzigartigen Erlebnis der Kalbungssaison reisen Sie heim.',
                        'meals'          => 'Frühstück',
                        'accommodation'  => '',
                    ],
                ],
                'accommodations' => [
                    [
                        'name'           => 'Silber Paket',
                        'category'       => 'standard',
                        'price_per_person' => 0,
                        'min_pax'        => 2,
                        'max_pax'        => 4,
                        'room_type'      => 'Standard-Zimmer / Tented Camp',
                        'description_de' => 'Pazuri Inn (Arusha) · Tarangire Simba Lodge · Ndutu Bush Camp · Crater Rim View Inn',
                    ],
                    [
                        'name'           => 'Gold Paket',
                        'category'       => 'deluxe',
                        'price_per_person' => 600,
                        'min_pax'        => 2,
                        'max_pax'        => 4,
                        'room_type'      => 'Deluxe-Zimmer / Luxury Tent',
                        'description_de' => 'Tumbili Lodge (Arusha) · Olea Farm Lodge · Malaika Ndutu Luxury Camp · Olea Farm Lodge',
                    ],
                    [
                        'name'           => 'Platin Paket',
                        'category'       => 'luxury',
                        'price_per_person' => 1400,
                        'min_pax'        => 2,
                        'max_pax'        => 4,
                        'room_type'      => 'Luxus-Suite / Luxus-Lodge',
                        'description_de' => 'Forest Hill Hotel (Arusha) · Acacia Farm Lodge · Lake Masek Tented Lodge · Acacia Farm Lodge',
                    ],
                ],
                'faqs' => array_merge($this->commonFaqs, [
                    [
                        'question_de' => 'In welchen Monaten findet die Kalbungssaison statt?',
                        'answer_de'   => 'Die Kalbungssaison findet von Januar bis März statt, mit dem Höhepunkt im Februar. In dieser Zeit werden in der südlichen Serengeti (Ndutu) täglich Tausende von Gnu-Kälbern geboren.',
                    ],
                ]),
            ],

            // ── Tour 14: 9 Tage Hadzabe Stamm & Wandersafari ─────────────────
            [
                'slug' => '9-tage-hadzabe-stamm-wandersafari-tansania',
                'tour' => [
                    'title'           => '9 Days Hadzabe Tribe & Walking Safari Tanzania',
                    'title_de'        => '9 Tage Hadzabe Stamm & Wandersafari Tansania',
                    'overview'        => 'A unique safari combining wildlife drives with an authentic visit to the Hadzabe and Datoga tribes at Lake Eyasi.',
                    'overview_de'     => 'Eine einzigartige Safari-Erfahrung, die spannende Wildtierpirschfahrten mit faszinierenden Kulturbegegnungen verbindet! Diese 9-Tage-Tour führt Sie durch Lake Manyara, die Serengeti und den Ngorongoro-Krater, bevor Sie am Lake Eyasi das Leben der Hadzabe – einem der letzten echten Jäger-und-Sammler-Völker der Welt – und der Datoga-Schmiede hautnah erleben. Schießen Sie mit Pfeil und Bogen wie die Hadzabe und beobachten Sie, wie die Datoga Metallwerkzeuge nach uralter Tradition schmieden. Eine der kulturell reichhaltigsten und bewegendsten Safaris Tansanias.',
                    'duration'        => '9 Days',
                    'duration_de'     => '9 Tage',
                    'location'        => 'Lake Manyara, Serengeti, Ngorongoro, Lake Eyasi & Tarangire',
                    'location_de'     => 'Lake Manyara, Serengeti, Ngorongoro, Lake Eyasi & Tarangire',
                    'adult_price'     => 3415,
                    'min_pax'         => 2,
                    'max_pax'         => 6,
                    'is_featured'     => false,
                    'sort_order'      => 17,
                    'highlights'      => 'Hadzabe Jäger-und-Sammler | Datoga Schmiede | Lake Eyasi | Serengeti | Ngorongoro Krater | Lake Manyara',
                    'seo_title_de'    => '9 Tage Hadzabe Stamm & Wandersafari Tansania | Safari Mit Harry',
                    'seo_description_de' => 'Einzigartige 9-Tage-Safari: Begegnung mit den Hadzabe-Jägern am Lake Eyasi, Serengeti & Ngorongoro. Kultur trifft Wildnis. Ab $3.415.',
                ],
                'inclusions' => array_merge($this->commonInclusions, [
                    'Besuchsgebühr Hadzabe-Stamm am Lake Eyasi',
                    'Besuch der Datoga-Schmiede',
                ]),
                'exclusions' => $this->commonExclusions,
                'itineraries' => [
                    [
                        'title_de'       => 'Tag 1: Ankunft am Kilimanjaro Airport → Arusha',
                        'description_de' => 'Ankunft am Kilimanjaro Airport und Transfer nach Arusha. Briefing über die bevorstehende Safari und den kulturellen Stammesbesuch. Abendessen in Ihrer Lodge.',
                        'meals'          => 'Abendessen',
                        'accommodation'  => 'Tulia Boutique Hotel (Silber) / Arusha Planet Lodge (Gold) / Moivaro Coffee Plantation (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 2: Lake Manyara → Karatu',
                        'description_de' => 'Pirschfahrt im Lake-Manyara-Nationalpark – Heimat der weltweit einzigartigen baumkletternden Löwen, riesiger Flamingoschwärme und spielender Paviane. Nachmittags Fahrt nach Karatu.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Karatu Tented Lodge (Silber) / Farm of Dreams (Gold) / Mama Dunia Safari Lodge (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 3: Karatu → Serengeti Nationalpark',
                        'description_de' => 'Fahrt durch das Ngorongoro-Hochland in die Serengeti. Erste Pirschfahrt in der zentralen Serengeti – Löwen, Geparden, Elefanten und Tausende von Gnus.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Mberesero Serengeti Camp (Silber) / Tanzania Bush Camp (Gold) / Into World Luxury Camp (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 4: Serengeti – Ganztags Pirschfahrt',
                        'description_de' => 'Voller Pirschfahrttag in der Serengeti. Morgen-Pirschfahrt (beste Raubtierzeit), Mittagsruhe im Camp, Nachmittags-Pirschfahrt im goldenen Abendlicht. Begegnung mit den Big Five.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Mberesero Serengeti Camp (Silber) / Tanzania Bush Camp (Gold) / Into World Luxury Camp (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 5: Serengeti → Ngorongoro / Karatu',
                        'description_de' => 'Letzte Serengeti-Pirschfahrt am Morgen, dann Fahrt zum Ngorongoro-Kraterrand. Abendessen mit Panoramablick auf den Kraterhang.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Karatu Tented Lodge (Silber) / Farm of Dreams (Gold) / Mama Dunia Safari Lodge (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 6: Karatu → Lake Eyasi',
                        'description_de' => 'Fahrt zum Lake Eyasi, einem abgelegenen alkalischen See in den Rift-Valley-Hügeln. Einchecken in die Unterkunft am See. Briefing über die Hadzabe und ihre einzigartige Lebensweise als Jäger und Sammler.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Karatu Tented Lodge (Silber) / Farm of Dreams (Gold) / Mama Dunia Safari Lodge (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 7: Lake Eyasi – Hadzabe & Datoga Stammesbesuch',
                        'description_de' => 'Frühmorgens (5:00 Uhr) Aufbruch mit dem Hadzabe auf die Jagd mit Pfeil und Bogen. Beobachten Sie, wie diese Ureinwohner seit 10.000 Jahren unverändert leben. Nachmittags Besuch der Datoga-Schmiede: Metallbearbeitung nach uralter Tradition. Ein zutiefst bewegendes Kulturerlebnis.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Karatu Tented Lodge (Silber) / Farm of Dreams (Gold) / Mama Dunia Safari Lodge (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 8: Karatu → Tarangire Nationalpark',
                        'description_de' => 'Fahrt zum Tarangire-Nationalpark für die letzten Pirschfahrten. Elefanten, Büffel und seltene Antilopen-Arten vervollständigen das Safari-Erlebnis.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Karatu Tented Lodge (Silber) / Farm of Dreams (Gold) / Mama Dunia Safari Lodge (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 9: Abreise am Kilimanjaro Airport',
                        'description_de' => 'Frühstück und Transfer zum Kilimanjaro Airport. Eine Safari voller wilder Tiere und tiefer menschlicher Begegnungen geht zu Ende.',
                        'meals'          => 'Frühstück',
                        'accommodation'  => '',
                    ],
                ],
                'accommodations' => [
                    [
                        'name'           => 'Silber Paket',
                        'category'       => 'standard',
                        'price_per_person' => 0,
                        'min_pax'        => 2,
                        'max_pax'        => 6,
                        'room_type'      => 'Standard-Zimmer / Tented Camp',
                        'description_de' => 'Tulia Boutique Hotel (Arusha) · Karatu Tented Lodge · Mberesero Serengeti Camp',
                    ],
                    [
                        'name'           => 'Gold Paket',
                        'category'       => 'deluxe',
                        'price_per_person' => 650,
                        'min_pax'        => 2,
                        'max_pax'        => 6,
                        'room_type'      => 'Deluxe-Zimmer / Luxury Tent',
                        'description_de' => 'Arusha Planet Lodge · Farm of Dreams · Tanzania Bush Camp (Serengeti)',
                    ],
                    [
                        'name'           => 'Platin Paket',
                        'category'       => 'luxury',
                        'price_per_person' => 1500,
                        'min_pax'        => 2,
                        'max_pax'        => 4,
                        'room_type'      => 'Luxus-Suite / Luxus-Lodge',
                        'description_de' => 'Moivaro Coffee Plantation (Arusha) · Mama Dunia Safari Lodge · Into World Luxury Camp (Serengeti)',
                    ],
                ],
                'faqs' => array_merge($this->commonFaqs, [
                    [
                        'question_de' => 'Was ist bei einem Hadzabe-Besuch zu beachten?',
                        'answer_de'   => 'Bitte respektieren Sie die Lebensweise der Hadzabe. Fragen Sie vor Fotos um Erlaubnis. Bringen Sie keine teuren Geschenke mit, da dies die Gemeinschaft beeinflusst. Unser Guide erklärt Ihnen alles vor dem Besuch.',
                    ],
                ]),
            ],

            // ── Tour 15: 9 Tage Tansania Safari mit Lake-Victoria-Erweiterung ─
            [
                'slug' => '9-tage-tansania-safari-lake-victoria-erweiterung',
                'tour' => [
                    'title'           => '9 Days Tanzania Safari with Lake Victoria Extension',
                    'title_de'        => '9 Tage Tansania Safari mit Lake-Victoria-Erweiterung',
                    'overview'        => 'Classic northern Tanzania safari extended with a visit to Lake Victoria – the largest lake in Africa.',
                    'overview_de'     => 'Entdecken Sie Tansania von seiner überraschendsten Seite! Diese 9-Tage-Safari kombiniert die klassische Nordschaltung (Tarangire, Ngorongoro, Serengeti) mit einer einzigartigen Erweiterung zum Lake Victoria – dem größten See Afrikas und der Wiege des Nils. In Mwanza erleben Sie das authentische Leben der Fischer am größten Süßwassersee des Kontinents, beobachten Nilkrokodile und Nilpferde, besichtigen die majestätischen Bismarck-Felsen und kehren dann für weitere Wildtierpirschfahrten in die Serengeti zurück.',
                    'duration'        => '9 Days / 8 Nights',
                    'duration_de'     => '9 Tage / 8 Nächte',
                    'location'        => 'Tarangire, Ngorongoro, Serengeti & Lake Victoria / Mwanza',
                    'location_de'     => 'Tarangire, Ngorongoro, Serengeti & Lake Victoria / Mwanza',
                    'adult_price'     => 3247,
                    'min_pax'         => 2,
                    'max_pax'         => 6,
                    'is_featured'     => false,
                    'sort_order'      => 18,
                    'highlights'      => 'Lake Victoria (größter See Afrikas) | Serengeti (2 Besuche) | Tarangire | Ngorongoro | Bismarck-Felsen Mwanza',
                    'seo_title_de'    => '9 Tage Tansania Safari & Lake Victoria Erweiterung | Safari Mit Harry',
                    'seo_description_de' => '9-Tage-Safari: Klassische Nordschaltung + Lake Victoria in Mwanza. Tarangire, Ngorongoro, Serengeti & der größte See Afrikas. Ab $3.247.',
                ],
                'inclusions' => $this->commonInclusions,
                'exclusions' => $this->commonExclusions,
                'itineraries' => [
                    [
                        'title_de'       => 'Tag 1: Ankunft am Kilimanjaro Airport → Arusha',
                        'description_de' => 'Ankunft in Tansania und Transfer nach Arusha. Safari-Briefing und Willkommensabendessen. Vorbereitung auf eine Safari, die zwei völlig verschiedene Welten Tansanias zeigt.',
                        'meals'          => 'Abendessen',
                        'accommodation'  => 'Tulia Boutique Hotel (Silber) / Under the Shade (Gold) / Moivaro Coffee Plantation (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 2: Tarangire Nationalpark',
                        'description_de' => 'Fahrt zum Tarangire-Nationalpark. Elefantenherde am Tarangire-Fluss, Löwen in den Baobab-Schatten, bunte Rollers und Hornvögel. Ganztägige Pirschfahrt.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Karatu Villa (Silber) / Crater Forest Tented (Gold) / Ngorongoro Farm House (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 3: Ngorongoro → Serengeti Nationalpark',
                        'description_de' => 'Fahrt durch das Ngorongoro-Hochland in die Serengeti. Erste Pirschfahrt in der zentralen Serengeti – Begegnung mit Löwen, Geparden und der Großen Migration.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Harmony Safari Camp (Silber) / Zawadi Safari Camp (Gold) / Safari View Luxury Camp (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 4: Serengeti – Ganztags Pirschfahrt',
                        'description_de' => 'Voller Pirschfahrttag in der Serengeti. Morgen- und Nachmittags-Pirschfahrten. Mittagsruhe im Camp. Jede Stunde bietet neue Tierbegegnungen in einer der artenreichsten Gegenden der Welt.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Harmony Safari Camp (Silber) / Zawadi Safari Camp (Gold) / Safari View Luxury Camp (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 5: Serengeti → Lake Victoria / Mwanza',
                        'description_de' => 'Fahrt durch die westliche Serengeti zum Lake Victoria nach Mwanza. Die Landschaft wechselt von der Savanne zu den granitenen Bismarck-Felsen. Ankunft am größten See Afrikas (68.870 km²). Abendliche Bootsfahrt auf dem Victoria-See.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Speke Bay Lodge (Silber) / Into Serenity Lodge (Gold) / Into the Serenity Lodge (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 6: Lake Victoria – Ganztags Erkundung',
                        'description_de' => 'Ganztägige Erkundung des Lake Victoria. Morgens Fischerboote beobachten (der See ernährt 30 Millionen Menschen). Besichtigung der imposanten Bismarck-Felsen (majestätische Granitformationen). Nilkrokodile und Nilpferde in ihrem natürlichen Lebensraum. Abends Sonnenuntergang über dem riesigen See.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Speke Bay Lodge (Silber) / Into Serenity Lodge (Gold) / Into the Serenity Lodge (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 7: Lake Victoria → Serengeti Nationalpark',
                        'description_de' => 'Rückfahrt in die Serengeti durch die westliche Korridorzone. Nachmittags Pirschfahrt in der westlichen Serengeti – einem wenig besuchten, wildreichen Gebiet mit Büffelherden und Flusspferden.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Harmony Safari Camp (Silber) / Zawadi Safari Camp (Gold) / Safari View Luxury Camp (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 8: Serengeti → Karatu',
                        'description_de' => 'Letzte Morgen-Pirschfahrt in der Serengeti, dann Fahrt nach Karatu. Stopp an der Olduvai-Schlucht (Wiege der Menschheit). Abendessen in den kühlen Ngorongoro-Bergen.',
                        'meals'          => 'Frühstück, Mittagessen, Abendessen',
                        'accommodation'  => 'Karatu Villa (Silber) / Crater Forest Tented (Gold) / Ngorongoro Farm House (Platin)',
                    ],
                    [
                        'title_de'       => 'Tag 9: Karatu → Kilimanjaro Airport – Abreise',
                        'description_de' => 'Letztes Frühstück in den Ngorongoro-Bergen und Transfer zum Kilimanjaro Airport. Eine Safari, die zwei Gesichter Tansanias gezeigt hat – wilde Savanne und der mächtige See im Herzen Afrikas.',
                        'meals'          => 'Frühstück',
                        'accommodation'  => '',
                    ],
                ],
                'accommodations' => [
                    [
                        'name'           => 'Silber Paket',
                        'category'       => 'standard',
                        'price_per_person' => 0,
                        'min_pax'        => 2,
                        'max_pax'        => 6,
                        'room_type'      => 'Standard-Zimmer / Tented Camp',
                        'description_de' => 'Tulia Boutique Hotel (Arusha) · Karatu Villa · Harmony Safari Camp (Serengeti) · Speke Bay Lodge (Lake Victoria)',
                    ],
                    [
                        'name'           => 'Gold Paket',
                        'category'       => 'deluxe',
                        'price_per_person' => 650,
                        'min_pax'        => 2,
                        'max_pax'        => 6,
                        'room_type'      => 'Deluxe-Zimmer / Luxury Tent',
                        'description_de' => 'Under the Shade (Arusha) · Crater Forest Tented · Zawadi Safari Camp (Serengeti) · Into Serenity Lodge (Lake Victoria)',
                    ],
                    [
                        'name'           => 'Platin Paket',
                        'category'       => 'luxury',
                        'price_per_person' => 1500,
                        'min_pax'        => 2,
                        'max_pax'        => 4,
                        'room_type'      => 'Luxus-Suite / Luxus-Lodge',
                        'description_de' => 'Moivaro Coffee Plantation (Arusha) · Ngorongoro Farm House · Safari View Luxury Camp (Serengeti) · Into the Serenity Lodge',
                    ],
                ],
                'faqs' => array_merge($this->commonFaqs, [
                    [
                        'question_de' => 'Was kann man am Lake Victoria unternehmen?',
                        'answer_de'   => 'Am Lake Victoria können Sie Fischerboote beobachten, Bootsausflüge auf dem See unternehmen, die Bismarck-Felsen besichtigen, Nilkrokodile und Nilpferde beobachten sowie das lokale Leben der Fischergemeinschaften kennenlernen.',
                    ],
                ]),
            ],
        ];
    }
}
