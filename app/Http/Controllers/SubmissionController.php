<?php

namespace App\Http\Controllers;

use App\Exceptions\LmsException;
use App\Models\Assignment;
use App\Models\Submission;
use App\Services\AssignmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SubmissionController extends Controller
{
    public function __construct(private AssignmentService $assignments)
    {
    }

    /** Mahasiswa mengumpulkan tugas. */
    public function store(Request $request, Assignment $assignment): RedirectResponse
    {
        $data = $request->validate([
            'content' => ['required', 'string', 'max:5000'],
            'link_url' => ['nullable', 'url', 'max:255'],
        ]);

        try {
            $this->assignments->submit($request->user(), $assignment, $data);
        } catch (LmsException $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }

        return back()->with('success', 'Tugas berhasil dikirim.');
    }

    /** Dosen/admin menilai tugas. */
    public function grade(Request $request, Submission $submission): RedirectResponse
    {
        $data = $request->validate([
            'raw_score' => ['required', 'numeric', 'min:0'],
            'feedback' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $result = $this->assignments->grade($submission, (float) $data['raw_score'], $data['feedback'] ?? null);
        } catch (LmsException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Nilai tersimpan: {$result->getScore()->getValue()} ({$result->getLetter()}). {$result->getNote()}");
    }
}
