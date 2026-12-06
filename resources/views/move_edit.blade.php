
@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-warning text-white py-3">
                        <h4 class="mb-0">Редактирование хода</h4>
                    </div>

                    <div class="card-body p-4">
                        <form method="POST" action="/game/{{ $game->id }}/move/{{ $move->id }}/update">
                            @csrf

                            @include('moves._chessboard')

                            <div class="mb-3">
                                <label for="color" class="form-label">
                                    Цвет игрока
                                </label>

                                <select
                                    name="color"
                                    id="color"
                                    class="form-select @error('color') is-invalid @enderror"
                                    required
                                >
                                    <option
                                        value="1"
                                        @selected((string) old('color', (int) $move->color) === '1')
                                    >
                                        Белые
                                    </option>

                                    <option
                                        value="0"
                                        @selected((string) old('color', (int) $move->color) === '0')
                                    >
                                        Чёрные
                                    </option>
                                </select>

                                @error('color')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="time_since_start" class="form-label">
                                    Время от начала партии (секунды)
                                </label>

                                <input
                                    type="number"
                                    name="time_since_start"
                                    id="time_since_start"
                                    class="form-control @error('time_since_start') is-invalid @enderror"
                                    value="{{ old('time_since_start', $move->time_since_start) }}"
                                    min="0"
                                    required
                                >

                                @error('time_since_start')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-warning">
                                    Сохранить изменения
                                </button>

                                <a href="/game/{{ $game->id }}" class="btn btn-secondary">
                                    Отмена
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
