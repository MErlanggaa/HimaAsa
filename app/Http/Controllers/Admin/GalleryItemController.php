<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Models\GalleryItem;
use App\Models\WorkProgram;
use App\Services\FileUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryItemController extends Controller
{
    public function __construct(
        private readonly FileUploadService $fileUploadService,
    ) {}

    public function index(Request $request): View
    {
        $query = GalleryItem::query()->with(['division', 'workProgram']);

        if ($search = trim($request->string('q')->toString())) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('caption', 'like', "%{$search}%");
            });
        }

        if ($category = $request->string('kategori')->toString()) {
            $query->where('category', $category);
        }

        $allItems = $query->orderByDesc('event_date')->orderByDesc('id')->get();

        $albums = $allItems->groupBy(function ($item) {
            $baseTitle = preg_replace('/\s*\(\d+\)$/', '', trim($item->title)) ?? $item->title;

            return strtolower($baseTitle.'|'.$item->category.'|'.($item->event_date?->format('Y-m-d') ?? ''));
        })->map(function ($group) {
            $first = $group->first();
            $baseTitle = preg_replace('/\s*\(\d+\)$/', '', trim($first->title)) ?? $first->title;

            return (object) [
                'id' => $first->id,
                'title' => $baseTitle,
                'category' => $first->category,
                'event_date' => $first->event_date,
                'cover_url' => $first->image_url,
                'count' => $group->count(),
                'items' => $group,
            ];
        })->values();

        $categories = GalleryItem::query()->distinct()->pluck('category');

        return view('admin.website.gallery.index', compact('albums', 'categories'));
    }

    public function create(): View
    {
        return view('admin.website.gallery.form', [
            'item' => new GalleryItem(['category' => 'Kegiatan', 'sort_order' => 0]),
            'divisions' => Division::orderBy('sort_order')->get(),
            'programs' => WorkProgram::orderBy('title')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:191'],
            'category' => ['required', 'string', 'max:64'],
            'caption' => ['nullable', 'string'],
            'division_id' => ['nullable', 'exists:divisions,id'],
            'work_program_id' => ['nullable', 'exists:work_programs,id'],
            'event_date' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'images' => ['required', 'array', 'min:1', 'max:20'],
            'images.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ], [
            'images.*.max' => 'Ukuran setiap foto maksimal 10 MB.',
            'images.*.image' => 'Setiap file yang diunggah harus berupa gambar.',
            'images.*.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
        ]);

        $files = $request->file('images');
        $total = count($files);

        foreach ($files as $idx => $file) {
            $path = $this->fileUploadService->uploadImage($file, 'gallery');
            $title = $total > 1 ? "{$validated['title']} (" . ($idx + 1) . ')' : $validated['title'];

            GalleryItem::create([
                'title' => $title,
                'category' => $validated['category'],
                'caption' => $validated['caption'] ?? null,
                'division_id' => $validated['division_id'] ?? null,
                'work_program_id' => $validated['work_program_id'] ?? null,
                'event_date' => $validated['event_date'] ?? null,
                'sort_order' => (int) ($validated['sort_order'] ?? 0) + $idx,
                'is_featured' => $request->boolean('is_featured'),
                'image_path' => $path,
            ]);
        }

        return redirect()->route('admin.website.gallery.index')->with('success', "{$total} foto dokumentasi berhasil diunggah.");
    }

    public function edit(GalleryItem $gallery): View
    {
        $baseTitle = preg_replace('/\s*\(\d+\)$/', '', trim($gallery->title)) ?? $gallery->title;

        $albumPhotos = GalleryItem::query()
            ->where('category', $gallery->category)
            ->when($gallery->event_date, fn ($q) => $q->whereDate('event_date', $gallery->event_date))
            ->where(function ($q) use ($baseTitle) {
                $q->where('title', $baseTitle)
                    ->orWhere('title', 'like', $baseTitle.' (%)');
            })
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.website.gallery.form', [
            'item' => $gallery,
            'albumPhotos' => $albumPhotos,
            'divisions' => Division::orderBy('sort_order')->get(),
            'programs' => WorkProgram::orderBy('title')->get(),
        ]);
    }

    public function update(Request $request, GalleryItem $gallery): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:191'],
            'category' => ['required', 'string', 'max:64'],
            'caption' => ['nullable', 'string'],
            'division_id' => ['nullable', 'exists:divisions,id'],
            'work_program_id' => ['nullable', 'exists:work_programs,id'],
            'event_date' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'extra_images' => ['nullable', 'array', 'max:20'],
            'extra_images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ], [
            'image.max' => 'Ukuran foto maksimal 10 MB.',
            'extra_images.*.max' => 'Ukuran setiap foto tambahan maksimal 10 MB.',
        ]);

        $path = $gallery->image_path;
        if ($request->hasFile('image')) {
            $path = $this->fileUploadService->uploadImage($request->file('image'), 'gallery', $gallery->image_path);
        }

        $gallery->update([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'caption' => $validated['caption'] ?? null,
            'division_id' => $validated['division_id'] ?? null,
            'work_program_id' => $validated['work_program_id'] ?? null,
            'event_date' => $validated['event_date'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_featured' => $request->boolean('is_featured'),
            'image_path' => $path,
        ]);

        if ($request->hasFile('extra_images')) {
            $baseTitle = preg_replace('/\s*\(\d+\)$/', '', trim($validated['title'])) ?? $validated['title'];
            foreach ($request->file('extra_images') as $idx => $extraFile) {
                $extraPath = $this->fileUploadService->uploadImage($extraFile, 'gallery');
                GalleryItem::create([
                    'title' => $baseTitle.' ('.($idx + 2).')',
                    'category' => $validated['category'],
                    'caption' => $validated['caption'] ?? null,
                    'division_id' => $validated['division_id'] ?? null,
                    'work_program_id' => $validated['work_program_id'] ?? null,
                    'event_date' => $validated['event_date'] ?? null,
                    'sort_order' => (int) ($validated['sort_order'] ?? 0) + $idx + 1,
                    'is_featured' => $request->boolean('is_featured'),
                    'image_path' => $extraPath,
                ]);
            }
        }

        if ($request->filled('delete_photo_ids')) {
            $toDelete = GalleryItem::query()
                ->whereIn('id', (array) $request->input('delete_photo_ids'))
                ->get();

            foreach ($toDelete as $del) {
                $this->fileUploadService->deleteIfStored($del->image_path);
                $del->delete();
            }
        }

        return redirect()->route('admin.website.gallery.index')->with('success', 'Item dokumentasi berhasil diperbarui.');
    }

    public function destroy(GalleryItem $gallery): RedirectResponse
    {
        $this->fileUploadService->deleteIfStored($gallery->image_path);
        $gallery->delete();

        return redirect()->route('admin.website.gallery.index')->with('success', 'Foto dokumentasi berhasil dihapus.');
    }
}
