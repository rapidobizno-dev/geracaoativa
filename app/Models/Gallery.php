<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Gallery extends Model
{
    use  SoftDeletes;

    protected $table = 'galleries';

    protected $fillable = ['title','image','slug'];

    protected $casts = [
        'image' => 'array',
    ];
    public function images()
    {
        return $this->hasMany(GalleryImage::class,'gallery_id');
    }
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($gallery) {
            $gallery->slug = Str::slug($gallery->title);
        });

        static::updating(function ($gallery) {
            // Atualiza slug se o título mudar (opcional)
            if ($gallery->isDirty('title')) {
                $gallery->slug = Str::slug($gallery->title);
            }
        });
    }
}
