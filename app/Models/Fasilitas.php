<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Fasilitas extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'fasilitas';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $guarded = [];


    public function katalog(): BelongsToMany { return $this->belongsToMany(Katalog::class, 'fasilitas_katalog', 'fasilitas_id', 'katalog_id'); }

}
