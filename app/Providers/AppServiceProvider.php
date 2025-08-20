<?php

namespace App\Providers;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use App\Models\Article;
use App\Observers\ArticleObserver;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Auth;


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
        Schema::defaultStringLength(191);
        Paginator::useTailwind();
        Article::observe(ArticleObserver::class);

        Blade::directive('canDo', function ($permission) {
            return "<?php if(Auth::check() && Auth::user()->hasPermission($permission)): ?>";
        });

        Blade::directive('endCanDo', function () {
            return "<?php endif; ?>";
        });
    }
}
