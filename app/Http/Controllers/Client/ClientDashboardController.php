<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ClientDashboardController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        $rawStats = $user->reservations()
            ->selectRaw("
                COUNT(*) as total,
                SUM(CASE WHEN statut = 'en_attente' THEN 1 ELSE 0 END) as en_attente,
                SUM(CASE WHEN statut = 'confirmee'  THEN 1 ELSE 0 END) as confirmees,
                SUM(CASE WHEN statut = 'terminee'   THEN 1 ELSE 0 END) as terminees
            ")
            ->first();
        $stats = [
            'total'      => (int) ($rawStats->total      ?? 0),
            'en_attente' => (int) ($rawStats->en_attente ?? 0),
            'confirmees' => (int) ($rawStats->confirmees ?? 0),
            'terminees'  => (int) ($rawStats->terminees  ?? 0),
        ];

        $recentReservations = $user->reservations()
            ->with('car')
            ->latest()
            ->limit(5)
            ->get();

        $notifications = $user->notifications()
            ->latest()
            ->limit(5)
            ->get();

        return view('client.dashboard', compact('user', 'stats', 'recentReservations', 'notifications'));
    }

    public function reservations(Request $request)
    {
        $user = Auth::user();
        $query = $user->reservations()->with('car');

        if ($request->statut) {
            $query->where('statut', $request->statut);
        }

        $reservations = $query->latest()->paginate(10);

        return view('client.reservations.index', compact('reservations'));
    }

    public function profile()
    {
        return view('client.profile', ['user' => Auth::user()]);
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'  => 'required|string|min:2|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
        ]);

        $user->update($request->only('name', 'email', 'phone'));

        return back()->with('success', 'Profil mis à jour avec succès.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Mot de passe actuel incorrect.']);
        }

        $user->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Mot de passe modifié avec succès.');
    }

    public function markNotificationsRead()
    {
        Auth::user()->notifications()->update(['is_read' => true]);
        return response()->json(['success' => true]);
    }
}
