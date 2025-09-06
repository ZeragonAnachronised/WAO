<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Главная</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white shadow-xl rounded-2xl p-8 w-full max-w-md text-center">
        {{-- Имя пользователя или приветствие гостя --}}
        <h1 class="text-2xl font-bold text-gray-800 mb-4">
            @if(!empty($user->name))
                Привет, {{ $user->name }} 👋
                
                <a href="{{ url('/logout') }}"
                    class="inline-block mt-4 px-6 py-2 bg-pink-600 text-white font-semibold rounded-lg shadow-md hover:bg-blue-700 transition">
                    Выйти из аккаунта
                </a>

            @else
                Привет, гость! 👋

                <a href="{{ url('/registration') }}"
                    class="inline-block mt-4 px-6 py-2 bg-blue-600 text-white font-semibold rounded-lg shadow-md hover:bg-blue-700 transition">
                    Зарегистрироваться
                </a>
            @endif
        </h1>

        @if(!empty($user->role) && $user->role === 'admin')
            <a href="{{ url('/admin') }}"
                class="inline-block mt-4 px-6 py-2 bg-blue-600 text-white font-semibold rounded-lg shadow-md hover:bg-blue-700 transition">
                Панель управления
            </a>
        @endif
    </div>

</body>
</html>
