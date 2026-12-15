<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Models\WorkProgram;
use App\Services\FileUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class WorkProgramController extends Controller
{
    public function __construct(
        private readonly FileUploadService $fileUploadService,
    ) {}

    public function index(): View
    {
        $programs = WorkProgram::query()->with('division')->orderBy('sort_order')->paginate(15);

        return view('admin.website.programs.index', compact('programs'));
    }

    public function create(): View
    {
        $divisions = Division::orderBy('sort_order')->get();

        return view('admin.website.programs.form', [
            'program' => new WorkProgram(['status' => 'planned', 'sort_order' => 0]),
            'divisions' => $divisions,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        if ($request->hasFile('cover')) {
            $data['cover_path'] = $this->fileUploadService->uploadImage($request->file('cover'), 'programs');
        }

        WorkProgram::create($data);

        return redirect()->route('admin.website.programs.index')->with('success', 'Program kerja berhasil ditambahkan.');
    }

    public function edit(WorkProgram $program): View
    {
        $divisions = Division::orderBy('sort_order')->get();

        return view('admin.website.programs.form', compact('program', 'divisions'));
    }

    public function update(Request $request, WorkProgram $program): RedirectResponse
    {
        $data = $this->validatedData($request, $program->id);
        if ($request->hasFile('cover')) {
            $data['cover_path'] = $this->fileUploadService->uploadImage($request->file('cover'), 'programs', $program->cover_path);
        }

        $program->update($data);

        return redirect()->route('admin.website.programs.index')->with('success', 'Program kerja berhasil diperbarui.');
    }

    public function destroy(WorkProgram $program): RedirectResponse
    {
        $this->fileUploadService->deleteIfStored($program->cover_path);
        $program->delete();

        return redirect()->route('admin.website.programs.index')->with('success', 'Program kerja berhasil dihapus.');
    }

    private function validatedData(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'division_id' => ['nullable', 'exists:divisions,id'],
            'title' => ['required', 'string', 'max:191'],
            'summary' => ['required', 'string'],
            'description' => ['required', 'string'],
            'objectives' => ['nullable', 'string'],
            'target_audience' => ['nullable', 'string', 'max:191'],
            'status' => ['required', 'in:planned,ongoing,completed'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'location' => ['nullable', 'string', 'max:191'],
            'documentation_notes' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ]);

        unset($validated['cover']);

        $slug = Str::slug($validated['title']);
        if (WorkProgram::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug .= '-'.Str::lower(Str::random(4));
        }

        $validated['slug'] = $slug;
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);

        return $validated;
    }
}
