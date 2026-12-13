<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CabinetMember;
use App\Models\Division;
use App\Services\FileUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CabinetMemberController extends Controller
{
    public function __construct(
        private readonly FileUploadService $fileUploadService,
    ) {}

    public function index(Request $request): View
    {
        $members = CabinetMember::query()
            ->with('division')
            ->when($request->filled('tier'), fn ($q) => $q->where('tier', $request->string('tier')))
            ->orderBy('sort_order')
            ->paginate(20)
            ->withQueryString();

        return view('admin.website.cabinet.index', compact('members'));
    }

    public function create(): View
    {
        $divisions = Division::orderBy('sort_order')->get();

        return view('admin.website.cabinet.form', [
            'member' => new CabinetMember(['is_active' => true, 'period' => '2026/2027', 'sort_order' => 0]),
            'divisions' => $divisions,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        if ($request->hasFile('photo')) {
            $data['photo_path'] = $this->fileUploadService->uploadImage($request->file('photo'), 'cabinet');
        }

        CabinetMember::create($data);

        return redirect()->route('admin.website.cabinet.index')->with('success', 'Pengurus kabinet berhasil ditambahkan.');
    }

    public function edit(CabinetMember $cabinet): View
    {
        $divisions = Division::orderBy('sort_order')->get();

        return view('admin.website.cabinet.form', ['member' => $cabinet, 'divisions' => $divisions]);
    }

    public function update(Request $request, CabinetMember $cabinet): RedirectResponse
    {
        $data = $this->validatedData($request);
        if ($request->hasFile('photo')) {
            $data['photo_path'] = $this->fileUploadService->uploadImage($request->file('photo'), 'cabinet', $cabinet->photo_path);
        }

        $cabinet->update($data);

        return redirect()->route('admin.website.cabinet.index')->with('success', 'Data pengurus kabinet berhasil diperbarui.');
    }

    public function destroy(CabinetMember $cabinet): RedirectResponse
    {
        $this->fileUploadService->deleteIfStored($cabinet->photo_path);
        $cabinet->delete();

        return redirect()->route('admin.website.cabinet.index')->with('success', 'Pengurus kabinet berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        $validated = $request->validate([
            'division_id' => ['nullable', 'exists:divisions,id'],
            'name' => ['required', 'string', 'max:160'],
            'nim' => ['nullable', 'string', 'max:32'],
            'position' => ['required', 'string', 'max:120'],
            'tier' => ['required', 'in:ketua,wakil_ketua,sekretaris,bendahara,koordinator,anggota'],
            'period' => ['required', 'string', 'max:32'],
            'bio' => ['nullable', 'string'],
            'study_program' => ['nullable', 'string', 'max:120'],
            'batch_year' => ['nullable', 'string', 'max:16'],
            'instagram' => ['nullable', 'string', 'max:120'],
            'linkedin' => ['nullable', 'string', 'max:160'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        unset($validated['photo']);
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
