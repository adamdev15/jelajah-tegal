<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FiturMitra extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'fitur_mitra';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $guarded = [];


    public function mitra(): BelongsTo { return $this->belongsTo(Mitra::class); }
    public function activatedBy(): BelongsTo { return $this->belongsTo(AdminUser::class, 'activated_by'); }

}
