<?php

namespace App\Providers;

use App\Models\Candidate;
use App\Models\ElectionPeriod;
use App\Models\OrganizationSetting;
use App\Models\User;
use App\Policies\ElectionPolicy;
use App\Policies\UserPolicy;
use App\Policies\WebsiteContentPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(Candidate::class, ElectionPolicy::class);
        Gate::policy(ElectionPeriod::class, ElectionPolicy::class);
        Gate::policy(User::class, UserPolicy::class);

        Gate::define('manage-website', [WebsiteContentPolicy::class, 'manage']);
        Gate::define('manage-election', [ElectionPolicy::class, 'manageElection']);
        Gate::define('manage-users', [UserPolicy::class, 'manageUsers']);

        View::composer(['layouts.*', 'website.*', 'voting.*', 'admin.*'], function ($view) {
            try {
                if (Schema::hasTable('organization_settings')) {
                    $view->with('orgSettings', OrganizationSetting::allKeyed());
                } else {
                    $view->with('orgSettings', []);
                }

                if (Schema::hasTable('election_periods')) {
                    $currentPeriod = ElectionPeriod::current();
                    $view->with('currentElection', $currentPeriod);
                } else {
                    $view->with('currentElection', null);
                }
            } catch (\Throwable) {
                $view->with('orgSettings', []);
                $view->with('currentElection', null);
            }
        });
    }
}
