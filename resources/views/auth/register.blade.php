@extends('layouts.layout')

@section('title', 'Регистрация ученика — Учебная платформа')

@section('description', 'Создайте аккаунт ученика для подготовки к ОГЭ и ЕГЭ.')

@section('content')
    <section class="py-12 sm:py-16">
        <div class="mx-auto max-w-3xl px-5 lg:px-8">

            {{-- Заголовок --}}
            <div class="text-center">


                <h1 class="mt-4 text-3xl font-bold tracking-tight text-stone-900 sm:text-4xl">
                    Создайте аккаунт
                </h1>

                <p class="mx-auto mt-3 max-w-xl text-sm leading-6 text-stone-600 sm:text-base">
                    После регистрации и подтверждения почты вы сможете выбрать
                    занятие и получить доступ к учебным материалам.
                </p>
            </div>

            {{-- Форма --}}
            <div class="mt-8 rounded-3xl border border-stone-200 bg-white p-5 shadow-sm sm:p-8">

                @if ($errors->any())
                    <div role="alert"
                        class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        Проверьте заполненные поля и попробуйте ещё раз.
                    </div>
                @endif

                <form method="POST" action="{{ route('register.store') }}" class="space-y-6">
                    @csrf

                    {{-- ФИО --}}
                    {{-- Имя, фамилия и отчество --}}
                    <div class="grid gap-6 sm:grid-cols-2">

                        {{-- Фамилия --}}
                        <div>
                            <label for="last_name" class="block text-sm font-semibold text-stone-800">
                                Фамилия
                                <span class="text-orange-700" aria-hidden="true">*</span>
                            </label>

                            <input id="last_name" type="text" name="last_name" value="{{ old('last_name') }}"
                                autocomplete="family-name" required maxlength="255"
                                @error('last_name')
                aria-invalid="true"
                aria-describedby="last-name-error"
            @enderror
                                class="mt-2 block w-full rounded-xl border border-stone-300 bg-white px-4 py-3 text-sm text-stone-900 placeholder:text-stone-400 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-200"
                                placeholder="Иванов">

                            @error('last_name')
                                <p id="last-name-error" class="mt-2 text-sm text-red-700">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Имя --}}
                        <div>
                            <label for="first_name" class="block text-sm font-semibold text-stone-800">
                                Имя
                                <span class="text-orange-700" aria-hidden="true">*</span>
                            </label>

                            <input id="first_name" type="text" name="first_name" value="{{ old('first_name') }}"
                                autocomplete="given-name" required maxlength="255"
                                @error('first_name')
                aria-invalid="true"
                aria-describedby="first-name-error"
            @enderror
                                class="mt-2 block w-full rounded-xl border border-stone-300 bg-white px-4 py-3 text-sm text-stone-900 placeholder:text-stone-400 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-200"
                                placeholder="Иван">

                            @error('first_name')
                                <p id="first-name-error" class="mt-2 text-sm text-red-700">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Отчество --}}
                        <div class="sm:col-span-2">
                            <label for="middle_name" class="block text-sm font-semibold text-stone-800">
                                Отчество
                                <span class="font-normal text-stone-500">(если есть)</span>
                            </label>

                            <input id="middle_name" type="text" name="middle_name" value="{{ old('middle_name') }}"
                                autocomplete="additional-name" maxlength="255"
                                @error('middle_name')
                aria-invalid="true"
                aria-describedby="middle-name-error"
            @enderror
                                class="mt-2 block w-full rounded-xl border border-stone-300 bg-white px-4 py-3 text-sm text-stone-900 placeholder:text-stone-400 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-200"
                                placeholder="Иванович">

                            @error('middle_name')
                                <p id="middle-name-error" class="mt-2 text-sm text-red-700">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                    </div>

                    <div class="grid gap-6 sm:grid-cols-2">
                        {{-- Почта --}}
                        <div>
                            <label for="email" class="block text-sm font-semibold text-stone-800">
                                Электронная почта
                            </label>

                            <input id="email" type="email" name="email" value="{{ old('email') }}"
                                autocomplete="email" required maxlength="255"
                                @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                                class="mt-2 block w-full rounded-xl border border-stone-300 bg-white px-4 py-3 text-sm text-stone-900 placeholder:text-stone-400 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-200"
                                placeholder="name@example.ru">

                            @error('email')
                                <p id="email-error" class="mt-2 text-sm text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Телефон --}}
                        <div>
                            <label for="phone" class="block text-sm font-semibold text-stone-800">
                                Номер телефона
                            </label>

                            <input id="phone" type="tel" name="phone" value="{{ old('phone') }}"
                                autocomplete="tel" required maxlength="30"
                                @error('phone') aria-invalid="true" aria-describedby="phone-error" @enderror
                                class="mt-2 block w-full rounded-xl border border-stone-300 bg-white px-4 py-3 text-sm text-stone-900 placeholder:text-stone-400 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-200"
                                placeholder="+7 999 123-45-67">

                            @error('phone')
                                <p id="phone-error" class="mt-2 text-sm text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Класс --}}
                        <div>
                            <label for="grade" class="block text-sm font-semibold text-stone-800">
                                Класс
                            </label>

                            <select id="grade" name="grade" required
                                @error('grade') aria-invalid="true" aria-describedby="grade-error" @enderror
                                class="mt-2 block w-full rounded-xl border border-stone-300 bg-white px-4 py-3 text-sm text-stone-900 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-200">
                                <option value="">Выберите класс</option>
                                @foreach ([8, 9, 10, 11] as $grade)
                                    <option value="{{ $grade }}" @selected(old('grade') == $grade)>
                                        {{ $grade }} класс
                                    </option>
                                @endforeach
                            </select>

                            @error('grade')
                                <p id="grade-error" class="mt-2 text-sm text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Город --}}
                        <div>
                            <label for="city" class="block text-sm font-semibold text-stone-800">
                                Город
                            </label>

                            <input id="city" type="text" name="city" value="{{ old('city') }}"
                                autocomplete="address-level2" required maxlength="255"
                                @error('city') aria-invalid="true" aria-describedby="city-error" @enderror
                                class="mt-2 block w-full rounded-xl border border-stone-300 bg-white px-4 py-3 text-sm text-stone-900 placeholder:text-stone-400 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-200"
                                placeholder="Например, Казань">

                            @error('city')
                                <p id="city-error" class="mt-2 text-sm text-red-700">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Часовой пояс --}}
                    <div>
                        <label for="timezone" class="block text-sm font-semibold text-stone-800">
                            Часовой пояс
                        </label>

                        <select id="timezone" name="timezone" required
                            aria-describedby="timezone-help @error('timezone') timezone-error @enderror"
                            @error('timezone') aria-invalid="true" @enderror
                            class="mt-2 block w-full rounded-xl border border-stone-300 bg-white px-4 py-3 text-sm text-stone-900 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-200">
                            <option value="">Выберите часовой пояс</option>

                            @foreach ([
            'Europe/Kaliningrad' => 'Калининград — UTC+2',
            'Europe/Moscow' => 'Москва — UTC+3',
            'Europe/Samara' => 'Самара — UTC+4',
            'Asia/Yekaterinburg' => 'Екатеринбург — UTC+5',
            'Asia/Omsk' => 'Омск — UTC+6',
            'Asia/Krasnoyarsk' => 'Красноярск — UTC+7',
            'Asia/Irkutsk' => 'Иркутск — UTC+8',
            'Asia/Yakutsk' => 'Якутск — UTC+9',
            'Asia/Vladivostok' => 'Владивосток — UTC+10',
            'Asia/Magadan' => 'Магадан — UTC+11',
            'Asia/Kamchatka' => 'Камчатка — UTC+12',
        ] as $value => $label)
                                <option value="{{ $value }}" @selected(old('timezone') === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>

                        <p id="timezone-help" class="mt-2 text-xs leading-5 text-stone-500">
                            Выберите пояс своего города, чтобы время занятий отображалось правильно.
                        </p>

                        @error('timezone')
                            <p id="timezone-error" class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid gap-6 sm:grid-cols-2">
                        {{-- Пароль --}}
                        <div>
                            <label for="password" class="block text-sm font-semibold text-stone-800">
                                Пароль
                            </label>

                            <input id="password" type="password" name="password" autocomplete="new-password" required
                                minlength="8"
                                aria-describedby="password-help @error('password') password-error @enderror"
                                @error('password') aria-invalid="true" @enderror
                                class="mt-2 block w-full rounded-xl border border-stone-300 bg-white px-4 py-3 text-sm text-stone-900 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-200">

                            <p id="password-help" class="mt-2 text-xs text-stone-500">
                                Не менее 8 символов.
                            </p>

                            @error('password')
                                <p id="password-error" class="mt-2 text-sm text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Подтверждение пароля --}}
                        <div>
                            <label for="password_confirmation" class="block text-sm font-semibold text-stone-800">
                                Повторите пароль
                            </label>

                            <input id="password_confirmation" type="password" name="password_confirmation"
                                autocomplete="new-password" required minlength="8"
                                class="mt-2 block w-full rounded-xl border border-stone-300 bg-white px-4 py-3 text-sm text-stone-900 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-200">
                        </div>
                    </div>

                    <button type="submit"
                        class="inline-flex w-full items-center justify-center rounded-xl bg-orange-600 px-6 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-orange-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-600">
                        Зарегистрироваться
                    </button>
                </form>

                <p class="mt-6 text-center text-sm text-stone-600">
                    Уже есть аккаунт?

                    <a href="{{ route('login') }}" class="font-semibold text-orange-700 transition hover:text-orange-900">
                        Войти
                    </a>
                </p>
            </div>

            <p class="mt-5 text-center text-sm leading-6 text-stone-500">
                Хотите преподавать на платформе?

                <a href="" class="font-semibold text-orange-700 transition hover:text-orange-900">
                    Заполните анкету кандидата
                </a>
            </p>

        </div>
    </section>
@endsection
