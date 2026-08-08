<?php

use App\Models\Post;
use Livewire\Attributes\Validate;
use Livewire\Component;

new class extends Component
{
    public Post $post;
    public ?int $parentId = null;

    #[Validate('required|string|max:1000')]
    public string $body = '';

    public function updated($propertyName): void
    {
        $this->validateOnly($propertyName);
    }

    public function save(): void
    {
        $this->validate();

        $this->post->comments()->create([
            'user_id' => auth()->id(),
            'parent_id' => $this->parentId,
            'body' => $this->body,
        ]);

        $this->reset('body');
        $this->dispatch('comment-added');
    }
};
?>

<form wire:submit="save" class="space-y-2">
    <textarea wire:model.live.debounce.400ms="body" rows="2" placeholder="Escribe un comentario…"
        class="w-full rounded-lg border-slate-300 text-sm focus:border-niu-purple focus:ring-niu-purple"></textarea>
    @error('body') <p class="text-sm text-red-600">{{ $message }}</p> @enderror

    <button type="submit" wire:loading.attr="disabled"
        class="px-4 py-1.5 text-sm font-semibold rounded-lg bg-niu-purple text-white hover:bg-purple-800 disabled:opacity-50">
        Comentar
    </button>
</form>