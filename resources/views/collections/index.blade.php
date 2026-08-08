<x-layouts.app title="Mis colecciones — NiuVerse">
    <div class="max-w-5xl mx-auto px-4 py-8">
        <div class="flex items-center justify-between mb-6">
            <h1 class="font-display font-800 text-2xl text-slate-800">Mis colecciones</h1>
            <a href="{{ route('collections.create') }}"
               class="px-4 py-2 text-sm font-semibold rounded-lg bg-niu-green text-white hover:bg-emerald-600">
                + Nueva colección
            </a>
        </div>

        @if ($collections->isEmpty())
            <p class="text-slate-400 text-center py-20">Aún no tienes colecciones.</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($collections as $collection)
                    <a href="{{ route('collections.show', $collection) }}"
                       class="block bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition p-4">
                        <h2 class="font-medium text-slate-800">{{ $collection->name }}</h2>
                        <p class="text-sm text-slate-500 mt-1 line-clamp-2">{{ $collection->description }}</p>
                        <p class="text-xs text-slate-400 mt-2">{{ $collection->posts_count }} publicaciones</p>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</x-layouts.app>