<x-layouts.app title="Admin — Denuncias">
    <div class="max-w-4xl mx-auto px-4 py-8 space-y-4">
        <h1 class="font-display font-800 text-2xl mb-4">Denuncias</h1>

        @foreach ($reports as $report)
            <div class="bg-white rounded-xl border border-slate-100 p-4">
                <p class="text-sm"><strong>Motivo:</strong> {{ $report->reason }}</p>
                <p class="text-sm text-slate-600">{{ $report->details }}</p>
                <p class="text-xs text-slate-400 mt-1">
                    Reportado por @{{ $report->user->username }} · Estado: {{ $report->status }}
                </p>

                @if ($report->status === 'pending')
                    <form action="{{ route('admin.reports.resolve', $report) }}" method="POST" class="mt-3 flex gap-2">
                        @csrf @method('PATCH')
                        <select name="status" class="rounded-lg border-slate-300 text-sm">
                            <option value="reviewed">Marcar como revisada</option>
                            <option value="dismissed">Descartar</option>
                        </select>
                        <input type="text" name="resolution_note" placeholder="Nota (opcional)"
                               class="rounded-lg border-slate-300 text-sm flex-1">
                        <button class="px-3 py-1.5 text-sm font-semibold rounded-lg bg-niu-purple text-white">
                            Resolver
                        </button>
                    </form>
                @endif
            </div>
        @endforeach

        <div class="mt-6">{{ $reports->links() }}</div>
    </div>
</x-layouts.app>