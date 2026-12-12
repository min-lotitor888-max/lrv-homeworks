@extends('layouts.app')

@section('title', 'Новая группа')

@section('content')
    <h1 class="h3 mb-3">Новая группа</h1>

    <form action="{{ route('groups.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="title" class="form-label">Название группы</label>
            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror"
                   value="{{ old('title') }}" required>
            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="start_from" class="form-label">Дата начала обучения</label>
            <input type="date" name="start_from" id="start_from"
                   class="form-control @error('start_from') is-invalid @enderror"
                   value="{{ old('start_from') }}" required>
            @error('start_from')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="is_active" id="is_active" value="1" class="form-check-input"
                   @checked(old('is_active'))>
            <label for="is_active" class="form-check-label">Группа начала обучение</label>
        </div>

        <button type="submit" class="btn btn-primary">Сохранить</button>
        <a href="{{ route('groups.index') }}" class="btn btn-link">Назад к списку групп</a>
    </form>
@endsection
