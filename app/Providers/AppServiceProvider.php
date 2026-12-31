<?php

namespace App\Providers;

use App\Models\CompanySetting;
use App\Models\Feedback;
use App\Models\LeaveRequest;
use App\Models\Overtime;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Password::defaults(function () {
            return Password::min(12);
        });

        View::composer('*', function ($view) {
            $locale = session('ui_locale');
            if (!$locale && Auth::check()) {
                $locale = Auth::user()->preferred_locale;
            }
            $view->with('uiLocale', $locale ?: 'both');

            $view->with('navCompany', Schema::hasTable('company_settings') ? CompanySetting::first() : null);
            $view->with('navPendingLeaves', Schema::hasTable('leave_requests') ? LeaveRequest::where('status', 'pending')->count() : 0);
            $view->with('navPendingOts', Schema::hasTable('overtimes') ? Overtime::where('status', 'pending')->count() : 0);
            $view->with('navOpenFeedbacks', Schema::hasTable('feedbacks') ? Feedback::where('status', 'open')->count() : 0);
        });
    }
}
