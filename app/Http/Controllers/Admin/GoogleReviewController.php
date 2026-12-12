<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GoogleReview;
use Illuminate\Http\Request;

class GoogleReviewController extends Controller
{
    public function index()
    {
        $reviews = GoogleReview::ordered()->paginate(25);

        $stats = [
            'total'   => GoogleReview::count(),
            'visible' => GoogleReview::visible()->count(),
            'google'  => GoogleReview::where('source', 'google')->count(),
            'average' => round((float) GoogleReview::visible()->avg('rating'), 1),
        ];

        return view('admin.google-reviews.index', compact('reviews', 'stats'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        GoogleReview::create($data);

        return back()->with('success', 'Review added.');
    }

    public function update(Request $request, GoogleReview $googleReview)
    {
        $googleReview->update($this->validated($request));

        return back()->with('success', 'Review updated.');
    }

    public function destroy(GoogleReview $googleReview)
    {
        $googleReview->delete();

        return back()->with('success', 'Review deleted.');
    }

    /** Quick show/hide toggle from the list. */
    public function toggleVisible(GoogleReview $googleReview)
    {
        $googleReview->update(['is_visible' => ! $googleReview->is_visible]);

        return back();
    }

    /** Quick feature toggle  featured reviews lead the homepage carousel. */
    public function toggleFeatured(GoogleReview $googleReview)
    {
        $googleReview->update(['is_featured' => ! $googleReview->is_featured]);

        return back();
    }

    /**
     * Bulk paste importer.
     *
     * Accepts one review per block, fields separated by a pipe:
     *   Name | Rating | Date (YYYY-MM-DD or blank) | Country (or blank) | Review text
     * Blank lines and malformed rows are skipped and reported back.
     */
    public function import(Request $request)
    {
        $request->validate([
            'bulk'   => ['required', 'string'],
            'source' => ['required', 'in:google,tripadvisor'],
        ]);

        $imported = 0;
        $skipped  = [];

        foreach (preg_split('/\R/', $request->bulk) as $i => $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }

            $parts = array_map('trim', explode('|', $line));
            if (count($parts) < 5) {
                $skipped[] = 'Line '.($i + 1).': needs 5 fields separated by "|"';
                continue;
            }

            [$name, $rating, $date, $country, $content] = array_pad($parts, 5, '');
            // Re-join any extra pipes back into the review text
            if (count($parts) > 5) {
                $content = implode(' | ', array_slice($parts, 4));
            }

            $rating = (int) $rating;
            if ($name === '' || $content === '' || $rating < 1 || $rating > 5) {
                $skipped[] = 'Line '.($i + 1).': name/text missing or rating not 1–5';
                continue;
            }

            GoogleReview::create([
                'source'         => $request->source,
                'author_name'    => $name,
                'author_country' => $country ?: null,
                'rating'         => $rating,
                'content'        => $content,
                'review_date'    => $this->parseDate($date),
                'is_visible'     => true,
            ]);
            $imported++;
        }

        $msg = $imported.' review(s) imported.';
        if ($skipped) {
            $msg .= ' Skipped: '.implode('; ', array_slice($skipped, 0, 5));
            if (count($skipped) > 5) {
                $msg .= ' (+'.(count($skipped) - 5).' more)';
            }
        }

        return back()->with($imported ? 'success' : 'error', $msg);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'source'         => ['required', 'in:google,tripadvisor'],
            'author_name'    => ['required', 'string', 'max:120'],
            'author_country' => ['nullable', 'string', 'max:80'],
            'author_photo'   => ['nullable', 'string', 'max:500'],
            'rating'         => ['required', 'integer', 'min:1', 'max:5'],
            'content'        => ['required', 'string'],
            'review_date'    => ['nullable', 'date'],
            'review_url'     => ['nullable', 'string', 'max:500'],
            'is_visible'     => ['nullable', 'boolean'],
            'is_featured'    => ['nullable', 'boolean'],
            'sort_order'     => ['nullable', 'integer'],
        ]) + [
            'is_visible'  => (bool) $request->boolean('is_visible'),
            'is_featured' => (bool) $request->boolean('is_featured'),
        ];
    }

    private function parseDate(string $date): ?string
    {
        $date = trim($date);
        if ($date === '') {
            return null;
        }

        try {
            return \Carbon\Carbon::parse($date)->toDateString();
        } catch (\Throwable) {
            return null;
        }
    }
}
