<x-layouts.app title="Admin — Lista negra">
    <div class="max-w-2xl mx-auto px-4 py-8 space-y-6">
        <h1 class="font-display font-800 text-2xl">Lista negra de palabras/etiquetas</h1>

        <form action="{{ route('admin.blacklist.store') }}" method="POST" class="flex gap-2">
            @csrf
            <input type="text" name="word" placeholder="Palabra o etiqueta" required
                   class="flex-1 rounded-lg border-slate-300 text-sm">
            <select name="type" class="rounded-lg border-slate-300 text-sm">
                <option value="word">Palabra</option>
                <option value="tag">Etiqueta</option>
            </select>
            <button class="px-4 py-2 text-sm font-semibold rounded-lg bg-niu-green text-white">Agregar</button>
        </form>

        <ul class="divide-y divide-slate-100 bg-white rounded-xl border border-slate-100">
            @foreach ($words as $word)
                <li class="flex items-center justify-between p-3 text-sm">
                    <span>{{ $word->word }} <span class="text-slate-400">({{ $word->type }})</span></span>
                    <form action="{{ route('admin.blacklist.destroy', $word) }}" method="POST"
                          onsubmit="return confirm('¿Quitar de la lista?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 font-semibold">Quitar</button>
                    </form>
                </li>
            @endforeach
        </ul>

        <div>{{ $words->links() }}</div>
    </div>
</x-layouts.app>