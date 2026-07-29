<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wilayah extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'wilayah';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $guarded = [];


    public function parent(): BelongsTo { return $this->belongsTo(Wilayah::class, 'parent_id'); }
    public function children(): HasMany { return $this->hasMany(Wilayah::class, 'parent_id'); }
    public function mitra(): HasMany { return $this->hasMany(Mitra::class, 'region_id'); }
    public function katalog(): HasMany { return $this->hasMany(Katalog::class, 'region_id'); }

}
