<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        return view('profile.show', ['user' => $request->user()]);
    }

    public function edit(Request $request)
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    public function update(UpdateProfileRequest $request)
    {
        $user = $request->user();
        $data = $request->validated();

        if ($request->hasFile('avatar')) {
            // Subida a Cloudinary — se detalla en la sección de Livewire
            $uploaded = cloudinary()->upload($request->file('avatar')->getRealPath(), [
                'folder' => 'niuverse/avatars',
            ]);
            $data['avatar_url'] = $uploaded->getSecurePath();
            $data['avatar_public_id'] = $uploaded->getPublicId();
        }

        $user->update($data);

        return back()->with('status', 'Perfil actualizado.');
    }

    // Eliminación de cuenta propia
    public function destroy(Request $request)
    {
        $request->validate(['password' => ['required', 'current_password']]);

        $user = $request->user();

        Auth::logout();
        $user->delete(); // soft delete
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('status', 'Tu cuenta ha sido eliminada.');
    }
}
