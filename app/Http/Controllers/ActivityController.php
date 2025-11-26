<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Subject;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function create(Subject $subject)
    {
        return view('activities.create', compact('subject'));
    }

    public function store(Request $request, Subject $subject)
    {
        $request->validate([
            'type' => 'required',
            'date' => 'required|date',
            'grade' => 'nullable|numeric',
        ]);

        Activity::create([
            'subject_id' => $subject->id,
            'type' => $request->type,
            'date' => $request->date,
            'grade' => $request->grade,
        ]);

        return redirect()->route('subjects.show', $subject->id)
            ->with('success', 'Actividad agregada correctamente.');
    }

    public function edit(Activity $activity)
    {
        return view('activities.edit', compact('activity'));
    }

    public function update(Request $request, Activity $activity)
    {
        $request->validate([
            'type' => 'required',
            'date' => 'required|date',
            'grade' => 'nullable|numeric',
        ]);

        $activity->update($request->all());

        return redirect()->route('subjects.show', $activity->subject_id)
            ->with('success', 'Actividad actualizada correctamente.');
    }

    public function destroy(Activity $activity)
    {
        $subject_id = $activity->subject_id;
        $activity->delete();

        return redirect()->route('subjects.show', $subject_id)
            ->with('success', 'Actividad eliminada correctamente.');
    }
}
