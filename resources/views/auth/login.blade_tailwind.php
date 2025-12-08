<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio de sesión</title>

    {{-- Tailwind CDN (si ya lo tienes compilado con Vite, quítalo) --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Iconos --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    {{-- Dark mode por defecto --}}
    <script>
        document.documentElement.classList.add('dark');
    </script>
</head>

<body class="bg-gray-900 text-gray-200 min-h-screen flex items-center justify-center">

    <div class="w-full max-w-md p-8 bg-gray-800 rounded-2xl shadow-xl">

        {{-- Título --}}
        <h1 class="text-3xl font-bold text-center mb-6">Bienvenido</h1>

        {{-- Mensaje flash --}}
        @if(session('mensaje'))
            <div class="bg-yellow-600 text-yellow-100 p-3 rounded mb-4 text-sm">
                {{ session('mensaje') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf

            {{-- Usuario --}}
            <div>
                <label for="usuario" class="block mb-1 font-semibold">Usuario</label>
                <div class="relative">
                    <input
                        id="usuario"
                        type="text"
                        name="usuario"
                        value="{{ old('usuario') }}"
                        class="w-full px-4 py-2 rounded bg-gray-700 border border-gray-600
                               focus:border-blue-500 focus:ring focus:ring-blue-400/30 outline-none"
                        placeholder="Introduce tu usuario"
                    >
                    <i class="fa fa-user absolute right-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                </div>

                @error('usuario')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Contraseña --}}
            <div>
                <label for="password" class="block mb-1 font-semibold">Contraseña</label>
                <div class="relative">
                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="w-full px-4 py-2 rounded bg-gray-700 border border-gray-600
                               focus:border-blue-500 focus:ring focus:ring-blue-400/30 outline-none"
                        placeholder="Introduce tu contraseña"
                    >
                    <i id="togglePwd"
                       class="fa fa-eye absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 cursor-pointer">
                    </i>
                </div>

                @error('password')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Olvidé contraseña --}}
            <div class="text-right">
                <a href="#" class="text-sm text-blue-400 hover:text-blue-300">Olvidé mi contraseña</a>
            </div>

            {{-- Botón --}}
            <button
                type="submit"
                class="w-full py-2 bg-blue-600 hover:bg-blue-700 rounded text-white font-semibold transition">
                Iniciar sesión
            </button>
        </form>
    </div>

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