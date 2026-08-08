<x-layouts.app title="Explorar — NiuVerse">
    <div class="max-w-6xl mx-auto px-4 py-8">

        <div class="flex items-center justify-between mb-6">
            <h1 class="font-display font-800 text-2xl text-slate-800">Explorar ilustraciones</h1>
            @auth
                <a href="{{ route('posts.create') }}"
                   class="px-4 py-2 text-sm font-semibold rounded-lg bg-niu-green text-white hover:bg-emerald-600">
                    + Nueva publicación
                </a>
            @endauth
        </div>

        @if ($posts->isEmpty())
            <p class="text-slate-400 text-center py-20">Aún no hay publicaciones.</p>
        @else
            <div class="columns-1 sm:columns-2 lg:columns-3 gap-4 space-y-4">
                @foreach ($posts as $post)
                    <a href="{{ route('posts.show', $post) }}"
                       class="block break-inside-avoid rounded-2xl overflow-hidden border border-slate-100 bg-white shadow-sm hover:shadow-md transition">
                        @if ($post->images->first())
                            <img src="{{ $post->images->first()->image_url }}" alt="{{ $post->title }}"
                                 class="w-full object-cover">
                        @endif
                        <div class="p-3">
                            <h2 class="font-medium text-slate-800 text-sm truncate">{{ $post->title }}</h2>
                            <p class="text-xs text-slate-500 mt-1">
                                @{{ $post->user->username }} · ❤️ {{ $post->reactions_count }} · 💬 {{ $post->comments_count }}
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $posts->links() }}
            </div>
        @endif
    </div>
</x-layouts.app>