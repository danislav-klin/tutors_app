<aside class="border-b border-stone-200 py-4 lg:border-b-0 lg:py-12">

    <p class="mb-3 hidden px-3 text-xs font-bold uppercase tracking-widest text-stone-500 lg:block">
        Личный кабинет
    </p>

    {{-- На телефонах меню прокручивается по горизонтали --}}
    <nav
        class="flex gap-2 overflow-x-auto pb-1 lg:flex-col lg:overflow-visible lg:pb-0"
        aria-label="Разделы личного кабинета"
    >
        <a
            href="{{ route('student.dashboard') }}"
            aria-current="page"
            class="flex shrink-0 items-center gap-3 rounded-xl bg-orange-100 px-3 py-3 text-sm font-semibold text-orange-800"
        >
            <svg
                class="h-5 w-5 shrink-0"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.7"
                aria-hidden="true"
            >
                <rect x="3" y="5" width="18" height="15" rx="2" />

                <path
                    stroke-linecap="round"
                    d="M3 9h18M8 3v4m8-4v4"
                />

                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="m9 14 2 2 4-4"
                />
            </svg>

            Мои занятия
        </a>

        {{-- Временные пункты, пока страницы не созданы --}}
        <span class="flex shrink-0 items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-stone-400">
            <svg
                class="h-5 w-5 shrink-0"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.7"
                aria-hidden="true"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M5 4.5A2.5 2.5 0 0 1 7.5 2H19v17H7.5A2.5 2.5 0 0 0 5 21.5v-17ZM5 21.5A2.5 2.5 0 0 1 7.5 19H19"
                />
                <path stroke-linecap="round" d="M9 7h6M9 11h6" />
            </svg>

            Библиотека подготовки
        </span>

        <span class="flex shrink-0 items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-stone-400">
            <svg
                class="h-5 w-5 shrink-0"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.7"
                aria-hidden="true"
            >
                <circle cx="12" cy="12" r="9" />

                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M9.7 9a2.4 2.4 0 0 1 4.7.7c0 1.6-2.4 1.8-2.4 3.8"
                />

                <path stroke-linecap="round" d="M12 17h.01" />
            </svg>

            Справочник
        </span>

        <span class="flex shrink-0 items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-stone-400">
            <svg
                class="h-5 w-5 shrink-0"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.7"
                aria-hidden="true"
            >
                <circle cx="12" cy="8" r="3.5" />

                <path
                    stroke-linecap="round"
                    d="M5 20a7 7 0 0 1 14 0"
                />
            </svg>

            Профиль
        </span>

        <div class="hidden pt-3 lg:block" aria-hidden="true">
            <div class="border-t border-stone-200"></div>
        </div>

        <form
            method="POST"
            action="{{ route('logout') }}"
            class="shrink-0"
        >
            @csrf

            <button
                type="submit"
                class="flex w-full items-center gap-3 rounded-xl px-3 py-3 text-left text-sm font-medium text-stone-600 transition hover:bg-white hover:text-orange-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-600"
            >
                <svg
                    class="h-5 w-5 shrink-0"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.7"
                    aria-hidden="true"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M13 4h5a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-5M10 8l4 4-4 4m4-4H3"
                    />
                </svg>

                Выйти
            </button>
        </form>
    </nav>
</aside>