<x-layouts.app :title="$post->title.' — NiuVerse'">
    <div class="max-w-3xl mx-auto px-4 py-10 space-y-8">

        {{-- Imágenes --}}
        <div class="grid grid-cols-1 {{ $post->images->count() > 1 ? 'sm:grid-cols-2' : '' }} gap-2">
            @foreach ($post->images as $image)
                <img src="{{ $image->image_url }}" alt="{{ $post->title }}"
                     class="w-full rounded-2xl object-cover border border-slate-100">
            @endforeach
        </div>

        {{-- Encabezado --}}
        <div class="flex items-start justify-between gap-4">
            <div>
                <h1 class="font-display font-800 text-2xl text-slate-800">{{ $post->title }}</h1>
                <p class="text-sm text-slate-500 mt-1">
                    Por <span class="font-medium text-niu-purple">@{{ $post->user->username }}</span>
                    @if ($post->category) · {{ $post->category->name }} @endif
                </p>
            </div>

            @auth
                @can('update', $post)
                    <a href="{{ route('posts.edit', $post) }}"
                       class="px-3 py-1.5 text-sm font-semibold rounded-lg bg-niu-purple text-white hover:bg-purple-800">
                        Editar
                    </a>
                @endcan
                @can('delete', $post)
                    <form method="POST" action="{{ route('posts.destroy', $post) }}"
                          onsubmit="return confirm('¿Eliminar esta publicación?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3 py-1.5 text-sm font-semibold rounded-lg bg-red-600 text-white hover:bg-red-700">
                            Eliminar
                        </button>
                    </form>
                @endcan
            @endauth
        </div>

        {{-- Descripción --}}
        @if ($post->description)
            <p class="text-slate-700 whitespace-pre-line">{{ $post->description }}</p>
        @endif

        {{-- Etiquetas --}}
        @if ($post->tags->isNotEmpty())
            <div class="flex flex-wrap gap-2">
                @foreach ($post->tags as $tag)
                    <span class="px-3 py-1 rounded-full bg-niu-purple/10 text-niu-purple text-xs font-medium">
                        {{ $tag->name }}
                    </span>
                @endforeach
            </div>
        @endif

        {{-- Reacción --}}
        @auth
            <form action="{{ route('reactions.toggle', $post) }}" method="POST" class="flex gap-2">
                @csrf
                <button type="submit" name="type" value="like"
                    class="px-4 py-2 text-sm font-semibold rounded-lg bg-niu-green/10 text-emerald-700 hover:bg-niu-green hover:text-white transition">
                    ❤️ {{ $post->reactions->count() }}
                </button>
            </form>
        @endauth

        {{-- Añadir a colección --}}
        @auth
            @if (auth()->user()->collections->isNotEmpty())
                <details class="text-sm">
                    <summary class="cursor-pointer text-niu-purple font-medium">Añadir a colección</summary>
                    <div class="mt-2 flex flex-wrap gap-2">
                        @foreach (auth()->user()->collections as $collection)
                            <form action="{{ route('collections.posts.add', [$collection, $post]) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="px-3 py-1 text-xs rounded-full bg-niu-purple/10 text-niu-purple hover:bg-niu-purple hover:text-white transition">
                                    {{ $collection->name }}
                                </button>
                            </form>
                        @endforeach
                    </div>
                </details>
            @else
                <p class="text-xs text-slate-400">
                    <a href="{{ route('collections.create') }}" class="text-niu-purple underline">Crea una colección</a> para guardar publicaciones.
                </p>
            @endif
        @endauth

        {{-- Denunciar --}}
        @auth
            <details class="text-sm">
                <summary class="cursor-pointer text-red-600">Denunciar publicación</summary>
                <div class="mt-2">
                    <livewire:reports.report-form :reportable-type="'post'" :reportable-id="$post->id" />
                </div>
            </details>
        @endauth

        {{-- Comentarios --}}
        <section class="space-y-4 border-t border-slate-100 pt-6">
            <h2 class="font-display font-700 text-lg text-slate-800">Comentarios</h2>

            @auth
                <livewire:comments.comment-form :post="$post" />
            @else
                <p class="text-sm text-slate-500">
                    <a href="{{ route('login') }}" class="text-niu-purple underline">Inicia sesión</a> para comentar.
                </p>
            @endauth

            <div class="space-y-5 mt-4">
                @forelse ($post->comments as $comment)
                    <div class="border-t border-slate-100 pt-4">
                        <p class="text-sm text-slate-800">
                            <strong class="text-niu-purple">@{{ $comment->user->username }}</strong>
                            {{ $comment->body }}
                        </p>

                        @foreach ($comment->replies as $reply)
                            <div class="ml-6 mt-2 pl-3 border-l-2 border-slate-100">
                                <p class="text-sm text-slate-700">
                                    <strong class="text-niu-purple">@{{ $reply->user->username }}</strong>
                                    {{ $reply->body }}
                                </p>
                            </div>
                        @endforeach

                        @auth
                            <div class="ml-6 mt-2">
                                <livewire:comments.comment-form :post="$post" :parent-id="$comment->id" :key="'reply-'.$comment->id" />
                            </div>
                        @endauth
                    </div>
                @empty
                    <p class="text-sm text-slate-400">Aún no hay comentarios.</p>
                @endforelse
            </div>
        </section>
    </div>
</x-layouts.app>