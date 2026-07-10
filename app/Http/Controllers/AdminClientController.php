<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminClientController extends Controller
{
    // Liste des clients
    public function index()
    {
        $clients = User::where('role', 'client')
                    ->withCount('commandes')
                    ->latest()
                    ->paginate(10);

        return view('admin.clients.index', compact('clients'));
    }

    // Détail client
    public function show(User $user)
    {
        $commandes = $user->commandes()->latest()->get();
        return view('admin.clients.show', compact('user', 'commandes'));
    }

    // Formulaire modification
    public function edit(User $user)
    {
        return view('admin.clients.edit', compact('user'));
    }

    // Modifier client
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        return redirect()->route('admin.clients.index')
                         ->with('success', 'Client modifié avec succès !');
    }

    // Supprimer client
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('admin.clients.index')
                         ->with('success', 'Client supprimé !');
    }
}