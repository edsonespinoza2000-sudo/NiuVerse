<x-layouts.app :title="$collection->name.' — NiuVerse'">
    <div class="max-w-4xl mx-auto px-4 py-8 space-y-6">

        <div class="flex items-start justify-between">
            <div>
                <h1 class="font-display font-800 text-2xl text-slate-800">{{ $collection->name }}</h1>
                <p class="text-slate-500 text-sm mt-1">{{ $collection->description }}</p>
                <span class="inline-block mt-2 text-xs px-2 py-1 rounded-full {{ $collection->is_public ? 'bg-niu-green/10 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                    {{ $collection->is_public ? 'Pública' : 'Privada' }}
                </span>
            </div>

            @can('update', $collection)
                <div class="flex gap-2">
                    <a href="{{ route('collections.edit', $collection) }}"
                       class="px-3 py-1.5 text-sm font-semibold rounded-lg bg-niu-purple text-white hover:bg-purple-800">
                        Editar
                    </a>
                    <form method="POST" action="{{ route('collections.destroy', $collection) }}"
                          onsubmit="return confirm('¿Eliminar esta colección?')">
                        @csrf @method('DELETE')
                        <button class="px-3 py-1.5 text-sm font-semibold rounded-lg bg-red-600 text-white hover:bg-red-700">
                            Eliminar
                        </button>
                    </form>
                </div>
            @endcan
        </div>

        @if ($collection->posts->isEmpty())
            <p class="text-slate-400 text-center py-16">Aún no hay publicaciones en esta colección.</p>
        @else
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                @foreach ($collection->posts as $post)
                    <div class="relative group">
                        <a href="{{ route('posts.show', $post) }}">
                            @if ($post->images->first())
                                <img src="{{ $post->images->first()->image_url }}"
                                     class="w-full h-32 object-cover rounded-xl">
                            @endif
                        </a>
                        @can('addPost', $collection)
                            <form action="{{ route('collections.posts.remove', [$collection, $post]) }}" method="POST"
                                  class="absolute top-1 right-1">
                                @csrf @method('DELETE')
                                <button class="bg-white/90 text-red-600 text-xs px-2 py-1 rounded-full">Quitar</button>
                            </form>
                        @endcan
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-layouts.app>