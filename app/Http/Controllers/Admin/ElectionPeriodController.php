<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ElectionStatus;
use App\Http\Controllers\Controller;
use App\Models\ElectionPeriod;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ElectionPeriodController extends Controller
{
    public function index(): View
    {
        $periods = ElectionPeriod::query()
            ->withCount(['candidates', 'voters', 'votes'])
            ->orderByDesc('is_current')
            ->orderByDesc('starts_at')
            ->get();

        return view('admin.election.periods.index', compact('periods'));
    }

    public function create(): View
    {
        return view('admin.election.periods.form', [
            'period' => new ElectionPeriod([
                'status' => ElectionStatus::Draft,
                'starts_at' => now()->addDay(),
                'ends_at' => now()->addDays(4),
                'alternative_verification_enabled' => true,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['created_by'] = $request->user()->id;

        if ($data['is_current']) {
            ElectionPeriod::query()->update(['is_current' => false]);
        }

        $period = ElectionPeriod::create($data);

        AuditLogger::log(
            action: 'election.period_created',
            description: 'Periode pemilihan dibuat: '.$period->title,
            user: $request->user(),
            actorType: 'admin',
            subjectType: ElectionPeriod::class,
            subjectId: $period->id,
            request: $request,
        );

        return redirect()->route('admin.election.periods.index')->with('success', 'Periode pemilihan berhasil dibuat.');
    }

    public function edit(ElectionPeriod $period): View
    {
        return view('admin.election.periods.form', compact('period'));
    }

    public function update(Request $request, ElectionPeriod $period): RedirectResponse
    {
        $data = $this->validatedData($request, $period->id);

        if ($data['is_current']) {
            ElectionPeriod::query()->whereKeyNot($period->id)->update(['is_current' => false]);
        }

        $period->update($data);

        AuditLogger::log(
            action: 'election.period_updated',
            description: 'Periode pemilihan diperbarui: '.$period->title.' (Status: '.$period->status->value.')',
            user: $request->user(),
            actorType: 'admin',
            subjectType: ElectionPeriod::class,
            subjectId: $period->id,
            request: $request,
        );

        return redirect()->route('admin.election.periods.index')->with('success', 'Periode pemilihan berhasil diperbarui.');
    }

    private function validatedData(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:191'],
            'period_label' => ['required', 'string', 'max:64'],
            'description' => ['nullable', 'string'],
            'voting_guide' => ['nullable', 'string'],
            'announcement_text' => ['nullable', 'string'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'status' => ['required', 'in:draft,scheduled,active,paused,closed,announced'],
            'alternative_verification_notes' => ['nullable', 'string'],
        ]);

        $slug = Str::slug($validated['title']);
        if (ElectionPeriod::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug .= '-'.Str::lower(Str::random(4));
        }

        $validated['slug'] = $slug;
        $validated['is_current'] = $request->boolean('is_current');
        $validated['results_published'] = $request->boolean('results_published');
        $validated['alternative_verification_enabled'] = $request->boolean('alternative_verification_enabled');

        return $validated;
    }
}
