@extends('layouts.layout')

@section('title', 'Подготовка к ОГЭ и ЕГЭ — Учебная платформа')

@section('description', 'Групповые онлайн-занятия для подготовки к ОГЭ и ЕГЭ, учебные видео и справочник по школьным
    предметам.')

@section('content')

    {{-- Первый экран --}}
    <section class="overflow-hidden bg-orange-50">
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-5 py-16 lg:grid-cols-2 lg:gap-16 lg:px-8 lg:py-24">

            <div>
                <span
                    class="inline-flex items-center gap-2 rounded-full border border-orange-200 bg-white px-4 py-2 text-xs font-bold uppercase tracking-wider text-orange-800">
                    <span class="h-2 w-2 rounded-full bg-orange-500" aria-hidden="true"></span>

                    Подготовка к ОГЭ и ЕГЭ
                </span>

                <h1
                    class="mt-6 max-w-2xl text-4xl font-bold leading-tight tracking-tight text-stone-900 sm:text-5xl lg:text-6xl">
                    Готовьтесь к ОГЭ и ЕГЭ
                    <span class="text-orange-700">
                        вместе с преподавателями
                    </span>
                </h1>

                <p class="mt-6 max-w-xl text-base leading-7 text-stone-600 sm:text-lg">
                    Выбирайте темы, записывайтесь на групповые онлайн-занятия
                    и возвращайтесь к их записям.
                </p>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    @guest
                        <a href=""
                            class="inline-flex items-center justify-center rounded-xl bg-orange-600 px-6 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-orange-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-600">
                            Начать подготовку
                            <span class="ml-2" aria-hidden="true">→</span>
                        </a>
                    @else
                        <a href=""
                            class="inline-flex items-center justify-center rounded-xl bg-orange-600 px-6 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-orange-700">
                            Мой профиль
                            <span class="ml-2" aria-hidden="true">→</span>
                        </a>
                    @endguest

                    <a href="#how-it-works"
                        class="inline-flex items-center justify-center rounded-xl border border-stone-300 bg-white px-6 py-3.5 text-sm font-semibold text-stone-700 transition hover:border-orange-300 hover:text-orange-800">
                        Как это работает
                    </a>
                </div>

                <p class="mt-5 text-sm text-stone-500">
                    Регистрация бесплатная. Занятия оплачиваются отдельно.
                </p>
            </div>

            {{-- Пример карточки занятия --}}
            <div class="relative mx-auto w-full max-w-lg">
                <div class="absolute -left-6 top-10 h-32 w-32 rounded-full bg-orange-200/60 blur-3xl" aria-hidden="true">
                </div>

                <div class="absolute -right-6 bottom-0 h-40 w-40 rounded-full bg-amber-200/60 blur-3xl" aria-hidden="true">
                </div>

                <div
                    class="relative rounded-3xl border border-orange-100 bg-white p-5 shadow-xl shadow-orange-900/5 sm:p-7">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-orange-700">
                                Пример занятия
                            </p>

                            <h2 class="mt-2 text-xl font-bold text-stone-900 sm:text-2xl">
                                Разбираем тему вместе
                            </h2>
                        </div>

                        <span class="rounded-full bg-orange-100 px-3 py-1.5 text-xs font-semibold text-orange-800">
                            Онлайн
                        </span>
                    </div>

                    <div class="mt-6 flex aspect-video items-center justify-center rounded-2xl bg-orange-50">
                        <div class="text-center">
                            <div
                                class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-white text-orange-600 shadow-sm">
                                <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="1.6" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 5.75A2.75 2.75 0 0 1 5.75 3h12.5A2.75 2.75 0 0 1 21 5.75v8.5A2.75 2.75 0 0 1 18.25 17H5.75A2.75 2.75 0 0 1 3 14.25v-8.5ZM8 21h8m-4-4v4" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m10 7 4 2.5-4 2.5V7Z" />
                                </svg>
                            </div>

                            <p class="mt-3 text-sm font-semibold text-stone-700">
                                Групповое онлайн-занятие
                            </p>
                        </div>
                    </div>

                    <div class="mt-5 flex flex-wrap gap-2">
                        <span class="rounded-lg bg-stone-100 px-3 py-2 text-xs font-semibold text-stone-600">
                            Теория
                        </span>

                        <span class="rounded-lg bg-stone-100 px-3 py-2 text-xs font-semibold text-stone-600">
                            Разбор задач
                        </span>

                        <span class="rounded-lg bg-stone-100 px-3 py-2 text-xs font-semibold text-stone-600">
                            Запись для участников
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Как это работает --}}
    <section id="how-it-works" class="scroll-mt-6 py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-5 lg:px-8">
            <div class="max-w-2xl">
                <p class="text-sm font-bold uppercase tracking-wider text-orange-700">
                    Всё просто
                </p>

                <h2 class="mt-3 text-3xl font-bold tracking-tight text-stone-900 sm:text-4xl">
                    Как это работает
                </h2>

                <p class="mt-4 text-base leading-7 text-stone-600">
                    Выберите подходящую тему и готовьтесь к экзаменам
                    вместе с преподавателем и другими учениками.
                </p>
            </div>

            <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <article class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                    <span
                        class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-100 text-sm font-bold text-orange-800">
                        01
                    </span>

                    <h3 class="mt-5 text-lg font-bold text-stone-900">
                        Зарегистрируйтесь
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-stone-600">
                        Создайте бесплатный аккаунт и подтвердите электронную почту.
                    </p>
                </article>

                <article class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                    <span
                        class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-100 text-sm font-bold text-orange-800">
                        02
                    </span>

                    <h3 class="mt-5 text-lg font-bold text-stone-900">
                        Выберите занятие
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-stone-600">
                        Найдите подходящую тему и время, затем запишитесь на занятие.
                    </p>
                </article>

                <article class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                    <span
                        class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-100 text-sm font-bold text-orange-800">
                        03
                    </span>

                    <h3 class="mt-5 text-lg font-bold text-stone-900">
                        Присоединитесь
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-stone-600">
                        Перейдите на онлайн-встречу по ссылке в личном кабинете.
                    </p>
                </article>

                <article class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                    <span
                        class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-100 text-sm font-bold text-orange-800">
                        04
                    </span>

                    <h3 class="mt-5 text-lg font-bold text-stone-900">
                        Повторите тему
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-stone-600">
                        Вернитесь к записи после занятия, когда она станет доступна.
                    </p>
                </article>
            </div>
        </div>
    </section>

    {{-- Предметы --}}
    <section class="border-y border-stone-200 bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-5 lg:px-8">

            <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-2xl">
                    <p class="text-sm font-bold uppercase tracking-wider text-orange-700">
                        Выбирайте направление
                    </p>

                    <h2 class="mt-3 text-3xl font-bold tracking-tight text-stone-900 sm:text-4xl">
                        Подготовка по школьным предметам
                    </h2>

                    <p class="mt-4 text-base leading-7 text-stone-600">
                        Повторяйте теорию и разбирайте задания, которые встречаются
                        на ОГЭ и ЕГЭ.
                    </p>
                </div>

                <span
                    class="self-start rounded-full border border-orange-200 bg-orange-50 px-4 py-2 text-sm font-semibold text-orange-800 sm:self-auto">
                    ОГЭ и ЕГЭ
                </span>
            </div>

            <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">

                <article
                    class="rounded-2xl border border-stone-200 bg-stone-50 p-6 transition hover:-translate-y-1 hover:border-orange-200 hover:shadow-sm motion-reduce:transform-none">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-orange-100 text-lg font-bold text-orange-700"
                        aria-hidden="true">
                        ∑
                    </div>

                    <h3 class="mt-5 text-lg font-bold text-stone-900">
                        Математика
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-stone-600">
                        Уравнения, функции, геометрия и разбор задач.
                    </p>
                </article>

                <article
                    class="rounded-2xl border border-stone-200 bg-stone-50 p-6 transition hover:-translate-y-1 hover:border-orange-200 hover:shadow-sm motion-reduce:transform-none">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-100 text-lg font-bold text-amber-800"
                        aria-hidden="true">
                        Аа
                    </div>

                    <h3 class="mt-5 text-lg font-bold text-stone-900">
                        Русский язык
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-stone-600">
                        Правила, работа с текстом и подготовка к сочинению.
                    </p>
                </article>

                <article
                    class="rounded-2xl border border-stone-200 bg-stone-50 p-6 transition hover:-translate-y-1 hover:border-orange-200 hover:shadow-sm motion-reduce:transform-none">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-orange-100 text-lg font-bold text-orange-700"
                        aria-hidden="true">
                        F
                    </div>

                    <h3 class="mt-5 text-lg font-bold text-stone-900">
                        Физика
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-stone-600">
                        Формулы, физические явления и решение заданий.
                    </p>
                </article>

                <article
                    class="rounded-2xl border border-stone-200 bg-stone-50 p-6 transition hover:-translate-y-1 hover:border-orange-200 hover:shadow-sm motion-reduce:transform-none">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-100 text-sm font-bold text-amber-800"
                        aria-hidden="true">
                        EN
                    </div>

                    <h3 class="mt-5 text-lg font-bold text-stone-900">
                        Английский язык
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-stone-600">
                        Грамматика, лексика и практика экзаменационных заданий.
                    </p>
                </article>

            </div>

            <p class="mt-5 text-sm leading-6 text-stone-500">
                Список доступных занятий и преподавателей можно посмотреть после регистрации.
            </p>

        </div>
    </section>

    {{-- Возможности платформы --}}
    <section id="features" class="scroll-mt-6 bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-5 lg:px-8">
            <div class="max-w-2xl">
                <p class="text-sm font-bold uppercase tracking-wider text-orange-700">
                    Учитесь в своём темпе
                </p>

                <h2 class="mt-3 text-3xl font-bold tracking-tight text-stone-900 sm:text-4xl">
                    Возможности платформы
                </h2>

                <p class="mt-4 text-base leading-7 text-stone-600">
                    Занимайтесь с преподавателями и используйте материалы
                    для самостоятельной подготовки.
                </p>
            </div>

            <div class="mt-10 grid gap-5 md:grid-cols-2">

                <article class="rounded-3xl border border-stone-200 bg-stone-50 p-6 sm:p-8">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-orange-100 text-orange-700"
                        aria-hidden="true">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 10.5 19.5 8v8L15 13.5M4.5 6.5h8A2.5 2.5 0 0 1 15 9v6a2.5 2.5 0 0 1-2.5 2.5h-8A2.5 2.5 0 0 1 2 15V9a2.5 2.5 0 0 1 2.5-2.5Z" />
                        </svg>
                    </div>

                    <h3 class="mt-5 text-xl font-bold text-stone-900">
                        Групповые занятия
                    </h3>

                    <p class="mt-3 text-sm leading-7 text-stone-600">
                        Выбирайте интересующую тему и присоединяйтесь к онлайн-занятию
                        с преподавателем и другими школьниками.
                    </p>
                </article>

                <article class="rounded-3xl border border-stone-200 bg-stone-50 p-6 sm:p-8">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-orange-100 text-orange-700"
                        aria-hidden="true">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.7">
                            <circle cx="12" cy="12" r="9" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="m10 8 5 4-5 4V8Z" />
                        </svg>
                    </div>

                    <h3 class="mt-5 text-xl font-bold text-stone-900">
                        Записи занятий
                    </h3>

                    <p class="mt-3 text-sm leading-7 text-stone-600">
                        Возвращайтесь к разбору темы после встречи.
                        Опубликованные записи доступны участникам
                        соответствующих занятий.
                    </p>
                </article>

                <article class="rounded-3xl border border-stone-200 bg-stone-50 p-6 sm:p-8">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-orange-100 text-orange-700"
                        aria-hidden="true">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4 5.5A2.5 2.5 0 0 1 6.5 3h11A2.5 2.5 0 0 1 20 5.5v13a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 18.5v-13Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="m10 8 5 4-5 4V8Z" />
                        </svg>
                    </div>

                    <h3 class="mt-5 text-xl font-bold text-stone-900">
                        Видео для подготовки
                    </h3>

                    <p class="mt-3 text-sm leading-7 text-stone-600">
                        После регистрации изучайте учебные видео по предметам
                        и повторяйте важные темы в удобное время.
                    </p>
                </article>

                <article class="rounded-3xl border border-stone-200 bg-stone-50 p-6 sm:p-8">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-orange-100 text-orange-700"
                        aria-hidden="true">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6.5C9.8 4.8 6.8 4.3 3.5 5v13c3.3-.7 6.3-.2 8.5 1.5m0-13C14.2 4.8 17.2 4.3 20.5 5v13c-3.3-.7-6.3-.2-8.5 1.5m0-13v13" />
                        </svg>
                    </div>

                    <h3 class="mt-5 text-xl font-bold text-stone-900">
                        Справочник
                    </h3>

                    <p class="mt-3 text-sm leading-7 text-stone-600">
                        Изучайте теорию, формулы и примеры по школьным предметам.
                        Справочник открыт без регистрации.
                    </p>

                    <a href=""
                        class="mt-4 inline-flex text-sm font-semibold text-orange-700 transition hover:text-orange-900">
                        Открыть справочник
                        <span class="ml-1" aria-hidden="true">→</span>
                    </a>
                </article>

            </div>
        </div>
    </section>

    {{-- Как проходит занятие --}}
    <section class="overflow-hidden bg-stone-50 py-16 sm:py-20">
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-5 lg:grid-cols-2 lg:gap-20 lg:px-8">

            <div>
                <p class="text-sm font-bold uppercase tracking-wider text-orange-700">
                    Формат обучения
                </p>

                <h2 class="mt-3 max-w-xl text-3xl font-bold tracking-tight text-stone-900 sm:text-4xl">
                    Разбирайте сложные темы шаг за шагом
                </h2>

                <p class="mt-5 max-w-xl text-base leading-7 text-stone-600">
                    На групповом онлайн-занятии преподаватель объясняет тему
                    и показывает, как применять знания при решении задач.
                </p>

                <ul class="mt-7 space-y-5">
                    <li class="flex gap-4">
                        <span
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-orange-100 text-orange-700"
                            aria-hidden="true">
                            ✓
                        </span>

                        <div>
                            <h3 class="font-bold text-stone-900">
                                Разбираете теорию
                            </h3>

                            <p class="mt-1 text-sm leading-6 text-stone-600">
                                Повторяете основные правила и понятия по выбранной теме.
                            </p>
                        </div>
                    </li>

                    <li class="flex gap-4">
                        <span
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-orange-100 text-orange-700"
                            aria-hidden="true">
                            ✓
                        </span>

                        <div>
                            <h3 class="font-bold text-stone-900">
                                Смотрите разбор заданий
                            </h3>

                            <p class="mt-1 text-sm leading-6 text-stone-600">
                                Следите за ходом решения вместе с преподавателем.
                            </p>
                        </div>
                    </li>

                    <li class="flex gap-4">
                        <span
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-orange-100 text-orange-700"
                            aria-hidden="true">
                            ✓
                        </span>

                        <div>
                            <h3 class="font-bold text-stone-900">
                                Возвращаетесь к материалам
                            </h3>

                            <p class="mt-1 text-sm leading-6 text-stone-600">
                                После занятия участники могут открыть опубликованную запись.
                            </p>
                        </div>
                    </li>
                </ul>
            </div>

            {{-- Иллюстративная карточка --}}
            <div class="relative mx-auto w-full max-w-lg">
                <div class="absolute -inset-4 rounded-3xl bg-orange-100/70" aria-hidden="true"></div>

                <div class="relative rounded-3xl border border-stone-200 bg-white p-6 shadow-xl shadow-stone-900/5 sm:p-8">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <p class="text-sm font-semibold text-stone-500">
                            Пример темы
                        </p>

                        <span class="rounded-full bg-orange-100 px-3 py-1.5 text-xs font-semibold text-orange-800">
                            Математика · ОГЭ
                        </span>
                    </div>

                    <h3 class="mt-5 text-2xl font-bold text-stone-900">
                        Квадратные уравнения
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-stone-600">
                        От основных правил до разбора задач.
                    </p>

                    <div class="mt-6 rounded-2xl border border-orange-100 bg-orange-50 px-5 py-6 text-center">
                        <p class="text-xs font-bold uppercase tracking-wider text-orange-700">
                            Вспомним формулу
                        </p>

                        <p class="mt-3 text-2xl font-semibold tracking-wide text-stone-800 sm:text-3xl">
                            D = b² − 4ac
                        </p>
                    </div>

                    <div class="mt-6 space-y-3 border-t border-stone-100 pt-5 text-sm text-stone-600">
                        <div class="flex items-center gap-3">
                            <span class="h-2 w-2 rounded-full bg-orange-500" aria-hidden="true"></span>
                            Объяснение темы
                        </div>

                        <div class="flex items-center gap-3">
                            <span class="h-2 w-2 rounded-full bg-orange-500" aria-hidden="true"></span>
                            Примеры решений
                        </div>

                        <div class="flex items-center gap-3">
                            <span class="h-2 w-2 rounded-full bg-orange-500" aria-hidden="true"></span>
                            Практика по теме
                        </div>
                    </div>

                    <p class="mt-5 text-xs leading-5 text-stone-400">
                        Иллюстрация формата, а не анонс конкретного занятия.
                    </p>
                </div>
            </div>

        </div>
    </section>

    {{-- Самостоятельная подготовка --}}
    <section class="bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-5 lg:px-8">

            <div class="grid overflow-hidden rounded-3xl border border-stone-200 lg:grid-cols-2">

                <div class="bg-orange-50 p-7 sm:p-10 lg:p-12">
                    <p class="text-sm font-bold uppercase tracking-wider text-orange-700">
                        В удобное время
                    </p>

                    <h2 class="mt-3 text-3xl font-bold tracking-tight text-stone-900 sm:text-4xl">
                        Продолжайте подготовку самостоятельно
                    </h2>

                    <p class="mt-5 max-w-lg text-base leading-7 text-stone-600">
                        Возвращайтесь к нужной теме, изучайте материалы
                        и повторяйте то, что уже прошли.
                    </p>
                </div>

                <div class="space-y-6 bg-white p-7 sm:p-10 lg:p-12">

                    <div class="flex gap-4">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-orange-100 text-orange-700"
                            aria-hidden="true">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.7">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 6.5C9.8 4.8 6.8 4.3 3.5 5v13c3.3-.7 6.3-.2 8.5 1.5m0-13C14.2 4.8 17.2 4.3 20.5 5v13c-3.3-.7-6.3-.2-8.5 1.5m0-13v13" />
                            </svg>
                        </div>

                        <div>
                            <h3 class="text-lg font-bold text-stone-900">
                                Открытый справочник
                            </h3>

                            <p class="mt-2 text-sm leading-6 text-stone-600">
                                Теория и примеры по школьным предметам доступны
                                даже без регистрации.
                            </p>

                            <a href=""
                                class="mt-3 inline-flex text-sm font-semibold text-orange-700 transition hover:text-orange-900">
                                Перейти в справочник
                                <span class="ml-1" aria-hidden="true">→</span>
                            </a>
                        </div>
                    </div>

                    <div class="border-t border-stone-100"></div>

                    <div class="flex gap-4">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-orange-100 text-orange-700"
                            aria-hidden="true">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.7">
                                <circle cx="12" cy="12" r="9" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="m10 8 5 4-5 4V8Z" />
                            </svg>
                        </div>

                        <div>
                            <h3 class="text-lg font-bold text-stone-900">
                                Учебные видео
                            </h3>

                            <p class="mt-2 text-sm leading-6 text-stone-600">
                                Зарегистрированные ученики получают доступ к видео
                                для подготовки к ОГЭ и ЕГЭ.
                            </p>

                            @guest
                                <a href=""
                                    class="mt-3 inline-flex text-sm font-semibold text-orange-700 transition hover:text-orange-900">
                                    Создать аккаунт
                                    <span class="ml-1" aria-hidden="true">→</span>
                                </a>
                            @endguest
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>

    {{-- Блок для будущих репетиторов --}}
    <section id="for-tutors" class="scroll-mt-6 py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-5 lg:px-8">
            <div
                class="grid gap-8 rounded-3xl border border-orange-200 bg-orange-50 p-7 sm:p-10 lg:grid-cols-[1fr_auto] lg:items-center lg:p-12">

                <div class="max-w-2xl">
                    <p class="text-sm font-bold uppercase tracking-wider text-orange-700">
                        Преподавателям
                    </p>

                    <h2 class="mt-3 text-3xl font-bold tracking-tight text-stone-900 sm:text-4xl">
                        Помогайте школьникам готовиться к экзаменам
                    </h2>

                    <p class="mt-4 text-base leading-7 text-stone-600">
                        Хотите проводить групповые занятия и делиться знаниями?
                        Расскажите о своём образовании и опыте в анкете кандидата.
                    </p>

                    <p class="mt-3 text-sm leading-6 text-stone-500">
                        После рассмотрения анкеты мы свяжемся с вами.
                    </p>
                </div>

                <a href=""
                    class="inline-flex items-center justify-center rounded-xl bg-orange-600 px-6 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-orange-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-600">
                    Заполнить анкету
                    <span class="ml-2" aria-hidden="true">→</span>
                </a>
            </div>
        </div>
    </section>

    {{-- Частые вопросы --}}
    <section id="faq" class="bg-white py-16 sm:py-20">
        <div class="mx-auto grid max-w-7xl gap-10 px-5 lg:grid-cols-[1fr_1.4fr] lg:gap-16 lg:px-8">

            <div>
                <p class="text-sm font-bold uppercase tracking-wider text-orange-700">
                    Полезно знать
                </p>

                <h2 class="mt-3 text-3xl font-bold tracking-tight text-stone-900 sm:text-4xl">
                    Частые вопросы
                </h2>

                <p class="mt-4 max-w-md text-base leading-7 text-stone-600">
                    Коротко о регистрации, занятиях и учебных материалах.
                </p>
            </div>

            <div class="space-y-3">

                <details class="group rounded-2xl border border-stone-200 bg-stone-50">
                    <summary
                        class="flex cursor-pointer list-none items-center justify-between gap-4 px-5 py-5 text-left font-semibold text-stone-900">
                        Регистрация платная?

                        <span class="text-xl font-normal text-orange-700 transition group-open:rotate-45"
                            aria-hidden="true">+</span>
                    </summary>

                    <p class="px-5 pb-5 text-sm leading-6 text-stone-600">
                        Нет, создать аккаунт можно бесплатно.
                        Групповые занятия оплачиваются отдельно.
                    </p>
                </details>

                <details class="group rounded-2xl border border-stone-200 bg-stone-50">
                    <summary
                        class="flex cursor-pointer list-none items-center justify-between gap-4 px-5 py-5 text-left font-semibold text-stone-900">
                        Нужно ли платить за занятия?

                        <span class="text-xl font-normal text-orange-700 transition group-open:rotate-45"
                            aria-hidden="true">+</span>
                    </summary>

                    <p class="px-5 pb-5 text-sm leading-6 text-stone-600">
                        Да, групповые занятия платные. Информация о занятиях
                        и их стоимости доступна после регистрации.
                    </p>
                </details>

                <details class="group rounded-2xl border border-stone-200 bg-stone-50">
                    <summary
                        class="flex cursor-pointer list-none items-center justify-between gap-4 px-5 py-5 text-left font-semibold text-stone-900">
                        Кто может посмотреть запись занятия?

                        <span class="text-xl font-normal text-orange-700 transition group-open:rotate-45"
                            aria-hidden="true">+</span>
                    </summary>

                    <p class="px-5 pb-5 text-sm leading-6 text-stone-600">
                        Опубликованная запись группового занятия доступна
                        зарегистрированным ученикам, которые участвовали в нём.
                    </p>
                </details>

                <details class="group rounded-2xl border border-stone-200 bg-stone-50">
                    <summary
                        class="flex cursor-pointer list-none items-center justify-between gap-4 px-5 py-5 text-left font-semibold text-stone-900">
                        Можно ли пользоваться справочником без регистрации?

                        <span class="text-xl font-normal text-orange-700 transition group-open:rotate-45"
                            aria-hidden="true">+</span>
                    </summary>

                    <p class="px-5 pb-5 text-sm leading-6 text-stone-600">
                        Да, справочник открыт для всех посетителей платформы.
                    </p>
                </details>

            </div>
        </div>
    </section>

    {{-- Финальный призыв --}}
    <section class="px-5 py-16 sm:py-20 lg:px-8">
        <div class="mx-auto max-w-7xl overflow-hidden rounded-3xl bg-orange-700 px-6 py-12 text-center sm:px-12 sm:py-16">

            <p class="text-sm font-bold uppercase tracking-wider text-orange-100">
                Начните с первого шага
            </p>

            <h2 class="mx-auto mt-3 max-w-3xl text-3xl font-bold tracking-tight text-white sm:text-4xl">
                Подготовка к экзаменам начинается с понятного плана
            </h2>

            <p class="mx-auto mt-4 max-w-2xl text-base leading-7 text-orange-50">
                Создайте аккаунт, выбирайте подходящие темы и занимайтесь
                вместе с преподавателями.
            </p>

            <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
                @guest
                    <a href=""
                        class="inline-flex items-center justify-center rounded-xl bg-white px-6 py-3.5 text-sm font-bold text-orange-800 shadow-sm transition hover:bg-orange-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                        Зарегистрироваться бесплатно
                        <span class="ml-2" aria-hidden="true">→</span>
                    </a>
                @else
                    <a href=""
                        class="inline-flex items-center justify-center rounded-xl bg-white px-6 py-3.5 text-sm font-bold text-orange-800 shadow-sm transition hover:bg-orange-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                        Перейти в профиль
                        <span class="ml-2" aria-hidden="true">→</span>
                    </a>
                @endguest

                <a href=""
                    class="inline-flex items-center justify-center rounded-xl border border-orange-200 px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-orange-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                    Открыть справочник
                </a>
            </div>

            <p class="mt-5 text-sm text-orange-100">
                Регистрация бесплатная. Занятия оплачиваются отдельно.
            </p>

        </div>
    </section>

@endsection
