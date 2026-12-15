<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Services\FileUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DivisionController extends Controller
{
    public function __construct(
        private readonly FileUploadService $fileUploadService,
    ) {}

    public function index(): View
    {
        $divisions = Division::query()
            ->withCount(['members', 'workPrograms'])
            ->orderBy('sort_order')
            ->get();

        return view('admin.website.divisions.index', compact('divisions'));
    }

    public function create(): View
    {
        return view('admin.website.divisions.form', ['division' => new Division(['is_active' => true, 'sort_order' => 0])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        if ($request->hasFile('banner')) {
            $data['banner_path'] = $this->fileUploadService->uploadImage($request->file('banner'), 'divisions');
        }

        Division::create($data);

        return redirect()->route('admin.website.divisions.index')->with('success', 'Divisi baru berhasil ditambahkan.');
    }

    public function edit(Division $division): View
    {
        return view('admin.website.divisions.form', compact('division'));
    }

    public function update(Request $request, Division $division): RedirectResponse
    {
        $data = $this->validatedData($request, $division->id);
        if ($request->hasFile('banner')) {
            $data['banner_path'] = $this->fileUploadService->uploadImage($request->file('banner'), 'divisions', $division->banner_path);
        }

        $division->update($data);

        return redirect()->route('admin.website.divisions.index')->with('success', 'Data divisi berhasil diperbarui.');
    }

    public function destroy(Division $division): RedirectResponse
    {
        $this->fileUploadService->deleteIfStored($division->banner_path);
        $division->delete();

        return redirect()->route('admin.website.divisions.index')->with('success', 'Divisi berhasil dihapus.');
    }

    private function validatedData(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'short_name' => ['nullable', 'string', 'max:64'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'focus_areas_text' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:64'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'banner' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ]);

        $slug = Str::slug($validated['name']);
        if (Division::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug .= '-'.Str::lower(Str::random(4));
        }

        $focusAreas = collect(preg_split('/\r\n|\r|\n/', (string) ($validated['focus_areas_text'] ?? '')))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();

        return [
            'name' => $validated['name'],
            'slug' => $slug,
            'short_name' => $validated['short_name'] ?? null,
            'tagline' => $validated['tagline'] ?? null,
            'description' => $validated['description'],
            'focus_areas' => $focusAreas,
            'icon' => $validated['icon'] ?: 'layers',
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
