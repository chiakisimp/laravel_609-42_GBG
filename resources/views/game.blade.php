
@extends('layouts.app')

@section('title', 'Просмотр партии')

@section('content')

    <h1 class="h3 mb-4">
        {{ $game->white_name }} — {{ $game->black_name }}
    </h1>

    <div class="card shadow-sm">
        <div class="card-body">

            <p><strong>Дата начала:</strong>
                {{ $game->start_time?->format('d.m.Y H:i') ?? 'Не указано'}}
            </p>

            <p><strong>Победитель:</strong> {{ $game->winner }}</p>

            <h2 class="h5 mt-4">Ходы партии</h2>

            @can('manage-moves')
                <a href="/game/{{ $game->id }}/move/create"
                   class="btn btn-success mb-3">
                    <i class="bi bi-plus-circle"></i>
                    Добавить ход
                </a>
            @endcan

            @auth
                <form
                    method="POST"
                    action="{{ route('game.favorite', $game->id) }}"
                    class="mb-3"
                >
                    @csrf

                    <button
                        type="submit"
                        class="btn {{ $isFavorite ? 'btn-outline-danger' : 'btn-warning' }}"
                    >
                        {{ $isFavorite
                            ? '★ Убрать из избранного'
                            : '☆ Добавить в избранное' }}
                    </button>
                </form>
            @endauth

            @php
                $whiteMoves = $game->moves
                    ->filter(fn($move) => (bool) $move->color === true)
                    ->values();

                $blackMoves = $game->moves
                    ->filter(fn($move) => (bool) $move->color === false)
                    ->values();

                $pairCount = max($whiteMoves->count(), $blackMoves->count());
                $isAdmin = auth()->check() && auth()->user()->is_admin;
            @endphp

            <h4 class="mt-4 mb-3">Ходы партии</h4>

            @if($pairCount > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-striped text-center align-middle">
                        <thead class="table-dark">
                        <tr>
                            <th style="width: 70px;">№</th>
                            <th>Белые</th>
                            <th>Чёрные</th>
                        </tr>
                        </thead>

                        <tbody>
                        @for($i = 0; $i < $pairCount; $i++)
                            @php
                                $whiteMove = $whiteMoves->get($i);
                                $blackMove = $blackMoves->get($i);
                            @endphp

                            <tr>
                                <td class="fw-bold">{{ $i + 1 }}</td>

                                @foreach([$whiteMove, $blackMove] as $move)
                                    <td>
                                        @if($move)
                                            @php
                                                $src = $squares->get($move->src_square_id);
                                                $dst = $squares->get($move->dst_square_id);
                                            @endphp

                                            @if($src && $dst)
                                                <div class="fw-semibold mb-2">
                                                    {{ trim($src->letter) }}{{ trim($src->digit) }}
                                                    →
                                                    {{ trim($dst->letter) }}{{ trim($dst->digit) }}
                                                </div>
                                            @else
                                                <div class="text-muted mb-2">
                                                    Клетки не найдены
                                                </div>
                                            @endif

                                            @if($isAdmin)
                                                <div class="d-flex justify-content-center gap-2 flex-wrap">
                                                    <a
                                                        href="/game/{{ $game->id }}/move/{{ $move->id }}/edit"
                                                        class="btn btn-sm btn-warning"
                                                    >
                                                        Изменить
                                                    </a>

                                                    <form
                                                        method="POST"
                                                        action="/game/{{ $game->id }}/move/{{ $move->id }}/delete"
                                                        onsubmit="return confirm('Удалить этот ход?')"
                                                    >
                                                        @csrf

                                                        <button
                                                            type="submit"
                                                            class="btn btn-sm btn-danger"
                                                        >
                                                            Удалить
                                                        </button>
                                                    </form>
                                                </div>
                                            @endif
                                        @else
                                            —
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endfor
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted">В этой партии пока нет ходов.</p>
            @endif

            <a href="{{ url('/game') }}?per_page={{ request('per_page', 5) }}" class="btn btn-secondary">
                Назад к списку партий
            </a>

        </div>
    </div>

@endsection
