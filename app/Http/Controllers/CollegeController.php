<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\College;

class CollegeController extends Controller
{
    // Display all colleges
    public function index()
    {
        // Fetch colleges and format names
        $colleges = College::all()->map(function ($college) {
            $college->course = Str::title($college->course);
            $college->collegeName = Str::title($college->collegeName);
            return $college;
        });

        return view('college.index', compact('colleges'));
    }

    // Store new college data
    public function store(Request $request)
    {
        $request->validate([
            'course' => 'required|string|max:255',
            'collegeName' => 'required|string|max:255',
        ]);

        College::create([
            'course' => $request->course,
            'collegeName' => $request->collegeName,
        ]);

        return redirect()->route('college.index')->with('success', 'College added successfully.');
    }
}
