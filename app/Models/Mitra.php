<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;


class Mitra extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'mitra';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $guarded = [];


    public function createdBy(): BelongsTo { return $this->belongsTo(AdminUser::class, 'created_by'); }
    public function wilayah(): BelongsTo { return $this->belongsTo(Wilayah::class, 'region_id'); }
    public function fitur(): HasMany { return $this->hasMany(FiturMitra::class); }
    public function pengguna(): HasMany { return $this->hasMany(MitraUser::class); }
    public function rekeningBank(): HasMany { return $this->hasMany(RekeningBank::class); }
    public function katalog(): HasMany { return $this->hasMany(Katalog::class); }
    public function saldo(): HasOne { return $this->hasOne(SaldoMitra::class, 'mitra_id'); }
    public function pesanan(): HasMany { return $this->hasMany(Pesanan::class); }

}
