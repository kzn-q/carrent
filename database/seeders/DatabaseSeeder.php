<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\Notification;
use App\Models\Reservation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        $admin = User::create([
            'name'     => 'Admin CarRent',
            'email'    => 'admin@carrentpro.com',
            'phone'    => '+212 6 00 00 00 01',
            'password' => Hash::make('password'),
            'role'     => 'admin',
            'is_active'=> true,
        ]);

        // Clients
        $clients = [];
        $clientsData = [
            ['name' => 'Youssef Benali',    'email' => 'youssef@example.com',  'phone' => '+212 6 11 22 33 44'],
            ['name' => 'Fatima Zahra',      'email' => 'fatima@example.com',   'phone' => '+212 6 22 33 44 55'],
            ['name' => 'Mehdi Alaoui',      'email' => 'mehdi@example.com',    'phone' => '+212 6 33 44 55 66'],
            ['name' => 'Sara Tazi',         'email' => 'sara@example.com',     'phone' => '+212 6 44 55 66 77'],
            ['name' => 'Karim Berrada',     'email' => 'karim@example.com',    'phone' => '+212 6 55 66 77 88'],
            ['name' => 'Amina Idrissi',     'email' => 'amina@example.com',    'phone' => '+212 6 66 77 88 99'],
        ];

        foreach ($clientsData as $data) {
            $clients[] = User::create(array_merge($data, [
                'password'  => Hash::make('password'),
                'role'      => 'client',
                'is_active' => true,
            ]));
        }

        // Cars
        $carsData = [
            ['marque'=>'BMW',        'modele'=>'Série 3',    'immat'=>'AA-123-BB', 'annee'=>2023, 'couleur'=>'Noir',    'type'=>'berline',   'carb'=>'essence',    'trans'=>'automatique', 'places'=>5, 'prix'=>350, 'desc'=>'La BMW Série 3, symbole de l\'élégance et de la performance sportive. Intérieur cuir, toit ouvrant, système ConnectedDrive.',                                    'clim'=>true, 'gps'=>true,  'bt'=>true,  'km'=>15000,  'statut'=>'disponible'],
            ['marque'=>'Mercedes',   'modele'=>'Classe C',   'immat'=>'CC-456-DD', 'annee'=>2023, 'couleur'=>'Blanc',   'type'=>'berline',   'carb'=>'hybride',    'trans'=>'automatique', 'places'=>5, 'prix'=>420, 'desc'=>'La Mercedes Classe C hybride, l\'alliance parfaite du luxe et de l\'efficacité. Sièges massage, MBUX, aide au stationnement.',                                'clim'=>true, 'gps'=>true,  'bt'=>true,  'km'=>8000,   'statut'=>'disponible'],
            ['marque'=>'Audi',       'modele'=>'Q5',         'immat'=>'EE-789-FF', 'annee'=>2022, 'couleur'=>'Gris',    'type'=>'suv',       'carb'=>'diesel',     'trans'=>'automatique', 'places'=>5, 'prix'=>380, 'desc'=>'L\'Audi Q5, le SUV premium par excellence. Quattro intégral, Virtual Cockpit, toit panoramique.',                                                           'clim'=>true, 'gps'=>true,  'bt'=>true,  'km'=>22000,  'statut'=>'disponible'],
            ['marque'=>'Range Rover','modele'=>'Evoque',     'immat'=>'GG-012-HH', 'annee'=>2023, 'couleur'=>'Rouge',   'type'=>'suv',       'carb'=>'essence',    'trans'=>'automatique', 'places'=>5, 'prix'=>550, 'desc'=>'Le Range Rover Evoque, l\'icône du luxe urbain. Design épuré, technologie avancée, tout-terrain assuré.',                                                  'clim'=>true, 'gps'=>true,  'bt'=>true,  'km'=>5000,   'statut'=>'disponible'],
            ['marque'=>'Porsche',    'modele'=>'911',        'immat'=>'II-345-JJ', 'annee'=>2022, 'couleur'=>'Argent',  'type'=>'sport',     'carb'=>'essence',    'trans'=>'automatique', 'places'=>2, 'prix'=>800, 'desc'=>'La Porsche 911, la sportive légendaire. PDK 8 vitesses, 450 ch, 0-100 en 3.5s. Une expérience de conduite ultime.',                                         'clim'=>true, 'gps'=>true,  'bt'=>true,  'km'=>12000,  'statut'=>'disponible'],
            ['marque'=>'Tesla',      'modele'=>'Model 3',    'immat'=>'KK-678-LL', 'annee'=>2023, 'couleur'=>'Blanc',   'type'=>'berline',   'carb'=>'electrique', 'trans'=>'automatique', 'places'=>5, 'prix'=>290, 'desc'=>'La Tesla Model 3, la révolution électrique. Autopilot, 500 km d\'autonomie, charge rapide Supercharger, interface tactile 15".',                          'clim'=>true, 'gps'=>true,  'bt'=>true,  'km'=>3000,   'statut'=>'disponible'],
            ['marque'=>'Peugeot',    'modele'=>'3008',       'immat'=>'MM-901-NN', 'annee'=>2022, 'couleur'=>'Bleu',    'type'=>'suv',       'carb'=>'diesel',     'trans'=>'automatique', 'places'=>5, 'prix'=>180, 'desc'=>'Le Peugeot 3008, le SUV familial primé. Cockpit i-Cockpit, grip control, tête haute affichage.',                                                          'clim'=>true, 'gps'=>true,  'bt'=>true,  'km'=>35000,  'statut'=>'disponible'],
            ['marque'=>'Renault',    'modele'=>'Clio',       'immat'=>'OO-234-PP', 'annee'=>2023, 'couleur'=>'Rouge',   'type'=>'citadine',  'carb'=>'essence',    'trans'=>'manuelle',    'places'=>5, 'prix'=>95,  'desc'=>'La Renault Clio 5, la citadine parfaite. Économique, agile et bien équipée pour tous vos déplacements urbains.',                                          'clim'=>true, 'gps'=>false, 'bt'=>true,  'km'=>18000,  'statut'=>'disponible'],
            ['marque'=>'Volkswagen', 'modele'=>'Golf',       'immat'=>'QQ-567-RR', 'annee'=>2022, 'couleur'=>'Noir',    'type'=>'berline',   'carb'=>'diesel',     'trans'=>'manuelle',    'places'=>5, 'prix'=>120, 'desc'=>'La Volkswagen Golf, la référence des berlines compactes. Fiable, sobre et polyvalente pour tous types de trajets.',                                        'clim'=>true, 'gps'=>false, 'bt'=>true,  'km'=>45000,  'statut'=>'disponible'],
            ['marque'=>'Toyota',     'modele'=>'RAV4',       'immat'=>'SS-890-TT', 'annee'=>2022, 'couleur'=>'Vert',    'type'=>'suv',       'carb'=>'hybride',    'trans'=>'automatique', 'places'=>5, 'prix'=>220, 'desc'=>'Le Toyota RAV4 hybride, fiabilité légendaire et efficience maximale. AWD-i, 222 ch hybride, confort optimal.',                                          'clim'=>true, 'gps'=>true,  'bt'=>true,  'km'=>28000,  'statut'=>'disponible'],
            ['marque'=>'Ford',       'modele'=>'Mustang',    'immat'=>'UU-123-VV', 'annee'=>2022, 'couleur'=>'Jaune',   'type'=>'cabriolet', 'carb'=>'essence',    'trans'=>'automatique', 'places'=>4, 'prix'=>450, 'desc'=>'La Ford Mustang Cabriolet, l\'icône américaine. V8 5.0L, 450 ch, son légendaire et sensations garanties au soleil.',                                    'clim'=>true, 'gps'=>true,  'bt'=>true,  'km'=>9000,   'statut'=>'disponible'],
            ['marque'=>'Dacia',      'modele'=>'Duster',     'immat'=>'WW-456-XX', 'annee'=>2023, 'couleur'=>'Orange',  'type'=>'suv',       'carb'=>'diesel',     'trans'=>'manuelle',    'places'=>5, 'prix'=>110, 'desc'=>'Le Dacia Duster, le SUV accessible. Robuste, pratique et économique. Idéal pour l\'aventure sans se ruiner.',                                          'clim'=>true, 'gps'=>false, 'bt'=>true,  'km'=>12000,  'statut'=>'disponible'],
        ];

        $cars = [];
        foreach ($carsData as $d) {
            $cars[] = Car::create([
                'marque'=>$d['marque'], 'modele'=>$d['modele'], 'immatriculation'=>$d['immat'],
                'annee'=>$d['annee'],   'couleur'=>$d['couleur'], 'type'=>$d['type'],
                'carburant'=>$d['carb'],'transmission'=>$d['trans'], 'places'=>$d['places'],
                'prix_par_jour'=>$d['prix'], 'description'=>$d['desc'],
                'climatisation'=>$d['clim'], 'gps'=>$d['gps'], 'bluetooth'=>$d['bt'],
                'kilometrage'=>$d['km'], 'statut'=>$d['statut'],
            ]);
        }

        // Sample reservations
        $reservationsData = [
            ['user'=>0, 'car'=>0, 'debut'=>'-10 days', 'fin'=>'-7 days',  'lieu_d'=>'Agadir Aéroport', 'lieu_r'=>'Agadir Aéroport', 'statut'=>'terminee'],
            ['user'=>1, 'car'=>2, 'debut'=>'-5 days',  'fin'=>'-2 days',  'lieu_d'=>'Casablanca Centre','lieu_r'=>'Casablanca Centre','statut'=>'terminee'],
            ['user'=>2, 'car'=>5, 'debut'=>'today',    'fin'=>'+3 days',  'lieu_d'=>'Rabat Aéroport',  'lieu_r'=>'Rabat Agdal',     'statut'=>'confirmee'],
            ['user'=>3, 'car'=>1, 'debut'=>'+2 days',  'fin'=>'+5 days',  'lieu_d'=>'Marrakech',       'lieu_r'=>'Marrakech',       'statut'=>'confirmee'],
            ['user'=>4, 'car'=>7, 'debut'=>'+7 days',  'fin'=>'+10 days', 'lieu_d'=>'Fès Centre',      'lieu_r'=>'Fès Centre',      'statut'=>'en_attente'],
            ['user'=>5, 'car'=>3, 'debut'=>'+14 days', 'fin'=>'+18 days', 'lieu_d'=>'Tanger Port',     'lieu_r'=>'Tanger Port',     'statut'=>'en_attente'],
            ['user'=>0, 'car'=>9, 'debut'=>'-20 days', 'fin'=>'-16 days', 'lieu_d'=>'Agadir',          'lieu_r'=>'Agadir',          'statut'=>'annulee'],
        ];

        foreach ($reservationsData as $r) {
            $debut  = Carbon::parse($r['debut']);
            $fin    = Carbon::parse($r['fin']);
            $days   = max(1, $debut->diffInDays($fin));
            $car    = $cars[$r['car']];
            $client = $clients[$r['user']];

            Reservation::create([
                'user_id'     => $client->id,
                'car_id'      => $car->id,
                'date_debut'  => $debut->toDateString(),
                'date_fin'    => $fin->toDateString(),
                'lieu_depart' => $r['lieu_d'],
                'lieu_retour' => $r['lieu_r'],
                'nombre_jours'=> $days,
                'prix_total'  => $days * $car->prix_par_jour,
                'statut'      => $r['statut'],
                'confirmed_at'=> in_array($r['statut'], ['confirmee','terminee']) ? now() : null,
            ]);
        }

        // Notifications for clients
        Notification::create_for($clients[0], 'Bienvenue !', 'Bienvenue sur CarRent Pro. Découvrez notre flotte premium.', 'success', 'bi-stars');
        Notification::create_for($clients[2], 'Réservation confirmée !', 'Votre Tesla Model 3 est confirmée. Bon voyage !', 'success', 'bi-check-circle-fill');
        Notification::create_for($clients[3], 'Réservation confirmée !', 'Votre Mercedes Classe C est prête.', 'success', 'bi-check-circle-fill');
        Notification::create_for($admin,      'Nouvelle réservation',    '5 nouvelles réservations cette semaine.', 'info', 'bi-bell-fill');
    }
}
