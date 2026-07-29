<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'kategori';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $guarded = [];


    public function parent(): BelongsTo { return $this->belongsTo(Kategori::class, 'parent_id'); }
    public function children(): HasMany { return $this->hasMany(Kategori::class, 'parent_id'); }
    public function katalog(): HasMany { return $this->hasMany(Katalog::class); }

}
