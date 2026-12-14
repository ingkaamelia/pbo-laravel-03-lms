<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Services\ReportService;
use Illuminate\Http\Response;
use Illuminate\View\View;

/** Fitur Laporan: rekap progres & nilai per kelas (admin) + ekspor CSV. */
class ReportController extends Controller
{
    public function __construct(private ReportService $reports)
    {
    }

    public function index(): View
    {
        return view('reports.index', ['courses' => Course::withCount('students')->orderBy('title')->get()]);
    }

    public function show(Course $course): View
    {
        return view('reports.show', ['course' => $course, 'rows' => $this->reports->courseRows($course)]);
    }

    public function csv(Course $course): Response
    {
        return response($this->reports->toCsv($course), 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="laporan-'.$course->code.'.csv"',
        ]);
    }
}
