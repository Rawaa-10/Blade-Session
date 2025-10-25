<?php

namespace App\Providers;

use App\Models\Project;
use Auth;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    protected $policies = [
        Project::class => ProjectPolicy::class];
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
        // Gate::define("view-project", function (User $user) {
        //     return Auth::check() && $user->haveAnyRole(["admin","viewer","editor"]);
        // });

        Gate::define("create-project", function (User $user) {
        return Auth::check() && $user->haveAnyRole(["admin","editor"]);
        });

        Gate::define("edit-project", function (User $user, Project $project) {
        return (Auth::check() && $user->haveAnyRole(["admin"])|| 
        Auth::check() && $user->haveAnyRole(["editor"]) && $user->id == $project->user_id);
        });

        Gate::define("delete-project", function (User $user, Project $project) {
        return (Auth::check() && $user->haveAnyRole(["admin"])|| 
        Auth::check() && $user->haveAnyRole(["editor"]) && $user->id == $project->user_id);
        });

    }
}
