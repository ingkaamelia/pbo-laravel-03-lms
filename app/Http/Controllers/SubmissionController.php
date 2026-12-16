<?php

namespace App\Http\Controllers;

use App\Exceptions\LmsException;
use App\Models\Assignment;
use App\Models\Submission;
use App\Services\AssignmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SubmissionController extends Controller
{
    public function __construct(private AssignmentService $assignments)
    {
    }

    /** Mahasiswa mengumpulkan tugas. */
    public function store(Request $request, Assignment $assignment): RedirectResponse
    {
        $data = $request->validate([
            'content' => ['nullable', 'string', 'max:5000', 'required_without_all:link_url,attachment'],
            'link_url' => ['nullable', 'url', 'max:255'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,txt,zip,jpg,jpeg,png', 'max:10240'],
        ]);

        if ($request->hasFile('attachment')) {
            $data['file_path'] = $request->file('attachment')->store('submissions', 'public');
        }

        try {
            $this->assignments->submit($request->user(), $assignment, $data);
        } catch (LmsException $e) {
            if (isset($data['file_path'])) Storage::disk('public')->delete($data['file_path']);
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
