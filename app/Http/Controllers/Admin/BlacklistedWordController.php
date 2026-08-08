<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBlacklistedWordRequest;
use App\Models\BlacklistedWord;

class BlacklistedWordController extends Controller
{
    public function index()
    {
        $words = BlacklistedWord::latest()->paginate(50);
        return view('admin.blacklist.index', compact('words'));
    }

    public function store(StoreBlacklistedWordRequest $request)
    {
        BlacklistedWord::create([
            ...$request->validated(),
            'created_by' => $request->user()->id,
        ]);

        return back()->with('status', 'Palabra añadida a la lista negra.');
    }

    public function destroy(BlacklistedWord $blacklistedWord)
    {
        $blacklistedWord->delete();
        return back()->with('status', 'Palabra removida de la lista negra.');
    }
}