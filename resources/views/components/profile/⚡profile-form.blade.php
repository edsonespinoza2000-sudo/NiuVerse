<?php

use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

new class extends Component
{
    use WithFileUploads;

    #[Validate('required|string|max:100')]
    public string $name = '';

    #[Validate('required|string|alpha_dash|max:30')]
    public string $username = '';

    #[Validate('required|email|max:255')]
    public string $email = '';

    #[Validate('nullable|string|max:500')]
    public string $bio = '';

    #[Validate('nullable|image|mimes:jpg,jpeg,png,webp|max:4096')]
    public $avatar = null;

    public function mount(): void
    {
        $user = auth()->user();
        $this->name = $user->name;
        $this->username = $user->username;
        $this->email = $user->email;
        $this->bio = $user->bio ?? '';
    }

    protected function rules(): array
    {
        $userId = auth()->id();

        return [
            'name' => 'required|string|max:100',
            'username' => "required|string|alpha_dash|max:30|unique:users,username,{$userId}",
            'email' => "required|email|max:255|unique:users,email,{$userId}",
            'bio' => 'nullable|string|max:500',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ];
    }

    public function updated($propertyName): void
    {
        $this->validateOnly($propertyName);
    }

    public function save(): void
    {
        $this->validate();

        $user = auth()->user();
        $data = $this->only(['name', 'username', 'email', 'bio']);

        if ($this->avatar) {
            $uploaded = cloudinary()->upload($this->avatar->getRealPath(), ['folder' => 'niuverse/avatars']);
            $data['avatar_url'] = $uploaded->getSecurePath();
            $data['avatar_public_id'] = $uploaded->getPublicId();
        }

        $user->update($data);

        session()->flash('status', 'Perfil actualizado.');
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
        <label class="block text-sm font-medium text-slate-700 mb-1">Usuario</label>
        <input type="text" wire:model.live.debounce.400ms="username"
            class="w-full rounded-lg border-slate-300 focus:border-niu-purple focus:ring-niu-purple">
        @error('username') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Correo</label>
        <input type="email" wire:model.live.debounce.400ms="email"
            class="w-full rounded-lg border-slate-300 focus:border-niu-purple focus:ring-niu-purple">
        @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Bio</label>
        <textarea rows="3" wire:model.live.debounce.400ms="bio"
            class="w-full rounded-lg border-slate-300 focus:border-niu-purple focus:ring-niu-purple"></textarea>
        @error('bio') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Avatar</label>
        <input type="file" wire:model="avatar"
            class="w-full text-sm file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-niu-purple/10 file:text-niu-purple">
        @if ($avatar) <img src="{{ $avatar->temporaryUrl() }}" class="mt-2 w-20 h-20 object-cover rounded-full"> @endif
        @error('avatar') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <button type="submit" wire:loading.attr="disabled"
        class="w-full py-2.5 rounded-lg font-semibold text-white bg-niu-green hover:bg-emerald-600 disabled:opacity-50">
        Guardar cambios
    </button>
</form>