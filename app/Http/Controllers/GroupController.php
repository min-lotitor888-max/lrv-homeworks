<?php

namespace App\Http\Controllers;

use App\Models\Group;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    /**
     * Список всех групп.
     */
    public function index()
    {
        $groups = Group::orderBy('title')->get();

        return view('groups.index', compact('groups'));
    }

    /**
     * Страница создания новой группы.
     */
    public function create()
    {
        return view('groups.create');
    }

    /**
     * Сохранение новой группы.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'start_from' => ['required', 'date'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        Group::create($validated);

        return redirect()
            ->route('groups.index')
            ->with('success', 'Группа успешно создана.');
    }

    /**
     * Информация о группе и список её студентов.
     */
    public function show(Group $group)
    {
        $group->load('students');

        return view('groups.show', compact('group'));
    }
}
