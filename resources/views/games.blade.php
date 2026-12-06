
@extends('layouts.app')

@section('title', 'Список шахматных партий')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2">Список шахматных партий</h1>

        @can('create-game')
            <a href="/game/create?per_page={{ $perPage }}" class="btn btn-success">
                Добавить партию
            </a>
        @endcan
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                    <tr>
                        <th>Игрок за белых</th>
                        <th>Игрок за чёрных</th>
                        <th>Дата начала</th>
                        <th>Победитель</th>
                        <th>Действия</th>
                    </tr>
                    </thead>

                    <tbody>
                    @forelse($games as $game)
                        <tr>
                            <td>{{ $game->white_name }}</td>
                            <td>{{ $game->black_name }}</td>
                            <td>{{ $game->start_time?->format('d.m.Y H:i') ?? 'Не указано' }}</td>
                            <td>{{ $game->winner }}</td>

                            <td>
                                <div class="d-flex gap-2 flex-wrap">
                                    <a href="/game/{{ $game->id }}?per_page={{ $perPage }}"
                                       class="btn btn-info btn-sm">
                                        Просмотр
                                    </a>

                                    @can('edit-game')
                                        <a href="/game/edit/{{ $game->id }}?per_page={{ $perPage }}"
                                           class="btn btn-warning btn-sm">
                                            Изменить
                                        </a>
                                    @endcan

                                    @can('delete-game')
                                        <form method="POST"
                                              action="/game/delete/{{ $game->id }}"
                                              onsubmit="return confirm('Удалить эту партию?')">
                                            @csrf
                                            <input type="hidden" name="per_page" value="{{ $perPage }}">

                                            <button type="submit"
                                                    class="btn btn-danger btn-sm">
                                                Удалить
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                Партий пока нет.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <form method="GET" action="/game" class="row g-2 mb-3">
                <div class="col-auto">
                    <label for="per_page" class="col-form-label">
                        Записей на странице:
                    </label>
                </div>

                <div class="col-auto">
                    <select name="per_page" id="per_page" class="form-select">
                        @foreach($allowedPerPage as $option)
                            <option value="{{ $option }}"
                                {{ (int)$perPage === $option ? 'selected' : '' }}>
                                {{ $option }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-auto">
                    <button class="btn btn-primary" type="submit">
                        Применить
                    </button>
                </div>
            </form>

            <div class="mt-3">
                {{ $games->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>

@endsection
