<header class="border-b border-stone-200 bg-white">
    <div class="mx-auto flex min-h-[72px] max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">

        <div class="flex min-w-0 items-center gap-10">
            {{-- Логотип --}}
            <a
                href="{{ route('home') }}"
                class="flex min-w-0 shrink-0 items-center gap-3"
                aria-label="Учебная платформа — на главную"
            >
                <span
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-orange-100 text-base font-bold text-orange-800"
                    aria-hidden="true"
                >
                    У
                </span>

                <span class="text-sm font-bold tracking-tight text-stone-900 sm:text-base">
                    Учебная платформа
                </span>
            </a>

            {{-- Временные пункты: маршруты ещё не созданы --}}
            <nav
                class="hidden items-center gap-7 text-sm font-medium text-stone-400 lg:flex"
                aria-label="Основная навигация"
            >
                <span>Каталог занятий</span>
                <span>Справочник</span>
            </nav>
        </div>

        {{-- Данные авторизованного пользователя --}}
        <div class="flex min-w-0 items-center gap-3">
            <span
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-orange-100 text-sm font-bold text-orange-800"
                aria-hidden="true"
            >
                {{ mb_strtoupper(mb_substr(auth()->user()->first_name, 0, 1)) }}
            </span>

            <div class="hidden min-w-0 sm:block">
                <p class="max-w-[180px] truncate text-sm font-semibold text-stone-900">
                    {{ auth()->user()->first_name }}
                    {{ auth()->user()->last_name }}
                </p>

                <p class="text-xs text-stone-500">
                    Ученик
                </p>
            </div>
        </div>

    </div>
</header>