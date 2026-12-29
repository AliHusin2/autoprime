<?php

namespace App\Console\Commands;

use App\Models\CarImage;
use App\Support\Thumbnail;
use Illuminate\Console\Command;

class GenerateThumbnails extends Command
{
    protected $signature = 'thumbs:generate';

    protected $description = 'Buat thumbnail untuk semua foto mobil yang sudah ada';

    public function handle(): int
    {
        $ok = 0;
        $gagal = 0;

        foreach (CarImage::all() as $image) {
            Thumbnail::make($image->image_path) ? $ok++ : $gagal++;
        }

        $this->info("Thumbnail dibuat: {$ok}, gagal/dilewati: {$gagal}");

        return self::SUCCESS;
    }
}
