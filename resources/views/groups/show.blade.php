@extends('layouts.app')

@section('title', $group->title)

@section('content')
    <h1 class="h3 mb-3">{{ $group->title }}</h1>

    <table class="table table-bordered">
        <tbody>
        <tr>
            <th class="w-25">ID</th>
            <td>{{ $group->id }}</td>
        </tr>
        <tr>
            <th>Название</th>
            <td>{{ $group->title }}</td>
        </tr>
        <tr>
            <th>Дата начала обучения</th>
            <td>{{ $group->start_from->format('d.m.Y') }}</td>
        </tr>
        <tr>
            <th>Начала ли группа обучение</th>
            <td>{{ $group->is_active ? 'Да' : 'Нет' }}</td>
        </tr>
        <tr>
            <th>Создана</th>
            <td>{{ $group->created_at->format('d.m.Y H:i') }}</td>
        </tr>
        <tr>
            <th>Обновлена</th>
            <td>{{ $group->updated_at->format('d.m.Y H:i') }}</td>
        </tr>
        </tbody>
    </table>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 mb-0">Студенты группы</h2>
        <a href="{{ route('groups.students.create', $group) }}" class="btn btn-primary">Добавить студента</a>
    </div>

    @if ($group->students->isEmpty())
        <p class="text-muted">В группе пока нет студентов.</p>
    @else
        <table class="table table-bordered align-middle">
            <thead>
            <tr>
                <th>ID</th>
                <th>Фамилия</th>
                <th>Имя</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            @foreach ($group->students as $student)
                <tr>
                    <td>{{ $student->id }}</td>
                    <td>{{ $student->surname }}</td>
                    <td>{{ $student->name }}</td>
                    <td>
                        <a href="{{ route('groups.students.show', [$group, $student]) }}"
                           class="btn btn-sm btn-outline-primary">Просмотр</a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif

    <a href="{{ route('groups.index') }}" class="btn btn-link px-0">Назад к списку групп</a>
@endsection
