<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use App\Models\Review;
use App\Models\Setting;
use App\Models\Tour;
use App\Models\TourAccommodation;
use App\Models\TourCategory;
use App\Models\TourExclusion;
use App\Models\TourFaq;
use App\Models\TourInclusion;
use App\Models\TourItinerary;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedRolesAndPermissions();
        $this->seedUsers();
        $this->seedSettings();
        $this->seedCategories();
        $this->seedTours();
        $this->seedReviews();
        $this->seedBookings();
        $this->seedNewsletterSubscribers();
        $this->seedContactMessages();
        $this->call(TourPackages15Seeder::class);
    }

    private function seedRolesAndPermissions(): void
    {
        $permissions = [
            'manage-tours', 'manage-categories', 'manage-bookings', 'manage-reviews',
            'manage-users', 'manage-settings', 'manage-media', 'manage-seo',
            'manage-blog', 'view-analytics', 'manage-newsletter',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        $roles = [
            'super-admin' => $permissions,
            'admin' => $permissions,
            'editor' => ['manage-tours', 'manage-categories', 'manage-blog', 'manage-media'],
            'tour-manager' => ['manage-tours', 'manage-categories', 'manage-reviews'],
            'booking-manager' => ['manage-bookings', 'view-analytics'],
            'seo-manager' => ['manage-seo', 'manage-blog'],
        ];

        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
            $role->syncPermissions($rolePermissions);
        }
    }

    private function seedUsers(): void
    {
        $superAdmin = User::firstOrCreate(
            ['email' => 'admin@safari-mit-harry.de'],
            [
                'name' => 'Harry Safari',
                'password' => Hash::make(env('SEED_ADMIN_PASSWORD', \Illuminate\Support\Str::random(24))),
                'phone' => '+255700000000',
                'is_active' => true,
            ]
        );
        $superAdmin->assignRole('super-admin');

        $editor = User::firstOrCreate(
            ['email' => 'editor@safari-mit-harry.de'],
            [
                'name' => 'Safari Editor',
                'password' => Hash::make(env('SEED_EDITOR_PASSWORD', \Illuminate\Support\Str::random(24))),
                'is_active' => true,
            ]
        );
        $editor->assignRole('editor');
    }

    private function seedSettings(): void
    {
        $settings = [
            ['key' => 'site_name', 'value' => 'Safari Mit Harry', 'group' => 'general'],
            ['key' => 'site_tagline', 'value' => 'Ihr Traumurlaub in Tansania & Sansibar', 'group' => 'general'],
            ['key' => 'contact_email', 'value' => 'info@safari-mit-harry.de', 'group' => 'general'],
            ['key' => 'contact_phone', 'value' => '+255 700 000 000', 'group' => 'general'],
            ['key' => 'whatsapp_number', 'value' => '+255700000000', 'group' => 'general'],
            ['key' => 'contact_address', 'value' => 'Arusha, Tansania', 'group' => 'general'],
            ['key' => 'currency', 'value' => 'USD', 'group' => 'general'],
            ['key' => 'currency_symbol', 'value' => '$', 'group' => 'general'],
            ['key' => 'facebook_url', 'value' => 'https://facebook.com/safarimitharry', 'group' => 'social'],
            ['key' => 'instagram_url', 'value' => 'https://instagram.com/safarimitharry', 'group' => 'social'],
            ['key' => 'tiktok_url', 'value' => 'https://tiktok.com/@safarimitharry', 'group' => 'social'],
            ['key' => 'youtube_url', 'value' => '', 'group' => 'social'],
            ['key' => 'seo_title', 'value' => 'Safari Mit Harry | Luxus Tansania Safari & Sansibar Touren', 'group' => 'seo'],
            ['key' => 'seo_description', 'value' => 'Erleben Sie die Magie Afrikas mit Safari Mit Harry. Luxus Safaris in der Serengeti, Ngorongoro und traumhafte Sansibar Touren.', 'group' => 'seo'],
            ['key' => 'seo_keywords', 'value' => 'Tansania Safari, Sansibar Urlaub, Serengeti Safari, Ngorongoro, Afrika Luxus Safari', 'group' => 'seo'],
            ['key' => 'hero_title', 'value' => 'Entdecken Sie das Herz Afrikas', 'group' => 'homepage'],
            ['key' => 'hero_subtitle', 'value' => 'Unvergessliche Safaris in Tansania & traumhafte Sansibar-Abenteuer', 'group' => 'homepage'],
            // Homepage counters are DERIVED, not seeded:
            //   tours   -> live count of active tours
            //   years   -> current year minus `company_founded`
            //   reviews -> imported Google reviews + `tripadvisor_count`
            // The old seeded values (150 tours, 5000 guests, 15 years, 30
            // countries) were invented and were being shown to visitors as fact.
            ['key' => 'company_founded', 'value' => '2017', 'group' => 'general'],
        ];

        foreach ($settings as $setting) {
            Setting::firstOrCreate(['key' => $setting['key']], $setting);
        }
    }

    private function seedCategories(): void
    {
        $categories = [
            ['name' => 'Day Trips', 'name_de' => 'Tagesausflüge', 'slug' => 'tagesausfluege', 'type' => 'safari', 'icon' => 'jeep', 'sort_order' => 1],
            ['name' => 'Multi-Day Safaris', 'name_de' => 'Mehrtägige Safaris', 'slug' => 'mehrtaegige-safaris', 'type' => 'safari', 'icon' => 'tent', 'sort_order' => 2],
            ['name' => 'Zanzibar Tours', 'name_de' => 'Sansibar Touren', 'slug' => 'sansibar-touren', 'type' => 'zanzibar', 'icon' => 'beach', 'sort_order' => 3],
        ];

        foreach ($categories as $cat) {
            TourCategory::firstOrCreate(['slug' => $cat['slug']], $cat);
        }
    }

    private function seedTours(): void
    {
        $dayTrips = TourCategory::where('slug', 'tagesausfluege')->first();
        $multiDay = TourCategory::where('slug', 'mehrtaegige-safaris')->first();
        $zanzibar = TourCategory::where('slug', 'sansibar-touren')->first();

        $tours = [
            [
                'data' => [
                    'category_id' => $dayTrips->id,
                    'title' => 'Ngorongoro Crater Day Trip',
                    'title_de' => 'Ngorongoro Krater Tagesausflug',
                    'slug' => 'ngorongoro-krater-tagesausflug',
                    'overview_de' => 'Entdecken Sie den größten intakten Vulkankrater der Welt, Heimat von über 25.000 Tieren einschließlich des gefährdeten Schwarzen Nashorns. Der Ngorongoro-Krater ist ein UNESCO-Weltkulturerbe und eines der spektakulärsten Naturwunder Afrikas.',
                    'duration' => '1 Day', 'duration_de' => '1 Tag',
                    'location' => 'Ngorongoro, Tanzania', 'location_de' => 'Ngorongoro, Tansania',
                    'adult_price' => 280, 'child_price' => 180, 'min_pax' => 2, 'max_pax' => 8,
                    'is_featured' => true, 'rating' => 4.9, 'review_count' => 47,
                    'seo_title_de' => 'Ngorongoro Krater Tagesausflug | Safari Mit Harry',
                    'seo_description_de' => 'Erleben Sie den Ngorongoro Krater auf einem unvergesslichen Tagesausflug. Beobachten Sie die Big Five in ihrem natürlichen Lebensraum.',
                ],
                'inclusions' => [
                    'Pirschfahrt im Geländewagen', 'Professioneller Reiseleiter', 'Mittagessen Picknick-Box',
                    'Parkeintrittskarten', 'Mineralwasser', 'Hotelabholung und -rücktransfer',
                ],
                'exclusions' => ['Alkoholische Getränke', 'Persönliche Reiseversicherung', 'Trinkgeld', 'Souvenirs'],
                'faqs' => [
                    ['question_de' => 'Welche Tiere werde ich sehen?', 'answer_de' => 'Die Big Five (Löwe, Leopard, Elefant, Büffel, Nashorn) sowie Zebras, Gnus, Flusspferde und Hunderte von Vogelarten.'],
                    ['question_de' => 'Was soll ich anziehen?', 'answer_de' => 'Bequeme, neutral farbige Kleidung und feste Schuhe. Bringen Sie eine leichte Jacke für den Morgen mit.'],
                ],
            ],
            [
                'data' => [
                    'category_id' => $dayTrips->id,
                    'title' => 'Lake Manyara Day Safari',
                    'title_de' => 'Lake Manyara Tages-Safari',
                    'slug' => 'lake-manyara-tages-safari',
                    'overview_de' => 'Erkunden Sie den atemberaubenden Lake Manyara Nationalpark, berühmt für seine baumkletternden Löwen und riesigen Flamingoschwärme.',
                    'duration' => '1 Day', 'duration_de' => '1 Tag',
                    'location' => 'Lake Manyara, Tanzania', 'location_de' => 'Lake Manyara, Tansania',
                    'adult_price' => 220, 'child_price' => 140, 'min_pax' => 2, 'max_pax' => 8,
                    'is_featured' => false, 'rating' => 4.7, 'review_count' => 31,
                ],
                'inclusions' => ['Ganztägige Pirschfahrt', 'Professioneller Reiseleiter', 'Lunchpaket', 'Parkgebühren', 'Hoteltransfers'],
                'exclusions' => ['Getränke', 'Trinkgeld', 'Versicherung'],
                'faqs' => [],
            ],
            [
                'data' => [
                    'category_id' => $multiDay->id,
                    'title' => '6 Days Serengeti & Ngorongoro Luxury Safari',
                    'title_de' => '6 Tage Serengeti & Ngorongoro Luxus-Safari',
                    'slug' => '6-tage-serengeti-ngorongoro-luxus-safari',
                    'overview_de' => 'Das ultimative Tansania-Safaris-Erlebnis vereint die ikonischen Serengeti-Ebenen und den atemberaubenden Ngorongoro-Krater. Diese sorgfältig geplante 6-Tage-Safari bietet Ihnen die Möglichkeit, die atemberaubende Wildnis Tansanias in höchstem Luxus zu erleben.',
                    'duration' => '6 Days / 5 Nights', 'duration_de' => '6 Tage / 5 Nächte',
                    'location' => 'Serengeti & Ngorongoro, Tanzania', 'location_de' => 'Serengeti & Ngorongoro, Tansania',
                    'adult_price' => 2800, 'child_price' => 1800, 'min_pax' => 2, 'max_pax' => 6,
                    'is_featured' => true, 'rating' => 5.0, 'review_count' => 89,
                ],
                'inclusions' => [
                    'Alle Unterkünfte (Luxus-Lodges)', 'Alle Mahlzeiten (Vollpension)',
                    'Pirschfahrten im 4x4 Land Cruiser', 'Erfahrener deutschsprachiger Reiseleiter',
                    'Alle Park- und Naturschutzgebühren', 'Flughafentransfers',
                    'Fliegende Ärzte Notfallabdeckung', 'Fernglas', 'Sundowner-Getränke',
                ],
                'exclusions' => [
                    'Internationale Flüge', 'Visagebühren', 'Persönliche Reiseversicherung',
                    'Optionale Aktivitäten (Ballonsafari)', 'Trinkgeld',
                ],
                'itineraries' => [
                    ['day_number' => 1, 'title_de' => 'Ankunft in Arusha', 'description_de' => 'Willkommen in Tansania! Unser Vertreter empfängt Sie am Kilimanjaro International Airport und bringt Sie zu Ihrer Luxus-Lodge in Arusha.', 'meals' => 'Abendessen', 'accommodation' => 'Arusha Coffee Lodge'],
                    ['day_number' => 2, 'title_de' => 'Tarangire Nationalpark', 'description_de' => 'Nach dem Frühstück fahren Sie zum Tarangire Nationalpark, berühmt für seine riesigen Elefantenherden und uralten Baobab-Bäume.', 'meals' => 'Frühstück, Mittagessen, Abendessen', 'accommodation' => 'Tarangire Treetops'],
                    ['day_number' => 3, 'title_de' => 'Serengeti Nationalpark', 'description_de' => 'Fahren Sie durch die atemberaubende Landschaft zur Serengeti. Die Serengeti ist Heimat der Großen Migration mit über 1,5 Millionen Gnus.', 'meals' => 'Frühstück, Mittagessen, Abendessen', 'accommodation' => 'Four Seasons Safari Lodge'],
                    ['day_number' => 4, 'title_de' => 'Ganztägige Serengeti-Safari', 'description_de' => 'Verbringen Sie einen vollen Tag in der Serengeti. Optional: Heißluftballonfahrt über die Serengeti bei Sonnenaufgang!', 'meals' => 'Frühstück, Mittagessen, Abendessen', 'accommodation' => 'Four Seasons Safari Lodge'],
                    ['day_number' => 5, 'title_de' => 'Ngorongoro Krater', 'description_de' => 'Steigen Sie hinab in den prächtigen Ngorongoro-Krater. Der Krater ist 260 km² groß und beherbergt über 25.000 Tiere, einschließlich des seltenen Schwarzen Nashorns.', 'meals' => 'Frühstück, Mittagessen, Abendessen', 'accommodation' => 'Ngorongoro Serena Lodge'],
                    ['day_number' => 6, 'title_de' => 'Rückkehr & Abreise', 'description_de' => 'Nach dem Frühstück Transfer nach Arusha zum Flughafen. Auf Wiedersehen und gute Reise!', 'meals' => 'Frühstück', 'accommodation' => ''],
                ],
                'faqs' => [
                    ['question_de' => 'Wann ist die beste Reisezeit?', 'answer_de' => 'Tansania ist das ganze Jahr über großartig. Juni-Oktober ist die Trockenzeit. Januar-März bietet die Kalbungszeit der Großen Migration.'],
                    ['question_de' => 'Ist die Safari für Kinder geeignet?', 'answer_de' => 'Ja, Kinder ab 5 Jahren sind herzlich willkommen. Wir bieten kinderfreundliche Aktivitäten.'],
                ],
                'accommodations' => [
                    ['name' => 'Standard Lodge', 'category' => 'standard', 'price_per_person' => 0, 'min_pax' => 2, 'max_pax' => 8, 'room_type' => 'Zelt-Zimmer', 'description_de' => 'Komfortable Zeltunterkünfte in den Nationalparks'],
                    ['name' => 'Deluxe Lodge', 'category' => 'deluxe', 'price_per_person' => 500, 'min_pax' => 2, 'max_pax' => 6, 'room_type' => 'Deluxe Zimmer', 'description_de' => 'Premium-Lodges mit gehobener Ausstattung'],
                    ['name' => 'Luxus Camp', 'category' => 'luxury', 'price_per_person' => 1200, 'min_pax' => 2, 'max_pax' => 4, 'room_type' => 'Luxus Suite', 'description_de' => 'Ultra-Luxus-Camps mit außergewöhnlichem Service'],
                ],
            ],
            [
                'data' => [
                    'category_id' => $multiDay->id,
                    'title' => '10 Days Tanzania & Zanzibar Combo',
                    'title_de' => '10 Tage Tansania & Sansibar Kombi',
                    'slug' => '10-tage-tansania-sansibar-kombi',
                    'overview_de' => 'Die perfekte Kombination aus Tansanias Wildtier-Safari und Sansibars unberührten Stränden. Beginnen Sie mit einem epischen Safari-Erlebnis, gefolgt von entspannenden Tagen am türkisfarbenen Indischen Ozean.',
                    'duration' => '10 Days / 9 Nights', 'duration_de' => '10 Tage / 9 Nächte',
                    'location' => 'Tanzania & Zanzibar', 'location_de' => 'Tansania & Sansibar',
                    'adult_price' => 4200, 'child_price' => 2800, 'min_pax' => 2, 'max_pax' => 8,
                    'is_featured' => true, 'rating' => 4.8, 'review_count' => 63,
                ],
                'inclusions' => ['Safari-Pirschfahrten (6 Tage)', 'Strandurlaub in Sansibar (4 Tage)', 'Alle Unterkünfte', 'Inlandsflüge', 'Alle Transfers'],
                'exclusions' => ['Internationale Flüge', 'Visum', 'Persönliche Ausgaben', 'Trinkgeld'],
                'itineraries' => [
                    ['day_number' => 1, 'title_de' => 'Ankunft Arusha', 'description_de' => 'Willkommen in Tansania! Transfer zu Ihrer Lodge.', 'meals' => 'Abendessen', 'accommodation' => 'Arusha Lodge'],
                    ['day_number' => 2, 'title_de' => 'Serengeti', 'description_de' => 'Fahrt in die Serengeti mit Mittagspicknick.', 'meals' => 'Alle Mahlzeiten', 'accommodation' => 'Serengeti Lodge'],
                    ['day_number' => 3, 'title_de' => 'Ganztag Serengeti', 'description_de' => 'Ganztägige Pirschfahrten. Big Five Beobachtung!', 'meals' => 'Alle Mahlzeiten', 'accommodation' => 'Serengeti Lodge'],
                    ['day_number' => 4, 'title_de' => 'Ngorongoro', 'description_de' => 'Besuch des Ngorongoro-Kraters. UNESCO-Weltkulturerbe.', 'meals' => 'Alle Mahlzeiten', 'accommodation' => 'Ngorongoro Lodge'],
                    ['day_number' => 5, 'title_de' => 'Lake Manyara', 'description_de' => 'Pirschfahrt am Lake Manyara. Baumkletternde Löwen!', 'meals' => 'Alle Mahlzeiten', 'accommodation' => 'Lake Manyara Lodge'],
                    ['day_number' => 6, 'title_de' => 'Flug nach Sansibar', 'description_de' => 'Rückkehr nach Arusha und Flug nach Sansibar.', 'meals' => 'Frühstück, Abendessen', 'accommodation' => 'Zanzibar Beach Hotel'],
                    ['day_number' => 7, 'title_de' => 'Sansibar Strandtag', 'description_de' => 'Entspannen an den unberührten weißen Sandstränden Sansibars.', 'meals' => 'Frühstück', 'accommodation' => 'Zanzibar Beach Hotel'],
                    ['day_number' => 8, 'title_de' => 'Stone Town Rundgang', 'description_de' => 'UNESCO-Weltkulturerbe Stone Town Erkundung. Gewürzfarm-Tour.', 'meals' => 'Frühstück', 'accommodation' => 'Zanzibar Beach Hotel'],
                    ['day_number' => 9, 'title_de' => 'Schnorcheln Mnemba Atoll', 'description_de' => 'Schnorchelausflug zum Mnemba-Atoll. Sonnenuntergangs-Dhau-Kreuzfahrt.', 'meals' => 'Frühstück', 'accommodation' => 'Zanzibar Beach Hotel'],
                    ['day_number' => 10, 'title_de' => 'Abreise', 'description_de' => 'Transfer zum Flughafen Sansibar. Auf Wiedersehen!', 'meals' => 'Frühstück', 'accommodation' => ''],
                ],
                'faqs' => [],
                'accommodations' => [
                    ['name' => 'Standard Paket', 'category' => 'standard', 'price_per_person' => 0, 'min_pax' => 2, 'max_pax' => 8, 'room_type' => 'Standard Zimmer', 'description_de' => 'Komfortable Lodges'],
                    ['name' => 'Luxus Paket', 'category' => 'luxury', 'price_per_person' => 800, 'min_pax' => 2, 'max_pax' => 6, 'room_type' => 'Luxus Suite', 'description_de' => 'Premium 5-Sterne Hotels'],
                ],
            ],
            [
                'data' => [
                    'category_id' => $zanzibar->id,
                    'title' => 'Zanzibar Spice Tour & Stone Town',
                    'title_de' => 'Sansibar Gewürzfarm & Stone Town',
                    'slug' => 'sansibar-gewuerzfarm-stone-town',
                    'overview_de' => 'Erkunden Sie das historische Stone Town (UNESCO-Weltkulturerbe) und besuchen Sie eine traditionelle Gewürzfarm. Lernen Sie die Geschichte der Gewürzinseln kennen und probieren Sie tropische Früchte.',
                    'duration' => 'Half Day', 'duration_de' => 'Halber Tag',
                    'location' => 'Zanzibar', 'location_de' => 'Sansibar',
                    'adult_price' => 65, 'child_price' => 35, 'min_pax' => 1, 'max_pax' => 15,
                    'is_featured' => true, 'rating' => 4.7, 'review_count' => 112,
                ],
                'inclusions' => ['Hotelabholung', 'Professioneller Reiseleiter', 'Gewürzfarm Eintritt', 'Stone Town Rundgang', 'Tropische Früchte Verkostung', 'Wasser'],
                'exclusions' => ['Mittagessen', 'Trinkgeld'],
                'itineraries' => [], 'faqs' => [], 'accommodations' => [],
            ],
            [
                'data' => [
                    'category_id' => $zanzibar->id,
                    'title' => 'Zanzibar Mnemba Snorkeling Trip',
                    'title_de' => 'Sansibar Mnemba Schnorchel-Ausflug',
                    'slug' => 'sansibar-mnemba-schnorcheln',
                    'overview_de' => 'Erleben Sie die kristallklaren Gewässer des Mnemba-Atolls, eines der feinsten Schnorchel- und Tauchziele Ostafrikas mit über 600 Fischarten und lebendigen Korallenriffen.',
                    'duration' => 'Full Day', 'duration_de' => 'Ganzer Tag',
                    'location' => 'Zanzibar - Mnemba Atoll', 'location_de' => 'Sansibar - Mnemba Atoll',
                    'adult_price' => 95, 'child_price' => 55, 'min_pax' => 2, 'max_pax' => 12,
                    'is_featured' => true, 'rating' => 4.9, 'review_count' => 78,
                ],
                'inclusions' => ['Boottransfer', 'Schnorchelausrüstung', 'Reiseleiter', 'Mittagessen am Strand', 'Getränke', 'Hoteltransfers'],
                'exclusions' => ['Alkoholische Getränke', 'Trinkgeld'],
                'itineraries' => [], 'faqs' => [], 'accommodations' => [],
            ],
            [
                'data' => [
                    'category_id' => $zanzibar->id,
                    'title' => 'Zanzibar Sunset Dhow Cruise',
                    'title_de' => 'Sansibar Sonnenuntergang Dhau-Kreuzfahrt',
                    'slug' => 'sansibar-sonnenuntergang-dhau-kreuzfahrt',
                    'overview_de' => 'Segeln Sie bei Sonnenuntergang auf einer traditionellen Sansibar-Dhau mit Cocktails und frischen Meeresfrüchten. Die perfekte romantische Erfahrung für Paare!',
                    'duration' => '2 Hours', 'duration_de' => '2 Stunden',
                    'location' => 'Zanzibar', 'location_de' => 'Sansibar',
                    'adult_price' => 45, 'child_price' => 25, 'min_pax' => 2, 'max_pax' => 20,
                    'is_featured' => false, 'rating' => 4.6, 'review_count' => 94,
                ],
                'inclusions' => ['Dhau-Segelkreuzfahrt', 'Cocktails & Erfrischungsgetränke', 'Meeresfrüchte-Snacks', 'Hoteltransfers'],
                'exclusions' => ['Zusätzliche alkoholische Getränke', 'Trinkgeld'],
                'itineraries' => [], 'faqs' => [], 'accommodations' => [],
            ],
        ];

        foreach ($tours as $tourEntry) {
            $tour = Tour::firstOrCreate(['slug' => $tourEntry['data']['slug']], $tourEntry['data']);

            foreach ($tourEntry['inclusions'] as $itemDe) {
                TourInclusion::firstOrCreate(['tour_id' => $tour->id, 'item_de' => $itemDe], ['tour_id' => $tour->id, 'item' => $itemDe, 'item_de' => $itemDe]);
            }
            foreach ($tourEntry['exclusions'] as $itemDe) {
                TourExclusion::firstOrCreate(['tour_id' => $tour->id, 'item_de' => $itemDe], ['tour_id' => $tour->id, 'item' => $itemDe, 'item_de' => $itemDe]);
            }
            foreach ($tourEntry['itineraries'] ?? [] as $item) {
                TourItinerary::firstOrCreate(['tour_id' => $tour->id, 'day_number' => $item['day_number']], array_merge(['tour_id' => $tour->id, 'title' => $item['title_de'], 'description' => $item['description_de']], $item));
            }
            foreach ($tourEntry['faqs'] ?? [] as $idx => $item) {
                TourFaq::firstOrCreate(['tour_id' => $tour->id, 'question_de' => $item['question_de']], array_merge(['tour_id' => $tour->id, 'question' => $item['question_de'], 'answer' => $item['answer_de'], 'sort_order' => $idx], $item));
            }
            foreach ($tourEntry['accommodations'] ?? [] as $item) {
                TourAccommodation::firstOrCreate(['tour_id' => $tour->id, 'name' => $item['name']], array_merge(['tour_id' => $tour->id, 'description' => $item['description_de'] ?? ''], $item));
            }
        }
    }

    private function seedReviews(): void
    {
        $tours = Tour::all();
        $reviewsData = [
            ['reviewer_name' => 'Klaus Müller', 'reviewer_country' => 'Deutschland', 'rating' => 5, 'title' => 'Unvergessliches Erlebnis!', 'content' => 'Unsere Safari mit Harry war absolut fantastisch! Der Reiseleiter war sehr professionell und hatte unglaubliches Wissen über die Tierwelt. Wir haben alle Big Five gesehen! Die Lodges waren luxuriös und das Essen war ausgezeichnet.', 'is_approved' => true, 'is_featured' => true],
            ['reviewer_name' => 'Maria Schmidt', 'reviewer_country' => 'Österreich', 'rating' => 5, 'title' => 'Traumreise erfüllt!', 'content' => 'Was für eine magische Reise! Der Ngorongoro-Krater hat mich sprachlos gemacht. Harry und sein Team kümmern sich wirklich um jeden Gast. Absolute Empfehlung!', 'is_approved' => true, 'is_featured' => true],
            ['reviewer_name' => 'Thomas Weber', 'reviewer_country' => 'Schweiz', 'rating' => 5, 'title' => 'Weltklasse Safari!', 'content' => 'Ich habe viele Safaris in Afrika gemacht, aber diese war die beste. Die Serengeti ist unglaublich und Harry ist der beste Guide, den ich je hatte.', 'is_approved' => true, 'is_featured' => true],
            ['reviewer_name' => 'Anna Bauer', 'reviewer_country' => 'Deutschland', 'rating' => 4, 'title' => 'Wunderschöne Erfahrung', 'content' => 'Tolle Tour, sehr gut organisiert. Sansibar war der perfekte Abschluss nach der Safari. Die Strände sind paradiesisch!', 'is_approved' => true, 'is_featured' => false],
            ['reviewer_name' => 'Peter Fischer', 'reviewer_country' => 'Deutschland', 'rating' => 5, 'title' => 'Einfach wow!', 'content' => 'Wir waren eine Familiengruppe mit Kindern und Harry hat für alle Bedürfnisse gesorgt. Sehr zu empfehlen für Familien!', 'is_approved' => true, 'is_featured' => true],
        ];

        foreach ($tours->take(4) as $tour) {
            foreach (array_slice($reviewsData, 0, 3) as $idx => $reviewData) {
                Review::firstOrCreate(
                    ['tour_id' => $tour->id, 'reviewer_email' => 'reviewer' . $idx . '_tour' . $tour->id . '@example.com'],
                    array_merge($reviewData, ['tour_id' => $tour->id, 'reviewer_email' => 'reviewer' . $idx . '_tour' . $tour->id . '@example.com'])
                );
            }
        }
    }

    private function seedBookings(): void
    {
        $tour = Tour::first();
        if (!$tour) return;

        for ($i = 1; $i <= 5; $i++) {
            Booking::firstOrCreate(
                ['booking_ref' => 'SMH-DEMO0' . $i],
                [
                    'booking_ref' => 'SMH-DEMO0' . $i,
                    'tour_id' => $tour->id,
                    'first_name' => 'Max',
                    'last_name' => 'Mustermann',
                    'email' => "gast{$i}@example.com",
                    'phone' => '+49123456789',
                    'nationality' => 'Deutsch',
                    'travel_date' => now()->addDays($i * 30)->toDateString(),
                    'adults' => 2,
                    'children' => 0,
                    'adult_price' => $tour->adult_price,
                    'child_price' => 0,
                    'accommodation_price' => 0,
                    'total_amount' => $tour->adult_price * 2,
                    'currency' => 'USD',
                    'status' => ['pending', 'confirmed', 'completed'][$i % 3],
                    'payment_status' => ['unpaid', 'paid', 'paid'][$i % 3],
                ]
            );
        }
    }

    private function seedNewsletterSubscribers(): void
    {
        $subscribers = [
            ['email' => 'hans@example.com', 'name' => 'Hans Reisender'],
            ['email' => 'erika@example.com', 'name' => 'Erika Musterfrau'],
            ['email' => 'wolf@example.com', 'name' => 'Wolfgang Safari'],
        ];

        foreach ($subscribers as $s) {
            NewsletterSubscriber::firstOrCreate(['email' => $s['email']], array_merge($s, ['is_active' => true, 'confirmed_at' => now()]));
        }
    }

    private function seedContactMessages(): void
    {
        ContactMessage::firstOrCreate(
            ['email' => 'anfrage@example.com'],
            [
                'name' => 'Petra Anfrage',
                'email' => 'anfrage@example.com',
                'phone' => '+49987654321',
                'subject' => 'Anfrage für Familien-Safari',
                'message' => 'Guten Tag, wir sind eine Familie mit 2 Kindern und interessieren uns für eine Safari in der Serengeti. Können Sie uns ein Angebot für Juni 2025 machen?',
                'is_read' => false,
            ]
        );
    }
}
