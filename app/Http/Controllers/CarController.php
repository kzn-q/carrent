<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only([
            'marque', 'type', 'carburant', 'transmission',
            'statut', 'places', 'prix_min', 'prix_max', 'search', 'sort'
        ]);

        $query = Car::filter($filters);

        $sort = $request->get('sort', 'prix_asc');
        match($sort) {
            'prix_asc'   => $query->orderBy('prix_par_jour', 'asc'),
            'prix_desc'  => $query->orderBy('prix_par_jour', 'desc'),
            'annee_desc' => $query->orderBy('annee', 'desc'),
            'marque_asc' => $query->orderBy('marque', 'asc'),
            default      => $query->orderBy('prix_par_jour', 'asc'),
        };

        $cars    = $query->paginate(9)->withQueryString();
        $marques = Car::distinct()->orderBy('marque')->pluck('marque');

        return view('cars.index', compact('cars', 'marques', 'filters', 'sort'));
    }

    public function show(Car $car)
    {
        $car->load('images');

        $similarCars = Car::where('type', $car->type)
            ->where('id', '!=', $car->id)
            ->where('statut', 'disponible')
            ->limit(3)
            ->get();

        // Prochaine disponibilité : on cherche la réservation active la plus lointaine
        $nextAvailability = null;
        if (in_array($car->statut, ['reservee', 'louee'])) {
            $nextResa = $car->reservations()
                ->whereIn('statut', ['en_attente', 'confirmee'])
                ->where('date_fin', '>=', now()->toDateString())
                ->orderBy('date_fin', 'asc')
                ->first();
            if ($nextResa) {
                $nextAvailability = $nextResa->date_fin;
            }
        }

        return view('cars.show', compact('car', 'similarCars', 'nextAvailability'));
    }
}
