<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Support\Str;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

new class extends Component
{
    use WithFileUploads;

    public ?Post $post = null;

    #[Validate('required|string|max:120')]
    public string $title = '';

    #[Validate('nullable|string|max:2000')]
    public string $description = '';

    #[Validate('nullable|exists:categories,id')]
    public ?int $category_id = null;

    #[Validate('array|max:10')]
    public array $selectedTags = [];

    #[Validate('nullable|array|max:10')]
    public array $images = [];

    public function mount(?Post $post = null): void
    {
        if ($post?->exists) {
            $this->post = $post;
            $this->title = $post->title;
            $this->description = $post->description ?? '';
            $this->category_id = $post->category_id;
            $this->selectedTags = $post->tags->pluck('id')->toArray();
        }
    }

    public function updated($propertyName): void
    {
        $this->validateOnly($propertyName);
    }

    public function save(): void
    {
        $this->validate();

        if (! $this->post && empty($this->images)) {
            $this->addError('images', 'Debes subir al menos una imagen.');
            return;
        }

        $post = $this->post ?? auth()->user()->posts()->make();
        $post->fill([
            'title' => $this->title,
            'description' => $this->description,
            'category_id' => $this->category_id,
        ]);

        if (! $post->exists) {
            $post->slug = Str::slug($this->title) . '-' . Str::random(6);
        }

        $post->save();

        foreach ($this->images as $index => $image) {
            $uploaded = cloudinary()->upload($image->getRealPath(), ['folder' => 'niuverse/posts']);
            $post->images()->create([
                'image_url' => $uploaded->getSecurePath(),
                'cloudinary_public_id' => $uploaded->getPublicId(),
                'order' => $index,
            ]);
        }

        $post->tags()->sync($this->selectedTags);

        session()->flash('status', $this->post ? 'Publicación actualizada.' : 'Publicación creada.');
        $this->redirect(route('posts.show', $post), navigate: true);
    }

    public function with(): array
    {
        return [
            'categories' => Category::orderBy('name')->get(),
            'tags' => Tag::orderBy('name')->get(),
        ];
    }
};
?>



<form wire:submit="save" class="max-w-2xl mx-auto bg-white rounded-2xl shadow-sm border border-slate-100 p-6 space-y-5">
    @csrf {{-- Livewire ya protege contra CSRF vía su propio token de sesión, pero se deja explícito en formularios híbridos --}}

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Título</label>
        <input type="text" wire:model.live.debounce.400ms="title"
            class="w-full rounded-lg border-slate-300 focus:border-niu-purple focus:ring-niu-purple">
        @error('title') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Descripción</label>
        <textarea rows="4" wire:model.live.debounce.400ms="description"
            class="w-full rounded-lg border-slate-300 focus:border-niu-purple focus:ring-niu-purple"></textarea>
        @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Categoría</label>
        <select wire:model.live="category_id" class="w-full rounded-lg border-slate-300 focus:border-niu-purple focus:ring-niu-purple">
            <option value="">Sin categoría</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
        @error('category_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-2">Etiquetas</label>
        <div class="flex flex-wrap gap-2">
            @foreach ($tags as $tag)
                <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full border border-slate-200 text-sm cursor-pointer has-[:checked]:bg-niu-purple has-[:checked]:text-white has-[:checked]:border-niu-purple transition">
                    <input type="checkbox" wire:model.live="selectedTags" value="{{ $tag->id }}" class="hidden">
                    {{ $tag->name }}
                </label>
            @endforeach
        </div>
        @error('selectedTags') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    @unless ($post)
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Imágenes</label>
            <input type="file" multiple wire:model="images"
                class="w-full text-sm file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-niu-purple/10 file:text-niu-purple">
            <div wire:loading wire:target="images" class="text-xs text-slate-400 mt-1">Subiendo previsualización…</div>

            <div class="mt-3 grid grid-cols-4 gap-2">
                @foreach ($images as $image)
                    <img src="{{ $image->temporaryUrl() }}" class="w-full h-20 object-cover rounded-lg border border-slate-200">
                @endforeach
            </div>
            @error('images') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            @error('images.*') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
    @endunless

    <button type="submit"
        wire:loading.attr="disabled"
        class="w-full py-2.5 rounded-lg font-semibold text-white bg-niu-green hover:bg-emerald-600 disabled:opacity-50 transition">
        <span wire:loading.remove>{{ $post ? 'Guardar cambios' : 'Publicar' }}</span>
        <span wire:loading>Guardando…</span>
    </button>
</form>