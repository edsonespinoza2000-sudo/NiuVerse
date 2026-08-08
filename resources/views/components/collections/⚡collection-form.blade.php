<?php

use App\Models\Collection;
use Livewire\Attributes\Validate;
use Livewire\Component;

new class extends Component
{
    public ?Collection $collection = null;

    #[Validate('required|string|max:100')]
    public string $name = '';

    #[Validate('nullable|string|max:500')]
    public string $description = '';

    #[Validate('boolean')]
    public bool $is_public = true;

    public function mount(?Collection $collection = null): void
    {
        if ($collection?->exists) {
            $this->collection = $collection;
            $this->name = $collection->name;
            $this->description = $collection->description ?? '';
            $this->is_public = $collection->is_public;
        }
    }

    public function updated($propertyName): void
    {
        $this->validateOnly($propertyName);
    }

    public function save(): void
    {
        $this->validate();

        $collection = $this->collection ?? auth()->user()->collections()->make();
        $collection->fill($this->only(['name', 'description', 'is_public']))->save();

        session()->flash('status', 'Colección guardada.');
        $this->redirect(route('collections.show', $collection), navigate: true);
    }
};
?>

<form wire:submit="save" class="max-w-lg mx-auto bg-white rounded-2xl shadow-sm border border-slate-100 p-6 space-y-4">
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Nombre</label>
        <input type="text" wire:model.live.debounce.400ms="name"
            class="w-full rounded-lg border-slate-300 focus:border-niu-purple focus:ring-niu-purple">
        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Descripción</label>
        <textarea rows="3" wire:model.live.debounce.400ms="description"
            class="w-full rounded-lg border-slate-300 focus:border-niu-purple focus:ring-niu-purple"></textarea>
        @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <label class="flex items-center gap-2 text-sm text-slate-700">
        <input type="checkbox" wire:model="is_public" class="rounded border-slate-300 text-niu-green focus:ring-niu-green">
        Colección pública
    </label>

    <button type="submit" wire:loading.attr="disabled"
        class="w-full py-2.5 rounded-lg font-semibold text-white bg-niu-green hover:bg-emerald-600 disabled:opacity-50">
        Guardar colección
    </button>
</form>