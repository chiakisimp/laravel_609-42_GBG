@extends('layouts.app')

@section('title', 'Редактирование партии')

@section('content')

    <div class="card shadow-sm mx-auto" style="max-width: 650px;">
        <div class="card-header bg-warning">
            <h1 class="h4 mb-0">Редактирование партии</h1>
        </div>

        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="/game/update/{{ $game->id }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Игрок за белых</label>
                    <input type="text" name="white_name"
                           class="form-control"
                           value="{{ old('white_name', $game->white_name) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Игрок за чёрных</label>
                    <input type="text" name="black_name"
                           class="form-control"
                           value="{{ old('black_name', $game->black_name) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Дата и время начала</label>
                    <input type="datetime-local" name="start_time"
                           class="form-control"
                           value="{{ old('start_time', $game->start_time->format('Y-m-d\TH:i')) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Победитель</label>
                    <input type="text" name="winner"
                           class="form-control"
                           value="{{ old('winner', $game->winner) }}"
                           required>
                </div>

                <input type="hidden" name="perPage" value="{{ request('perPage', 5) }}">

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-warning">
                        Сохранить изменения
                    </button>

                    <a href="{{ url('/game') }}?per_page={{ request('per_page', 5) }}" class="btn btn-secondary">
                        Отмена
                    </a>
                </div>
            </form>

        </div>
    </div>

@endsection
