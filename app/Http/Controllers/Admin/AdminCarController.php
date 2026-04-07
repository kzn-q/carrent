<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\CarImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminCarController extends Controller
{
    /* ════════════════════════════════════════════
     | VALIDATION RULES
     ════════════════════════════════════════════ */

    private function validationRules(int|string $excludeId = 'NULL'): array
    {
        return [
            'marque'           => 'required|string|max:100',
            'modele'           => 'required|string|max:100',
            'immatriculation'  => "required|string|max:20|unique:cars,immatriculation,{$excludeId}",
            'annee'            => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'couleur'          => 'required|string|max:50',
            'type'             => 'required|in:berline,suv,citadine,cabriolet,utilitaire,luxe,sport,monospace',
            'carburant'        => 'required|in:essence,diesel,electrique,hybride,gpl',
            'transmission'     => 'required|in:manuelle,automatique',
            'places'           => 'required|integer|min:2|max:9',
            'prix_par_jour'    => 'required|numeric|min:1|max:99999',
            'description'      => 'nullable|string|max:2000',
            'kilometrage'      => 'nullable|integer|min:0',
            'statut'           => 'required|in:disponible,reservee,louee,maintenance,indisponible',
            'climatisation'    => 'nullable',
            'gps'              => 'nullable',
            'bluetooth'        => 'nullable',
            'is_featured'      => 'nullable|boolean',
            'image_principale' => 'nullable|file|image|mimes:jpeg,jpg,png,webp|max:5120',
            'gallery_images'   => 'nullable|array|max:10',
            'gallery_images.*' => 'file|image|mimes:jpeg,jpg,png,webp|max:5120',
        ];
    }

    private function validationMessages(): array
    {
        return [
            'marque.required'          => 'La marque est obligatoire.',
            'modele.required'          => 'Le modèle est obligatoire.',
            'immatriculation.required' => "L'immatriculation est obligatoire.",
            'immatriculation.unique'   => 'Cette immatriculation est déjà utilisée.',
            'annee.min'                => "L'année doit être 2000 ou plus.",
            'prix_par_jour.required'   => 'Le prix par jour est obligatoire.',
            'prix_par_jour.numeric'    => 'Le prix doit être un nombre.',
            'prix_par_jour.min'        => 'Le prix doit être supérieur à 0.',
            'statut.required'          => 'Le statut est obligatoire.',
            'image_principale.image'   => 'Le fichier doit être une image.',
            'image_principale.mimes'   => 'Formats acceptés : JPEG, JPG, PNG, WEBP.',
            'image_principale.max'     => "L'image principale ne doit pas dépasser 5 Mo.",
            'gallery_images.*.image'   => 'Chaque fichier galerie doit être une image.',
            'gallery_images.*.mimes'   => 'Formats galerie acceptés : JPEG, JPG, PNG, WEBP.',
            'gallery_images.*.max'     => 'Chaque image galerie ne doit pas dépasser 5 Mo.',
        ];
    }

    /* ════════════════════════════════════════════
     | INDEX
     ════════════════════════════════════════════ */

    public function index(Request $request)
    {
        $filters = $request->only(['marque', 'type', 'statut', 'search', 'featured']);
        $query   = Car::filter($filters)->latest();

        // Optional: filter by featured status
        if (!empty($filters['featured'])) {
            try {
                $query->where('is_featured', true);
            } catch (\Exception $e) {
                // Column not yet migrated — ignore filter
            }
        }

        $cars    = $query->paginate(15)->withQueryString();
        $marques = Car::distinct()->orderBy('marque')->pluck('marque');
        return view('admin.cars.index', compact('cars', 'marques', 'filters'));
    }

    /* ════════════════════════════════════════════
     | CREATE
     ════════════════════════════════════════════ */

    public function create()
    {
        return view('admin.cars.create');
    }

    /* ════════════════════════════════════════════
     | STORE
     ════════════════════════════════════════════ */

    public function store(Request $request)
    {
        $validated = $request->validate($this->validationRules(), $this->validationMessages());
        $data      = $this->buildCarColumnData($validated, $request);

        // رفع الصورة الرئيسية
        if ($request->hasFile('image_principale')) {
            $file = $request->file('image_principale');
            if ($file->isValid()) {
                $stored = $file->store('cars', 'public');
                if ($stored) {
                    $data['image_principale'] = $stored;
                }
            }
        }

        $car = Car::create($data);

        // رفع صور الغاليري
        $this->storeGalleryImages($request, $car, 0);

        return redirect()
            ->route('admin.cars.show', $car)
            ->with('success', "Voiture « {$car->nom_complet} » ajoutée avec succès.");
    }

    /* ════════════════════════════════════════════
     | SHOW
     ════════════════════════════════════════════ */

    public function show(Car $car)
    {
        $car->loadMissing(['images', 'reservations.user']);
        return view('admin.cars.show', compact('car'));
    }

    /* ════════════════════════════════════════════
     | EDIT
     ════════════════════════════════════════════ */

    public function edit(Car $car)
    {
        $car->load('images');
        return view('admin.cars.edit', compact('car'));
    }

    /* ════════════════════════════════════════════
     | UPDATE
     ════════════════════════════════════════════ */

    public function update(Request $request, Car $car)
    {
        $validated = $request->validate($this->validationRules($car->id), $this->validationMessages());
        $data      = $this->buildCarColumnData($validated, $request);

        // رفع صورة رئيسية جديدة (اختياري)
        if ($request->hasFile('image_principale')) {
            $file = $request->file('image_principale');
            if ($file->isValid()) {
                // حذف الصورة القديمة من الـ storage (بطريقة آمنة)
                if ($car->image_principale) {
                    $this->deleteFileFromStorage($car->image_principale);
                }
                $stored = $file->store('cars', 'public');
                if ($stored) {
                    $data['image_principale'] = $stored;
                }
            }
        }
        // إذا ما كانش فايل جديد → image_principale مكيدخلش في $data → يبقى كما هو في DB

        $car->update($data);

        // رفع صور غاليري إضافية
        $currentCount = CarImage::where('car_id', $car->id)->count();
        $this->storeGalleryImages($request, $car, $currentCount);

        return redirect()
            ->route('admin.cars.edit', $car)
            ->with('success', "Voiture « {$car->nom_complet} » mise à jour avec succès.");
    }

    /* ════════════════════════════════════════════
     | DESTROY
     ════════════════════════════════════════════ */

    public function destroy(Car $car)
    {
        if ($car->reservations()->whereIn('statut', ['en_attente', 'confirmee'])->exists()) {
            return back()->with('error',
                "Impossible de supprimer « {$car->nom_complet} » : réservations actives.");
        }

        $name = $car->nom_complet;

        DB::transaction(function () use ($car) {
            // حذف الصورة الرئيسية
            if ($car->image_principale) {
                $this->deleteFileFromStorage($car->image_principale);
            }
            // حذف صور الغاليري
            foreach ($car->images as $img) {
                $img->deleteFile();
            }
            $car->delete();
        });

        return redirect()
            ->route('admin.cars.index')
            ->with('success', "Voiture « {$name} » supprimée définitivement.");
    }

    /* ════════════════════════════════════════════
     | TOGGLE FEATURED
     ════════════════════════════════════════════ */

    public function toggleFeatured(Car $car)
    {
        $car->update(['is_featured' => !$car->is_featured]);

        $msg = $car->is_featured
            ? "« {$car->nom_complet} » ajouté aux offres spéciales."
            : "« {$car->nom_complet} » retiré des offres spéciales.";

        return back()->with('success', $msg);
    }

    /* ════════════════════════════════════════════
     | DELETE SINGLE GALLERY IMAGE
     ════════════════════════════════════════════ */

    public function deleteImage(CarImage $image)
    {
        $carId = $image->car_id;

        $image->deleteFile();
        $image->delete();

        // إعادة ترتيب صور الغاليري
        CarImage::where('car_id', $carId)
            ->orderBy('ordre')->orderBy('id')
            ->get()
            ->each(function ($img, $index) {
                $img->update(['ordre' => $index]);
            });

        return back()->with('success', 'Image supprimée avec succès.');
    }

    /* ════════════════════════════════════════════
     | PRIVATE HELPERS
     ════════════════════════════════════════════ */

    /**
     * بناء مصفوفة البيانات الخاصة بأعمدة DB فقط
     * (بدون image_principale و gallery_images — تتعامل معهم بشكل منفصل)
     */
    private function buildCarColumnData(array $validated, Request $request): array
    {
        return [
            'marque'          => trim($validated['marque']),
            'modele'          => trim($validated['modele']),
            'immatriculation' => strtoupper(trim($validated['immatriculation'])),
            'annee'           => (int) $validated['annee'],
            'couleur'         => trim($validated['couleur']),
            'type'            => $validated['type'],
            'carburant'       => $validated['carburant'],
            'transmission'    => $validated['transmission'],
            'places'          => (int) $validated['places'],
            'prix_par_jour'   => (float) $validated['prix_par_jour'],
            'description'     => isset($validated['description']) ? trim($validated['description']) : null,
            'kilometrage'     => (int) ($validated['kilometrage'] ?? 0),
            'statut'          => $validated['statut'],
            'climatisation'   => $request->boolean('climatisation'),
            'gps'             => $request->boolean('gps'),
            'bluetooth'       => $request->boolean('bluetooth'),
            'is_featured'     => $request->boolean('is_featured'),
        ];
    }

    /**
     * رفع صور الغاليري وحفظها في DB
     */
    private function storeGalleryImages(Request $request, Car $car, int $startOrder): void
    {
        if (!$request->hasFile('gallery_images')) {
            return;
        }

        $files = $request->file('gallery_images');
        if (!is_array($files)) {
            $files = [$files];
        }

        foreach ($files as $index => $file) {
            if (!$file || !$file->isValid()) {
                continue;
            }

            $path = $file->store('cars/gallery', 'public');

            if ($path) {
                CarImage::create([
                    'car_id'     => $car->id,
                    'image_path' => $path,
                    'ordre'      => $startOrder + $index,
                ]);
            }
        }
    }

    /**
     * حذف ملف من storage بطريقة آمنة ومتوافقة مع XAMPP/Windows
     */
    private function deleteFileFromStorage(string $relativePath): void
    {
        if (!$relativePath) return;

        $path = ltrim($relativePath, '/');

        // طريقة 1: Laravel Storage
        try {
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
                return;
            }
        } catch (\Exception $e) {
            // نكملو بالطريقة 2
        }

        // طريقة 2: file_exists مباشرة (XAMPP fallback)
        $physicalPath = storage_path('app/public/' . $path);
        if (file_exists($physicalPath)) {
            @unlink($physicalPath);
        }
    }
}
