<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AspirationStatus;
use App\Http\Controllers\Controller;
use App\Models\Aspiration;
use App\Models\CabinetMember;
use App\Models\ContactMessage;
use App\Models\Division;
use App\Models\ElectionPeriod;
use App\Models\GalleryItem;
use App\Models\NewsPost;
use App\Models\Voter;
use App\Models\WorkProgram;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $election = ElectionPeriod::current();

        $electionStats = null;
        $prodiParticipation = collect();
        $candidateTallies = collect();

        if ($user->canManageElection() && $election) {
            $totalRegistered = $election->voters()->count();
            $eligibleCount = $election->voters()->where('is_eligible', true)->count();
            $votedCount = $election->voters()->where('has_voted', true)->count();
            $notVotedCount = max(0, $eligibleCount - $votedCount);
            $candidatesCount = $election->candidates()->count();

            $electionStats = [
                'total_registered' => $totalRegistered,
                'eligible_voters' => $eligibleCount,
                'voted_count' => $votedCount,
                'not_voted_count' => $notVotedCount,
                'participation_rate' => $eligibleCount > 0 ? round(($votedCount / $eligibleCount) * 100, 1) : 0,
                'candidates_count' => $candidatesCount,
                'status' => $election->status,
            ];

            $prodiParticipation = Voter::query()
                ->where('election_period_id', $election->id)
                ->where('is_eligible', true)
                ->select(
                    'study_program',
                    DB::raw('COUNT(*) as eligible_total'),
                    DB::raw('SUM(CASE WHEN has_voted = 1 THEN 1 ELSE 0 END) as voted_total')
                )
                ->groupBy('study_program')
                ->orderByDesc('eligible_total')
                ->get();

            $candidateTallies = $election->candidates()
                ->withCount('votes')
                ->orderBy('order_number')
                ->get();
        }

        $websiteStats = null;
        $recentAspirations = collect();

        if ($user->canManageWebsite()) {
            $websiteStats = [
                'divisions_count' => Division::count(),
                'cabinet_count' => CabinetMember::where('is_active', true)->count(),
                'programs_count' => WorkProgram::count(),
                'news_count' => NewsPost::where('status', 'published')->count(),
                'gallery_count' => GalleryItem::count(),
                'new_aspirations' => Aspiration::where('status', AspirationStatus::Baru->value)->count(),
                'unread_messages' => ContactMessage::where('status', 'unread')->count(),
            ];

            $recentAspirations = Aspiration::query()->latest()->take(5)->get();
        }

        return view('admin.dashboard', compact(
            'user',
            'election',
            'electionStats',
            'prodiParticipation',
            'candidateTallies',
            'websiteStats',
            'recentAspirations',
        ));
    }
}
