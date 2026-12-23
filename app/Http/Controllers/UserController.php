<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    /**
     * Зарегистрировать ученика и выполнить вход.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255',],
            'last_name' => ['required', 'string', 'max:255',],
            'middle_name' => ['nullable', 'string', 'max:255',],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email',],
            'phone' => ['required', 'string', 'max:30',],
            'grade' => ['required', 'integer', Rule::in([8, 9, 10, 11]),],
            'city' => ['required', 'string', 'max:255',],
            'timezone' => ['required', 'timezone',],
            'password' => ['required', 'string', 'min:8', 'confirmed',],
        ]);

        // Пароль хешируется автоматически благодаря
        // 'password' => 'hashed' в модели User.
        $user = User::create($validated);

        // Сразу выполняем вход после регистрации.
        Auth::login($user);

        // Обновляем идентификатор сессии после входа.
        $request->session()->regenerate();

        // Пока кабинета нет, перенаправляем на главную.
        return redirect()->route('student.dashboard');
    }

    /**
     * Выполнить вход в аккаунт.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            throw ValidationException::withMessages([
                'email' => 'Неверная электронная почта или пароль.',
            ]);
        }

        // Защита сессии после успешного входа.
        $request->session()->regenerate();

        if ($request->user()->role === 'student') {
            return redirect()->intended(route('student.dashboard'));
        }

        // Временно: кабинеты администратора и репетитора ещё не созданы.
        return redirect()->route('home');
    }

    /**
     * Выйти из аккаунта.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
