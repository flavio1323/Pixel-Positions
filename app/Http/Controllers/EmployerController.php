<?php

namespace App\Http\Controllers;

use App\Models\Employer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmployerController extends Controller
{
        /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employers = Employer::latest()->paginate(5);

        return view('companies.index', [
            'employers' => $employers,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('companies.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $attributes = $request->validate([
            'name' => ['required'],
            'logo' => ['required'],
        ]);

        $employer = Auth::user()->employers()->create($attributes);

        return redirect()->route('companies.index');
    }
}
