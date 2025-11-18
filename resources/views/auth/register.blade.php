<x-guest-layout>

    <style>
        body {
            background: url('/images/login/img.png') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
        }

        .blur-box {
            backdrop-filter: blur(8px);
            background: rgba(255, 255, 255, 0.90);
            border-radius: 15px;
            padding: 40px;
            width: 420px;
            margin: auto;
            box-shadow: 0 8px 35px rgba(0, 0, 0, 0.25);
        }

        .title {
            font-size: 24px;
            font-weight: bold;
            color: #0057d9;
        }

        .icono {
            font-size: 55px;
            color: #0078ff;
        }

        .btn-primary {
            background: #0078ff;
            color: white;
            width: 100%;
            padding: 12px;
            font-size: 16px;
            border-radius: 7px;
        }

        .btn-primary:hover {
            background: #005fcc;
        }
    </style>

    <div class="flex justify-center items-center min-h-screen px-4">
        <div class="blur-box">

        <div class="text-center mb-6">
            <div class="Icono">🩺</div>
            <h2 class="title">Crear cuenta</h2>
            <p class="text-gray-700 text-sm">Regístrate para continuar</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-4">
                <label class="text-gray-700 font-semibold">Nombre</label>
                <input type="text" name="name" class="w-full border-gray-300 rounded-lg mt-1" required>
            </div>

            <div class="mb-4">
                <label class="text-gray-700 font-semibold">Email</label>
                <input type="email" name="email" class="w-full border-gray-300 rounded-lg mt-1" required>
            </div>

            <div class="mb-4">
                <label class="text-gray-700 font-semibold">Contraseña</label>
                <input type="password" name="password" class="w-full border-gray-300 rounded-lg mt-1" required>
            </div>

            <div class="mb-4">
                <label class="text-gray-700 font-semibold">Confirmar contraseña</label>
                <input type="password" name="password_confirmation" class="w-full border-gray-300 rounded-lg mt-1" required>
            </div>

            <button class="btn-primary">Crear cuenta</button>

            <div class="text-center mt-4 text-sm">
                ¿Ya tienes cuenta?
                <a href="{{ route('login') }}" class="text-blue-700 font-semibold hover:underline">
                    Inicia sesión aquí
                </a>
            </div>

        </form>

        </div>
    </div>

</x-guest-layout>
