<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Car;
use App\Models\CarImage;
use App\Models\Category;
use App\Support\Thumbnail;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Menambah mobil baru TANPA menghapus data yang sudah ada.
 * Aman dijalankan berulang: php artisan db:seed --class=EuropeanCarsSeeder
 * Foto dipasang hanya kalau file-nya sudah ada di storage/app/public/cars/.
 */
class EuropeanCarsSeeder extends Seeder
{
    public function run(): void
    {
        // [brand, kategori, nama, model, tahun, harga, transmisi, bbm, km, unggulan, foto]
        $cars = [
            ['Mercedes-Benz', 'Sedan', 'C-Class',       'C 200 Avantgarde Line',  2022, 625000000, 'automatic', 'bensin',  4000, true,  'cars/c200.jpg'],
            ['Mercedes-Benz', 'SUV',   'GLC',           'GLC 200 AMG Line',       2022, 655000000, 'automatic', 'bensin', 25000, true,  'cars/glc200.jpg'],
            ['BMW',           'Sedan', '3 Series',      '320i Sport',             2022, 565000000, 'automatic', 'bensin', 18000, true,  'cars/bmw-320i.jpg'],
            ['BMW',           'SUV',   'X1',            'sDrive18i Dynamic',      2023, 358000000, 'automatic', 'bensin', 38000, false, 'cars/bmw-x1.jpg'],
            ['Audi',          'SUV',   'Q3',            '1.4 TFSI',               2020, 310000000, 'automatic', 'bensin', 28000, false, 'cars/audi-q3.jpg'],
            ['Audi',          'SUV',   'Q5',            '2.0 TFSI Quattro',       2022, 650000000, 'automatic', 'bensin', 22000, true,  'cars/audi-q5.jpg'],
            ['Volkswagen',    'SUV',   'Tiguan Allspace','TSI',                   2022, 268000000, 'automatic', 'bensin', 18000, false, 'cars/tiguan.jpg'],
        ];

        foreach ($cars as [$brand, $category, $name, $model, $year, $price, $trans, $fuel, $km, $featured, $photo]) {
            $car = Car::firstOrCreate(
                ['name' => $name, 'model' => $model, 'year' => $year],
                [
                    'brand_id'     => Brand::firstOrCreate(['name' => $brand])->id,
                    'category_id'  => Category::firstOrCreate(['name' => $category])->id,
                    'price'        => $price,
                    'transmission' => $trans,
                    'fuel_type'    => $fuel,
                    'mileage'      => $km,
                    'description'  => "{$name} {$model} tahun {$year}, kondisi terawat, surat lengkap, siap pakai.",
                    'status'       => 'available',
                    'is_featured'  => $featured,
                ]
            );

            if (Storage::disk('public')->exists($photo)) {
                CarImage::firstOrCreate(
                    ['car_id' => $car->id, 'image_path' => $photo],
                    ['is_primary' => true]
                );
                Thumbnail::make($photo);
            }
        }
    }
}
