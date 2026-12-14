<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private DashboardService $dashboard)
    {
    }

    public function index(Request $request): View
    {
        $user = $request->user();

        return $user->isAdmin()
            ? view('dashboard.admin', $this->dashboard->forAdmin())
            : view('dashboard.student', $this->dashboard->forStudent($user));
    }
}
