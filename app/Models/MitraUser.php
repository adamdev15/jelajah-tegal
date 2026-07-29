<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MitraUser extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'mitra_users';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $guarded = [];


    public function mitra(): BelongsTo { return $this->belongsTo(Mitra::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }

}
