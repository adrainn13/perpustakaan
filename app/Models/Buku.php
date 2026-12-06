<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'books';

    protected $casts = [
        'tgl_terbit' => 'date',
    ];

    protected static function booted(): void
    {
        static::saved(function (Buku $buku) {
            $seo = Str::slug($buku->judul) . '-' . $buku->id;

            if ($buku->buku_seo !== $seo) {
                $buku->buku_seo = $seo;
                $buku->saveQuietly();
            }
        });
    }
    public function photos()
    {
        return $this->hasMany(Post::class, 'buku_id', 'id');
    }
}