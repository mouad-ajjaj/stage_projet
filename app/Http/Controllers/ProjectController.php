<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Session::get('projects', []);
        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'description' => 'nullable|string',
        ]);

        $projects = Session::get('projects', []);
        $project = [
            'id' => time(), // simple ID
            'titre' => $request->name,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'description' => $request->description,
            'progression' => '0%',
            'alert' => false,
            'activities' => [],
        ];
        $projects[] = $project;
        Session::put('projects', $projects);

        return redirect()->route('projects.index');
    }
}
