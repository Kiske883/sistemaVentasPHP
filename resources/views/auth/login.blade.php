<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SalesSystem Laravel</title>

    {{-- Tailwind CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Tu CSS --}}
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>

<body class="bg-gray-900 min-h-screen flex flex-col">

    {{-- HEADER --}}
    <header class="main-header bg-gray-800 text-white">
        <div class="logo-container">
            <img src="https://laravel.com/img/logomark.min.svg" alt="Laravel Logo" class="logo">
        </div>
        <h1 class="header-title text-white">SalesSystem Laravel</h1>
    </header>

    {{-- LOGIN CARD centrado verticalmente --}}
    <div class="flex-1 flex items-center justify-center">
        <div class="bg-gray-800 p-8 rounded-2xl shadow-lg w-full max-w-md">
            <h2 class="text-white text-2xl font-bold text-center mb-6">Iniciar sesión</h2>

            {{-- Mensajes --}}
            @if(session('mensaje'))
            <div class="bg-yellow-600 text-white text-sm p-2 rounded mb-4">
                {{ session('mensaje') }}
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                {{-- Usuario --}}
                <div>
                    <label class="text-gray-300 text-sm">Usuario</label>
                    <input type="text" name="usuario" value="{{ old('usuario') }}"
                        class="w-full mt-1 p-2 rounded bg-gray-700 text-white focus:outline-none">
                    @error('usuario')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Contraseña --}}
                <div>
                    <label class="text-gray-300 text-sm">Contraseña</label>
                    <input type="password" name="password"
                        class="w-full mt-1 p-2 rounded bg-gray-700 text-white focus:outline-none">
                    @error('password')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Olvidé contraseña --}}
                <div class="text-right">
                    <a href="#" class="text-sm text-blue-400 hover:text-blue-300">Olvidé mi contraseña</a>
                </div>

                <button type="submit"
                    class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-2 rounded transition">
                    Iniciar sesión
                </button>
            </form>
        </div>
    </div>

    {{-- FOOTER --}}
    <footer class="main-footer bg-gray-900 text-white text-center py-3">
        kskCode &copy; {{ date('Y') }}
    </footer>

    {{-- Script para ver/ocultar contraseña --}}
    <script>
        const toggle = document.getElementById('togglePwd');
        const pwd = document.getElementById('password');

        toggle.addEventListener('click', () => {
            const type = pwd.getAttribute('type') === 'password' ? 'text' : 'password';
            pwd.setAttribute('type', type);
            toggle.classList.toggle('fa-eye');
            toggle.classList.toggle('fa-eye-slash');
        });
    </script>

</body>

</html>