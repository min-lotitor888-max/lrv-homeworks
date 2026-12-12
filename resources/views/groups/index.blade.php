@extends('layouts.app')

@section('title', 'Список групп')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Группы</h1>
        <a href="{{ route('groups.create') }}" class="btn btn-primary">Создать группу</a>
    </div>

    @if ($groups->isEmpty())
        <p class="text-muted">Пока нет ни одной группы.</p>
    @else
        <table class="table table-bordered align-middle">
            <thead>
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Дата начала</th>
                <th>Активна</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            @foreach ($groups as $group)
                <tr>
                    <td>{{ $group->id }}</td>
                    <td>{{ $group->title }}</td>
                    <td>{{ $group->start_from->format('d.m.Y') }}</td>
                    <td>{{ $group->is_active ? 'Да' : 'Нет' }}</td>
                    <td>
                        <a href="{{ route('groups.show', $group) }}" class="btn btn-sm btn-outline-primary">Просмотр</a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
@endsection
