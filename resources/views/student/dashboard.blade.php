@extends('layouts.layout')

@section('title', 'Мои занятия — Учебная платформа')

@section(
    'description',
    'Личный кабинет ученика: предстоящие занятия и записи.'
)

{{-- Заменяем обычное меню на меню ученика --}}
@section('navigation')
    @include('layouts.nav-student')
@endsection

{{-- На странице кабинета подвал не отображаем --}}
@section('footer')
@endsection

@section('content')
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="lg:grid lg:grid-cols-[216px_minmax(0,1fr)] lg:gap-8 xl:gap-10">

            {{-- Боковое меню --}}
            @include('layouts.sidebar-student')

            {{--
                Сюда перенеси содержимое из предыдущего дашборда:

                1. Заголовок «Мои занятия»
                2. Вкладки
                3. Блоки предстоящих и прошедших занятий

                Важно: не добавляй здесь ещё один <main>.
                Он уже находится в layouts.layout.
            --}}
            <div class="min-w-0 pb-16 pt-8 sm:pt-10 lg:pt-12">

                {{-- Заголовок --}}
                <div class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="text-sm font-medium text-stone-500">
                            Личный кабинет
                        </p>

                        <h1 class="mt-1 text-3xl font-bold tracking-tight text-stone-900 sm:text-4xl">
                            Мои занятия
                        </h1>

                        <p class="mt-3 max-w-2xl text-sm leading-6 text-stone-600 sm:text-base">
                            Здесь будут отображаться ваши предстоящие занятия
                            и записи прошедших занятий.
                        </p>
                    </div>
                </div>

                {{-- Временное пустое состояние до подключения занятий --}}
                <div class="mt-8 rounded-2xl border border-stone-200 bg-white px-6 py-12 text-center shadow-sm">
                    <div
                        class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-orange-100 text-orange-700"
                        aria-hidden="true"
                    >
                        <svg
                            class="h-6 w-6"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.7"
                        >
                            <rect x="3" y="5" width="18" height="15" rx="2" />
                            <path stroke-linecap="round" d="M3 9h18M8 3v4m8-4v4" />
                        </svg>
                    </div>

                    <h2 class="mt-4 text-lg font-bold text-stone-900">
                        Занятий пока нет
                    </h2>

                    <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-stone-500">
                        Когда вы запишетесь на занятие, оно появится здесь.
                    </p>
                </div>

            </div>
        </div>
    </div>
@endsection