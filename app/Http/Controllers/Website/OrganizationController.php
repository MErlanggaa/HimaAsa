<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\CabinetMember;
use App\Models\ContactMessage;
use App\Models\Division;
use App\Models\GalleryItem;
use App\Models\NewsPost;
use App\Models\WorkProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrganizationController extends Controller
{
    public function about(): View
    {
        return view('website.about');
    }

    public function cabinet(): View
    {
        $members = CabinetMember::query()
            ->with('division')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $coreLeaders = $members->whereIn('tier', ['ketua', 'wakil_ketua']);
        $secretariesTreasurers = $members->whereIn('tier', ['sekretaris', 'bendahara']);
        $coordinators = $members->where('tier', 'koordinator');
        $staff = $members->where('tier', 'anggota');

        return view('website.cabinet', compact(
            'members',
            'coreLeaders',
            'secretariesTreasurers',
            'coordinators',
            'staff',
        ));
    }

    public function divisions(): View
    {
        $divisions = Division::query()
            ->where('is_active', true)
            ->with(['members' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order')])
            ->withCount(['members', 'workPrograms'])
            ->orderBy('sort_order')
            ->get();

        return view('website.divisions.index', compact('divisions'));
    }

    public function divisionShow(Division $division): View
    {
        abort_unless($division->is_active, 404);

        $division->load([
            'members' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order'),
            'workPrograms' => fn ($q) => $q->orderBy('sort_order'),
            'galleryItems' => fn ($q) => $q->orderByDesc('event_date'),
        ]);

        return view('website.divisions.show', compact('division'));
    }

    public function programs(Request $request): View
    {
        $query = WorkProgram::query()->with('division')->orderBy('sort_order');

        if ($status = $request->string('status')->toString()) {
            $query->where('status', $status);
        }

        if ($divisionId = $request->integer('division')) {
            $query->where('division_id', $divisionId);
        }

        $programs = $query->paginate(9)->withQueryString();
        $divisions = Division::query()->where('is_active', true)->orderBy('sort_order')->get();

        return view('website.programs.index', compact('programs', 'divisions'));
    }

    public function programShow(WorkProgram $workProgram): View
    {
        $workProgram->load(['division', 'galleryItems']);

        return view('website.programs.show', compact('workProgram'));
    }

    public function news(Request $request): View
    {
        $query = NewsPost::query()->published()->with('author')->orderByDesc('published_at');

        if ($category = $request->string('kategori')->toString()) {
            $query->where('category', $category);
        }

        if ($search = $request->string('q')->toString()) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        $posts = $query->paginate(9)->withQueryString();
        $categories = NewsPost::query()->published()->distinct()->pluck('category');

        return view('website.news.index', compact('posts', 'categories'));
    }

    public function newsShow(NewsPost $newsPost): View
    {
        abort_unless($newsPost->status === 'published', 404);
        $newsPost->increment('views_count');

        $related = NewsPost::query()
            ->published()
            ->whereKeyNot($newsPost->id)
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        return view('website.news.show', compact('newsPost', 'related'));
    }

    public function gallery(Request $request): View
    {
        $query = GalleryItem::query()
            ->with(['division', 'workProgram'])
            ->orderByDesc('event_date')
            ->orderBy('sort_order');

        if ($category = $request->string('kategori')->toString()) {
            $query->where('category', $category);
        }

        $allItems = $query->get();

        $albums = $allItems->groupBy(function ($item) {
            $baseTitle = preg_replace('/\s*\(\d+\)$/', '', trim($item->title)) ?? $item->title;

            return strtolower($baseTitle.'|'.$item->category.'|'.($item->event_date?->format('Y-m-d') ?? ''));
        })->map(function ($group) {
            $first = $group->first();
            $baseTitle = preg_replace('/\s*\(\d+\)$/', '', trim($first->title)) ?? $first->title;

            return (object) [
                'title' => $baseTitle,
                'category' => $first->category,
                'event_date' => $first->event_date,
                'caption' => $first->caption,
                'cover_url' => $first->image_url,
                'count' => $group->count(),
                'photos' => $group->map(fn ($p) => [
                    'image' => $p->image_url,
                    'title' => $baseTitle,
                    'category' => $p->category,
                    'date' => $p->event_date?->format('d M Y') ?? '',
                    'caption' => $p->caption ?? '',
                ])->values(),
            ];
        })->values();

        $categories = GalleryItem::query()->distinct()->pluck('category');

        return view('website.gallery', compact('albums', 'categories'));
    }

    public function contact(): View
    {
        return view('website.contact');
    }

    public function submitContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:160'],
            'subject' => ['required', 'string', 'max:191'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ]);

        ContactMessage::create($validated);

        return back()->with('contact_success', 'Pesan Anda telah terkirim kepada pengurus HIMA ASA. Kami akan merespons melalui email secepatnya.');
    }
}
