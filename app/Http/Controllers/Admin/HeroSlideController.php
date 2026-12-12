<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeroSlideController extends Controller
{
    public function index()
    {
        $slides = HeroSlide::orderBy('sort_order')->orderBy('id')->get();
        return view('admin.hero-slides.index', compact('slides'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'image_file' => 'nullable|image|max:8192',
            'image_url'  => 'nullable|url|max:500',
            'title'      => 'nullable|string|max:255',
            'subtitle'   => 'nullable|string|max:255',
        ]);

        $image = null;

        if ($request->hasFile('image_file')) {
            $image = $request->file('image_file')->store('hero-slides', 'public');
        } elseif ($request->filled('image_url')) {
            $image = $request->input('image_url');
        }

        if (!$image) {
            return back()->withErrors(['image' => 'Please provide an image file or URL.']);
        }

        $maxOrder = HeroSlide::max('sort_order') ?? 0;

        HeroSlide::create([
            'image'      => $image,
            'title'      => $request->input('title'),
            'subtitle'   => $request->input('subtitle'),
            'sort_order' => $maxOrder + 1,
            'is_active'  => true,
        ]);

        return back()->with('success', 'Slide added successfully!');
    }

    public function update(Request $request, HeroSlide $heroSlide)
    {
        $request->validate([
            'image_file' => 'nullable|image|max:8192',
            'image_url'  => 'nullable|url|max:500',
            'title'      => 'nullable|string|max:255',
            'subtitle'   => 'nullable|string|max:255',
        ]);

        $data = [
            'title'    => $request->input('title'),
            'subtitle' => $request->input('subtitle'),
        ];

        if ($request->hasFile('image_file')) {
            // Delete old local file
            if (!str_starts_with($heroSlide->image, 'http')) {
                Storage::disk('public')->delete($heroSlide->image);
            }
            $data['image'] = $request->file('image_file')->store('hero-slides', 'public');
        } elseif ($request->filled('image_url')) {
            if (!str_starts_with($heroSlide->image, 'http')) {
                Storage::disk('public')->delete($heroSlide->image);
            }
            $data['image'] = $request->input('image_url');
        }

        $heroSlide->update($data);
        return back()->with('success', 'Slide updated!');
    }

    public function destroy(HeroSlide $heroSlide)
    {
        if (!str_starts_with($heroSlide->image, 'http')) {
            Storage::disk('public')->delete($heroSlide->image);
        }
        $heroSlide->delete();
        return back()->with('success', 'Slide removed.');
    }

    public function toggleActive(HeroSlide $heroSlide)
    {
        $heroSlide->update(['is_active' => !$heroSlide->is_active]);
        return back()->with('success', 'Slide visibility updated.');
    }

    public function reorder(Request $request)
    {
        $request->validate(['order' => 'required|array', 'order.*' => 'integer']);
        foreach ($request->input('order') as $position => $id) {
            HeroSlide::where('id', $id)->update(['sort_order' => $position + 1]);
        }
        return response()->json(['ok' => true]);
    }
}
