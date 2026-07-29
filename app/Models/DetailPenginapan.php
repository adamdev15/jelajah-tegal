<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPenginapan extends Model
{
    use HasFactory;

    protected $table = 'detail_penginapan';
    protected $primaryKey = 'katalog_id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $guarded = [];

    public function katalog(): BelongsTo { return $this->belongsTo(Katalog::class, 'katalog_id'); }

}
