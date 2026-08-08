<x-layouts.app title="Iniciar sesión — NiuVerse">
    <div class="max-w-md mx-auto px-4 py-12">
        <h1 class="font-display font-800 text-2xl text-center mb-6">Iniciar sesión</h1>

        <form method="POST" action="{{ route('login') }}" class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 space-y-4">
            @csrf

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

            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-niu-green focus:ring-niu-green">
                Recordarme
            </label>

            <button type="submit"
                class="w-full py-2.5 rounded-lg font-semibold text-white bg-niu-purple hover:bg-purple-800">
                Entrar
            </button>

            <p class="text-center text-sm text-slate-500">
                ¿No tienes cuenta? <a href="{{ route('register') }}" class="text-niu-purple underline">Regístrate</a>
            </p>
        </form>
    </div>
</x-layouts.app>