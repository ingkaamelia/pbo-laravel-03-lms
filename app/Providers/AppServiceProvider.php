<?php

namespace App\Providers;

use App\Interfaces\GradingInterface;
use App\Services\AssignmentService;
use App\Services\Grading\ManualGrader;
use App\Services\Grading\QuizAutoGrader;
use App\Services\ProgressService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Materi 9: satu interface, implementasi berbeda tergantung konsumennya.
        $this->app->when(ProgressService::class)->needs(GradingInterface::class)->give(QuizAutoGrader::class);
        $this->app->when(AssignmentService::class)->needs(GradingInterface::class)->give(ManualGrader::class);
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();
    }
}
