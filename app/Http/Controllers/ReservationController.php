<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Notification;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ReservationController extends Controller
{
    public function create(Car $car)
    {
        if (!$car->isDisponible() && $car->statut !== 'reservee') {
            return redirect()->route('cars.show', $car)
                ->with('error', 'Cette voiture n\'est pas disponible à la réservation.');
        }

        return view('reservations.create', compact('car'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'car_id'      => 'required|exists:cars,id',
            'date_debut'  => 'required|date|after_or_equal:today',
            'date_fin'    => 'required|date|after:date_debut',
            'lieu_depart' => 'nullable|string|max:255',
            'lieu_retour' => 'nullable|string|max:255',
            'remarques'   => 'nullable|string|max:1000',
        ], [
            'date_debut.required'        => 'La date de début est obligatoire.',
            'date_debut.after_or_equal'  => 'La date de début ne peut pas être dans le passé.',
            'date_fin.required'          => 'La date de fin est obligatoire.',
            'date_fin.after'             => 'La date de fin doit être après la date de début.',
        ]);

        $car = Car::findOrFail($request->car_id);

        // Guard: car must be in a reservable status
        if (!$car->isDisponible() && $car->statut !== 'reservee') {
            return back()->withInput()
                ->with('error', 'Ce véhicule n\'est pas disponible à la réservation.');
        }

        // Conflict check
        if (!$car->isDisponibleForPeriod($request->date_debut, $request->date_fin)) {
            return back()->withInput()
                ->with('error', 'Cette voiture est déjà réservée sur cette période. Veuillez choisir d\'autres dates.');
        }

        $dateDebut  = Carbon::parse($request->date_debut);
        $dateFin    = Carbon::parse($request->date_fin);
        $nombreJours = $dateDebut->diffInDays($dateFin);
        $prixTotal   = $nombreJours * $car->prix_par_jour;

        $reservation = Reservation::create([
            'user_id'     => Auth::id(),
            'car_id'      => $car->id,
            'date_debut'  => $request->date_debut,
            'date_fin'    => $request->date_fin,
            'lieu_depart' => $request->lieu_depart,
            'lieu_retour' => $request->lieu_retour,
            'remarques'   => $request->remarques,
            'nombre_jours'=> $nombreJours,
            'prix_total'  => $prixTotal,
            'statut'      => 'en_attente',
        ]);

        // Notify client
        Notification::create_for(
            Auth::user(),
            'Réservation créée',
            "Votre réservation #{$reservation->reference} pour {$car->nom_complet} a été créée et est en attente de confirmation.",
            'success',
            'bi-calendar-check-fill',
            route('client.reservations')
        );

        // Notify all admins
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            Notification::create_for(
                $admin,
                'Nouvelle réservation',
                "Nouvelle réservation #{$reservation->reference} par " . Auth::user()->name . " pour {$car->nom_complet}.",
                'info',
                'bi-bell-fill',
                route('admin.reservations.show', $reservation)
            );
        }

        return redirect()->route('client.reservations')
            ->with('success', "Réservation #{$reservation->reference} créée avec succès ! Nous vous confirmerons sous peu.");
    }

    public function cancel(Reservation $reservation)
    {
        if ($reservation->user_id !== Auth::id()) {
            abort(403);
        }

        if (!$reservation->canBeCancelled()) {
            return back()->with('error', 'Cette réservation ne peut plus être annulée.');
        }

        $reservation->update([
            'statut'       => 'annulee',
            'cancelled_at' => now(),
        ]);

        Notification::create_for(
            Auth::user(),
            'Réservation annulée',
            "Votre réservation #{$reservation->reference} a été annulée.",
            'warning',
            'bi-x-circle-fill'
        );

        return back()->with('success', 'Réservation annulée avec succès.');
    }

    public function checkAvailability(Request $request)
    {
        $request->validate([
            'car_id'     => 'required|exists:cars,id',
            'date_debut' => 'required|date',
            'date_fin'   => 'required|date|after:date_debut',
        ]);

        $car = Car::findOrFail($request->car_id);
        $disponible = $car->isDisponibleForPeriod($request->date_debut, $request->date_fin);
        $days = Carbon::parse($request->date_debut)->diffInDays(Carbon::parse($request->date_fin));

        return response()->json([
            'disponible'   => $disponible,
            'nombre_jours' => $days,
            'prix_total'   => $days * $car->prix_par_jour,
            'prix_par_jour'=> $car->prix_par_jour,
            'message'      => $disponible ? 'Voiture disponible pour cette période !' : 'Voiture non disponible sur cette période.',
        ]);
    }
}
