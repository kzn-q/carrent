<?php

namespace App\Http\Controllers;

use App\Models\Car;

class HomeController extends Controller
{
    public function index()
    {
        $featuredCars = Car::where('statut', 'disponible')
            ->orderBy('prix_par_jour', 'desc')
            ->limit(6)
            ->get();

        // Load featured (starred) cars — fallback to top 3 if none starred yet
        $offersFeatured = false;
        try {
            $offers = Car::featured()
                ->where('statut', 'disponible')
                ->orderBy('prix_par_jour', 'desc')
                ->limit(3)
                ->get();

            if ($offers->isNotEmpty()) {
                $offersFeatured = true; // admin manually starred these
            } else {
                // Fallback: show top available cars so section is never empty
                $offers = Car::where('statut', 'disponible')
                    ->orderBy('prix_par_jour', 'desc')
                    ->limit(3)
                    ->get();
            }
        } catch (\Exception $e) {
            $offers = Car::where('statut', 'disponible')
                ->orderBy('prix_par_jour', 'desc')
                ->limit(3)
                ->get();
        }

        $stats = [
            'total_cars'    => Car::count(),
            'cars_dispo'    => Car::where('statut', 'disponible')->count(),
            'marques'       => Car::distinct('marque')->count('marque'),
        ];

        return view('home', compact('featuredCars', 'stats', 'offers', 'offersFeatured'));
    }
}
