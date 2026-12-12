<?php

namespace Database\Seeders;

use App\Models\PageVisit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class PageVisitSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            ['url' => '/', 'page_name' => 'Startseite', 'weight' => 30],
            ['url' => '/tansania-safaris', 'page_name' => 'Tansania Safaris', 'weight' => 20],
            ['url' => '/sansibar-touren', 'page_name' => 'Sansibar Touren', 'weight' => 18],
            ['url' => '/tour/ngorongoro-krater-tagesausflug', 'page_name' => 'Tour: Ngorongoro Krater', 'weight' => 12],
            ['url' => '/tour/6-tage-serengeti-ngorongoro-luxus-safari', 'page_name' => 'Tour: Serengeti Luxus Safari', 'weight' => 10],
            ['url' => '/tour/sansibar-mnemba-schnorcheln', 'page_name' => 'Tour: Mnemba Schnorcheln', 'weight' => 8],
            ['url' => '/kontakt', 'page_name' => 'Kontakt', 'weight' => 7],
            ['url' => '/ueber-uns', 'page_name' => 'Über Uns', 'weight' => 5],
            ['url' => '/tansania-safaris/tagesausfluege', 'page_name' => 'Tagesausflüge', 'weight' => 6],
            ['url' => '/tansania-safaris/mehrtaegige-safaris', 'page_name' => 'Mehrtägige Safaris', 'weight' => 5],
            ['url' => '/buchen/ngorongoro-krater-tagesausflug', 'page_name' => 'Buchung: Ngorongoro', 'weight' => 4],
            ['url' => '/tour/10-tage-tansania-sansibar-kombi', 'page_name' => 'Tour: Tansania Kombi', 'weight' => 7],
        ];

        $devices = ['desktop' => 55, 'mobile' => 38, 'tablet' => 7];
        $browsers = ['Chrome', 'Firefox', 'Safari', 'Edge', 'Safari'];
        $referers = [
            'https://www.google.de', 'https://www.google.de', 'https://www.google.de',
            'https://www.google.com', 'https://www.bing.com',
            'https://www.facebook.com', 'https://www.instagram.com',
            '', '', '',
        ];

        $records = [];
        $now = Carbon::now();

        // Generate 90 days of data with increasing trend
        for ($daysAgo = 89; $daysAgo >= 0; $daysAgo--) {
            $date = $now->copy()->subDays($daysAgo);

            // Traffic pattern: weekdays higher, weekends slightly lower
            $dayOfWeek = $date->dayOfWeek;
            $isWeekend = in_array($dayOfWeek, [0, 6]);

            // Base visits with slight upward trend and seasonal variation
            $base = 40 + (89 - $daysAgo) * 0.5; // growth trend
            if ($isWeekend) $base *= 0.75;

            // Random variation ±20%
            $dailyVisits = (int) ($base * (0.8 + rand(0, 40) / 100));

            $sessions = [];

            for ($i = 0; $i < $dailyVisits; $i++) {
                // Random hour weighted toward business hours
                $hourWeights = [0,0,0,0,0,0,1,2,4,6,7,8,7,6,7,8,7,6,5,4,3,2,1,0];
                $hour = $this->weightedRandom($hourWeights);
                $minute = rand(0, 59);
                $second = rand(0, 59);

                $visitTime = $date->copy()->setTime($hour, $minute, $second);

                // Pick a page by weight
                $page = $this->weightedChoice($pages);
                $sessionId = 'sess_' . md5(rand() . $i . $daysAgo);
                $isNew = !in_array($sessionId, $sessions);
                if ($isNew) $sessions[] = $sessionId;

                // Device
                $device = $this->weightedChoice(
                    array_map(fn($k, $v) => ['device' => $k, 'weight' => $v], array_keys($devices), $devices)
                )['device'];

                $records[] = [
                    'url'        => $page['url'],
                    'page_name'  => $page['page_name'],
                    'ip_address' => rand(1, 254) . '.' . rand(1, 254) . '.' . rand(1, 254) . '.' . rand(1, 254),
                    'user_agent' => 'Mozilla/5.0 (compatible; Demo Browser)',
                    'referer'    => $referers[array_rand($referers)],
                    'session_id' => $sessionId,
                    'device'     => $device,
                    'browser'    => $browsers[array_rand($browsers)],
                    'is_unique'  => $isNew,
                    'is_bot'     => false,
                    'visited_at' => $visitTime->toDateTimeString(),
                ];

                // Chunk insert every 500 records for performance
                if (count($records) >= 500) {
                    PageVisit::insert($records);
                    $records = [];
                }
            }
        }

        if (!empty($records)) {
            PageVisit::insert($records);
        }
    }

    private function weightedRandom(array $weights): int
    {
        $total = array_sum($weights);
        if ($total === 0) return 0;
        $rand = rand(1, $total);
        $cumulative = 0;
        foreach ($weights as $i => $weight) {
            $cumulative += $weight;
            if ($rand <= $cumulative) return $i;
        }
        return count($weights) - 1;
    }

    private function weightedChoice(array $items): array
    {
        $total = array_sum(array_column($items, 'weight'));
        $rand = rand(1, max(1, $total));
        $cumulative = 0;
        foreach ($items as $item) {
            $cumulative += $item['weight'];
            if ($rand <= $cumulative) return $item;
        }
        return $items[array_key_last($items)];
    }
}
