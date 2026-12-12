@extends('layouts.app')

@section('title', 'Студент')

@section('content')
    <h1 class="h3 mb-3">{{ $student->surname }} {{ $student->name }}</h1>

    <table class="table table-bordered">
        <tbody>
        <tr>
            <th class="w-25">ID</th>
            <td>{{ $student->id }}</td>
        </tr>
        <tr>
            <th>Группа</th>
            <td>
                <a href="{{ route('groups.show', $group) }}">{{ $group->title }}</a>
            </td>
        </tr>
        <tr>
            <th>Фамилия</th>
            <td>{{ $student->surname }}</td>
        </tr>
        <tr>
            <th>Имя</th>
            <td>{{ $student->name }}</td>
        </tr>
        <tr>
            <th>Добавлен</th>
            <td>{{ $student->created_at->format('d.m.Y H:i') }}</td>
        </tr>
        <tr>
            <th>Обновлён</th>
            <td>{{ $student->updated_at->format('d.m.Y H:i') }}</td>
        </tr>
        </tbody>
    </table>

    <a href="{{ route('groups.show', $group) }}" class="btn btn-link px-0">Назад к группе</a>
@endsection
