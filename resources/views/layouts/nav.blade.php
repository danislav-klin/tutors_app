<header class="border-b border-stone-200 bg-white">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-5 py-4 lg:px-8">

        {{-- Логотип --}}
        <a
            href="{{ route('home') }}"
            class="flex shrink-0 items-center gap-3"
            aria-label="Учебная платформа — на главную"
        >
            <span
                class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-600 text-lg font-bold text-white"
                aria-hidden="true"
            >
                У
            </span>

            <span class="text-sm font-bold leading-tight tracking-tight text-stone-900 sm:text-base">
                Учебная<br class="sm:hidden"> платформа
            </span>
        </a>

        {{-- Навигация для больших экранов --}}
        <nav
            class="hidden items-center gap-6 text-sm font-medium text-stone-600 lg:flex"
            aria-label="Основная навигация"
        >
            <a
                href="{{ route('home') }}#how-it-works"
                class="transition hover:text-orange-700"
            >
                Как это работает
            </a>

            <a
                href="{{ route('home') }}#features"
                class="transition hover:text-orange-700"
            >
                Возможности
            </a>

            {{-- Заменить ссылкой, когда появится маршрут справочника --}}
            <span class="text-stone-400">
                Справочник
                <span class="sr-only"> — скоро</span>
            </span>

            <a
                href="{{ route('home') }}#for-tutors"
                class="transition hover:text-orange-700"
            >
                Репетиторам
            </a>
        </nav>

        {{-- Действия для больших экранов --}}
        <div class="hidden items-center gap-3 lg:flex">
            @guest
                <a
                    href="{{ route('login') }}"
                    class="rounded-xl px-4 py-2.5 text-sm font-semibold text-stone-700 transition hover:bg-stone-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-600"
                >
                    Войти
                </a>

                <a
                    href="{{ route('register') }}"
                    class="rounded-xl bg-orange-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-orange-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-600"
                >
                    Зарегистрироваться
                </a>
            @else
                <span class="text-sm font-medium text-stone-600">
                    {{ auth()->user()->first_name }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button
                        type="submit"
                        class="rounded-xl border border-stone-200 px-4 py-2.5 text-sm font-semibold text-stone-700 transition hover:border-orange-200 hover:bg-orange-50 hover:text-orange-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-600"
                    >
                        Выйти
                    </button>
                </form>
            @endguest
        </div>

        {{-- Меню для телефона и планшета --}}
        <details class="relative lg:hidden">
            <summary
                class="flex cursor-pointer list-none items-center gap-2 rounded-xl border border-stone-200 px-4 py-2.5 text-sm font-semibold text-stone-700 transition hover:bg-stone-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-600"
            >
                <svg
                    class="h-5 w-5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="1.8"
                    aria-hidden="true"
                >
                    <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" />
                </svg>

                Меню
            </summary>

            <nav
                class="absolute right-0 z-40 mt-2 w-64 max-w-[calc(100vw-2.5rem)] rounded-2xl border border-stone-200 bg-white p-2 shadow-xl"
                aria-label="Мобильная навигация"
            >
                <a
                    href="{{ route('home') }}#how-it-works"
                    class="block rounded-xl px-4 py-3 text-sm font-medium text-stone-700 transition hover:bg-orange-50"
                >
                    Как это работает
                </a>

                <a
                    href="{{ route('home') }}#features"
                    class="block rounded-xl px-4 py-3 text-sm font-medium text-stone-700 transition hover:bg-orange-50"
                >
                    Возможности
                </a>

                {{-- Заменить ссылкой, когда появится маршрут справочника --}}
                <span class="block px-4 py-3 text-sm font-medium text-stone-400">
                    Справочник
                    <span class="text-xs">— скоро</span>
                </span>

                <a
                    href="{{ route('home') }}#for-tutors"
                    class="block rounded-xl px-4 py-3 text-sm font-medium text-stone-700 transition hover:bg-orange-50"
                >
                    Репетиторам
                </a>

                <div class="mt-2 space-y-2 border-t border-stone-100 pt-2">
                    @guest
                        <a
                            href="{{ route('login') }}"
                            class="block rounded-xl px-4 py-3 text-sm font-semibold text-stone-700 transition hover:bg-orange-50"
                        >
                            Войти
                        </a>

                        <a
                            href="{{ route('register') }}"
                            class="block rounded-xl bg-orange-600 px-4 py-3 text-center text-sm font-semibold text-white transition hover:bg-orange-700"
                        >
                            Зарегистрироваться
                        </a>
                    @else
                        <p class="px-4 py-2 text-sm font-medium text-stone-600">
                            {{ auth()->user()->first_name }}
                        </p>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button
                                type="submit"
                                class="block w-full rounded-xl border border-stone-200 px-4 py-3 text-center text-sm font-semibold text-stone-700 transition hover:border-orange-200 hover:bg-orange-50 hover:text-orange-800"
                            >
                                Выйти
                            </button>
                        </form>
                    @endguest
                </div>
            </nav>
        </details>

    </div>
</header>