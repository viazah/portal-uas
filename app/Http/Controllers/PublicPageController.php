<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Http\Requests\PublicationSearchRequest;
use App\Models\Post;
use App\Models\Publication;
use App\Models\Researcher;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class PublicPageController extends Controller
{
    public function home(): View
    {
        return view('public.home', [
            'slides' => HeroSlide::query()->where('is_active', true)->orderBy('sort_order')->get(),
            'welcome' => Page::query()->where('slug', 'sambutan-rektor')->where('is_published', true)->first(),
            'news' => $this->postCards('news')->take(2)->get()->map(fn (Post $post) => $this->postData($post)),
            'announcements' => $this->postCards('announcement')->take(4)->get()->map(fn (Post $post) => $this->postData($post)),
            'publications' => $this->publicationCards()->orderByDesc('published_year')->take(3)->get()->map(fn (Publication $item) => $this->publicationData($item)),
            'programs' => StudyProgram::query()->orderBy('name')->take(3)->get(),
            'facilities' => Facility::query()->where('is_published', true)->orderBy('sort_order')->take(2)->get(),
            'testimonials' => Testimonial::query()->where('is_published', true)->orderBy('sort_order')->take(2)->get(),
        ]);
    }

    public function profile(): View
    {
        return view('public.profile', [
            'visionMission' => Page::query()->where('slug', 'visi-misi')->where('is_published', true)->first(),
        ]);
    }

    public function programs(): View
    {
        return view('public.programs', ['programs' => StudyProgram::query()->orderBy('name')->get()]);
    }

    public function facilities(): View
    {
        return view('public.facilities', [
            'facilities' => Facility::query()->where('is_published', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function news(): View
    {
        $news = Post::query()->where('is_published', true)->latest('published_at')->get()
            ->map(fn (Post $post) => $this->postData($post));

        return view('public.news.index', ['news' => $news]);
    }

    public function newsDetail(string $slug): View
    {
        $post = Post::query()->where('is_published', true)->where('slug', $slug)->firstOrFail();

        return view('public.news.show', ['article' => $this->postData($post)]);
    }

    public function publications(PublicationSearchRequest $request): View
    {
        $filters = $request->validated();
        $query = $this->publicationCards();
        $term = trim((string) ($filters['q'] ?? ''));

        if ($term !== '') {
            // whereLike dan whereHas mencari secara portabel hingga ke relasi peneliti.
            $query->where(function (Builder $builder) use ($term): void {
                $builder->whereLike('title', '%'.$term.'%')
                    ->orWhereLike('abstract', '%'.$term.'%')
                    ->orWhereLike('authors', '%'.$term.'%')
                    ->orWhereHas('researcher', fn (Builder $researcher) => $researcher->whereLike('name', '%'.$term.'%'));
            });
        }
        if (filled($filters['year'] ?? null)) {
            $query->where('published_year', $filters['year']);
        }
        if (filled($filters['type'] ?? null)) {
            $query->where('type', $filters['type']);
        }
        if (filled($filters['program'] ?? null)) {
            $query->whereHas('researcher.studyProgram', fn (Builder $program) => $program->whereKey($filters['program']));
        }

        $publications = $query->orderByDesc('published_year')->orderBy('title')
            ->paginate(9)->withQueryString()
            ->through(fn (Publication $item) => $this->publicationData($item));

        return view('public.publications.index', [
            'publications' => $publications,
            'years' => Publication::query()->where('is_published', true)->distinct()->orderByDesc('published_year')->pluck('published_year'),
            'programs' => StudyProgram::query()->orderBy('name')->get(['id', 'name']),
            'filters' => $filters,
        ]);
    }

    public function publicationDetail(string $slug): View
    {
        $item = $this->publicationCards()->where('slug', $slug)->firstOrFail();
        $publication = $this->publicationData($item);
        $researcher = $this->researcherData($item->researcher);
        $related = $this->publicationCards()->where('publications.id', '!=', $item->id)
            ->orderByDesc('publications.published_year')->take(3)->get()
            ->map(fn (Publication $publication) => $this->publicationData($publication));

        return view('public.publications.show', compact('publication', 'researcher', 'related'));
    }

    public function researchers(): View
    {
        $researchers = Researcher::query()->with(['studyProgram', 'publications' => fn ($query) => $query->where('is_published', true)])
            ->orderBy('name')->get()->map(fn (Researcher $researcher) => $this->researcherData($researcher));

        return view('public.researchers.index', compact('researchers'));
    }

    public function researcherProfile(string $slug): View
    {
        $researcher = Researcher::query()->with(['studyProgram', 'publications' => fn ($query) => $query->where('is_published', true)])
            ->where('slug', $slug)->firstOrFail();
        $publications = $this->publicationCards()->where('researcher_id', $researcher->id)
            ->orderByDesc('published_year')->get()->map(fn (Publication $item) => $this->publicationData($item));

        return view('public.researchers.show', [
            'researcher' => $this->researcherData($researcher),
            'publications' => $publications,
        ]);
    }

    private function postCards(string $type): Builder
    {
        return Post::query()->where('type', $type)->where('is_published', true)->latest('published_at');
    }

    private function postData(Post $post): array
    {
        return [
            'slug' => $post->slug,
            'type' => $post->type,
            'category' => $post->category,
            'date' => $post->published_at?->translatedFormat('d F Y') ?? $post->created_at->translatedFormat('d F Y'),
            'title' => $post->title,
            'excerpt' => $post->excerpt,
            'image' => $post->image,
            'body' => preg_split('/\R\s*\R/', (string) $post->body) ?: [(string) $post->body],
        ];
    }

    private function publicationCards(): Builder
    {
        return Publication::query()->with(['researcher.studyProgram'])
            ->where('is_published', true);
    }

    private function publicationData(Publication $publication): array
    {
        $researcher = $publication->researcher;

        return [
            'slug' => $publication->slug,
            'title' => $publication->title,
            'type' => Str::headline($publication->type),
            'year' => $publication->published_year,
            'authors' => $publication->authors,
            'researcher' => $researcher->name,
            'researcher_slug' => $researcher->slug,
            'program' => $researcher->studyProgram->name,
            'venue' => $publication->venue,
            'doi' => $publication->doi_url,
            'abstract' => $publication->abstract,
        ];
    }

    private function researcherData(Researcher $researcher): array
    {
        return [
            'slug' => $researcher->slug,
            'name' => $researcher->name,
            'position' => $researcher->position,
            'program' => $researcher->studyProgram->name,
            'nidn' => $researcher->nidn,
            'email' => $researcher->email,
            'interests' => $researcher->research_interests ?? [],
            'bio' => $researcher->bio,
            'publications_count' => $researcher->publications->count(),
            'image' => $researcher->photo,
        ];
    }
}
