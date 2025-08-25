<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class JobController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Get all jobs for grouping featured jobs
        $allJobs = Job::latest()->with(['employer', 'tags'])->get();
        $jobsGrouped = $allJobs->groupBy('featured');
        
        // Get the 5 most recent jobs (including featured ones)
        $recentJobs = Job::latest()->with(['employer', 'tags'])->take(5)->get();

        return view('jobs.index', [
            'jobs' => $recentJobs, // Changed this to show recent jobs instead of non-featured
            'featuredJobs' => $jobsGrouped[1] ?? collect(), // Featured jobs with fallback
            'tags' => Tag::all(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('jobs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $attributes = $request->validate([
            'title' => ['required'],
            'salary' => ['required'],
            'location' => ['required'],
            'schedule' => ['required', Rule::in(['Part Time', 'Full Time'])],
            'url' => ['required', 'active_url'],
            'tags' => ['nullable'],
        ]);

        $attributes['featured'] = $request->has('featured');

        $job = Auth::user()->employer->jobs()->create(Arr::except($attributes, 'tags'));

        if ($attributes['tags'] ?? false) {
            foreach (explode(',', $attributes['tags']) as $tag) {
                $job->tag($tag);
            }
        }

        return redirect('/');
    }

    public function featured()
    {
        $featuredJobs = Job::where('featured', true)->latest()->paginate(5);
        return view('jobs.featured', compact('featuredJobs'));
    }
}