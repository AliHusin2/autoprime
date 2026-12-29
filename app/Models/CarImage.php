<?php

namespace App\Models;

use App\Support\Thumbnail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class CarImage extends Model
{
    use HasFactory;

    protected $fillable = ['car_id', 'image_path', 'is_primary'];

    protected $casts = [
        'is_primary' => 'boolean',
    ];

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }

    /** URL foto asli (kualitas penuh) — dipakai di halaman detail */
    public function url(): string
    {
        return asset('storage/' . $this->image_path);
    }

    /** URL thumbnail untuk kartu; kalau belum ada, pakai foto asli */
    public function thumbUrl(): string
    {
        $thumb = Thumbnail::pathFor($this->image_path);

        return Storage::disk('public')->exists($thumb)
            ? asset('storage/' . $thumb)
            : $this->url();
    }
}
