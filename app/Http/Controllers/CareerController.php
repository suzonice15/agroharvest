<?php

namespace App\Http\Controllers;

use App\Support\Site;
use App\Models\ContentItem;
use App\Models\JobOpening;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CareerController extends Controller
{
    public function index(Request $request): View
    {
        $department = $request->query('department');
        $all = Site::remember('jobs', fn () => JobOpening::where('is_open', true)->latest('posted_at')->get());

        return view('pages.careers.index', [
            'jobs' => $department ? $all->where('department', $department)->values() : $all,
            'departments' => $all->pluck('department')->unique()->values(),
            'department' => $department,
            'culture' => Site::remember('culture', fn () => ContentItem::group('culture')->get()),
        ]);
    }

    public function show(JobOpening $job): View
    {
        return view('pages.careers.show', ['job' => $job]);
    }

    public function apply(Request $request, JobOpening $job): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[+\d][\d\s()-]{6,}$/'],
            'resume' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:4096'],
            'cover_letter' => ['required', 'string', 'min:20', 'max:3000'],
        ]);

        $job->applications()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'cover_letter' => $data['cover_letter'],
            'resume_path' => $request->file('resume')?->store('resumes'),
        ]);

        return redirect()->route('careers.show', $job)->with('status', 'Thank you! Your application has been received.');
    }
}
