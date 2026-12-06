
@extends('layouts.app')

@section('title', 'Добавление партии')

@section('content')

    <div class="card shadow-sm mx-auto" style="max-width: 650px;">
        <div class="card-header bg-success text-white">
            <h1 class="h4 mb-0">Добавление шахматной партии</h1>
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

            <form method="POST" action="/game">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Игрок за белых</label>
                    <input type="text" name="white_name"
                           class="form-control @error('white_name') is-invalid @enderror"
                           value="{{ old('white_name') }}" required>
                    @error('white_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Игрок за чёрных</label>
                    <input type="text" name="black_name"
                           class="form-control @error('black_name') is-invalid @enderror"
                           value="{{ old('black_name') }}" required>
                    @error('black_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Дата и время начала</label>
                    <input type="datetime-local" name="start_time"
                           class="form-control @error('start_time') is-invalid @enderror"
                           value="{{ old('start_time') }}" required>
                    @error('start_time')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Победитель</label>
                    <input type="text" name="winner"
                           class="form-control @error('winner') is-invalid @enderror"
                           value="{{ old('winner') }}" required>
                    @error('winner')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <input type="hidden" name="per_page" value="{{ request('per_page', 5) }}">

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        Добавить партию
                    </button>

                    <a href="{{ url('/game') }}?per_page={{ request('per_page', 5) }}" class="btn btn-secondary">
                        Отмена
                    </a>
                </div>
            </form>

        </div>
    </div>

@endsection
