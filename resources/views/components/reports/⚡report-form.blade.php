<?php

use Livewire\Attributes\Validate;
use Livewire\Component;

new class extends Component
{
    public string $reportableType; // 'post' | 'comment'
    public int $reportableId;

    #[Validate('required|string|max:100')]
    public string $reason = '';

    #[Validate('nullable|string|max:1000')]
    public string $details = '';

    public function updated($propertyName): void
    {
        $this->validateOnly($propertyName);
    }

    public function save(): void
    {
        $this->validate();

        $model = $this->reportableType === 'post'
            ? \App\Models\Post::findOrFail($this->reportableId)
            : \App\Models\Comment::findOrFail($this->reportableId);

        $model->reports()->create([
            'user_id' => auth()->id(),
            'reason' => $this->reason,
            'details' => $this->details,
        ]);

        session()->flash('status', 'Denuncia enviada.');
        $this->reset(['reason', 'details']);
    }
};
?>

<form wire:submit="save" class="space-y-3 bg-white rounded-xl border border-slate-100 p-4">
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Motivo</label>
        <select wire:model.live="reason" class="w-full rounded-lg border-slate-300 focus:border-niu-purple focus:ring-niu-purple">
            <option value="">Selecciona un motivo</option>
            <option value="contenido_inapropiado">Contenido inapropiado</option>
            <option value="plagio">Plagio</option>
            <option value="spam">Spam</option>
            <option value="otro">Otro</option>
        </select>
        @error('reason') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Detalles (opcional)</label>
        <textarea rows="3" wire:model.live.debounce.400ms="details"
            class="w-full rounded-lg border-slate-300 focus:border-niu-purple focus:ring-niu-purple"></textarea>
        @error('details') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <button type="submit" wire:loading.attr="disabled"
        class="px-4 py-2 text-sm font-semibold rounded-lg bg-niu-purple text-white hover:bg-purple-800 disabled:opacity-50">
        Enviar denuncia
    </button>
</form>