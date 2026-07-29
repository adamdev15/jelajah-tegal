<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;


class Pesanan extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'pesanan';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $guarded = [];


    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function mitra(): BelongsTo { return $this->belongsTo(Mitra::class); }
    public function itemPesanan(): HasMany { return $this->hasMany(ItemPesanan::class); }
    public function pembayaran(): HasOne { return $this->hasOne(Pembayaran::class); }

}
