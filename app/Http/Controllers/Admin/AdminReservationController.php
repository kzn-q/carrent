<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Reservation;
use Illuminate\Http\Request;

class AdminReservationController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only(['statut', 'search', 'date_debut', 'date_fin']);
        $reservations = Reservation::with(['user', 'car'])
            ->filter($filters)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.reservations.index', compact('reservations', 'filters'));
    }

    public function show(Reservation $reservation)
    {
        $reservation->load(['user', 'car.images']);
        return view('admin.reservations.show', compact('reservation'));
    }

    public function confirm(Reservation $reservation)
    {
        if ($reservation->statut !== 'en_attente') {
            return back()->with('error', 'Cette réservation ne peut pas être confirmée.');
        }

        $reservation->update([
            'statut'       => 'confirmee',
            'confirmed_at' => now(),
        ]);

        $reservation->car->update(['statut' => 'reservee']);

        Notification::create_for(
            $reservation->user,
            'Réservation confirmée !',
            "Votre réservation #{$reservation->reference} pour {$reservation->car->nom_complet} a été confirmée. Bon voyage !",
            'success',
            'bi-check-circle-fill',
            route('client.reservations')
        );

        return back()->with('success', "Réservation #{$reservation->reference} confirmée.");
    }

    public function cancel(Request $request, Reservation $reservation)
    {
        if (in_array($reservation->statut, ['annulee', 'terminee'])) {
            return back()->with('error', 'Cette réservation ne peut pas être annulée.');
        }

        $reservation->update([
            'statut'           => 'annulee',
            'cancelled_at'     => now(),
            'motif_annulation' => $request->motif,
        ]);

        // Restore car availability if it was reserved for this reservation
        if ($reservation->car->statut === 'reservee') {
            $hasOtherActive = $reservation->car->reservations()
                ->whereIn('statut', ['en_attente', 'confirmee'])
                ->where('id', '!=', $reservation->id)
                ->exists();

            if (!$hasOtherActive) {
                $reservation->car->update(['statut' => 'disponible']);
            }
        }

        Notification::create_for(
            $reservation->user,
            'Réservation annulée',
            "Votre réservation #{$reservation->reference} a été annulée par l'agence." .
            ($request->motif ? " Motif : {$request->motif}" : ''),
            'danger',
            'bi-x-circle-fill',
            route('client.reservations')
        );

        return back()->with('success', "Réservation #{$reservation->reference} annulée.");
    }

    public function terminate(Reservation $reservation)
    {
        if ($reservation->statut !== 'confirmee') {
            return back()->with('error', 'Seules les réservations confirmées peuvent être terminées.');
        }

        $reservation->update(['statut' => 'terminee']);
        $reservation->car->update(['statut' => 'disponible']);

        Notification::create_for(
            $reservation->user,
            'Location terminée',
            "Votre location #{$reservation->reference} est terminée. Merci de votre confiance !",
            'info',
            'bi-flag-fill'
        );

        return back()->with('success', "Location terminée. Voiture remise en disponibilité.");
    }
}
