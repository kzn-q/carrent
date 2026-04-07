<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Reservation;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Cars stats — 1 query instead of 5
        $carStats = Car::selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN statut = 'disponible'  THEN 1 ELSE 0 END) as disponible,
            SUM(CASE WHEN statut = 'reservee'    THEN 1 ELSE 0 END) as reservee,
            SUM(CASE WHEN statut = 'louee'       THEN 1 ELSE 0 END) as louee,
            SUM(CASE WHEN statut = 'maintenance' THEN 1 ELSE 0 END) as maintenance
        ")->first();

        // Reservation stats + revenues — 1 query instead of 5
        $resaStats = Reservation::selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN statut = 'en_attente' THEN 1 ELSE 0 END) as attente,
            SUM(CASE WHEN statut = 'confirmee'  THEN 1 ELSE 0 END) as confirmees,
            SUM(CASE WHEN statut IN ('confirmee','terminee') THEN prix_total ELSE 0 END) as revenus_total,
            SUM(CASE WHEN statut IN ('confirmee','terminee')
                      AND MONTH(created_at) = ? AND YEAR(created_at) = ?
                THEN prix_total ELSE 0 END) as revenus_mois
        ", [now()->month, now()->year])->first();

        // Featured cars count (safe — migration may not exist on older installs)
        try {
            $featuredCount = Car::where('is_featured', true)->count();
        } catch (\Exception $e) {
            $featuredCount = 0;
        }

        $stats = [
            'total_cars'       => (int) ($carStats->total       ?? 0),
            'cars_disponible'  => (int) ($carStats->disponible  ?? 0),
            'cars_reservee'    => (int) ($carStats->reservee    ?? 0),
            'cars_louee'       => (int) ($carStats->louee       ?? 0),
            'cars_maintenance' => (int) ($carStats->maintenance ?? 0),
            'cars_featured'    => $featuredCount,
            'total_resas'      => (int) ($resaStats->total      ?? 0),
            'resas_attente'    => (int) ($resaStats->attente    ?? 0),
            'resas_confirmees' => (int) ($resaStats->confirmees ?? 0),
            'total_clients'    => User::where('role', 'client')->count(),
            'revenus_total'    => (float) ($resaStats->revenus_total ?? 0),
            'revenus_mois'     => (float) ($resaStats->revenus_mois  ?? 0),
        ];

        $recentReservations = Reservation::with(['user', 'car'])
            ->latest()->limit(8)->get();

        $recentCars = Car::latest()->limit(5)->get();

        // Monthly revenue for chart (last 6 months) — 1 query instead of 6
        $sixMonthsAgo  = now()->subMonths(5)->startOfMonth();
        $revenueByMonth = Reservation::whereIn('statut', ['confirmee', 'terminee'])
            ->where('created_at', '>=', $sixMonthsAgo)
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month_key, SUM(prix_total) as amount")
            ->groupBy('month_key')
            ->pluck('amount', 'month_key');

        $monthlyRevenue = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthlyRevenue[] = [
                'label'  => $month->translatedFormat('M Y'),
                'amount' => (float) ($revenueByMonth->get($month->format('Y-m')) ?? 0),
            ];
        }

        return view('admin.dashboard', compact('stats', 'recentReservations', 'recentCars', 'monthlyRevenue'));
    }
}
