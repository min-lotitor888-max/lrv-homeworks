<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Страница добавления студента в группу.
     */
    public function create(Group $group)
    {
        return view('students.create', compact('group'));
    }

    /**
     * Сохранение нового студента в группе.
     */
    public function store(Request $request, Group $group)
    {
        $validated = $request->validate([
            'surname' => ['required', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
        ]);

        $group->students()->create($validated);

        return redirect()
            ->route('groups.show', $group)
            ->with('success', 'Студент успешно добавлен.');
    }

    /**
     * Информация о студенте.
     */
    public function show(Group $group, Student $student)
    {
        return view('students.show', compact('group', 'student'));
    }
}
