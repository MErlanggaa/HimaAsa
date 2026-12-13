<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\CabinetMember;
use App\Models\Division;
use App\Models\ElectionPeriod;
use App\Models\GalleryItem;
use App\Models\NewsPost;
use App\Models\WorkProgram;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $coreCabinet = CabinetMember::query()
            ->where('is_active', true)
            ->whereIn('tier', ['ketua', 'wakil_ketua', 'sekretaris', 'bendahara'])
            ->orderBy('sort_order')
            ->take(8)
            ->get();

        $divisions = Division::query()
            ->where('is_active', true)
            ->with(['members' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order')->take(4)])
            ->withCount(['members', 'workPrograms'])
            ->orderBy('sort_order')
            ->get();

        $featuredPrograms = WorkProgram::query()
            ->with('division')
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->take(6)
            ->get();

        $latestNews = NewsPost::query()
            ->published()
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        $galleryItems = GalleryItem::query()
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderByDesc('event_date')
            ->take(6)
            ->get();

        $currentElection = ElectionPeriod::current();
        $electionCandidates = $currentElection
            ? $currentElection->candidates()->orderBy('order_number')->get()
            : collect();

        return view('website.home', compact(
            'coreCabinet',
            'divisions',
            'featuredPrograms',
            'latestNews',
            'galleryItems',
            'currentElection',
            'electionCandidates',
        ));
    }
}
