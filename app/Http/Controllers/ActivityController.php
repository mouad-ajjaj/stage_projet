<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ActivityController extends Controller
{
    public function show($projectId)
    {
        $projects = Session::get('projects', []);
        $project = collect($projects)->firstWhere('id', $projectId);

        if (!$project) {
            abort(404);
        }

        return view('activities.show', compact('project'));
    }

    public function store(Request $request, $projectId)
    {
        $request->validate([
            'activityName' => 'required|string|max:255',
            'endDate' => 'required|date',
            'commentaire' => 'nullable|string',
            'indicators' => 'array',
        ]);

        $projects = Session::get('projects', []);
        $project = collect($projects)->firstWhere('id', $projectId);

        if (!$project) {
            abort(404);
        }

        $indicators = [];
        if ($request->indicators) {
            foreach ($request->indicators as $ind) {
                $indicators[] = [
                    'type' => $ind['type'] ?? 'numeric',
                    'name' => $ind['name'] ?? '',
                    'desired' => (float) ($ind['desired'] ?? 0),
                    'achieved' => (float) ($ind['achieved'] ?? 0),
                ];
            }
        }

        $activity = [
            'name' => $request->activityName,
            'endDate' => $request->endDate,
            'commentaire' => $request->commentaire,
            'indicators' => $indicators,
        ];

        $project['activities'][] = $activity;

        // Update projects
        $projects = collect($projects)->map(function ($p) use ($project) {
            return $p['id'] == $project['id'] ? $project : $p;
        })->toArray();

        Session::put('projects', $projects);

        return redirect()->route('projects.activities', $projectId);
    }
}
