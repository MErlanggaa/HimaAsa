<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsPost;
use App\Services\FileUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class NewsPostController extends Controller
{
    public function __construct(
        private readonly FileUploadService $fileUploadService,
    ) {}

    public function index(): View
    {
        $posts = NewsPost::query()->with('author')->latest()->paginate(15);

        return view('admin.website.news.index', compact('posts'));
    }

    public function create(): View
    {
        return view('admin.website.news.form', [
            'post' => new NewsPost(['status' => 'published', 'category' => 'Berita', 'published_at' => now()]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['author_id'] = $request->user()->id;

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail_path'] = $this->fileUploadService->uploadImage($request->file('thumbnail'), 'news');
        }

        NewsPost::create($data);

        return redirect()->route('admin.website.news.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(NewsPost $news): View
    {
        return view('admin.website.news.form', ['post' => $news]);
    }

    public function update(Request $request, NewsPost $news): RedirectResponse
    {
        $data = $this->validatedData($request, $news->id);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail_path'] = $this->fileUploadService->uploadImage($request->file('thumbnail'), 'news', $news->thumbnail_path);
        }

        $news->update($data);

        return redirect()->route('admin.website.news.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(NewsPost $news): RedirectResponse
    {
        $this->fileUploadService->deleteIfStored($news->thumbnail_path);
        $news->delete();

        return redirect()->route('admin.website.news.index')->with('success', 'Berita berhasil dihapus.');
    }

    private function validatedData(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:191'],
            'category' => ['required', 'string', 'max:64'],
            'excerpt' => ['required', 'string', 'max:600'],
            'content' => ['required', 'string'],
            'status' => ['required', 'in:draft,published'],
            'published_at' => ['nullable', 'date'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        unset($validated['thumbnail']);

        $slug = Str::slug($validated['title']);
        if (NewsPost::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug .= '-'.Str::lower(Str::random(4));
        }

        $validated['slug'] = $slug;
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['published_at'] = $validated['published_at'] ?? ($validated['status'] === 'published' ? now() : null);

        return $validated;
    }
}
