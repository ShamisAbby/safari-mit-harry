<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MediaFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function index(Request $request)
    {
        $query = MediaFile::with('uploader')->latest();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('search')) {
            $query->where('original_name', 'like', '%' . $request->search . '%');
        }

        $files = $query->paginate(24);

        return view('admin.media.index', compact('files'));
    }

    public function upload(Request $request)
    {
        $request->validate([
            'files.*' => 'required|file|max:10240|mimes:jpg,jpeg,png,webp,gif,svg,pdf',
        ]);

        $uploaded = [];
        foreach ($request->file('files', []) as $file) {
            $path = $file->store('media/' . date('Y/m'), 'public');

            $mediaFile = MediaFile::create([
                'filename' => basename($path),
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
                'path' => $path,
                'disk' => 'public',
                'category' => $request->category ?? 'general',
                'uploaded_by' => auth()->id(),
            ]);

            $uploaded[] = [
                'id' => $mediaFile->id,
                'url' => asset('storage/' . $path),
                'name' => $mediaFile->original_name,
            ];
        }

        return response()->json(['success' => true, 'files' => $uploaded]);
    }

    public function destroy(MediaFile $file)
    {
        Storage::disk($file->disk)->delete($file->path);
        $file->delete();

        return back()->with('success', 'File deleted!');
    }
}
