<x-layouts.app title="Admin — Publicaciones">
    <div class="max-w-5xl mx-auto px-4 py-8">
        <h1 class="font-display font-800 text-2xl mb-6">Moderación de publicaciones</h1>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            @foreach ($posts as $post)
                <div class="bg-white rounded-xl border border-slate-100 overflow-hidden shadow-sm">
                    @if ($post->images->first())
                        <img src="{{ $post->images->first()->image_url }}" class="w-full h-32 object-cover">
                    @endif
                    <div class="p-2 text-xs">
                        <p class="font-medium truncate">{{ $post->title }}</p>
                        <p class="text-slate-500">@{{ $post->user->username }}</p>
                        @if ($post->trashed())
                            <span class="text-red-600">Eliminado</span>
                            <form action="{{ route('admin.posts.restore', $post->id) }}" method="POST" class="mt-1">
                                @csrf
                                <button class="text-niu-green font-semibold">Restaurar</button>
                            </form>
                        @else
                            <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" class="mt-1"
                                  onsubmit="return confirm('¿Eliminar por infracción?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600 font-semibold">Eliminar</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">{{ $posts->links() }}</div>
    </div>
</x-layouts.app>