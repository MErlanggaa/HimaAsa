<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ElectionPeriod;
use App\Models\Voter;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ElectionReportController extends Controller
{
    public function index(Request $request): View
    {
        $periods = ElectionPeriod::orderByDesc('is_current')->orderByDesc('id')->get();
        $selectedPeriodId = $request->integer('period_id') ?: ElectionPeriod::current()?->id;
        $period = $periods->firstWhere('id', $selectedPeriodId);

        $stats = null;
        $candidateResults = collect();
        $prodiBreakdown = collect();

        if ($period) {
            $totalRegistered = $period->voters()->count();
            $eligible = $period->voters()->where('is_eligible', true)->count();
            $voted = $period->voters()->where('has_voted', true)->count();
            $totalBallots = $period->votes()->count();

            $stats = [
                'total_registered' => $totalRegistered,
                'eligible_voters' => $eligible,
                'voted_count' => $voted,
                'not_voted_count' => max(0, $eligible - $voted),
                'total_ballots' => $totalBallots,
                'participation_rate' => $eligible > 0 ? round(($voted / $eligible) * 100, 1) : 0,
            ];

            $candidateResults = $period->candidates()
                ->withCount('votes')
                ->orderBy('order_number')
                ->get();

            $prodiBreakdown = Voter::query()
                ->where('election_period_id', $period->id)
                ->where('is_eligible', true)
                ->select(
                    'study_program',
                    DB::raw('COUNT(*) as eligible_total'),
                    DB::raw('SUM(CASE WHEN has_voted = 1 THEN 1 ELSE 0 END) as voted_total')
                )
                ->groupBy('study_program')
                ->orderByDesc('eligible_total')
                ->get();
        }

        return view('admin.election.reports.index', compact(
            'periods',
            'period',
            'stats',
            'candidateResults',
            'prodiBreakdown',
        ));
    }

    public function togglePublish(Request $request, ElectionPeriod $period): RedirectResponse
    {
        $period->update([
            'results_published' => ! $period->results_published,
        ]);

        AuditLogger::log(
            action: 'election.results_publish_toggled',
            description: ($period->results_published ? 'Mempublikasikan' : 'Menyembunyikan').' hasil pemilihan untuk '.$period->title,
            user: $request->user(),
            actorType: 'admin',
            subjectType: ElectionPeriod::class,
            subjectId: $period->id,
            request: $request,
        );

        return back()->with('success', $period->results_published
            ? 'Hasil pemilihan kini dipublikasikan di halaman /pemilihan.'
            : 'Publikasi hasil pemilihan disembunyikan.');
    }

    public function exportSummaryCsv(ElectionPeriod $period): StreamedResponse
    {
        $candidates = $period->candidates()->withCount('votes')->orderBy('order_number')->get();
        $totalBallots = $candidates->sum('votes_count');
        $eligible = $period->voters()->where('is_eligible', true)->count();
        $voted = $period->voters()->where('has_voted', true)->count();

        return response()->streamDownload(function () use ($period, $candidates, $totalBallots, $eligible, $voted) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Laporan Rekapitulasi E-Voting HIMA ASA']);
            fputcsv($out, ['Periode', $period->title.' ('.$period->period_label.')']);
            fputcsv($out, ['Status', $period->status->label()]);
            fputcsv($out, ['Total Pemilih Memenuhi Syarat', $eligible]);
            fputcsv($out, ['Total Pemilih Sudah Memilih', $voted]);
            fputcsv($out, ['Total Suara Sah di Kotak Suara', $totalBallots]);
            fputcsv($out, []);
            fputcsv($out, ['No Urut', 'Ketua', 'Wakil Ketua', 'Perolehan Suara', 'Persentase']);

            foreach ($candidates as $candidate) {
                $pct = $totalBallots > 0 ? round(($candidate->votes_count / $totalBallots) * 100, 2) : 0;
                fputcsv($out, [
                    $candidate->order_number,
                    $candidate->chair_name,
                    $candidate->vice_name,
                    $candidate->votes_count,
                    $pct.'%',
                ]);
            }

            fclose($out);
        }, 'laporan-hasil-'.$period->slug.'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
