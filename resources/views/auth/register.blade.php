
@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white text-center py-3">
                        <h4 class="mb-0">Создание аккаунта</h4>
                    </div>

                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('register.store') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="name" class="form-label">
                                    Имя пользователя
                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    id="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name') }}"
                                    placeholder="Введите имя"
                                    required
                                    autofocus
                                >

                                @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>

                                <input
                                    type="email"
                                    name="email"
                                    id="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}"
                                    placeholder="Введите email"
                                    required
                                >

                                @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Пароль</label>

                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Минимум 8 символов"
                                    required
                                >

                                @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label">
                                    Повторите пароль
                                </label>

                                <input
                                    type="password"
                                    name="password_confirmation"
                                    id="password_confirmation"
                                    class="form-control"
                                    placeholder="Повторите пароль"
                                    required
                                >
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                Зарегистрироваться
                            </button>
                        </form>

                        <hr class="my-4">

                        <div class="text-center">
                            <span class="text-muted">Уже есть аккаунт?</span>
                            <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">
                                Войти
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
