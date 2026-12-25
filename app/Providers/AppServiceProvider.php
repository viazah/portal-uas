<?php

namespace App\Providers;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\Publication;
use App\Models\Researcher;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use App\Policies\ContentPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(User::class, UserPolicy::class);
        foreach ([Facility::class, HeroSlide::class, Page::class, Post::class, Publication::class, Researcher::class, SiteLink::class, StudyProgram::class, Testimonial::class] as $model) {
            Gate::policy($model, ContentPolicy::class);
        }

        View::composer('components.public.footer', function ($view): void {
            $view->with('siteLinks', SiteLink::query()->where('is_active', true)->orderBy('sort_order')->get());
        });
    }
}
