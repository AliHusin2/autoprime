<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Car;
use App\Models\Category;
use App\Models\Inquiry;

class HomeController extends Controller
{
    /** Homepage: showcase mobil unggulan (FR-03) */
    public function index()
    {
        $featuredCars = Car::with(['brand', 'category', 'images'])
            ->where('is_featured', true)
            ->where('status', 'available')
            ->latest('updated_at') // yang baru ditandai unggulan muncul paling depan
            ->take(6)
            ->get();

        // fallback: kalau belum ada yang ditandai featured, tampilkan mobil terbaru
        if ($featuredCars->isEmpty()) {
            $featuredCars = Car::with(['brand', 'category', 'images'])
                ->where('status', 'available')
                ->latest()
                ->take(6)
                ->get();
        }

        // Angka statistik diambil dari data asli
        $stats = [
            'cars'       => Car::where('status', 'available')->count(),
            'brands'     => Brand::whereHas('cars')->count(),
            'categories' => Category::whereHas('cars')->count(),
            'inquiries'  => Inquiry::count(),
        ];

        return view('home.index', compact('featuredCars', 'stats'));
    }
}
