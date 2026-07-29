<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;


class Katalog extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'katalog';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $guarded = [];


    public function mitra(): BelongsTo { return $this->belongsTo(Mitra::class); }
    public function kategori(): BelongsTo { return $this->belongsTo(Kategori::class, 'category_id'); }
    public function wilayah(): BelongsTo { return $this->belongsTo(Wilayah::class, 'region_id'); }
    public function media(): HasMany { return $this->hasMany(MediaKatalog::class); }
    public function fasilitas(): BelongsToMany { return $this->belongsToMany(Fasilitas::class, 'fasilitas_katalog', 'katalog_id', 'fasilitas_id'); }
    
    public function detailWisata(): HasOne { return $this->hasOne(DetailWisata::class, 'katalog_id'); }
    public function detailKuliner(): HasOne { return $this->hasOne(DetailKuliner::class, 'katalog_id'); }
    public function detailPenginapan(): HasOne { return $this->hasOne(DetailPenginapan::class, 'katalog_id'); }
    public function detailEvent(): HasOne { return $this->hasOne(DetailEvent::class, 'katalog_id'); }
    public function detailKendaraan(): HasOne { return $this->hasOne(DetailKendaraan::class, 'katalog_id'); }
    public function detailProduk(): HasOne { return $this->hasOne(DetailProduk::class, 'katalog_id'); }

    public function ulasan(): HasMany { return $this->hasMany(Ulasan::class); }

}
