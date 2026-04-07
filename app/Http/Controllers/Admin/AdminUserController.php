<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::withCount('reservations');

        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%")
                  ->orWhere('phone', 'like', "%$search%");
            });
        }

        if ($request->role) {
            $query->where('role', $request->role);
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->load(['reservations.car']);
        $stats = [
            'total'      => $user->reservations()->count(),
            'confirmees' => $user->reservations()->where('statut', 'confirmee')->count(),
            'terminees'  => $user->reservations()->where('statut', 'terminee')->count(),
            'depenses'   => $user->reservations()->whereIn('statut', ['confirmee','terminee'])->sum('prix_total'),
        ];
        return view('admin.users.show', compact('user', 'stats'));
    }

    public function toggleStatus(User $user)
    {
        if ($user->isAdmin()) {
            return back()->with('error', 'Impossible de désactiver un administrateur.');
        }

        $user->update(['is_active' => !$user->is_active]);
        $msg = $user->is_active ? 'activé' : 'désactivé';

        return back()->with('success', "Compte de {$user->name} {$msg} avec succès.");
    }

    public function destroy(User $user)
    {
        if ($user->isAdmin()) {
            return back()->with('error', 'Impossible de supprimer un administrateur.');
        }

        if ($user->reservations()->whereIn('statut', ['en_attente', 'confirmee'])->exists()) {
            return back()->with('error', 'Impossible de supprimer un utilisateur avec des réservations actives.');
        }

        $user->delete();
        return redirect()->route('admin.users.index')
            ->with('success', "Utilisateur supprimé.");
    }
}
