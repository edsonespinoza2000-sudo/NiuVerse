<x-layouts.app title="Admin — Usuarios">
    <div class="max-w-5xl mx-auto px-4 py-8">
        <h1 class="font-display font-800 text-2xl mb-6">Gestión de usuarios</h1>

        <table class="w-full text-sm bg-white rounded-xl overflow-hidden shadow-sm">
            <thead class="bg-slate-100 text-slate-600 text-left">
                <tr>
                    <th class="p-3">Usuario</th>
                    <th class="p-3">Email</th>
                    <th class="p-3">Estado</th>
                    <th class="p-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr class="border-t border-slate-100">
                        <td class="p-3">@{{ $user->username }}</td>
                        <td class="p-3">{{ $user->email }}</td>
                        <td class="p-3">
                            @if ($user->trashed())
                                <span class="text-red-600 font-medium">Eliminado</span>
                            @elseif ($user->is_banned)
                                <span class="text-amber-600 font-medium">Baneado</span>
                            @else
                                <span class="text-emerald-600 font-medium">Activo</span>
                            @endif
                        </td>
                        <td class="p-3 text-right space-x-2">
                            @if ($user->trashed())
                                <form action="{{ route('admin.users.restore', $user->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button class="text-niu-green font-semibold">Restaurar</button>
                                </form>
                            @else
                                @if ($user->is_banned)
                                    <form action="{{ route('admin.users.unban', $user) }}" method="POST" class="inline">
                                        @csrf
                                        <button class="text-emerald-600 font-semibold">Desbanear</button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.users.ban', $user) }}" method="POST" class="inline">
                                        @csrf
                                        <button class="text-amber-600 font-semibold">Banear</button>
                                    </form>
                                @endif
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline"
                                      onsubmit="return confirm('¿Eliminar cuenta?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600 font-semibold">Eliminar</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-6">{{ $users->links() }}</div>
    </div>
</x-layouts.app>