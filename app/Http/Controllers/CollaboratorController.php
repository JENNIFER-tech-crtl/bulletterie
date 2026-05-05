<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class CollaboratorController extends Controller
{
    public function index()
    {
        $collaborators = User::where('organizer_id', auth()->id())
            ->where('role', 'Collaborateur')
            ->get();
        return view('dashboard.collaborators', compact('collaborators'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'Collaborateur',
            'organizer_id' => auth()->id(),
        ]);

        return back()->with('success', 'Collaborateur ajouté avec succès.');
    }

    public function destroy($id)
    {
        $collaborator = User::where('organizer_id', auth()->id())->findOrFail($id);
        $collaborator->delete();

        return back()->with('success', 'Collaborateur supprimé.');
    }
}
