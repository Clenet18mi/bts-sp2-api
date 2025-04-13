<?php

namespace App\Providers;

use App\Models\Rate;
use App\Models\Review;
use App\Models\User;
use App\Models\Vinyl;
use App\Models\Loan;
use App\Models\Genre;
use App\Models\Playlist;
use App\Models\VinylCopy;
use App\Policies\RatePolicy;
use App\Policies\ReviewPolicy;
use App\Policies\UserPolicy;
use App\Policies\VinylCopyPolicy;
use App\Policies\VinylPolicy;
use App\Policies\LoanPolicy;
use App\Policies\GenrePolicy;
use App\Policies\PlaylistPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Review::class => ReviewPolicy::class,
        Vinyl::class => VinylPolicy::class,
        Loan::class => LoanPolicy::class,
        Genre::class => GenrePolicy::class,
        Playlist::class => PlaylistPolicy::class,
        User::class => UserPolicy::class,
        VinylCopy::class => VinylCopyPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();
    }
}
