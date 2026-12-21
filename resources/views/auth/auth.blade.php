@extends('layouts.layout')

@section('title', 'Вход — Учебная платформа')

@section(
    'description',
    'Войдите в аккаунт образовательной платформы.'
)

@section('content')
    <section class="py-12 sm:py-20">
        <div class="mx-auto max-w-lg px-5">

            {{-- Заголовок --}}
            <div class="text-center">
                <span class="inline-flex rounded-full bg-orange-100 px-4 py-2 text-xs font-bold uppercase tracking-wider text-orange-800">
                    Личный кабинет
                </span>

                <h1 class="mt-4 text-3xl font-bold tracking-tight text-stone-900 sm:text-4xl">
                    С возвращением!
                </h1>

                <p class="mt-3 text-sm leading-6 text-stone-600 sm:text-base">
                    Войдите, чтобы продолжить подготовку к экзаменам.
                </p>
            </div>

            {{-- Форма входа --}}
            <div class="mt-8 rounded-3xl border border-stone-200 bg-white p-5 shadow-sm sm:p-8">

                @if (session('status'))
                    <div
                        role="status"
                        class="mb-6 rounded-2xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800"
                    >
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div
                        role="alert"
                        class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800"
                    >
                        Проверьте данные для входа и попробуйте ещё раз.
                    </div>
                @endif

                <form method="POST" action="" class="space-y-6">
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-semibold text-stone-800">
                            Электронная почта
                        </label>

                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            autocomplete="email"
                            required
                            autofocus
                            @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                            class="mt-2 block w-full rounded-xl border border-stone-300 bg-white px-4 py-3 text-sm text-stone-900 placeholder:text-stone-400 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-200"
                            placeholder="name@example.ru"
                        >

                        @error('email')
                            <p id="email-error" class="mt-2 text-sm text-red-700">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-semibold text-stone-800">
                            Пароль
                        </label>

                        <input
                            id="password"
                            type="password"
                            name="password"
                            autocomplete="current-password"
                            required
                            @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                            class="mt-2 block w-full rounded-xl border border-stone-300 bg-white px-4 py-3 text-sm text-stone-900 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-200"
                        >

                        @error('password')
                            <p id="password-error" class="mt-2 text-sm text-red-700">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <label class="flex cursor-pointer items-center gap-3 text-sm text-stone-600">
                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                            @checked(old('remember'))
                            class="h-4 w-4 rounded border-stone-300 text-orange-600 focus:ring-orange-500"
                        >
                        Запомнить меня
                    </label>

                    <button
                        type="submit"
                        class="inline-flex w-full items-center justify-center rounded-xl bg-orange-600 px-6 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-orange-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-600"
                    >
                        Войти
                    </button>
                </form>

                <p class="mt-6 text-center text-sm text-stone-600">
                    Нет аккаунта?

                    <a
                        href=""
                        class="font-semibold text-orange-700 transition hover:text-orange-900"
                    >
                        Зарегистрироваться
                    </a>
                </p>
            </div>
        </div>
    </section>
@endsection