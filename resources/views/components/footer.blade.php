<footer class="bg-slate-900 text-slate-300 mt-16">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div class="flex items-center gap-2">
                <span class="inline-block w-2.5 h-2.5 rounded-full bg-niu-green"></span>
                <span class="font-display font-700 text-white">NiuVerse</span>
                <span class="text-slate-500 text-sm">— arte e ilustración</span>
            </div>

            <nav class="flex flex-wrap gap-x-6 gap-y-2 text-sm">
                <a href="{{ route('legal.terms') }}" class="hover:text-niu-green transition">Términos</a>
                <a href="{{ route('legal.privacy') }}" class="hover:text-niu-green transition">Privacidad</a>
                <a href="{{ route('legal.contact') }}" class="hover:text-niu-green transition">Contacto</a>
                <a href="{{ route('reports.mine') }}" class="hover:text-niu-green transition">Denuncias</a>
            </nav>
        </div>

        <div class="mt-6 pt-6 border-t border-slate-800 text-xs text-slate-500">
            © {{ date('Y') }} NiuVerse. Proyecto académico.
        </div>
    </div>
</footer>