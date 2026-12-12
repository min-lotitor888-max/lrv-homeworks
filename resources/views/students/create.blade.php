@extends('layouts.app')

@section('title', 'Новый студент')

@section('content')
    <h1 class="h3 mb-3">Новый студент группы «{{ $group->title }}»</h1>

    <form action="{{ route('groups.students.store', $group) }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="surname" class="form-label">Фамилия</label>
            <input type="text" name="surname" id="surname" class="form-control @error('surname') is-invalid @enderror"
                   value="{{ old('surname') }}" required>
            @error('surname')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="name" class="form-label">Имя</label>
            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name') }}" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Сохранить</button>
        <a href="{{ route('groups.show', $group) }}" class="btn btn-link">Назад к группе</a>
    </form>
@endsection
