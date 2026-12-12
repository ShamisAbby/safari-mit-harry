<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use App\Models\TourAccommodation;
use App\Models\TourCategory;
use App\Models\TourExclusion;
use App\Models\TourFaq;
use App\Models\TourGallery;
use App\Models\TourInclusion;
use App\Models\TourItinerary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TourAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Tour::with('category')->latest();

        if ($request->filled('search')) {
            $query->where('title_de', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $tours = $query->paginate(15);
        $categories = TourCategory::all();

        return view('admin.tours.index', compact('tours', 'categories'));
    }

    public function create()
    {
        $categories = TourCategory::where('is_active', true)->get();
        return view('admin.tours.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateTour($request);

        $slug = Str::slug($validated['title_de']);
        $originalSlug = $slug;
        $counter = 1;
        while (Tour::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }
        $validated['slug'] = $slug;

        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')->store('tours', 'public');
        }

        $tour = Tour::create($validated);

        $this->syncRelations($request, $tour);

        // Save gallery images uploaded at creation time
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $idx => $image) {
                $path = $image->store('tours/gallery', 'public');
                TourGallery::create([
                    'tour_id'    => $tour->id,
                    'image'      => $path,
                    'caption'    => '',
                    'sort_order' => $idx,
                ]);
            }
        }

        return redirect()->route('admin.tours.edit', $tour)->with('success', 'Tour created successfully!');
    }

    public function show(Tour $tour)
    {
        return redirect()->route('admin.tours.edit', $tour);
    }

    public function edit(Tour $tour)
    {
        $categories = TourCategory::where('is_active', true)->get();
        $tour->load('galleries', 'inclusions', 'exclusions', 'itineraries', 'faqs', 'accommodations');

        return view('admin.tours.edit', compact('tour', 'categories'));
    }

    public function update(Request $request, Tour $tour)
    {
        $validated = $this->validateTour($request, $tour->id);

        if ($request->hasFile('featured_image')) {
            if ($tour->featured_image) {
                Storage::disk('public')->delete($tour->featured_image);
            }
            $validated['featured_image'] = $request->file('featured_image')->store('tours', 'public');
        }

        $tour->update($validated);
        $this->syncRelations($request, $tour);

        // Append any new gallery images uploaded via the main form
        if ($request->hasFile('gallery_images')) {
            $nextOrder = $tour->galleries()->max('sort_order') + 1;
            foreach ($request->file('gallery_images') as $idx => $image) {
                $path = $image->store('tours/gallery', 'public');
                TourGallery::create([
                    'tour_id'    => $tour->id,
                    'image'      => $path,
                    'caption'    => '',
                    'sort_order' => $nextOrder + $idx,
                ]);
            }
        }

        // Handle individual gallery deletions submitted via the main form
        if ($request->has('delete_gallery_ids')) {
            foreach ((array) $request->delete_gallery_ids as $gid) {
                $gallery = TourGallery::where('tour_id', $tour->id)->find($gid);
                if ($gallery) {
                    Storage::disk('public')->delete($gallery->image);
                    $gallery->delete();
                }
            }
        }

        return redirect()->route('admin.tours.edit', $tour)->with('success', 'Tour updated successfully!');
    }

    public function destroy(Tour $tour)
    {
        // Delete gallery images from storage
        foreach ($tour->galleries as $gallery) {
            Storage::disk('public')->delete($gallery->image);
        }

        if ($tour->featured_image) {
            Storage::disk('public')->delete($tour->featured_image);
        }

        // Delete all child relations before the tour (foreign key constraints)
        $tour->galleries()->delete();
        $tour->inclusions()->delete();
        $tour->exclusions()->delete();
        $tour->itineraries()->delete();
        $tour->faqs()->delete();
        $tour->accommodations()->delete();
        $tour->reviews()->delete();
        $tour->bookings()->delete();
        // Enquiries & wishlists if they exist
        \App\Models\Enquiry::where('tour_id', $tour->id)->delete();
        \DB::table('wishlists')->where('tour_id', $tour->id)->delete();

        $tour->delete();

        return redirect()->route('admin.tours.index')->with('success', 'Tour deleted successfully!');
    }

    public function uploadGallery(Request $request, Tour $tour)
    {
        $request->validate(['images.*' => 'required|image|max:5120']);

        foreach ($request->file('images', []) as $image) {
            $path = $image->store('tours/gallery', 'public');
            TourGallery::create([
                'tour_id' => $tour->id,
                'image' => $path,
                'caption' => $request->caption ?? '',
            ]);
        }

        return back()->with('success', 'Gallery images uploaded!');
    }

    public function deleteGallery(Tour $tour, TourGallery $gallery)
    {
        Storage::disk('public')->delete($gallery->image);
        $gallery->delete();

        return back()->with('success', 'Image deleted!');
    }

    public function toggleFeatured(Request $request, Tour $tour)
    {
        if ($request->isMethod('POST')) {
            $tour->update(['is_featured' => !$tour->is_featured]);
            $label = $tour->is_featured ? 'featured' : 'unfeatured';
            return redirect()->route('admin.tours.index')->with('success', "\"{$tour->title_de}\" is now {$label}.");
        }
        return redirect()->route('admin.tours.index');
    }

    public function toggleActive(Request $request, Tour $tour)
    {
        if ($request->isMethod('POST')) {
            $tour->update(['is_active' => !$tour->is_active]);
            $label = $tour->is_active ? 'active' : 'inactive';
            return redirect()->route('admin.tours.index')->with('success', "\"{$tour->title_de}\" is now {$label}.");
        }
        return redirect()->route('admin.tours.index');
    }

    private function validateTour(Request $request, ?int $excludeId = null): array
    {
        return $request->validate([
            'category_id' => 'required|exists:tour_categories,id',
            'title' => 'nullable|string|max:255',
            'title_de' => 'required|string|max:255',
            'overview' => 'nullable|string',
            'overview_de' => 'nullable|string',
            'duration' => 'nullable|string|max:100',
            'duration_de' => 'nullable|string|max:100',
            'location' => 'nullable|string|max:255',
            'location_de' => 'nullable|string|max:255',
            'featured_image'      => 'nullable|image|max:8192',
            'gallery_images'      => 'nullable|array|max:30',
            'gallery_images.*'    => 'image|max:8192',
            'delete_gallery_ids'  => 'nullable|array',
            'delete_gallery_ids.*'=> 'integer',
            'video_url'           => 'nullable|url|max:500',
            'min_pax' => 'required|integer|min:1',
            'max_pax' => 'required|integer|min:1',
            // Nullable on purpose: "not set yet" is a valid, honest state and
            // makes the frontend stay silent about the guide language.
            'guide_language' => 'nullable|in:de,en,de_en',
            'tour_type' => 'nullable|in:private,shared',
            'adult_price' => 'required|numeric|min:0',
            'child_price' => 'required|numeric|min:0',
            'currency' => 'required|string|max:3',
            'highlights' => 'nullable|string',
            'tour_map_url' => 'nullable|url|max:500',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'price_hidden' => 'boolean',
            'sort_order' => 'integer|min:0',
            'seo_title' => 'nullable|string|max:255',
            'seo_title_de' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:500',
            'seo_description_de' => 'nullable|string|max:500',
            'seo_keywords' => 'nullable|string|max:500',
        ]);
    }

    private function syncRelations(Request $request, Tour $tour): void
    {
        // Inclusions
        if ($request->has('inclusions')) {
            $tour->inclusions()->delete();
            foreach ($request->inclusions as $item) {
                if (!empty($item['item_de'])) {
                    TourInclusion::create(['tour_id' => $tour->id, 'item' => $item['item'] ?? $item['item_de'], 'item_de' => $item['item_de']]);
                }
            }
        }

        // Exclusions
        if ($request->has('exclusions')) {
            $tour->exclusions()->delete();
            foreach ($request->exclusions as $item) {
                if (!empty($item['item_de'])) {
                    TourExclusion::create(['tour_id' => $tour->id, 'item' => $item['item'] ?? $item['item_de'], 'item_de' => $item['item_de']]);
                }
            }
        }

        // Itineraries
        if ($request->has('itineraries')) {
            $tour->itineraries()->delete();
            foreach ($request->itineraries as $day => $item) {
                if (!empty($item['title_de'])) {
                    TourItinerary::create([
                        'tour_id' => $tour->id,
                        'day_number' => $day + 1,
                        'title' => $item['title'] ?? $item['title_de'],
                        'title_de' => $item['title_de'],
                        'description' => $item['description'] ?? $item['description_de'] ?? '',
                        'description_de' => $item['description_de'] ?? '',
                        'meals' => $item['meals'] ?? '',
                        'accommodation' => $item['accommodation'] ?? '',
                    ]);
                }
            }
        }

        // FAQs
        if ($request->has('faqs')) {
            $tour->faqs()->delete();
            foreach ($request->faqs as $idx => $item) {
                if (!empty($item['question_de'])) {
                    TourFaq::create([
                        'tour_id' => $tour->id,
                        'question' => $item['question'] ?? $item['question_de'],
                        'question_de' => $item['question_de'],
                        'answer' => $item['answer'] ?? $item['answer_de'] ?? '',
                        'answer_de' => $item['answer_de'] ?? '',
                        'sort_order' => $idx,
                    ]);
                }
            }
        }

        // Accommodations
        if ($request->has('accommodations')) {
            $tour->accommodations()->delete();
            foreach ($request->accommodations as $item) {
                if (!empty($item['name'])) {
                    $accData = [
                        'tour_id' => $tour->id,
                        'name' => $item['name'],
                        'min_pax' => $item['min_pax'] ?? 1,
                        'max_pax' => $item['max_pax'] ?? 20,
                        'price_per_person' => $item['price_per_person'] ?? 0,
                        'room_type' => $item['room_type'] ?? '',
                        'description' => $item['description'] ?? '',
                        'description_de' => $item['description_de'] ?? '',
                        'category' => $item['category'] ?? 'standard',
                    ];

                    if (!empty($item['image']) && $item['image'] instanceof \Illuminate\Http\UploadedFile) {
                        $accData['image'] = $item['image']->store('accommodations', 'public');
                    }

                    TourAccommodation::create($accData);
                }
            }
        }
    }
}
