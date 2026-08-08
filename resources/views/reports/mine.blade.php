<x-layouts.app title="Mis denuncias — NiuVerse">
    <div class="max-w-3xl mx-auto px-4 py-10 space-y-4">
        <h1 class="font-display font-800 text-2xl text-slate-800">Mis denuncias</h1>

        @forelse ($reports as $report)
            <div class="bg-white rounded-xl border border-slate-100 p-4">
                <p class="text-sm"><strong>Motivo:</strong> {{ $report->reason }}</p>
                @if ($report->details)
                    <p class="text-sm text-slate-600 mt-1">{{ $report->details }}</p>
                @endif
                <p class="text-xs text-slate-400 mt-2">
                    Estado:
                    <span class="font-medium {{ $report->status === 'pending' ? 'text-amber-600' : ($report->status === 'reviewed' ? 'text-emerald-600' : 'text-slate-400') }}">
                        {{ $report->status }}
                    </span>
                </p>
                @if ($report->resolution_note)
                    <p class="text-xs text-slate-500 mt-1">Nota: {{ $report->resolution_note }}</p>
                @endif
            </div>
        @empty
            <p class="text-slate-400 text-center py-16">No has enviado denuncias.</p>
        @endforelse

        <div class="mt-4">{{ $reports->links() }}</div>
    </div>
</x-layouts.app>