<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Ebook extends Model
{
    protected $table = 'ebook';
    protected $fillable = [
        'judul', 
        'tahun_terbit',
        'penerbit',
        'pengarang',
        'gambar',
        'file_path'
    ];

    /**
     * The roles that belong to the eBook
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function kategori_ebook(): BelongsToMany
    {
        return $this->belongsToMany(Kategori::class, 'kategori_buku', 'ebook_id', 'kategori_id');
    }
}
