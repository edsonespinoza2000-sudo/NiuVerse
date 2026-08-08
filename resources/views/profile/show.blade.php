<x-layouts.app title="Mi perfil — NiuVerse">
    <div class="max-w-3xl mx-auto px-4 py-10 space-y-10">

        <div class="flex items-center gap-4">
            <img src="{{ $user->avatar_url ?? 'https://ui-avatars.com/api/?name='.urlencode($user->name) }}"
                 class="w-16 h-16 rounded-full object-cover">
            <div>
                <h1 class="font-display font-800 text-2xl text-slate-800">{{ $user->name }}</h1>
                <p class="text-slate-500 text-sm">@{{ $user->username }}</p>
            </div>
            <a href="{{ route('profile.edit') }}"
               class="ml-auto px-4 py-2 text-sm font-semibold rounded-lg bg-niu-purple text-white hover:bg-purple-800">
                Editar perfil
            </a>
        </div>

        <section>
            <h2 class="font-display font-700 text-lg text-slate-800 mb-2">Denuncias</h2>
            <p class="text-sm text-slate-500">
                Revisa el estado de tus denuncias enviadas en
                <a href="{{ route('reports.mine') }}" class="text-niu-purple underline">esta sección</a>.
            </p>
        </section>

        <section class="border-t border-slate-100 pt-6">
            <h2 class="font-display font-700 text-lg text-red-600 mb-2">Eliminar cuenta</h2>
            <form method="POST" action="{{ route('profile.destroy') }}"
                  onsubmit="return confirm('¿Seguro que deseas eliminar tu cuenta?')" class="flex items-center gap-2">
                @csrf
                @method('DELETE')
                <input type="password" name="password" placeholder="Confirma tu contraseña" required
                    class="rounded-lg border-slate-300 text-sm focus:border-red-500 focus:ring-red-500">
                <button type="submit" class="px-4 py-2 text-sm font-semibold rounded-lg bg-red-600 text-white hover:bg-red-700">
                    Eliminar cuenta
                </button>
            </form>
        </section>
    </div>
</x-layouts.app>