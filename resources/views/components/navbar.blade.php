<header class="sticky top-0 z-50 bg-gradient-to-r from-niu-purple to-purple-700 shadow-lg" x-data="{ open: false }">
    <nav class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="flex items-center justify-between h-16">
            <a href="{{ route('home') }}" class="flex items-center gap-2 font-display font-800 text-xl text-white">
                <span class="inline-block w-2.5 h-2.5 rounded-full bg-niu-green"></span>
                NiuVerse
            </a>

            {{-- Desktop --}}
            <div class="hidden md:flex items-center gap-1">
                <a href="{{ route('feed.index') }}"
                   class="px-3 py-2 rounded-md text-sm font-medium text-purple-100 hover:text-white hover:bg-white/10 transition">
                    Inicio
                </a>
                @auth
                    <a href="{{ route('profile.show') }}"
                       class="px-3 py-2 rounded-md text-sm font-medium text-purple-100 hover:text-white hover:bg-white/10 transition">
                        Perfil
                    </a>
                    <a href="{{ route('collections.index') }}"
                       class="px-3 py-2 rounded-md text-sm font-medium text-purple-100 hover:text-white hover:bg-white/10 transition">
                        Colecciones
                    </a>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.users.index') }}"
                           class="px-3 py-2 rounded-md text-sm font-medium text-niu-green hover:text-white hover:bg-white/10 transition">
                            Admin
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="ml-2">
                        @csrf
                        <button type="submit"
                            class="px-4 py-2 rounded-md text-sm font-semibold bg-niu-green text-white hover:bg-emerald-600 transition">
                            Cerrar sesión
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="px-3 py-2 rounded-md text-sm font-medium text-purple-100 hover:text-white hover:bg-white/10 transition">
                        Iniciar sesión
                    </a>
                    <a href="{{ route('register') }}"
                       class="px-4 py-2 rounded-md text-sm font-semibold bg-niu-green text-white hover:bg-emerald-600 transition">
                        Registrarse
                    </a>
                @endauth
            </div>

            {{-- Mobile toggle --}}
            <button @click="open = !open" class="md:hidden text-white p-2" aria-label="Abrir menú">
                <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg x-show="open" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Mobile menu --}}
        <div x-show="open" x-cloak x-transition class="md:hidden pb-4 flex flex-col gap-1">
            <a href="{{ route('feed.index') }}" class="px-3 py-2 rounded-md text-sm font-medium text-white hover:bg-white/10">Inicio</a>
            @auth
                <a href="{{ route('profile.show') }}" class="px-3 py-2 rounded-md text-sm font-medium text-white hover:bg-white/10">Perfil</a>
                <a href="{{ route('collections.index') }}" class="px-3 py-2 rounded-md text-sm font-medium text-white hover:bg-white/10">Colecciones</a>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.users.index') }}" class="px-3 py-2 rounded-md text-sm font-medium text-niu-green hover:bg-white/10">Admin</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 rounded-md text-sm font-semibold bg-niu-green text-white mt-1">
                        Cerrar sesión
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="px-3 py-2 rounded-md text-sm font-medium text-white hover:bg-white/10">Iniciar sesión</a>
                <a href="{{ route('register') }}" class="px-3 py-2 rounded-md text-sm font-semibold bg-niu-green text-white">Registrarse</a>
            @endauth
        </div>
    </nav>
</header>