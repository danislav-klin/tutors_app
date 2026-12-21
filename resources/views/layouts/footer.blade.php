<footer class="border-t border-stone-200 bg-white">
    <div class="mx-auto max-w-7xl px-5 py-10 lg:px-8">

        <div class="flex flex-col gap-8 sm:flex-row sm:items-start sm:justify-between">

            {{-- Информация о платформе --}}
            <div class="max-w-sm">
                <a
                    href="{{ route('home') }}"
                    class="inline-flex items-center gap-3"
                >
                    <span
                        class="flex h-9 w-9 items-center justify-center rounded-xl bg-orange-600 text-sm font-bold text-white"
                        aria-hidden="true"
                    >
                        У
                    </span>

                    <span class="font-bold text-stone-900">
                        Учебная платформа
                    </span>
                </a>

                <p class="mt-3 text-sm leading-6 text-stone-500">
                    Групповые онлайн-занятия и материалы для подготовки
                    к ОГЭ и ЕГЭ.
                </p>
            </div>

            {{-- Ссылки --}}
            <nav
                class="flex flex-wrap gap-x-8 gap-y-6 text-sm"
                aria-label="Навигация в подвале"
            >
                <div class="flex flex-col gap-3">
                    <p class="font-semibold text-stone-900">
                        Платформа
                    </p>

                    <a
                        href="{{ route('home') }}#how-it-works"
                        class="text-stone-600 transition hover:text-orange-700"
                    >
                        Как это работает
                    </a>

                    <a
                        href="{{ route('home') }}#features"
                        class="text-stone-600 transition hover:text-orange-700"
                    >
                        Возможности
                    </a>

                    <a
                        href=""
                        class="text-stone-600 transition hover:text-orange-700"
                    >
                        Справочник
                    </a>
                </div>

                <div class="flex flex-col gap-3">
                    <p class="font-semibold text-stone-900">
                        Присоединиться
                    </p>

                    @guest
                        <a
                            href=""
                            class="text-stone-600 transition hover:text-orange-700"
                        >
                            Регистрация ученика
                        </a>

                        <a
                            href=""
                            class="text-stone-600 transition hover:text-orange-700"
                        >
                            Войти
                        </a>
                    @endguest

                    <a
                        href=""
                        class="text-stone-600 transition hover:text-orange-700"
                    >
                        Стать репетитором
                    </a>
                </div>
            </nav>
        </div>

        <div class="mt-10 border-t border-stone-100 pt-6">
            <p class="text-sm text-stone-400">
                © {{ date('Y') }} Учебная платформа
            </p>
        </div>

    </div>
</footer>