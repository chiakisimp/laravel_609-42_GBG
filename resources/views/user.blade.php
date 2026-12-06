
@extends('layouts.app')

@section('content')
    <div class="container py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="mb-1">Личный кабинет</h1>
                <p class="text-muted mb-0">
                    Избранные партии пользователя {{ $user->name }}
                </p>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($games->count() > 0)
            <div class="row g-3">
                @foreach ($games as $game)
                    <div class="col-12">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">

                                    <div>
                                        <h5 class="card-title mb-2">
                                            {{ $game->white_name }}
                                            <span class="text-muted">—</span>
                                            {{ $game->black_name }}
                                        </h5>

                                        <p class="text-muted mb-1">
                                            Дата партии:
                                            {{ $game->start_time
                                                ? \Carbon\Carbon::parse($game->start_time)->format('d.m.Y H:i')
                                                : 'Не указана' }}
                                        </p>

                                        @if ($game->winner)
                                            <p class="mb-0">
                                                <strong>Победитель:</strong>
                                                {{ $game->winner }}
                                            </p>
                                        @endif
                                    </div>

                                    <div class="d-flex flex-wrap gap-2">
                                        <a
                                            href="{{ url('/game/' . $game->id) }}"
                                            class="btn btn-primary"
                                        >
                                            Открыть партию
                                        </a>

                                        <form
                                            method="POST"
                                            action="{{ route('game.favorite', $game->id) }}"
                                        >
                                            @csrf

                                            <button
                                                type="submit"
                                                class="btn btn-outline-danger"
                                            >
                                                Убрать из избранного
                                            </button>
                                        </form>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4">
                {{ $games->links() }}
            </div>
        @else
            <div class="card shadow-sm">
                <div class="card-body text-center py-5">
                    <h4 class="mb-2">Избранных партий пока нет</h4>

                    <p class="text-muted mb-3">
                        Открой интересующую партию и добавь её в избранное,
                        чтобы она появилась здесь.
                    </p>

                    <a href="{{ url('/game') }}" class="btn btn-primary">
                        Перейти к списку партий
                    </a>
                </div>
            </div>
        @endif

    </div>
@endsection
