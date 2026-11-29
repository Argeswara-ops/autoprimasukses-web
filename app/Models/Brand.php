<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'image',
        'description',
    ];

    public function getImageUrlAttribute(): string
    {
        if (! $this->image) {
            return asset('images/logo-aps.jpeg');
        }

        if (str_starts_with($this->image, 'images/')) {
            return asset($this->image);
        }

        $disk = config('filesystems.media_disk', 'public');

        return $disk === 'public'
            ? asset('storage/'.$this->image)
            : \Illuminate\Support\Facades\Storage::disk($disk)->url($this->image);
    }
}
