<x-layouts.app title="Crear cuenta — NiuVerse">
    <div class="max-w-md mx-auto px-4 py-12">
        <h1 class="font-display font-800 text-2xl text-center mb-6">Crear cuenta</h1>

        <form method="POST" action="{{ route('register') }}" class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nombre</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    class="w-full rounded-lg border-slate-300 focus:border-niu-purple focus:ring-niu-purple">
                @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Usuario</label>
                <input type="text" name="username" value="{{ old('username') }}" required
                    class="w-full rounded-lg border-slate-300 focus:border-niu-purple focus:ring-niu-purple">
                @error('username') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Correo</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full rounded-lg border-slate-300 focus:border-niu-purple focus:ring-niu-purple">
                @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Contraseña</label>
                <input type="password" name="password" required
                    class="w-full rounded-lg border-slate-300 focus:border-niu-purple focus:ring-niu-purple">
                @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Confirmar contraseña</label>
                <input type="password" name="password_confirmation" required
                    class="w-full rounded-lg border-slate-300 focus:border-niu-purple focus:ring-niu-purple">
            </div>

            <button type="submit"
                class="w-full py-2.5 rounded-lg font-semibold text-white bg-niu-green hover:bg-emerald-600">
                Registrarme
            </button>

            <p class="text-center text-sm text-slate-500">
                ¿Ya tienes cuenta? <a href="{{ route('login') }}" class="text-niu-purple underline">Inicia sesión</a>
            </p>
        </form>
    </div>
</x-layouts.app>